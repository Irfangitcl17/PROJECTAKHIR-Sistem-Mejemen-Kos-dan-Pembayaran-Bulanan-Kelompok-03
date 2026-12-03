<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pembayaran\TolakPembayaranRequest;
use App\Models\Pembayaran;
use App\Models\PetugasActivity;
use App\Models\Tagihan;
use App\Services\PembayaranService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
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
     * Menampilkan daftar pembayaran dan pengembalian DP untuk Petugas.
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

        /*
         * PEMBAYARAN CICILAN TAGIHAN
         *
         * Tetap menggunakan struktur data lama agar
         * halaman pembayaran Petugas tidak terganggu.
         */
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

        /*
         * PENGEMBALIAN DP BOOKING
         *
         * Refund ditampilkan terpisah dari pembayaran masuk.
         * Refund hanya dapat dikonfirmasi melalui proses khusus.
         */
        $refunds = Pembayaran::query()
            ->where('jenis_pembayaran', 'refund')
            ->select([
                'id',
                'booking_id',
                'user_id',
                'metode_pembayaran',
                'jumlah_bayar',
                'tanggal_pembayaran',
                'nomor_kuitansi',
                'status',
                'diverifikasi_oleh',
                'tanggal_verifikasi',
                'catatan',
            ])
            ->with([
                'user:id,name',
                'booking:id,kamar_id,status,dp_hangus',
                'booking.kamar:id,nomor_kamar',
                'verifikator:id,name',
            ])
            ->latest('tanggal_pembayaran')
            ->latest('id')
            ->get()
            ->map(function (Pembayaran $refund) use (
                $statusMap,
                $methodMap
            ): array {
                $rawMethod = strtolower(
                    (string) $refund->metode_pembayaran
                );

                return [
                    'id' => $refund->id,

                    'name' => $refund->user?->name ?? 'Penghuni',

                    'room' => $refund->booking?->kamar?->nomor_kamar ?? '-',

                    'amount' => (int) $refund->jumlah_bayar,

                    'date' => $refund->tanggal_pembayaran
                        ?->toDateString() ?? '',

                    'method' => $methodMap[$rawMethod]
                        ?? ucfirst((string) $refund->metode_pembayaran),

                    'status' => $statusMap[$refund->status] ?? 'Menunggu',

                    'rawStatus' => $refund->status,

                    'note' => $refund->catatan ?? '',

                    'verifikator' => $refund->verifikator?->name ?? '',

                    'tanggalVerifikasi' => $refund->tanggal_verifikasi
                        ?->format('Y-m-d H:i:s') ?? '',

                    'receiptNumber' => $refund->status === 'disetujui'
                        ? ($refund->nomor_kuitansi ?? '')
                        : '',

                    'receiptUrl' => $refund->status === 'disetujui'
                        ? route('kuitansi.show', $refund)
                        : '',
                ];
            })
            ->values();

        /*
         * TAGIHAN UNTUK PEMBAYARAN TUNAI
         */
        $tagihanTunai = Tagihan::query()
            ->with([
                'booking.user:id,name',
                'booking.kamar:id,nomor_kamar',
                'contract.user:id,name',
                'contract.kamar:id,nomor_kamar',
            ])
            ->whereNotIn('status', ['lunas', 'dibatalkan'])
            ->latest('tanggal_jatuh_tempo')
            ->get()
            ->map(function (Tagihan $tagihan): array {
                $penghuni = $tagihan->booking?->user
                    ?? $tagihan->contract?->user;

                $kamar = $tagihan->booking?->kamar
                    ?? $tagihan->contract?->kamar;

                return [
                    'id' => $tagihan->id,
                    'invoice' => $tagihan->nomor_invoice,
                    'penghuni' => $penghuni?->name ?? 'Penghuni',
                    'kamar' => $kamar?->nomor_kamar ?? '-',
                    'periode' => $tagihan->periode ?? '-',
                    'sisa' => (int) $tagihan->sisa_tagihan,
                ];
            })
            ->filter(fn (array $item) => $item['sisa'] > 0)
            ->values();

        return view('petugas.pembayaran', [
            'petugasInfo' => $petugasInfo,
            'payments' => $payments,
            'refunds' => $refunds,
            'tagihanTunai' => $tagihanTunai,
        ]);
    }

    /**
     * Mencatat pembayaran tunai yang diterima langsung oleh Petugas.
     *
     * Pembayaran tunai langsung disetujui karena uang sudah diterima
     * secara fisik oleh Petugas.
     */
    public function storeTunai(
        Request $request,
        Tagihan $tagihan
    ): RedirectResponse {
        $validated = $request->validate([
            'jumlah_bayar' => [
                'required',
                'integer',
                'min:1',
            ],
            'tanggal_pembayaran' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'catatan' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'jumlah_bayar.required' => 'Nominal pembayaran wajib diisi.',
            'jumlah_bayar.integer' => 'Nominal pembayaran harus berupa angka.',
            'jumlah_bayar.min' => 'Nominal pembayaran minimal Rp 1.',
            'tanggal_pembayaran.required' => 'Tanggal pembayaran wajib diisi.',
            'tanggal_pembayaran.before_or_equal' => 'Tanggal pembayaran tidak boleh melebihi hari ini.',
        ]);

        $tagihan->load(['booking', 'contract']);

        $penghuniId = $tagihan->booking?->user_id
            ?? $tagihan->contract?->user_id;

        if (!$penghuniId) {
            return back()->with(
                'error',
                'Tagihan belum terhubung dengan data penghuni.'
            );
        }

        if (in_array($tagihan->status, ['lunas', 'dibatalkan'], true)) {
            return back()->with(
                'error',
                'Tagihan sudah lunas atau dibatalkan.'
            );
        }

        /*
         * Buat pembayaran sementara.
         * PembayaranService akan memvalidasi nominal,
         * menyetujui pembayaran, memperbarui saldo, dan menerbitkan kuitansi.
         */
        $pembayaran = Pembayaran::create([
            'tagihan_id' => $tagihan->id,
            'booking_id' => $tagihan->booking_id,
            'jenis_pembayaran' => 'cicilan_tagihan',
            'user_id' => $penghuniId,
            'metode_pembayaran' => 'tunai',
            'jumlah_bayar' => $validated['jumlah_bayar'],
            'tanggal_pembayaran' => $validated['tanggal_pembayaran'],
            'status' => 'menunggu_verifikasi',
            'catatan' => $validated['catatan']
                ?: 'Pembayaran tunai diterima langsung oleh Petugas.',
        ]);

        $hasil = $this->pembayaranService->verifikasiPembayaran(
            $pembayaran,
            $request->user()
        );

        if (!$hasil['ok']) {
            $pembayaran->delete();

            return back()
                ->withInput()
                ->with('error', $hasil['message']);
        }

        $pembayaran = $hasil['pembayaran'];

        $this->catatAktivitas(
            $request,
            $pembayaran,
            'Pembayaran tunai berhasil dicatat',
            'Petugas menerima pembayaran tunai dari '
                . ($pembayaran->user?->name ?? 'Penghuni')
                . ' sebesar Rp '
                . number_format(
                    (int) $pembayaran->jumlah_bayar,
                    0,
                    ',',
                    '.'
                )
                . '. Nomor kuitansi: '
                . ($pembayaran->nomor_kuitansi ?? '-')
        );

        return redirect()
            ->route('petugas.pembayaran.index')
            ->with(
                'success',
                'Pembayaran tunai berhasil dicatat dan kuitansi '
                    . ($pembayaran->nomor_kuitansi ?? '')
                    . ' berhasil diterbitkan.'
            );
    }

    /**
     * Menyetujui pembayaran cicilan penghuni.
     */
    public function verifikasi(
        Request $request,
        Pembayaran $pembayaran
    ): JsonResponse {
        $hasil = $this->pembayaranService->verifikasiPembayaran(
            $pembayaran,
            $request->user()
        );

        if (!$hasil['ok']) {
            return response()->json([
                'message' => $hasil['message'],
            ], 422);
        }

        $pembayaran->refresh();
        $pembayaran->loadMissing('user');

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
     * Menolak pembayaran cicilan penghuni.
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

        if (!$hasil['ok']) {
            return response()->json([
                'message' => $hasil['message'],
            ], 422);
        }

        $pembayaran->refresh();
        $pembayaran->loadMissing('user');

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
     * Mengonfirmasi pengembalian DP booking yang dibatalkan Owner.
     *
     * Petugas hanya mengonfirmasi setelah uang benar-benar
     * dikembalikan kepada penghuni melalui tunai atau transfer.
     */
    public function konfirmasiRefund(
        Request $request,
        Pembayaran $pembayaran
    ): JsonResponse {
        $validated = $request->validate([
            'metode_pengembalian' => [
                'required',
                'in:tunai,transfer',
            ],
        ], [
            'metode_pengembalian.required' => 'Metode pengembalian wajib dipilih.',
            'metode_pengembalian.in' => 'Metode pengembalian harus tunai atau transfer.',
        ]);

        $hasil = $this->pembayaranService->konfirmasiPengembalianDp(
            $pembayaran,
            $request->user(),
            $validated['metode_pengembalian']
        );

        if (!$hasil['ok']) {
            return response()->json([
                'message' => $hasil['message'],
            ], 422);
        }

        $pembayaran->refresh();
        $pembayaran->loadMissing('user');

        $metodeLabel = $validated['metode_pengembalian'] === 'tunai'
            ? 'Tunai'
            : 'Transfer Bank';

        $this->catatAktivitas(
            $request,
            $pembayaran,
            'Pengembalian DP berhasil dikonfirmasi',
            'Petugas mengonfirmasi pengembalian DP kepada '
                . ($pembayaran->user?->name ?? 'Penghuni')
                . ' sebesar Rp '
                . number_format(
                    (int) $pembayaran->jumlah_bayar,
                    0,
                    ',',
                    '.'
                )
                . ' melalui '
                . $metodeLabel
                . '. Nomor kuitansi: '
                . ($pembayaran->nomor_kuitansi ?? '-')
        );

        return response()->json([
            'message' => $hasil['message'],
            'status' => 'Disetujui',
            'metode_pengembalian' => $metodeLabel,
            'nomor_kuitansi' => $pembayaran->nomor_kuitansi,
            'receipt_url' => $pembayaran->nomor_kuitansi
                ? route('kuitansi.show', $pembayaran)
                : null,
        ]);
    }

    /**
     * Menyimpan riwayat aktivitas Petugas ke database.
     */
    private function catatAktivitas(
        Request $request,
        Pembayaran $pembayaran,
        string $title,
        string $description
    ): void {
        try {
            $petugas = $request->user();

            if (!$petugas) {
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
            /*
             * Kegagalan pencatatan aktivitas tidak membatalkan
             * pembayaran atau refund yang sudah berhasil diproses.
             */
            Log::error('Gagal mencatat aktivitas petugas.', [
                'pembayaran_id' => $pembayaran->id,
                'user_id' => $request->user()?->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
