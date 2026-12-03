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
    public function __construct(
        protected KosBusinessService $kosService
    ) {}

    /**
     * Mengajukan pembayaran tagihan (lunas atau cicilan) oleh penghuni.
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

            try {
                $rawBytes = $buktiFile->get();

                if ($rawBytes === false || $rawBytes === '') {
                    return [
                        'ok' => false,
                        'status' => 422,
                        'message' => 'File bukti pembayaran kosong atau gagal dibaca.',
                    ];
                }

                $buktiPath = $buktiFile->store($folder, 'local');

                if (!is_string($buktiPath) || $buktiPath === '') {
                    return [
                        'ok' => false,
                        'status' => 500,
                        'message' => 'Bukti pembayaran gagal disimpan. Silakan coba kembali.',
                    ];
                }

                $buktiData = base64_encode($rawBytes);
                $buktiMime = $buktiFile->getMimeType()
                    ?: 'application/octet-stream';

                $buktiNama = $buktiFile->getClientOriginalName()
                    ?: 'bukti-pembayaran';
            } catch (Throwable $e) {
                if ($buktiPath) {
                    Storage::disk('local')->delete($buktiPath);
                }

                return [
                    'ok' => false,
                    'status' => 500,
                    'message' => 'Terjadi kesalahan saat menyimpan bukti pembayaran.',
                ];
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
                $lockedTagihan = Tagihan::query()
                    ->with(['booking', 'contract'])
                    ->whereKey($tagihan->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $pemilikBooking = $lockedTagihan->booking
                    && (int) $lockedTagihan->booking->user_id === (int) $user->id;

                $pemilikKontrak = $lockedTagihan->contract
                    && (int) $lockedTagihan->contract->user_id === (int) $user->id;

                if (!$pemilikBooking && !$pemilikKontrak) {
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

                if ($lockedTagihan->status === 'dibatalkan') {
                    return [
                        'ok' => false,
                        'status' => 422,
                        'message' => 'Tagihan ini sudah dibatalkan dan tidak dapat dibayar.',
                    ];
                }

                if (!$lockedTagihan->booking_id) {
                    return [
                        'ok' => false,
                        'status' => 422,
                        'message' => 'Tagihan belum terhubung dengan booking.',
                    ];
                }

                $adaMenunggu = Pembayaran::query()
                    ->where('tagihan_id', $lockedTagihan->id)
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

                $sisaTagihan = max(
                    0,
                    (int) $lockedTagihan->sisa_tagihan
                );

                $jumlahBayar = (int) ($data['jumlah_bayar'] ?? 0);
                $opsiPembayaran = $data['opsi_pembayaran'] ?? null;

                if ($sisaTagihan <= 0) {
                    return [
                        'ok' => false,
                        'status' => 422,
                        'message' => 'Tidak ada sisa tagihan yang perlu dibayar.',
                    ];
                }

                // Nilai opsi mengikuti value pada form: lunas atau cicil.
                if (!in_array($opsiPembayaran, ['lunas', 'cicil'], true)) {
                    return [
                        'ok' => false,
                        'status' => 422,
                        'field' => 'opsi_pembayaran',
                        'message' => 'Pilih opsi pembayaran lunas atau cicilan.',
                    ];
                }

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
                        'message' => 'Pembayaran lunas harus sesuai dengan sisa tagihan sebesar Rp '
                            . number_format($sisaTagihan, 0, ',', '.')
                            . '.',
                    ];
                }

                // Nilai skema kontrak tetap menggunakan 'cicilan'.
                $skemaKontrak = $lockedTagihan->contract?->skema_pembayaran;

                if ($skemaKontrak === 'lunas' && $opsiPembayaran !== 'lunas') {
                    return [
                        'ok' => false,
                        'status' => 422,
                        'field' => 'opsi_pembayaran',
                        'message' => 'Kontrak dengan skema lunas di muka harus dibayar sekaligus.',
                    ];
                }

                // Form mengirim 'cicil', sedangkan skema kontrak bernilai 'cicilan'.
                if ($skemaKontrak === 'cicilan' && $opsiPembayaran !== 'cicil') {
                    return [
                        'ok' => false,
                        'status' => 422,
                        'field' => 'opsi_pembayaran',
                        'message' => 'Kontrak dengan skema cicilan harus menggunakan opsi cicilan.',
                    ];
                }

                if ($skemaKontrak === 'cicilan') {
                    $contract = $lockedTagihan->contract;

                    $jumlahCicilanDisetujui = (int) Pembayaran::query()
                        ->where('jenis_pembayaran', 'cicilan_tagihan')
                        ->where('status', 'disetujui')
                        ->whereHas('tagihan', function ($query) use ($contract) {
                            $query->where('contract_id', $contract->id);
                        })
                        ->count();

                    $totalKewajibanKontrak = (int) $contract->harga_sewa
                        * (int) $contract->durasi_bulan;

                    $totalSudahDibayar = (int) Pembayaran::query()
                        ->where('status', 'disetujui')
                        ->whereIn('jenis_pembayaran', ['dp_booking', 'cicilan_tagihan'])
                        ->whereHas('tagihan', function ($query) use ($contract) {
                            $query->where('contract_id', $contract->id);
                        })
                        ->sum('jumlah_bayar');

                    if (
                        ($totalSudahDibayar + $jumlahBayar) >= $totalKewajibanKontrak
                        && ($jumlahCicilanDisetujui + 1) < 3
                    ) {
                        return [
                            'ok' => false,
                            'status' => 422,
                            'field' => 'jumlah_bayar',
                            'message' => 'Cicilan harus dilakukan minimal 3 kali. DP tidak dihitung sebagai cicilan. Silakan sesuaikan nominal pembayaran agar masih ada sisa untuk cicilan berikutnya.',
                        ];
                    }
                }

                $metodePembayaran = trim(
                    (string) ($data['metode_pembayaran'] ?? '')
                );

                if ($metodePembayaran === '') {
                    return [
                        'ok' => false,
                        'status' => 422,
                        'field' => 'metode_pembayaran',
                        'message' => 'Metode pembayaran wajib dipilih.',
                    ];
                }

                $tanggalPembayaran = $data['tanggal_pembayaran'] ?? null;

                if (!$tanggalPembayaran) {
                    return [
                        'ok' => false,
                        'status' => 422,
                        'field' => 'tanggal_pembayaran',
                        'message' => 'Tanggal pembayaran wajib diisi.',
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
                    'metode_pembayaran' => $metodePembayaran,
                    'jumlah_bayar' => $jumlahBayar,
                    'tanggal_pembayaran' => $tanggalPembayaran,
                    'bukti_pembayaran' => $buktiPath,
                    'bukti_data' => $buktiData,
                    'bukti_mime' => $buktiMime,
                    'bukti_nama' => $buktiNama,
                    'status' => 'menunggu_verifikasi',
                    'diverifikasi_oleh' => null,
                    'tanggal_verifikasi' => null,
                    'catatan' => $catatan,
                ]);

                $tagihanTerbaru = $this->kosService
                    ->hitungUlangSaldoTagihan($lockedTagihan);

                return [
                    'ok' => true,
                    'status' => 201,
                    'message' => 'Pembayaran berhasil dikirim dan sedang menunggu verifikasi Owner atau Petugas.',
                    'pembayaran' => $pembayaran->fresh(),
                    'tagihan' => $tagihanTerbaru,
                ];
            }, 3);

            if (!$hasil['ok'] && $buktiPath) {
                Storage::disk('local')->delete($buktiPath);
            }

            return $hasil;
        } catch (Throwable $e) {
            if ($buktiPath) {
                Storage::disk('local')->delete($buktiPath);
            }

            throw $e;
        }
    }

    /**
     * Memverifikasi pembayaran oleh Owner atau Petugas.
     *
     * DP booking hanya dapat diverifikasi Owner.
     * Refund harus menggunakan proses konfirmasi khusus.
     */
    public function verifikasiPembayaran(
        Pembayaran $pembayaran,
        User $verifikator
    ): array {
        $roleLabel = $verifikator->isOwner()
            ? 'owner'
            : 'petugas';

        return DB::transaction(function () use (
            $pembayaran,
            $verifikator,
            $roleLabel
        ) {
            $dataPembayaran = Pembayaran::query()
                ->whereKey($pembayaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($dataPembayaran->status !== 'menunggu_verifikasi') {
                return [
                    'ok' => false,
                    'message' => 'Pembayaran ini sudah pernah diproses.',
                ];
            }

            if ($dataPembayaran->jenis_pembayaran === 'refund') {
                return [
                    'ok' => false,
                    'message' => 'Refund harus diproses melalui konfirmasi pengembalian DP.',
                ];
            }

            if (!in_array(
                $dataPembayaran->jenis_pembayaran,
                ['dp_booking', 'cicilan_tagihan', 'deposit'],
                true
            )) {
                return [
                    'ok' => false,
                    'message' => 'Jenis pembayaran tidak dikenali.',
                ];
            }

            if (
                $dataPembayaran->jenis_pembayaran === 'dp_booking'
                && !$verifikator->isOwner()
            ) {
                return [
                    'ok' => false,
                    'message' => 'Pembayaran DP booking hanya dapat diverifikasi oleh Owner.',
                ];
            }

            if ($dataPembayaran->jenis_pembayaran === 'dp_booking') {
                $booking = Booking::query()
                    ->whereKey($dataPembayaran->booking_id)
                    ->lockForUpdate()
                    ->first();

                if (!$booking) {
                    return [
                        'ok' => false,
                        'message' => 'Data booking terkait tidak ditemukan.',
                    ];
                }

                if ($booking->status !== 'menunggu') {
                    return [
                        'ok' => false,
                        'message' => 'DP tidak dapat diverifikasi karena status booking sudah berubah.',
                    ];
                }

                $tagihan = Tagihan::query()
                    ->whereKey($dataPembayaran->tagihan_id)
                    ->lockForUpdate()
                    ->first();

                if (!$tagihan) {
                    return [
                        'ok' => false,
                        'message' => 'Tagihan yang terkait dengan pembayaran DP tidak ditemukan.',
                    ];
                }

                if ((int) $tagihan->booking_id !== (int) $booking->id) {
                    return [
                        'ok' => false,
                        'message' => 'Tagihan tidak sesuai dengan data booking.',
                    ];
                }

                if ($tagihan->status === 'dibatalkan') {
                    return [
                        'ok' => false,
                        'message' => 'Tagihan booking sudah dibatalkan.',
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

                $dpSudahDisetujui = (int) Pembayaran::query()
                    ->where('booking_id', $booking->id)
                    ->where('jenis_pembayaran', 'dp_booking')
                    ->where('status', 'disetujui')
                    ->sum('jumlah_bayar');

                if ($dpSudahDisetujui + $jumlahDp > $nominalDpBooking) {
                    return [
                        'ok' => false,
                        'message' => 'Total DP yang telah disetujui akan melebihi nominal DP booking.',
                    ];
                }

                $totalKewajiban = (int) $tagihan->jumlah
                    + (int) $tagihan->denda;

                $totalTerbayar = (int) $tagihan->pembayarans()
                    ->where('status', 'disetujui')
                    ->sum('jumlah_bayar');

                if ($jumlahDp + $totalTerbayar > $totalKewajiban) {
                    return [
                        'ok' => false,
                        'message' => 'Nominal DP melebihi sisa kewajiban pada tagihan.',
                    ];
                }

                $dataPembayaran->update([
                    'status' => 'disetujui',
                    'diverifikasi_oleh' => $verifikator->id,
                    'tanggal_verifikasi' => now(),
                    'catatan' => "Pembayaran DP booking berhasil diverifikasi oleh {$roleLabel}.",
                ]);

                $tagihanTerbaru = $this->kosService
                    ->hitungUlangSaldoTagihan($tagihan);

                $dataPembayaran->terbitkanKuitansi();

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

            if (!$dataPembayaran->tagihan_id) {
                return [
                    'ok' => false,
                    'message' => 'Pembayaran ini belum terhubung dengan tagihan.',
                ];
            }

            $tagihan = Tagihan::query()
                ->with(['booking', 'contract'])
                ->whereKey($dataPembayaran->tagihan_id)
                ->lockForUpdate()
                ->first();

            if (!$tagihan) {
                return [
                    'ok' => false,
                    'message' => 'Tagihan yang terkait tidak ditemukan.',
                ];
            }

            if ($tagihan->status === 'dibatalkan') {
                return [
                    'ok' => false,
                    'message' => 'Tagihan ini sudah dibatalkan.',
                ];
            }

            if ($tagihan->status === 'lunas') {
                return [
                    'ok' => false,
                    'message' => 'Tagihan ini sudah berstatus lunas.',
                ];
            }

            if (
                $dataPembayaran->booking_id
                && (int) $dataPembayaran->booking_id !== (int) $tagihan->booking_id
            ) {
                return [
                    'ok' => false,
                    'message' => 'Data booking pada pembayaran tidak sesuai dengan tagihan.',
                ];
            }

            $pemilikBooking = $tagihan->booking
                && (int) $tagihan->booking->user_id === (int) $dataPembayaran->user_id;

            $pemilikKontrak = $tagihan->contract
                && (int) $tagihan->contract->user_id === (int) $dataPembayaran->user_id;

            if (!$pemilikBooking && !$pemilikKontrak) {
                return [
                    'ok' => false,
                    'message' => 'Pembayaran tidak sesuai dengan pemilik tagihan.',
                ];
            }

            $jumlahBayar = (int) $dataPembayaran->jumlah_bayar;

            if ($jumlahBayar <= 0) {
                return [
                    'ok' => false,
                    'message' => 'Nominal pembayaran harus lebih dari Rp 0.',
                ];
            }

            $tagihan = $this->kosService
                ->hitungDendaKeterlambatan($tagihan);

            $sisaTagihan = max(
                0,
                (int) $tagihan->sisa_tagihan
            );

            if ($jumlahBayar > $sisaTagihan) {
                return [
                    'ok' => false,
                    'message' => 'Nominal pembayaran melebihi sisa tagihan yang harus dibayar sebesar Rp '
                        . number_format($sisaTagihan, 0, ',', '.')
                        . '.',
                ];
            }

            $contract = $tagihan->contract;

            if (
                $contract
                && ($contract->skema_pembayaran ?? null) === 'cicilan'
            ) {
                $jumlahCicilanDisetujui = (int) Pembayaran::query()
                    ->where('jenis_pembayaran', 'cicilan_tagihan')
                    ->where('status', 'disetujui')
                    ->whereHas('tagihan', function ($query) use ($contract) {
                        $query->where('contract_id', $contract->id);
                    })
                    ->count();

                $totalKewajibanKontrak = (int) $contract->harga_sewa
                    * (int) $contract->durasi_bulan;

                $totalSudahDibayar = (int) Pembayaran::query()
                    ->where('status', 'disetujui')
                    ->whereIn('jenis_pembayaran', ['dp_booking', 'cicilan_tagihan'])
                    ->whereHas('tagihan', function ($query) use ($contract) {
                        $query->where('contract_id', $contract->id);
                    })
                    ->sum('jumlah_bayar');

                $akanLunasSetelahPembayaranIni =
                    ($totalSudahDibayar + $jumlahBayar) >= $totalKewajibanKontrak;

                if (
                    $akanLunasSetelahPembayaranIni
                    && ($jumlahCicilanDisetujui + 1) < 3
                ) {
                    return [
                        'ok' => false,
                        'message' => 'Kontrak cicilan harus memiliki minimal 3 pembayaran cicilan yang sudah disetujui. DP tidak dihitung sebagai cicilan. Saat ini baru ada '
                            . $jumlahCicilanDisetujui
                            . ' pembayaran cicilan yang disetujui.',
                    ];
                }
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
                        . number_format($jumlahBayar, 0, ',', '.')
                        . ' telah disetujui. Kuitansi resmi kamu sudah tersedia.',
                    'type' => 'payment',
                    'icon' => 'bi-receipt-cutoff',
                    'url' => route('kuitansi.show', $dataPembayaran),
                    'pembayaran_id' => $dataPembayaran->id,
                ])
            );

            $pesan = $tagihanTerbaru->status === 'lunas'
                ? 'Pembayaran berhasil diverifikasi dan tagihan telah lunas.'
                : 'Pembayaran berhasil diverifikasi. Sisa tagihan telah diperbarui.';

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
     * Pengembalian hanya disetujui setelah uang benar-benar
     * dikembalikan kepada penghuni.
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

        if ($alasanBersih === '') {
            return [
                'ok' => false,
                'message' => 'Alasan penolakan wajib diisi.',
            ];
        }

        if (mb_strlen($alasanBersih) < 5) {
            return [
                'ok' => false,
                'message' => 'Alasan penolakan minimal 5 karakter.',
            ];
        }

        if (mb_strlen($alasanBersih) > 1000) {
            return [
                'ok' => false,
                'message' => 'Alasan penolakan maksimal 1000 karakter.',
            ];
        }

        return DB::transaction(function () use (
            $pembayaran,
            $verifikator,
            $alasanBersih
        ) {
            $dataPembayaran = Pembayaran::query()
                ->whereKey($pembayaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($dataPembayaran->status !== 'menunggu_verifikasi') {
                return [
                    'ok' => false,
                    'message' => 'Pembayaran ini sudah pernah diproses.',
                ];
            }

            if ($dataPembayaran->jenis_pembayaran === 'refund') {
                return [
                    'ok' => false,
                    'message' => 'Refund tidak dapat ditolak melalui proses penolakan pembayaran biasa.',
                ];
            }

            if (
                $dataPembayaran->jenis_pembayaran === 'dp_booking'
                && !$verifikator->isOwner()
            ) {
                return [
                    'ok' => false,
                    'message' => 'Penolakan DP booking hanya dapat dilakukan oleh Owner.',
                ];
            }

            $booking = null;

            if ($dataPembayaran->jenis_pembayaran === 'dp_booking') {
                $booking = Booking::query()
                    ->whereKey($dataPembayaran->booking_id)
                    ->lockForUpdate()
                    ->first();

                if (!$booking) {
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
                $tagihan = Tagihan::query()
                    ->whereKey($dataPembayaran->tagihan_id)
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
                    $tagihanTerbaru->update([
                        'status' => 'dibatalkan',
                    ]);

                    $tagihanTerbaru->refresh();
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
