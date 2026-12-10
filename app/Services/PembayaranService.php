<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\User;
use App\Notifications\UserActivityNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class PembayaranService
{
    public const MINIMAL_CICILAN = 100000;

    public function __construct(
        protected KosBusinessService $kosService
    ) {}

    /**
     * Mengajukan pembayaran tagihan (lunas atau cicilan) oleh penghuni.
     *
     * @return array{ok: bool, status: int, message: string, pembayaran?: Pembayaran, tagihan?: Tagihan}
     */
    public function ajukanPembayaranTagihan(
        User $user,
        Tagihan $tagihan,
        array $data,
        ?UploadedFile $buktiFile = null
    ): array {
        $buktiPath = null;
        $buktiData = null;
        $buktiMime = null;
        $buktiNama = null;

        if ($buktiFile !== null) {
            $folder = 'bukti-pembayaran/' . now()->format('Y-m');
            $rawBytes = $buktiFile->get();
            $buktiData = $rawBytes !== false ? base64_encode($rawBytes) : null;
            $buktiMime = $buktiFile->getMimeType() ?: 'application/octet-stream';
            $buktiNama = $buktiFile->getClientOriginalName() ?: ('bukti-' . uniqid() . '.' . $buktiFile->extension());

            try {
                $buktiPath = $buktiFile->store($folder, 'public');
            } catch (Throwable) {
                $buktiPath = $folder . '/' . $buktiNama;
            }
        }

        try {
            $hasil = DB::transaction(function () use ($user, $tagihan, $data, $buktiPath, $buktiData, $buktiMime, $buktiNama) {
                $lockedTagihan = Tagihan::with('booking')
                    ->whereKey($tagihan->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (! $lockedTagihan->booking || (int) $lockedTagihan->booking->user_id !== (int) $user->id) {
                    return [
                        'ok' => false,
                        'status' => 403,
                        'message' => 'Anda tidak memiliki akses ke tagihan ini.',
                    ];
                }

                if ($lockedTagihan->status === 'lunas') {
                    return [
                        'ok' => false,
                        'status' => 422,
                        'message' => 'Tagihan ini sudah berstatus lunas.',
                    ];
                }

                $adaMenunggu = Pembayaran::where('tagihan_id', $lockedTagihan->id)
                    ->where('status', 'menunggu_verifikasi')
                    ->exists();

                if ($adaMenunggu) {
                    return [
                        'ok' => false,
                        'status' => 422,
                        'message' => 'Tagihan ini sudah memiliki pembayaran yang sedang menunggu verifikasi.',
                    ];
                }

                $lockedTagihan = $this->kosService->hitungDendaKeterlambatan($lockedTagihan);
                $sisaTagihan = $lockedTagihan->sisa_tagihan;
                $jumlahBayar = (int) $data['jumlah_bayar'];
                $opsiPembayaran = $data['opsi_pembayaran'] ?? null;

                if ($jumlahBayar <= 0) {
                    return [
                        'ok' => false,
                        'status' => 422,
                        'field' => 'jumlah_bayar',
                        'message' => 'Nominal pembayaran harus lebih dari Rp 0.',
                    ];
                }

                if ($jumlahBayar > $sisaTagihan) {
                    return [
                        'ok' => false,
                        'status' => 422,
                        'field' => 'jumlah_bayar',
                        'message' => 'Nominal pembayaran tidak boleh melebihi sisa tagihan (Rp ' . number_format($sisaTagihan, 0, ',', '.') . ').',
                    ];
                }

                if ($opsiPembayaran === 'lunas' && $jumlahBayar !== $sisaTagihan) {
                    return [
                        'ok' => false,
                        'status' => 422,
                        'field' => 'jumlah_bayar',
                        'message' => 'Pembayaran lunas harus sesuai sisa tagihan (Rp ' . number_format($sisaTagihan, 0, ',', '.') . ').',
                    ];
                }

                if ($sisaTagihan < self::MINIMAL_CICILAN && $jumlahBayar < $sisaTagihan) {
                    return [
                        'ok' => false,
                        'status' => 422,
                        'field' => 'jumlah_bayar',
                        'message' => 'Sisa tagihan kurang dari Rp ' . number_format(self::MINIMAL_CICILAN, 0, ',', '.') . ', sehingga wajib dilunasi sekaligus sebesar Rp ' . number_format($sisaTagihan, 0, ',', '.') . '.',
                    ];
                }

                if ($sisaTagihan >= self::MINIMAL_CICILAN && $jumlahBayar < self::MINIMAL_CICILAN) {
                    return [
                        'ok' => false,
                        'status' => 422,
                        'field' => 'jumlah_bayar',
                        'message' => 'Nominal cicilan minimal Rp ' . number_format(self::MINIMAL_CICILAN, 0, ',', '.') . '.',
                    ];
                }

                $catatan = isset($data['catatan']) && trim((string) $data['catatan']) !== ''
                    ? trim((string) $data['catatan'])
                    : null;

                $pembayaran = Pembayaran::create([
                    'tagihan_id' => $lockedTagihan->id,
                    'booking_id' => $lockedTagihan->booking_id,
                    'jenis_pembayaran' => 'cicilan_tagihan',
                    'user_id' => $user->id,
                    'metode_pembayaran' => $data['metode_pembayaran'],
                    'jumlah_bayar' => $jumlahBayar,
                    'tanggal_pembayaran' => $data['tanggal_pembayaran'],
                    'bukti_pembayaran' => $buktiPath,
                    'bukti_data' => $buktiData,
                    'bukti_mime' => $buktiMime,
                    'bukti_nama' => $buktiNama,
                    'status' => 'menunggu_verifikasi',
                    'catatan' => $catatan,
                ]);

                $tagihanTerbaru = $this->kosService->hitungUlangSaldoTagihan($lockedTagihan);

                return [
                    'ok' => true,
                    'status' => 201,
                    'message' => 'Pembayaran berhasil dikirim dan sedang menunggu verifikasi petugas/admin.',
                    'pembayaran' => $pembayaran,
                    'tagihan' => $tagihanTerbaru,
                ];
            }, 3);

            if (! $hasil['ok'] && $buktiPath) {
                Storage::disk('public')->delete($buktiPath);
            }

            return $hasil;
        } catch (Throwable $e) {
            if ($buktiPath) {
                Storage::disk('public')->delete($buktiPath);
            }

            throw $e;
        }
    }

    /**
     * Memverifikasi (menyetujui) pembayaran oleh Admin atau Petugas.
     *
     * @return array{ok: bool, message: string, pembayaran?: Pembayaran, tagihan?: Tagihan}
     */
    public function verifikasiPembayaran(Pembayaran $pembayaran, User $verifikator): array
    {
        $roleLabel = $verifikator->isOwner() ? 'owner' : 'petugas';

        return DB::transaction(function () use ($pembayaran, $verifikator, $roleLabel) {
            $dataPembayaran = Pembayaran::whereKey($pembayaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($dataPembayaran->status !== 'menunggu_verifikasi') {
                return [
                    'ok' => false,
                    'message' => 'Pembayaran ini sudah pernah diproses.',
                ];
            }

            if ($dataPembayaran->jenis_pembayaran === 'dp_booking') {
                $booking = Booking::whereKey($dataPembayaran->booking_id)
                    ->lockForUpdate()
                    ->first();

                if (! $booking) {
                    return [
                        'ok' => false,
                        'message' => 'Data booking terkait tidak ditemukan.',
                    ];
                }

                if ((int) $dataPembayaran->jumlah_bayar < (int) $booking->nominal_dp) {
                    return [
                        'ok' => false,
                        'message' => 'Nominal transfer DP kurang dari ketentuan minimum DP.',
                    ];
                }

                $dataPembayaran->update([
                    'status' => 'disetujui',
                    'diverifikasi_oleh' => $verifikator->id,
                    'tanggal_verifikasi' => now(),
                    'catatan' => "Pembayaran DP booking berhasil diverifikasi oleh {$roleLabel}.",
                ]);

                $dataPembayaran->terbitkanKuitansi();

                User::find($dataPembayaran->user_id)?->notify(new UserActivityNotification([
                    'key' => 'payment-approved-' . $dataPembayaran->id,
                    'title' => 'Pembayaran DP Berhasil Diverifikasi',
                    'message' => 'Pembayaran DP kamu telah disetujui. Kwitansi ' . ($dataPembayaran->nomor_kuitansi ?: '') . ' sudah tersedia.',
                    'type' => 'payment',
                    'icon' => 'bi-receipt-cutoff',
                    'url' => route('kuitansi.show', $dataPembayaran),
                    'pembayaran_id' => $dataPembayaran->id,
                ]));

                return [
                    'ok' => true,
                    'message' => 'Pembayaran DP booking berhasil diverifikasi. Silakan setujui booking untuk check-in penghuni.',
                    'pembayaran' => $dataPembayaran->fresh(),
                ];
            }

            $tagihan = Tagihan::whereKey($dataPembayaran->tagihan_id)
                ->lockForUpdate()
                ->first();

            if (! $tagihan) {
                return [
                    'ok' => false,
                    'message' => 'Tagihan yang terkait tidak ditemukan.',
                ];
            }

            if ($tagihan->status === 'lunas') {
                return [
                    'ok' => false,
                    'message' => 'Tagihan ini sudah berstatus lunas.',
                ];
            }

            if ((int) $dataPembayaran->jumlah_bayar <= 0) {
                return [
                    'ok' => false,
                    'message' => 'Nominal pembayaran harus lebih dari 0.',
                ];
            }

            if ((int) $dataPembayaran->jumlah_bayar > $tagihan->sisa_tagihan) {
                return [
                    'ok' => false,
                    'message' => 'Nominal pembayaran melebihi sisa tagihan yang harus dibayar.',
                ];
            }

            $dataPembayaran->update([
                'status' => 'disetujui',
                'diverifikasi_oleh' => $verifikator->id,
                'tanggal_verifikasi' => now(),
                'catatan' => "Pembayaran berhasil diverifikasi oleh {$roleLabel}.",
            ]);

            $dataPembayaran->terbitkanKuitansi();

            User::find($dataPembayaran->user_id)?->notify(new UserActivityNotification([
                'key' => 'payment-approved-' . $dataPembayaran->id,
                'title' => 'Pembayaran Berhasil Diverifikasi!',
                'message' => 'Pembayaran sebesar Rp ' . number_format((int) $dataPembayaran->jumlah_bayar, 0, ',', '.') . ' telah disetujui. Kwitansi resmi kamu sudah tersedia.',
                'type' => 'payment',
                'icon' => 'bi-receipt-cutoff',
                'url' => route('kuitansi.show', $dataPembayaran),
                'pembayaran_id' => $dataPembayaran->id,
            ]));

            $tagihanTerbaru = $this->kosService->hitungUlangSaldoTagihan($tagihan);

            $pesan = $tagihanTerbaru->status === 'lunas'
                ? 'Pembayaran berhasil diverifikasi dan tagihan telah lunas.'
                : 'Cicilan pembayaran berhasil diverifikasi. Status tagihan diperbarui menjadi dibayar sebagian.';

            return [
                'ok' => true,
                'message' => $pesan,
                'pembayaran' => $dataPembayaran->fresh(),
                'tagihan' => $tagihanTerbaru,
            ];
        }, 3);
    }

    /**
     * Mengonfirmasi pengembalian DP oleh Owner atau Petugas.
     *
     * @return array{ok: bool, message: string, pembayaran?: Pembayaran}
     */
    public function konfirmasiPengembalianDp(
        Pembayaran $refund,
        User $petugas,
        string $metodePengembalian
    ): array {
        $metodePengembalian = strtolower(trim($metodePengembalian));

        if (!$petugas->isOwner() && !$petugas->isPetugas()) {
            return [
                'ok' => false,
                'message' => 'Hanya Owner dan Petugas yang dapat mengonfirmasi pengembalian DP.',
            ];
        }

        if (!in_array($metodePengembalian, ['tunai', 'transfer'], true)) {
            return [
                'ok' => false,
                'message' => 'Metode pengembalian harus tunai atau transfer.',
            ];
        }

        return DB::transaction(function () use (
            $refund,
            $petugas,
            $metodePengembalian
        ) {
            $dataRefund = Pembayaran::query()
                ->whereKey($refund->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($dataRefund->jenis_pembayaran !== 'refund') {
                return [
                    'ok' => false,
                    'message' => 'Data pembayaran ini bukan transaksi pengembalian DP.',
                ];
            }

            if ($dataRefund->status !== 'menunggu_verifikasi') {
                return [
                    'ok' => false,
                    'message' => 'Pengembalian DP ini sudah pernah diproses.',
                ];
            }

            if (!$dataRefund->booking_id) {
                return [
                    'ok' => false,
                    'message' => 'Data refund belum terhubung dengan booking.',
                ];
            }

            $booking = Booking::query()
                ->whereKey($dataRefund->booking_id)
                ->lockForUpdate()
                ->first();

            if (!$booking) {
                return [
                    'ok' => false,
                    'message' => 'Data booking tidak ditemukan.',
                ];
            }

            if ($booking->status !== 'dibatalkan') {
                return [
                    'ok' => false,
                    'message' => 'Refund hanya dapat dikonfirmasi untuk booking yang sudah dibatalkan.',
                ];
            }

            if ((int) ($booking->dp_hangus ?? 0) > 0) {
                return [
                    'ok' => false,
                    'message' => 'Booking memiliki DP hangus. Refund tidak dapat dikonfirmasi.',
                ];
            }

            $totalDpDisetujui = (int) Pembayaran::query()
                ->where('booking_id', $booking->id)
                ->where('jenis_pembayaran', 'dp_booking')
                ->where('status', 'disetujui')
                ->lockForUpdate()
                ->sum('jumlah_bayar');

            /*
             * Untuk pembatalan penghuni sebelum DP diverifikasi,
             * pembayaran DP asli sudah ditolak dengan penanda khusus.
             * Nilainya tetap menjadi dasar refund karena uangnya harus
             * dikembalikan meskipun verifikasi Owner belum dilakukan.
             */
            $totalDpPraVerifikasi = (int) Pembayaran::query()
                ->where('booking_id', $booking->id)
                ->where('jenis_pembayaran', 'dp_booking')
                ->where('status', 'ditolak')
                ->where('catatan', 'like', '%REFUND_PRA_VERIFIKASI%')
                ->lockForUpdate()
                ->sum('jumlah_bayar');

            $totalDpDapatDikembalikan = $totalDpDisetujui > 0
                ? $totalDpDisetujui
                : $totalDpPraVerifikasi;

            if ($totalDpDapatDikembalikan <= 0) {
                return [
                    'ok' => false,
                    'message' => 'Tidak ditemukan pembayaran DP yang dapat dikembalikan.',
                ];
            }

            if ((int) $dataRefund->jumlah_bayar !== $totalDpDapatDikembalikan) {
                return [
                    'ok' => false,
                    'message' => 'Nominal refund tidak sesuai dengan total DP yang tercatat untuk dikembalikan.',
                ];
            }

            $refundSudahDisetujui = Pembayaran::query()
                ->where('booking_id', $booking->id)
                ->where('jenis_pembayaran', 'refund')
                ->where('status', 'disetujui')
                ->whereKeyNot($dataRefund->id)
                ->exists();

            if ($refundSudahDisetujui) {
                return [
                    'ok' => false,
                    'message' => 'Pengembalian DP untuk booking ini sudah pernah diselesaikan.',
                ];
            }

            $dataRefund->update([
                'metode_pembayaran' => $metodePengembalian,
                'status' => 'disetujui',
                'diverifikasi_oleh' => $petugas->id,
                'tanggal_verifikasi' => now(),
                'tanggal_pembayaran' => now()->toDateString(),
                'catatan' => 'Pengembalian DP sebesar Rp '
                    . number_format($totalDpDapatDikembalikan, 0, ',', '.')
                    . ' berhasil dilakukan melalui '
                    . strtoupper($metodePengembalian)
                    . ' oleh '
                    . ($petugas->name ?? 'Petugas')
                    . '.',
            ]);

            $dataRefund->terbitkanKuitansi();

            User::find($dataRefund->user_id)?->notify(
                new UserActivityNotification([
                    'key' => 'dp-refund-approved-' . $dataRefund->id,
                    'title' => 'Pengembalian DP Berhasil',
                    'message' => 'Pengembalian uang DP Anda sebesar Rp '
                        . number_format($totalDpDapatDikembalikan, 0, ',', '.')
                        . ' telah berhasil dikembalikan melalui '
                        . strtoupper($metodePengembalian)
                        . '. Kuitansi pengembalian sudah tersedia.',
                    'type' => 'payment',
                    'icon' => 'bi-receipt-cutoff',
                    'url' => route('kuitansi.show', $dataRefund),
                    'pembayaran_id' => $dataRefund->id,
                ])
            );

            return [
                'ok' => true,
                'message' => 'Pengembalian DP berhasil dikonfirmasi. Riwayat pengeluaran dan kuitansi sudah tercatat.',
                'pembayaran' => $dataRefund->fresh(),
            ];
        }, 3);
    }

    /**
     * Menolak pembayaran oleh Owner atau Petugas.
     *
     * DP booking yang ditolak akan membatalkan booking terkait.
     */
    public function tolakPembayaran(
        Pembayaran $pembayaran,
        User $verifikator,
        string $alasan
    ): array {
        $alasanBersih = trim($alasan);

        return DB::transaction(function () use ($pembayaran, $verifikator, $alasanBersih) {
            $dataPembayaran = Pembayaran::whereKey($pembayaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($dataPembayaran->status !== 'menunggu_verifikasi') {
                return [
                    'ok' => false,
                    'message' => 'Pembayaran ini sudah pernah diproses.',
                ];
            }

            $dataPembayaran->update([
                'status' => 'ditolak',
                'diverifikasi_oleh' => $verifikator->id,
                'tanggal_verifikasi' => now(),
                'catatan' => $alasanBersih,
            ]);

            if ($dataPembayaran->tagihan_id) {
                $tagihan = Tagihan::whereKey($dataPembayaran->tagihan_id)
                    ->lockForUpdate()
                    ->first();

                if ($tagihan) {
                    $this->kosService->hitungUlangSaldoTagihan($tagihan);
                }
            }

            return [
                'ok' => true,
                'message' => 'Pembayaran berhasil ditolak. Status tagihan telah diperbarui.',
                'reason' => $alasanBersih,
                'pembayaran' => $dataPembayaran->fresh(),
            ];
        }, 3);
    }
}
