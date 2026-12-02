<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pembayaran\TolakPembayaranRequest;
use App\Models\Pembayaran;
use App\Models\PetugasActivity;
use App\Services\PembayaranService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class PembayaranController extends Controller
{
    public function __construct(
        protected PembayaranService $pembayaranService
    ) {}

    /**
     * Menampilkan daftar pembayaran untuk diverifikasi petugas.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $inisial = collect(
            preg_split('/\s+/', trim($user->name ?: 'PT'))
        )
            ->filter()
            ->take(2)
            ->map(fn (string $word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('') ?: 'PT';

        $petugasInfo = [
            'nama' => $user->name ?? 'Petugas Kos',
            'inisial' => $inisial,
        ];

        $statusMap = [
            'menunggu_verifikasi' => 'Menunggu',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
        ];

        $methodMap = [
            'transfer' => 'Transfer Bank',
            'qris' => 'QRIS KosHaven',
            'tunai' => 'Tunai',
        ];

        $payments = Pembayaran::query()
            ->where('jenis_pembayaran', 'cicilan_tagihan')
            ->select([
                'id',
                'tagihan_id',
                'booking_id',
                'user_id',
                'metode_pembayaran',
                'jumlah_bayar',
                'tanggal_pembayaran',
                'bukti_pembayaran',
                'referensi_gateway',
                'nomor_kuitansi',
                'tanggal_kuitansi',
                'status',
                'diverifikasi_oleh',
                'tanggal_verifikasi',
                'catatan',
            ])
            ->with([
                'user:id,name',
                'booking:id,kamar_id',
                'booking.kamar:id,nomor_kamar',
                'tagihan:id,booking_id,nomor_invoice,periode',
                'tagihan.booking:id,kamar_id',
                'tagihan.booking.kamar:id,nomor_kamar',
                'verifikator:id,name',
            ])
            ->latest('tanggal_pembayaran')
            ->latest('id')
            ->get()
            ->map(function (Pembayaran $pembayaran) use (
                $statusMap,
                $methodMap
            ): array {
                $monthKey = $pembayaran->tagihan?->periode
                    ?: ($pembayaran->tanggal_pembayaran?->format('Y-m') ?? '');

                $periodLabel = '-';

                if ($monthKey && preg_match('/^\d{4}-\d{2}$/', $monthKey)) {
                    $periodLabel = Carbon::createFromFormat('Y-m', $monthKey)
                        ->locale('id')
                        ->translatedFormat('F Y');
                } elseif ($pembayaran->tanggal_pembayaran) {
                    $periodLabel = $pembayaran->tanggal_pembayaran
                        ->locale('id')
                        ->translatedFormat('F Y');
                }

                $room = $pembayaran->tagihan?->booking?->kamar?->nomor_kamar
                    ?? $pembayaran->booking?->kamar?->nomor_kamar
                    ?? '-';

                $rawMethod = strtolower(
                    (string) $pembayaran->metode_pembayaran
                );

                return [
                    'id' => $pembayaran->id,

                    'name' => $pembayaran->user?->name ?? 'Penghuni',

                    'room' => $room,

                    'period' => $periodLabel,

                    'amount' => (int) $pembayaran->jumlah_bayar,

                    'date' => $pembayaran->tanggal_pembayaran
                        ?->toDateString() ?? '',

                    'method' => $methodMap[$rawMethod]
                        ?? ucfirst((string) $pembayaran->metode_pembayaran),

                    'reference' => $pembayaran->referensi_gateway
                        ?: ($pembayaran->tagihan?->nomor_invoice
                            ?: 'PAY-' . str_pad(
                                (string) $pembayaran->id,
                                4,
                                '0',
                                STR_PAD_LEFT
                            )),

                    'status' => $statusMap[$pembayaran->status]
                        ?? 'Menunggu',

                    'reason' => $pembayaran->status === 'ditolak'
                        ? ($pembayaran->catatan ?? '')
                        : '',

                    'note' => $pembayaran->catatan ?? '',

                    // Hanya membaca nomor kuitansi yang sudah tersedia.
                    // Tidak menerbitkan kuitansi saat halaman daftar dibuka.
                    'receiptNumber' => $pembayaran->status === 'disetujui'
                        ? ($pembayaran->nomor_kuitansi ?? '')
                        : '',

                    'receiptUrl' => $pembayaran->status === 'disetujui'
                        ? route('kuitansi.show', $pembayaran)
                        : '',

                    'proofName' => $pembayaran->bukti_pembayaran
                        ? basename($pembayaran->bukti_pembayaran)
                        : '',

                    'proofUrl' => $pembayaran->bukti_pembayaran
                        ? route('pembayaran.bukti', $pembayaran)
                        : '',

                    'verifikator' => $pembayaran->verifikator?->name ?? '',
                ];
            })
            ->values();

        return view('petugas.pembayaran', [
            'petugasInfo' => $petugasInfo,
            'payments' => $payments,
        ]);
    }

    /**
     * Menyetujui pembayaran.
     */
    public function verifikasi(
        Request $request,
        Pembayaran $pembayaran
    ): JsonResponse {
        $hasil = $this->pembayaranService->verifikasiPembayaran(
            $pembayaran,
            $request->user()
        );

        if (! $hasil['ok']) {
            return response()->json([
                'message' => $hasil['message'],
            ], 422);
        }

        // Catat aktivitas hanya setelah pembayaran berhasil disetujui.
        $this->catatAktivitas(
            $request,
            $pembayaran,
            'Pembayaran berhasil disetujui',
            'Pembayaran milik '
                . ($pembayaran->user?->name ?? 'Penghuni')
                . ' sebesar Rp '
                . number_format((int) $pembayaran->jumlah_bayar, 0, ',', '.')
                . ' telah berhasil diverifikasi dan disetujui.'
        );

        return response()->json([
            'message' => $hasil['message'],
            'status' => 'Disetujui',
        ]);
    }

    /**
     * Menolak pembayaran.
     */
    public function tolak(
        TolakPembayaranRequest $request,
        Pembayaran $pembayaran
    ): JsonResponse {
        $hasil = $this->pembayaranService->tolakPembayaran(
            $pembayaran,
            $request->user(),
            $request->validated('catatan')
        );

        if (! $hasil['ok']) {
            return response()->json([
                'message' => $hasil['message'],
            ], 422);
        }

        // Catat aktivitas hanya setelah pembayaran berhasil ditolak.
        $this->catatAktivitas(
            $request,
            $pembayaran,
            'Pembayaran ditolak',
            'Pembayaran milik '
                . ($pembayaran->user?->name ?? 'Penghuni')
                . ' sebesar Rp '
                . number_format((int) $pembayaran->jumlah_bayar, 0, ',', '.')
                . ' ditolak. Alasan: '
                . ($hasil['reason'] ?? '-')
        );

        return response()->json([
            'message' => $hasil['message'],
            'status' => 'Ditolak',
            'reason' => $hasil['reason'],
        ]);
    }

    /**
     * Menyimpan riwayat aktivitas petugas ke database.
     */
    private function catatAktivitas(
        Request $request,
        Pembayaran $pembayaran,
        string $title,
        string $description
    ): void {
        try {
            $petugas = $request->user();

            if (! $petugas) {
                return;
            }

            PetugasActivity::create([
                'user_id' => $petugas->id,
                'title' => $title,
                'description' => $description,
                'category' => 'Pembayaran',
                'actor' => $petugas->name ?? 'Petugas Kos',
            ]);
        } catch (Throwable $e) {
            // Kegagalan pencatatan aktivitas tidak membatalkan
            // pembayaran yang sudah berhasil diproses.
            Log::error('Gagal mencatat aktivitas petugas.', [
                'pembayaran_id' => $pembayaran->id,
                'user_id' => $request->user()?->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
