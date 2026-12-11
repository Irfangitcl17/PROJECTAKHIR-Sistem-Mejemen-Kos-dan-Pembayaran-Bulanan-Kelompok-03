<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use App\Models\User;
use App\Notifications\UserActivityNotification;
use App\Services\KosBusinessService;
use App\Services\TagihanBulananService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TagihanController extends Controller
{
    public function __construct(
        protected KosBusinessService $kosService,
        protected TagihanBulananService $tagihanBulananService
    ) {}

    public function index(Request $request): View
    {
        $this->tagihanBulananService->terbitkanSemua();

        $user = $request->user();

        $inisial = collect(preg_split('/\s+/', trim($user->name ?: 'PT')))
            ->filter()
            ->take(2)
            ->map(fn (string $word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('') ?: 'PT';

        $petugasInfo = [
            'nama' => $user->name ?? 'Petugas Kos',
            'inisial' => $inisial,
        ];

        $bills = Tagihan::query()
            ->with(['booking.user', 'booking.kamar', 'pembayarans'])
            ->orderByDesc('tanggal_terbit')
            ->orderByDesc('id')
            ->get()
            ->map(function (Tagihan $tagihan) {
                $adaMenunggu = $tagihan->pembayarans->contains('status', 'menunggu_verifikasi');

                if (! in_array($tagihan->status, ['lunas', 'menunggu_verifikasi'], true) && ! $adaMenunggu) {
                    $tagihan = $this->kosService->hitungDendaKeterlambatan($tagihan);
                    $tagihan->loadMissing('booking.user', 'booking.kamar', 'pembayarans');
                }

                $monthKey = preg_match('/^\d{4}-\d{2}$/', (string) $tagihan->periode)
                    ? $tagihan->periode
                    : ($tagihan->tanggal_terbit?->format('Y-m') ?? now()->format('Y-m'));

                $periodLabel = Carbon::createFromFormat('Y-m', $monthKey)
                    ->locale('id')
                    ->translatedFormat('F Y');

                $totalTagihan = (int) $tagihan->jumlah + (int) $tagihan->denda;
                $totalTerbayar = (int) $tagihan->pembayarans
                    ->where('status', 'disetujui')
                    ->sum('jumlah_bayar');

                if ($tagihan->status === 'lunas' || ($totalTerbayar >= $totalTagihan && $totalTagihan > 0)) {
                    $statusLabel = 'Lunas';
                } elseif ($adaMenunggu) {
                    $statusLabel = 'Menunggu Verifikasi';
                } elseif ($totalTerbayar > 0) {
                    $statusLabel = 'Dicicil';
                } elseif ($tagihan->tanggal_jatuh_tempo && $tagihan->tanggal_jatuh_tempo->lt(today())) {
                    $statusLabel = 'Terlambat';
                } else {
                    $statusLabel = 'Belum Dibayar';
                }

                return [
                    'id' => $tagihan->id,
                    'kode' => $tagihan->nomor_invoice ?: ('TG-' . str_pad((string) $tagihan->id, 3, '0', STR_PAD_LEFT)),
                    'name' => $tagihan->booking?->user?->name ?? 'Penghuni',
                    'room' => $tagihan->booking?->kamar?->nomor_kamar ?? '-',
                    'period' => $periodLabel,
                    'month' => $monthKey,
                    'amount' => $totalTagihan,
                    'denda' => (int) $tagihan->denda,
                    'terbayar' => $totalTerbayar,
                    'sisa' => max(0, $totalTagihan - $totalTerbayar),
                    'dueDate' => $tagihan->tanggal_jatuh_tempo?->toDateString() ?? '',
                    'status' => $statusLabel,
                ];
            })
            ->values();

        return view('petugas.tagihan', [
            'petugasInfo' => $petugasInfo,
            'bills' => $bills,
        ]);
    }

    /**
     * Mengirim pengingat pembayaran kepada penghuni.
     * Satu penghuni hanya boleh menerima satu pengingat
     * dalam rentang 24 jam.
     */
    public function kirimPengingat(
        Request $request,
        Tagihan $tagihan
    ): RedirectResponse {
        $tagihan->load([
            'booking.user',
            'booking.kamar',
            'pembayarans',
        ]);

        $penghuni = $tagihan->booking?->user;

        if (! $penghuni) {
            return redirect()
                ->route('petugas.tagihan.index')
                ->with('error', 'Data penghuni untuk tagihan ini tidak ditemukan.');
        }

        $totalTerbayar = (int) $tagihan->pembayarans
            ->where('status', 'disetujui')
            ->sum('jumlah_bayar');

        $totalTagihan = (int) $tagihan->jumlah + (int) $tagihan->denda;
        $sisaTagihan = max(0, $totalTagihan - $totalTerbayar);

        if (
            $tagihan->status === 'lunas'
            || $tagihan->status === 'dibatalkan'
            || $sisaTagihan <= 0
        ) {
            return redirect()
                ->route('petugas.tagihan.index')
                ->with('error', 'Pengingat tidak dapat dikirim karena tagihan sudah lunas atau dibatalkan.');
        }

        $berhasil = DB::transaction(function () use (
            $penghuni,
            $tagihan,
            $sisaTagihan
        ): bool {
            /*
             * Mengunci baris penghuni selama transaksi.
             * Ini mencegah dua request bersamaan lolos
             * dari pengecekan batas waktu 24 jam.
             */
            $penghuniTerkunci = User::query()
                ->whereKey($penghuni->id)
                ->lockForUpdate()
                ->first();

            if (! $penghuniTerkunci) {
                return false;
            }

            /*
             * Periksa semua pengingat tagihan milik penghuni dalam 24 jam terakhir.
             * Pemeriksaan payload dilakukan di PHP agar aman di PostgreSQL (kolom data bertipe TEXT),
             * MySQL, maupun SQLite.
             */
            $recentNotifications = $penghuniTerkunci
                ->notifications()
                ->where('type', UserActivityNotification::class)
                ->where('created_at', '>=', now()->subHours(24))
                ->get(['data']);

            $sudahDikirim = $recentNotifications->contains(function ($notification): bool {
                $payload = is_array($notification->data)
                    ? $notification->data
                    : (json_decode((string) $notification->data, true) ?: []);

                $type = (string) ($payload['type'] ?? '');
                $key = (string) ($payload['key'] ?? '');

                return $type === 'reminder_tagihan'
                    || str_starts_with($key, 'tagihan-reminder-');
            });

            if ($sudahDikirim) {
                return false;
            }

            $namaKamar = $tagihan->booking?->kamar?->nomor_kamar ?? '-';

            $periode = preg_match(
                '/^\d{4}-\d{2}$/',
                (string) $tagihan->periode
            )
                ? Carbon::createFromFormat('Y-m', $tagihan->periode)
                    ->locale('id')
                    ->translatedFormat('F Y')
                : 'Tagihan KosHaven';

            $penghuniTerkunci->notify(
                new UserActivityNotification([
                    'title' => 'Pengingat Pembayaran Tagihan',
                    'message' => sprintf(
                        'Halo %s, jangan lupa melakukan pembayaran tagihan kamar %s periode %s. Sisa tagihan Anda Rp%s.',
                        $penghuniTerkunci->name,
                        $namaKamar,
                        $periode,
                        number_format($sisaTagihan, 0, ',', '.')
                    ),
                    'type' => 'reminder_tagihan',
                    'icon' => 'bi-bell-fill',
                    'url' => route('penghuni.tagihan.index'),
                    'tagihan_id' => $tagihan->id,
                ])
            );

            return true;
        });

        if (! $berhasil) {
            return redirect()
                ->route('petugas.tagihan.index')
                ->with(
                    'error',
                    'Pengingat sudah dikirim kepada penghuni ini dalam 24 jam terakhir. Silakan coba kembali setelah batas waktu tersebut.'
                );
        }

        return redirect()
            ->route('petugas.tagihan.index')
            ->with('success', 'Pengingat berhasil dikirim kepada penghuni.');
    }
}

