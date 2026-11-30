<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Kamar;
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

            $buktiData = $rawBytes !== false
                ? base64_encode($rawBytes)
                : null;

            $buktiMime = $buktiFile->getMimeType()
                ?: 'application/octet-stream';

            $buktiNama = $buktiFile->getClientOriginalName()
                ?: ('bukti-' . uniqid() . '.' . $buktiFile->extension());

            try {
                $buktiPath = $buktiFile->store($folder, 'public');
            } catch (Throwable) {
                $buktiPath = $folder . '/' . $buktiNama;
            }
        }

        try {
            $hasil = DB::transaction(function () use (
                $user,
                $tagihan,
                $data,
                $buktiPath,
                $buktiData,
                $buktiMime,
                $buktiNama
            ) {
                $lockedTagihan = Tagihan::with('booking')
                    ->whereKey($tagihan->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    ! $lockedTagihan->booking
                    || (int) $lockedTagihan->booking->user_id !== (int) $user->id
                ) {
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

                $lockedTagihan = $this->kosService
                    ->hitungDendaKeterlambatan($lockedTagihan);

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
                        'message' => 'Nominal pembayaran tidak boleh melebihi sisa tagihan (Rp '
                            . number_format($sisaTagihan, 0, ',', '.')
                            . ').',
                    ];
                }

                if (
                    $opsiPembayaran === 'lunas'
                    && $jumlahBayar !== $sisaTagihan
                ) {
                    return [
                        'ok' => false,
                        'status' => 422,
                        'field' => 'jumlah_bayar',
                        'message' => 'Pembayaran lunas harus sesuai sisa tagihan (Rp '
                            . number_format($sisaTagihan, 0, ',', '.')
                            . ').',
                    ];
                }

                if (
                    $sisaTagihan < self::MINIMAL_CICILAN
                    && $jumlahBayar < $sisaTagihan
                ) {
                    return [
                        'ok' => false,
                        'status' => 422,
                        'field' => 'jumlah_bayar',
                        'message' => 'Sisa tagihan kurang dari Rp '
                            . number_format(self::MINIMAL_CICILAN, 0, ',', '.')
                            . ', sehingga wajib dilunasi sekaligus sebesar Rp '
                            . number_format($sisaTagihan, 0, ',', '.')
                            . '.',
                    ];
                }

                if (
                    $sisaTagihan >= self::MINIMAL_CICILAN
                    && $jumlahBayar < self::MINIMAL_CICILAN
                ) {
                    return [
                        'ok' => false,
                        'status' => 422,
                        'field' => 'jumlah_bayar',
                        'message' => 'Nominal cicilan minimal Rp '
                            . number_format(self::MINIMAL_CICILAN, 0, ',', '.')
                            . '.',
                    ];
                }

                $catatan = isset($data['catatan'])
                    && trim((string) $data['catatan']) !== ''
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

                $tagihanTerbaru = $this->kosService
                    ->hitungUlangSaldoTagihan($lockedTagihan);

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
    public function verifikasiPembayaran(
        Pembayaran $pembayaran,
        User $verifikator
    ): array {
        if (
            $pembayaran->jenis_pembayaran === 'dp_booking'
            && ! $verifikator->isAdmin()
        ) {
            return [
                'ok' => false,
                'message' => 'Pembayaran DP booking hanya dapat diverifikasi oleh Admin.',
            ];
        }

        $roleLabel = $verifikator->isAdmin()
            ? 'admin'
            : 'petugas';

        return DB::transaction(function () use (
            $pembayaran,
            $verifikator,
            $roleLabel
        ) {
            $dataPembayaran = Pembayaran::whereKey($pembayaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($dataPembayaran->status !== 'menunggu_verifikasi') {
                return [
                    'ok' => false,
                    'message' => 'Pembayaran ini sudah pernah diproses.',
                ];
            }

            if (
                $dataPembayaran->jenis_pembayaran === 'dp_booking'
                && ! $verifikator->isAdmin()
            ) {
                return [
                    'ok' => false,
                    'message' => 'Pembayaran DP booking hanya dapat diverifikasi oleh Admin.',
                ];
            }

            /*
             * KHUSUS PEMBAYARAN DP BOOKING
             */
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

                // Booking harus masih menunggu persetujuan.
                if ($booking->status !== 'menunggu') {
                    return [
                        'ok' => false,
                        'message' => 'DP tidak dapat diverifikasi karena status booking sudah berubah.',
                    ];
                }

                // Pastikan tagihan DP tersedia.
                $tagihan = Tagihan::whereKey($dataPembayaran->tagihan_id)
                    ->lockForUpdate()
                    ->first();

                if (! $tagihan) {
                    return [
                        'ok' => false,
                        'message' => 'Tagihan yang terkait dengan pembayaran DP tidak ditemukan.',
                    ];
                }

                // Pastikan tagihan benar-benar milik booking tersebut.
                if ((int) $tagihan->booking_id !== (int) $booking->id) {
                    return [
                        'ok' => false,
                        'message' => 'Tagihan tidak sesuai dengan data booking.',
                    ];
                }

                if ($tagihan->status === 'lunas') {
                    return [
                        'ok' => false,
                        'message' => 'Tagihan booking sudah berstatus lunas.',
                    ];
                }

                $jumlahDp = (int) $dataPembayaran->jumlah_bayar;
                $nominalDpBooking = (int) $booking->nominal_dp;

                if ($jumlahDp <= 0) {
                    return [
                        'ok' => false,
                        'message' => 'Nominal pembayaran DP harus lebih dari Rp 0.',
                    ];
                }

                if ($jumlahDp !== $nominalDpBooking) {
                    return [
                        'ok' => false,
                        'message' => 'Nominal pembayaran tidak sesuai dengan nominal DP yang diajukan saat booking.',
                    ];
                }

                if ($jumlahDp > (int) $tagihan->jumlah + (int) $tagihan->denda) {
                    return [
                        'ok' => false,
                        'message' => 'Nominal DP melebihi jumlah kewajiban pada tagihan.',
                    ];
                }

                // Setujui pembayaran setelah petugas melakukan pemeriksaan.
                $dataPembayaran->update([
                    'status' => 'disetujui',
                    'diverifikasi_oleh' => $verifikator->id,
                    'tanggal_verifikasi' => now(),
                    'catatan' => "Pembayaran DP booking berhasil diverifikasi oleh {$roleLabel}.",
                ]);

                // Hitung ulang tagihan berdasarkan DP yang sudah disetujui.
                $tagihanTerbaru = $this->kosService
                    ->hitungUlangSaldoTagihan($tagihan);

                // Terbitkan kuitansi hanya setelah pembayaran disetujui.
                $dataPembayaran->terbitkanKuitansi();

                // Beri notifikasi kepada penghuni.
                User::find($dataPembayaran->user_id)?->notify(
                    new UserActivityNotification([
                        'key' => 'payment-approved-' . $dataPembayaran->id,
                        'title' => 'Pembayaran DP Berhasil Diverifikasi',
                        'message' => 'Pembayaran DP kamu telah disetujui. Kuitansi '
                            . ($dataPembayaran->nomor_kuitansi ?: '')
                            . ' sudah tersedia.',
                        'type' => 'payment',
                        'icon' => 'bi-receipt-cutoff',
                        'url' => route('kuitansi.show', $dataPembayaran),
                        'pembayaran_id' => $dataPembayaran->id,
                    ])
                );

                return [
                    'ok' => true,
                    'message' => 'Pembayaran DP booking berhasil diverifikasi. Tagihan sudah diperbarui. Silakan lanjutkan proses persetujuan booking untuk check-in penghuni.',
                    'pembayaran' => $dataPembayaran->fresh(),
                    'tagihan' => $tagihanTerbaru,
                ];
            }

            /*
             * PEMBAYARAN TAGIHAN BULANAN / CICILAN BIASA
             */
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

            $tagihanTerbaru = $this->kosService
                ->hitungUlangSaldoTagihan($tagihan);

            User::find($dataPembayaran->user_id)?->notify(
                new UserActivityNotification([
                    'key' => 'payment-approved-' . $dataPembayaran->id,
                    'title' => 'Pembayaran Berhasil Diverifikasi!',
                    'message' => 'Pembayaran sebesar Rp '
                        . number_format(
                            (int) $dataPembayaran->jumlah_bayar,
                            0,
                            ',',
                            '.'
                        )
                        . ' telah disetujui. Kuitansi resmi kamu sudah tersedia.',
                    'type' => 'payment',
                    'icon' => 'bi-receipt-cutoff',
                    'url' => route('kuitansi.show', $dataPembayaran),
                    'pembayaran_id' => $dataPembayaran->id,
                ])
            );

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
     * Menolak pembayaran oleh Admin atau Petugas
     * dan menghitung ulang saldo tagihan.
     *
     * @return array{ok: bool, message: string, reason?: string, pembayaran?: Pembayaran, tagihan?: Tagihan}
     */
    public function tolakPembayaran(
        Pembayaran $pembayaran,
        User $verifikator,
        string $alasan
    ): array {
        $alasanBersih = trim($alasan);

        if ($alasanBersih === '') {
            return [
                'ok' => false,
                'message' => 'Alasan penolakan wajib diisi.',
            ];
        }

        if (
            $pembayaran->jenis_pembayaran === 'dp_booking'
            && ! $verifikator->isAdmin()
        ) {
            return [
                'ok' => false,
                'message' => 'Penolakan DP booking hanya dapat dilakukan oleh Admin.',
            ];
        }

        return DB::transaction(function () use (
            $pembayaran,
            $verifikator,
            $alasanBersih
        ) {
            $dataPembayaran = Pembayaran::whereKey($pembayaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($dataPembayaran->status !== 'menunggu_verifikasi') {
                return [
                    'ok' => false,
                    'message' => 'Pembayaran ini sudah pernah diproses.',
                ];
            }

            if (
                $dataPembayaran->jenis_pembayaran === 'dp_booking'
                && ! $verifikator->isAdmin()
            ) {
                return [
                    'ok' => false,
                    'message' => 'Penolakan DP booking hanya dapat dilakukan oleh Admin.',
                ];
            }

            // Jika pembayaran DP, pastikan booking belum dibatalkan
            // atau berubah status sebelum pembayaran ditolak.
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

                if ($booking->status !== 'menunggu') {
                    return [
                        'ok' => false,
                        'message' => 'DP tidak dapat ditolak karena booking sudah tidak menunggu.',
                    ];
                }
            }

            $dataPembayaran->update([
                'status' => 'ditolak',
                'diverifikasi_oleh' => $verifikator->id,
                'tanggal_verifikasi' => now(),
                'catatan' => $alasanBersih,
            ]);

            $tagihanTerbaru = null;

            if ($dataPembayaran->tagihan_id) {
                $tagihan = Tagihan::whereKey($dataPembayaran->tagihan_id)
                    ->lockForUpdate()
                    ->first();

                if ($tagihan) {
                    $tagihanTerbaru = $this->kosService
                        ->hitungUlangSaldoTagihan($tagihan);
                }
            }

            if ($dataPembayaran->jenis_pembayaran === 'dp_booking') {
                $booking->update([
                    'status' => 'ditolak',
                    'alasan_penolakan' => $alasanBersih,
                ]);

                if ($tagihanTerbaru) {
                    $tagihanTerbaru->update(['status' => 'dibatalkan']);
                }

                $kamar = Kamar::query()
                    ->whereKey($booking->kamar_id)
                    ->lockForUpdate()
                    ->first();

                if ($kamar) {
                    $kamar->perbaruiStatusOtomatis();
                }
            }

            return [
                'ok' => true,
                'message' => 'Pembayaran berhasil ditolak. Status tagihan telah diperbarui.',
                'reason' => $alasanBersih,
                'pembayaran' => $dataPembayaran->fresh(),
                'tagihan' => $tagihanTerbaru,
            ];
        }, 3);
    }
}
