<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use App\Models\User;
use App\Notifications\UserActivityNotification;
use App\Services\KosBusinessService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TagihanController extends Controller
{
    /**
     * Menampilkan daftar tagihan.
     */
    public function index(
        Request $request,
        KosBusinessService $kosBusinessService
    ): View {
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

        $hariIni = today();

        $bills = Tagihan::query()
            ->select([
                'id',
                'booking_id',
                'nomor_invoice',
                'periode',
                'jumlah',
                'denda',
                'tanggal_terbit',
                'tanggal_jatuh_tempo',
                'status',
            ])
            ->with([
                'booking' => fn ($query) => $query->select([
                    'id',
                    'user_id',
                    'kamar_id',
                ]),
                'booking.user' => fn ($query) => $query->select([
                    'id',
                    'name',
                ]),
                'booking.kamar' => fn ($query) => $query->select([
                    'id',
                    'nomor_kamar',
                ]),
                'pembayarans' => fn ($query) => $query->select([
                    'id',
                    'tagihan_id',
                    'jumlah_bayar',
                    'status',
                ]),
            ])
            ->orderByDesc('tanggal_terbit')
            ->orderByDesc('id')
            ->get()
            ->map(function (Tagihan $tagihan) use (
                $kosBusinessService,
                $hariIni
            ): array {
                /*
                 * Perbarui perhitungan denda menggunakan
                 * satu sumber aturan, yaitu KosBusinessService.
                 */
                if (
                    ! in_array($tagihan->status, ['lunas', 'dibatalkan'], true)
                    && $tagihan->tanggal_jatuh_tempo
                ) {
                    $kosBusinessService->hitungDendaKeterlambatan($tagihan);

                    $tagihan->refresh();
                }

                $totalTerbayar = (int) $tagihan->pembayarans
                    ->where('status', 'disetujui')
                    ->sum('jumlah_bayar');

                $adaMenunggu = $tagihan->pembayarans
                    ->contains('status', 'menunggu_verifikasi');

                $monthKey = preg_match(
                    '/^\d{4}-\d{2}$/',
                    (string) $tagihan->periode
                )
                    ? $tagihan->periode
                    : (
                        $tagihan->tanggal_terbit?->format('Y-m')
                        ?? $hariIni->format('Y-m')
                    );

                $periodLabel = Carbon::createFromFormat('Y-m', $monthKey)
                    ->locale('id')
                    ->translatedFormat('F Y');

                $jumlahPokok = (int) $tagihan->jumlah;
                $totalDenda = (int) $tagihan->denda;
                $totalTagihan = $jumlahPokok + $totalDenda;

                /*
                 * Status tampilan mengikuti status tagihan
                 * dan pembayaran yang sudah tercatat.
                 */
                if (
                    $tagihan->status === 'lunas'
                    || (
                        $totalTagihan > 0
                        && $totalTerbayar >= $totalTagihan
                    )
                ) {
                    $statusLabel = 'Lunas';
                } elseif ($tagihan->status === 'dibatalkan') {
                    $statusLabel = 'Dibatalkan';
                } elseif ($adaMenunggu) {
                    $statusLabel = 'Menunggu Verifikasi';
                } elseif ($tagihan->status === 'terlambat') {
                    $statusLabel = 'Terlambat';
                } elseif ($tagihan->status === 'dibayar_sebagian' || $totalTerbayar > 0) {
                    $statusLabel = 'Dibayar Sebagian';
                } elseif (
                    $tagihan->tanggal_jatuh_tempo
                    && $tagihan->tanggal_jatuh_tempo->lt($hariIni)
                ) {
                    $statusLabel = 'Terlambat';
                } else {
                    $statusLabel = 'Belum Dibayar';
                }

                return [
                    'id' => $tagihan->id,
                    'kode' => $tagihan->nomor_invoice
                        ?: 'TG-' . str_pad(
                            (string) $tagihan->id,
                            3,
                            '0',
                            STR_PAD_LEFT
                        ),
                    'name' => $tagihan->booking?->user?->name ?? 'Penghuni',
                    'room' => $tagihan->booking?->kamar?->nomor_kamar ?? '-',
                    'period' => $periodLabel,
                    'month' => $monthKey,
                    'jumlahPokok' => $jumlahPokok,
                    'amount' => $totalTagihan,
                    'denda' => $totalDenda,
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
