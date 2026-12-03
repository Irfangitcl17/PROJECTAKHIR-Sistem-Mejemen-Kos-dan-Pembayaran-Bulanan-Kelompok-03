<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\TenantProfile;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BookingDpService
{
    public const MIN_DP_PERCENT = 0.30;

    /**
     * Pilihan siklus pembayaran tagihan.
     *
     * Siklus tagihan berbeda dengan durasi kontrak.
     */
    public const SIKLUS_TAGIHAN = [
        'bulanan',
        'per_3_bulan',
        'per_6_bulan',
        'tahunan',
    ];

    /**
     * Pilihan durasi kontrak dalam bulan.
     */
    public const DURASI_SEWA = [
        1,
        3,
        6,
    ];

    public static function hitungMinimalDp(int $hargaKamar): int
    {
        if ($hargaKamar <= 0) {
            return 0;
        }

        $minPersen = (int) ceil(
            $hargaKamar * self::MIN_DP_PERCENT
        );

        return min($hargaKamar, $minPersen);
    }

    /**
     * Membuat booking kamar baru dengan DP dari Owner/Petugas.
     *
     * DP harus diverifikasi secara terpisah sebelum booking disetujui.
     */
    public function buatBookingDenganDp(
        Kamar $kamar,
        array $data,
        User $admin
    ): array {
        return DB::transaction(function () use (
            $kamar,
            $data,
            $admin
        ) {
            $lockedKamar = Kamar::query()
                ->whereKey($kamar->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $lockedKamar->status !== 'tersedia'
                || (int) $lockedKamar->jumlah_penghuni
                    >= (int) $lockedKamar->kapasitas
            ) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'message' => 'Kamar ini sudah tidak tersedia atau sedang dibooking.',
                ];
            }

            $hargaKamar = (int) $lockedKamar->harga;
<<<<<<< HEAD
            $rawSiklus = $data['siklus_tagihan'] ?? 'bulanan';
            $siklusTagihan = in_array($rawSiklus, ['bulanan', 'per_6_bulan'], true)
                ? $rawSiklus
                : 'bulanan';
            $totalSewaPeriode = $siklusTagihan === 'per_6_bulan' ? $hargaKamar * 6 : $hargaKamar;
            $nominalDp = (int) $data['nominal_dp'];
=======
            $nominalDp = (int) ($data['nominal_dp'] ?? 0);
            $durasiSewa = (int) ($data['durasi_sewa_bulan'] ?? 1);
            $skemaPembayaran = (string) ($data['skema_pembayaran'] ?? 'bulanan');

            if (!in_array($durasiSewa, self::DURASI_SEWA, true)) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'field' => 'durasi_sewa_bulan',
                    'message' => 'Durasi kontrak hanya tersedia 1, 3, atau 6 bulan.',
                ];
            }

            if (!in_array($skemaPembayaran, ['bulanan', 'lunas', 'cicilan'], true)) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'field' => 'skema_pembayaran',
                    'message' => 'Skema pembayaran tidak valid.',
                ];
            }

            if ($durasiSewa === 1 && $skemaPembayaran !== 'bulanan') {
                return [
                    'ok' => false,
                    'status' => 422,
                    'field' => 'skema_pembayaran',
                    'message' => 'Kontrak 1 bulan menggunakan skema bulanan. Skema lunas di muka dan cicilan tersedia untuk kontrak 3 atau 6 bulan.',
                ];
            }

>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
            $minimalDp = self::hitungMinimalDp($hargaKamar);

            if ($hargaKamar <= 0) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'field' => 'nominal_dp',
<<<<<<< HEAD
                    'message' => 'Nominal DP minimal Rp ' . number_format($minimalDp, 0, ',', '.') . ' (30% dari harga sewa 1 bulan).',
=======
                    'message' => 'Harga kamar belum valid. Periksa harga kamar terlebih dahulu.',
                ];
            }

            if ($nominalDp !== $minimalDp) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'field' => 'nominal_dp',
                    'message' => 'Nominal DP harus tepat Rp '
                        . number_format($minimalDp, 0, ',', '.')
                        . ' (30% dari harga kamar).',
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
                ];
            }

            if ($nominalDp > $totalSewaPeriode) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'field' => 'nominal_dp',
<<<<<<< HEAD
                    'message' => 'Nominal DP tidak boleh melebihi total tagihan periode (Rp ' . number_format($totalSewaPeriode, 0, ',', '.') . ').',
=======
                    'message' => 'Nominal DP tidak boleh melebihi harga sewa kamar (Rp '
                        . number_format($hargaKamar, 0, ',', '.')
                        . ').',
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
                ];
            }

            /*
             * Normalisasi nomor WhatsApp.
             */
            $phoneNormalized = preg_replace(
                '/[^0-9+]/',
                '',
                trim((string) ($data['no_whatsapp'] ?? ''))
            );

<<<<<<< HEAD
            // Cari akun user berdasarkan nomor WA atau buat akun calon user baru
            $penghuni = User::query()
                ->whereIn('role', ['user', 'penghuni'])
=======
            $namaLengkap = trim(
                (string) ($data['nama_lengkap'] ?? '')
            );

            if ($namaLengkap === '' || $phoneNormalized === '') {
                return [
                    'ok' => false,
                    'status' => 422,
                    'message' => 'Nama lengkap dan nomor WhatsApp wajib diisi.',
                ];
            }

            /*
             * Cari akun penghuni berdasarkan nomor WhatsApp.
             */
            $penghuni = User::query()
                ->where('role', 'user')
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
                ->where('phone', $phoneNormalized)
                ->lockForUpdate()
                ->first();

<<<<<<< HEAD
            if (! $penghuni) {
                $slug = Str::slug($namaLengkap, '.') ?: 'user';
                $digits = preg_replace('/\D/', '', $phoneNormalized) ?: (string) random_int(1000, 9999);
                $baseEmail = $slug . '.' . substr($digits, -4) . '@koshaven.test';
=======
            if (!$penghuni) {
                $slug = Str::slug($namaLengkap, '.')
                    ?: 'penghuni';

                $digits = preg_replace(
                    '/\D/',
                    '',
                    $phoneNormalized
                ) ?: (string) random_int(1000, 9999);

                $baseEmail = $slug
                    . '.'
                    . substr($digits, -4)
                    . '@koshaven.test';

>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
                $email = $baseEmail;
                $counter = 1;

                while (User::where('email', $email)->exists()) {
                    $email = $slug
                        . '.'
                        . substr($digits, -4)
                        . '.'
                        . $counter
                        . '@koshaven.test';

                    $counter++;
                }

                $penghuni = User::create([
                    'name' => $namaLengkap,
                    'email' => $email,
                    'phone' => $phoneNormalized,
                    'password' => Hash::make(Str::random(12)),
                    'role' => 'user',
                ]);
            } else {
                $penghuni->update([
                    'name' => $namaLengkap,
                ]);
            }

            /*
             * Penghuni yang masih aktif tidak boleh dibuatkan
             * booking baru melalui proses ini.
             */
            $profilLama = TenantProfile::query()
                ->where('user_id', $penghuni->id)
                ->lockForUpdate()
                ->first();

            if (
                $profilLama
                && $profilLama->status_penghuni === 'aktif'
            ) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'message' => 'Pengguna ini masih berstatus penghuni aktif dan tidak dapat dibuatkan booking baru.',
                ];
            }

            /*
             * Pastikan tanggal booking valid.
             */
            $rencanaCheckIn = Carbon::parse(
                $data['rencana_checkin']
            );

            $tanggalBayarDp = Carbon::parse(
                $data['tanggal_bayar_dp']
            );

            if ($rencanaCheckIn->lt(today())) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'field' => 'rencana_checkin',
                    'message' => 'Tanggal rencana check-in tidak boleh sebelum hari ini.',
                ];
            }

            if ($tanggalBayarDp->gt(today())) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'field' => 'tanggal_bayar_dp',
                    'message' => 'Tanggal pembayaran DP tidak boleh melebihi hari ini.',
                ];
            }

            $periode = $rencanaCheckIn->format('Y-m');

            /*
             * Simpan atau perbarui profil penghuni.
             */
            TenantProfile::updateOrCreate(
                ['user_id' => $penghuni->id],
                ['status_penghuni' => 'calon']
            );

            /*
             * Buat data booking.
             */
            $booking = Booking::create([
                'user_id' => $penghuni->id,
                'kamar_id' => $lockedKamar->id,
                'tanggal_booking' => today()->toDateString(),
                'tanggal_masuk' => $rencanaCheckIn->toDateString(),
<<<<<<< HEAD
                'penempatan_dikonfirmasi_at' => now(),
                'nominal_dp' => $nominalDp,
                'kebijakan_dp' => 'DP minimal 30% dari harga sewa kamar. Sisa pelunasan dibayarkan saat check-in.',
                'siklus_tagihan' => $siklusTagihan,
=======
                'durasi_sewa_bulan' => $durasiSewa,
                'skema_pembayaran' => $skemaPembayaran,
                'nominal_dp' => $nominalDp,
                'kebijakan_dp' => 'DP tepat 30% dari harga sewa kamar. '
                    . 'Sisa tagihan bulan pertama dibayarkan sesuai skema pembayaran.',
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
                'status' => 'menunggu',
                'catatan' => 'Booking dibuat oleh '
                    . $admin->name
                    . ' untuk '
                    . $namaLengkap
                    . ' ('
                    . $phoneNormalized
                    . ').',
            ]);

<<<<<<< HEAD
            // Ubah status kamar menjadi Booked (DP)
            $lockedKamar->update([
                'status' => 'booked_dp',
            ]);

            $statusTagihan = $nominalDp >= $totalSewaPeriode ? 'lunas' : 'dibayar_sebagian';
            $labelSiklus = $siklusTagihan === 'per_6_bulan' ? 'Paket 6 Bulan' : 'Bulan Pertama';
=======
            /*
             * Booking yang masih menunggu verifikasi DP tidak
             * mengubah status kamar. Kamar baru ditahan setelah
             * DP disetujui dan booking dikonfirmasi.
             */
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e

            /*
             * Buat tagihan bulan pertama.
             *
             * DP akan ditautkan ke tagihan ini.
             * Pembayaran DP yang sudah disetujui akan dihitung
             * melalui relasi pembayaran pada tagihan.
             */
            $tagihan = Tagihan::create([
                'booking_id' => $booking->id,
                'periode' => $periode,
                'jumlah' => $totalSewaPeriode,
                'denda' => 0,
                'tanggal_terbit' => $tanggalBayarDp->toDateString(),
                'tanggal_jatuh_tempo' => $rencanaCheckIn->toDateString(),
<<<<<<< HEAD
                'status' => $statusTagihan,
                'keterangan' => 'Tagihan ' . $labelSiklus . ' Kamar ' . $lockedKamar->nomor_kamar . ' (DP Booking)',
=======
                'status' => 'menunggu_verifikasi',
                'keterangan' => 'Tagihan bulan pertama Kamar '
                    . $lockedKamar->nomor_kamar
                    . ' (DP Booking)',
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
            ]);

            $tagihan->forceFill([
                'nomor_invoice' => 'INV-'
                    . $rencanaCheckIn->format('Ym')
                    . '-'
                    . str_pad(
                        (string) $tagihan->id,
                        4,
                        '0',
                        STR_PAD_LEFT
                    ),
            ])->save();

            /*
             * Catat pembayaran DP.
             *
             * Status masih menunggu_verifikasi.
             * Kuitansi belum diterbitkan sebelum pembayaran disetujui.
             */
            $pembayaran = Pembayaran::create([
                'tagihan_id' => $tagihan->id,
                'booking_id' => $booking->id,
                'jenis_pembayaran' => 'dp_booking',
                'user_id' => $penghuni->id,
                'metode_pembayaran' => $data['metode_pembayaran'],
                'jumlah_bayar' => $nominalDp,
                'tanggal_pembayaran' => $tanggalBayarDp->toDateString(),
                'status' => 'menunggu_verifikasi',
                'diverifikasi_oleh' => null,
                'tanggal_verifikasi' => null,
                'catatan' => 'DP Booking Kamar '
                    . $lockedKamar->nomor_kamar
                    . ' menunggu verifikasi.',
            ]);

            return [
                'ok' => true,
                'status' => 201,
                'message' => 'Booking Kamar '
                    . $lockedKamar->nomor_kamar
                    . ' berhasil dibuat. Pembayaran DP menunggu verifikasi.',
                'booking' => $booking->fresh(),
                'tagihan' => $tagihan->fresh(),
                'pembayaran' => $pembayaran->fresh(),
                'kamar' => $lockedKamar->fresh('facilities'),
            ];
        }, 3);
    }

    /**
     * Memproses pelunasan sisa tagihan dan check-in.
     *
     * Booking harus sudah disetujui dan DP harus sudah diverifikasi.
     *
     * Durasi sewa:
     * 1, 3, atau 6 bulan.
     *
     * Siklus tagihan:
     * bulanan, per_3_bulan, per_6_bulan, atau tahunan.
     *
     * Keduanya merupakan pilihan yang berbeda.
     */
    public function pelunasanDanCheckIn(
        Kamar $kamar,
        array $data,
        User $admin
    ): array {
        return DB::transaction(function () use (
            $kamar,
            $data,
            $admin
        ) {
            /*
             * Validasi siklus tagihan.
             */
            $siklusTagihan = (string) (
                $data['siklus_tagihan'] ?? 'bulanan'
            );

            if (
                !in_array(
                    $siklusTagihan,
                    self::SIKLUS_TAGIHAN,
                    true
                )
            ) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'field' => 'siklus_tagihan',
                    'message' => 'Pilihan siklus tagihan tidak valid. Pilih bulanan, 3 bulan, 6 bulan, atau tahunan.',
                ];
            }

            /*
             * Validasi durasi kontrak.
             *
             * Default 1 bulan digunakan agar pemanggilan lama
             * tetap kompatibel jika belum mengirim durasi.
             */
            $durasiSewaBulan = (int) (
                $data['durasi_sewa_bulan'] ?? 1
            );

            if (
                !in_array(
                    $durasiSewaBulan,
                    self::DURASI_SEWA,
                    true
                )
            ) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'field' => 'durasi_sewa_bulan',
                    'message' => 'Durasi sewa tidak valid. Pilih 1, 3, atau 6 bulan.',
                ];
            }

            /*
             * Kunci kamar agar tidak diproses bersamaan.
             */
            $lockedKamar = Kamar::query()
                ->whereKey($kamar->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedKamar->status !== 'booked_dp') {
                return [
                    'ok' => false,
                    'status' => 422,
                    'message' => 'Kamar ini tidak sedang berstatus Booked (DP).',
                ];
            }

            if (
                (int) $lockedKamar->jumlah_penghuni
                >= (int) $lockedKamar->kapasitas
            ) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'message' => 'Kapasitas kamar sudah penuh.',
                ];
            }

            /*
             * Check-in hanya untuk booking yang sudah disetujui.
             */
            $booking = Booking::query()
                ->where('kamar_id', $lockedKamar->id)
                ->where('status', 'disetujui')
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (!$booking) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'message' => 'Booking belum disetujui Owner atau Petugas.',
                ];
            }

            /*
             * Cegah check-in ganda.
             */
            if ($booking->contract()->exists()) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'message' => 'Booking ini sudah memiliki kontrak. Check-in tidak dapat diproses ulang.',
                ];
            }

            /*
             * Pastikan profil penghuni belum aktif.
             */
            $profil = TenantProfile::query()
                ->where('user_id', $booking->user_id)
                ->lockForUpdate()
                ->first();

            if (
                $profil
                && $profil->status_penghuni === 'aktif'
            ) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'message' => 'Penghuni sudah berstatus aktif. Check-in tidak dapat diproses ulang.',
                ];
            }

            /*
             * Hitung DP yang sudah benar-benar disetujui.
             *
             * Pembayaran dengan status menunggu_verifikasi
             * tidak boleh dihitung sebagai uang masuk.
             */
            $totalDpTerverifikasi = (int) Pembayaran::query()
                ->where('booking_id', $booking->id)
                ->where('jenis_pembayaran', 'dp_booking')
                ->where('status', 'disetujui')
                ->sum('jumlah_bayar');

            if (
                $totalDpTerverifikasi <= 0
                || $totalDpTerverifikasi < (int) $booking->nominal_dp
            ) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'message' => 'Check-in belum dapat diproses karena DP belum diverifikasi sesuai nominal booking.',
                ];
            }

            /*
             * Ambil tagihan booking.
             */
            $tagihan = Tagihan::query()
                ->where('booking_id', $booking->id)
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (!$tagihan) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'message' => 'Tagihan booking tidak ditemukan. Check-in tidak dapat diproses.',
                ];
            }

            /*
             * Pastikan tidak ada pembayaran lain yang masih
             * menunggu verifikasi pada tagihan ini.
             *
             * Jika dibiarkan, admin bisa melunasi seluruh sisa
             * tagihan sementara pembayaran pending kemudian
             * disetujui dan menyebabkan kelebihan pembayaran.
             */
            $adaPembayaranPending = Pembayaran::query()
                ->where('tagihan_id', $tagihan->id)
                ->where('status', 'menunggu_verifikasi')
                ->lockForUpdate()
                ->exists();

            if ($adaPembayaranPending) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'message' => 'Masih terdapat pembayaran yang menunggu verifikasi pada tagihan ini. Verifikasi atau tolak pembayaran tersebut sebelum check-in.',
                ];
            }

            /*
             * Validasi tanggal check-in sebelum ada pencatatan pembayaran.
             * Jika validasi gagal, transaksi tidak boleh telanjur menyimpan
             * pembayaran pelunasan.
             */
            $tanggalCheckIn = isset($data['tanggal_checkin'])
                ? Carbon::parse($data['tanggal_checkin'])->toDateString()
                : today()->toDateString();

            if (Carbon::parse($tanggalCheckIn)->gt(today())) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'field' => 'tanggal_checkin',
                    'message' => 'Tanggal check-in tidak boleh melebihi hari ini.',
                ];
            }

            /*
             * Pastikan data durasi dan skema pada booking masih valid.
             */
            $durasiKontrak = (int) ($booking->durasi_sewa_bulan ?? $durasiSewaBulan);
            $skemaPembayaran = (string) ($booking->skema_pembayaran ?? 'bulanan');

            if (!in_array($durasiKontrak, self::DURASI_SEWA, true)) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'field' => 'durasi_sewa_bulan',
                    'message' => 'Durasi kontrak pada booking tidak valid.',
                ];
            }

            if (!in_array($skemaPembayaran, ['bulanan', 'lunas', 'cicilan'], true)) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'field' => 'skema_pembayaran',
                    'message' => 'Skema pembayaran pada booking tidak valid.',
                ];
            }

            if ($durasiKontrak === 1 && $skemaPembayaran !== 'bulanan') {
                return [
                    'ok' => false,
                    'status' => 422,
                    'field' => 'skema_pembayaran',
                    'message' => 'Kontrak 1 bulan hanya menggunakan skema pembayaran bulanan.',
                ];
            }

            /*
             * Pastikan DP yang sudah disetujui tidak melebihi
             * total tagihan bulan pertama.
             */
            $tagihan->refresh();

            if (
                $totalDpTerverifikasi
                > (int) $tagihan->jumlah + (int) $tagihan->denda
            ) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'message' => 'Total DP yang disetujui melebihi total tagihan pertama. Periksa pembayaran DP sebelum check-in.',
                ];
            }

            /*
             * Untuk skema lunas, ubah nilai tagihan menjadi total sewa
             * seluruh durasi kontrak SEBELUM menghitung sisa pembayaran.
             * Dengan begitu, DP menjadi pengurang dari total kontrak,
             * bukan hanya dari harga sewa satu bulan.
             *
             * KosBusinessService akan menyelaraskan rincian item tagihan
             * setelah kontrak berhasil dibuat.
             */
            if ($skemaPembayaran === 'lunas') {
                $totalSewaKontrak = (int) $lockedKamar->harga
                    * $durasiKontrak;

                $tagihan->update([
                    'jumlah' => $totalSewaKontrak,
                    'keterangan' => 'Pelunasan sewa di muka untuk kontrak '
                        . $durasiKontrak . ' bulan.',
                ]);

                $tagihan->refresh();
            }

            /*
             * Hitung sisa tagihan berdasarkan pembayaran
             * yang sudah disetujui.
             *
             * DP yang telah disetujui dan terhubung ke tagihan
             * otomatis menjadi pengurang sisa kewajiban.
             */
            $sisaTagihan = max(
                0,
                (int) $tagihan->sisa_tagihan
            );

            $pembayaranPelunasan = null;

            /*
             * Catat pelunasan hanya sebesar sisa tagihan.
             * Tidak membuat pembayaran baru jika tagihan sudah lunas.
             */
            if ($sisaTagihan > 0) {
                $tanggalPembayaran = isset(
                    $data['tanggal_pembayaran']
                )
                    ? Carbon::parse(
                        $data['tanggal_pembayaran']
                    )->toDateString()
                    : today()->toDateString();

                if (
                    Carbon::parse($tanggalPembayaran)
                        ->gt(today())
                ) {
                    return [
                        'ok' => false,
                        'status' => 422,
                        'field' => 'tanggal_pembayaran',
                        'message' => 'Tanggal pembayaran tidak boleh melebihi hari ini.',
                    ];
                }

                $pembayaranPelunasan = Pembayaran::create([
                    'tagihan_id' => $tagihan->id,
                    'booking_id' => $booking->id,
                    'jenis_pembayaran' => 'cicilan_tagihan',
                    'user_id' => $booking->user_id,
                    'metode_pembayaran' => $data['metode_pembayaran'] ?? 'tunai',
                    'jumlah_bayar' => $sisaTagihan,
                    'tanggal_pembayaran' => $tanggalPembayaran,
                    'status' => 'disetujui',
                    'diverifikasi_oleh' => $admin->id,
                    'tanggal_verifikasi' => now(),
                    'catatan' => 'Pelunasan sisa tagihan saat check-in Kamar '
                        . $lockedKamar->nomor_kamar,
                ]);

                $pembayaranPelunasan->terbitkanKuitansi();
            }

            /*
             * Simpan tanggal masuk aktual yang sudah divalidasi
             * sebelum pencatatan pembayaran pelunasan.
             */
            $booking->update([
                'tanggal_masuk' => $tanggalCheckIn,
            ]);

            /*
             * Buat kontrak melalui KosBusinessService.
             *
             * Parameter kelima adalah durasi kontrak dalam bulan.
             * Harga sewa tetap menggunakan harga kamar per bulan.
             */
            $kosBusinessService = app(
                KosBusinessService::class
            );

            $kontrak = $kosBusinessService
                ->prosesCheckInDanKontrak(
                    $booking->fresh(),
                    $data['kondisi_awal'] ?? null,
                    $siklusTagihan,
                    isset($data['nominal_deposit'])
                        ? (int) $data['nominal_deposit']
                        : null,
                    (int) ($booking->durasi_sewa_bulan ?? $durasiSewaBulan),
                    (string) ($booking->skema_pembayaran ?? 'bulanan')
                );

            if (!$kontrak || !$kontrak->exists) {
                throw new \RuntimeException(
                    'Kontrak sewa gagal dibuat. Proses check-in dibatalkan.'
                );
            }

            /*
             * Tambahkan jumlah penghuni tepat satu kali
             * setelah kontrak berhasil dibuat.
             */
            $jumlahPenghuniBaru = (int) $lockedKamar->jumlah_penghuni + 1;

            $lockedKamar->update([
                'jumlah_penghuni' => $jumlahPenghuniBaru,
                'status' => $jumlahPenghuniBaru
                    >= (int) $lockedKamar->kapasitas
                        ? 'terisi'
                        : 'tersedia',
            ]);

            /*
             * Ambil ulang tagihan agar status dan saldo
             * mencerminkan pembayaran terakhir.
             */
            $tagihan->refresh();

            return [
                'ok' => true,
                'status' => 200,
                'message' => 'Pelunasan, pembuatan kontrak, dan check-in berhasil diproses untuk Kamar '
                    . $lockedKamar->nomor_kamar . '.',
                'kamar' => $lockedKamar->fresh('facilities'),
                'booking' => $booking->fresh(),
                'tagihan' => $tagihan->fresh(),
                'kontrak' => $kontrak->fresh(),
                'pembayaran' => $pembayaranPelunasan?->fresh(),
            ];
        }, 3);
    }

    /**
     * Membatalkan booking DP yang belum check-in oleh Admin.
     *
     * Kebijakan:
     * - Booking dibatalkan oleh Admin: DP terverifikasi wajib refund 100%.
     * - DP yang masih menunggu verifikasi otomatis ditolak.
     * - dp_hangus selalu 0.
     * - Refund dicatat sebagai transaksi baru.
     * - Refund menunggu proses pengembalian uang dan konfirmasi.
     * - Pembayaran DP asli tidak dihapus atau diubah.
     */
    public function batalkanBookingDp(
        Kamar $kamar,
        ?string $alasan,
        User $admin
    ): array {
        return DB::transaction(function () use (
            $kamar,
            $alasan,
            $admin
        ) {
            $lockedKamar = Kamar::query()
                ->whereKey($kamar->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedKamar->status !== 'booked_dp') {
                return [
                    'ok' => false,
                    'status' => 422,
                    'message' => 'Kamar ini tidak sedang berstatus Booked (DP).',
                ];
            }

            /*
             * Booking yang belum check-in dan masih dapat
             * dibatalkan melalui proses booking DP.
             */
            $booking = Booking::query()
                ->where('kamar_id', $lockedKamar->id)
                ->whereIn('status', ['menunggu', 'disetujui'])
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (!$booking) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'message' => 'Booking aktif yang dapat dibatalkan tidak ditemukan.',
                ];
            }

            if ($booking->contract()->exists()) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'message' => 'Booking sudah memiliki kontrak dan tidak dapat dibatalkan melalui proses booking DP.',
                ];
            }

            $profil = TenantProfile::query()
                ->where('user_id', $booking->user_id)
                ->lockForUpdate()
                ->first();

            if (
                $profil
                && $profil->status_penghuni === 'aktif'
            ) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'message' => 'Penghuni sudah aktif. Gunakan proses check-out untuk mengakhiri masa sewa.',
                ];
            }

            /*
             * Ambil seluruh pembayaran DP asli.
             */
            $pembayaranDp = Pembayaran::query()
                ->where('booking_id', $booking->id)
                ->where('jenis_pembayaran', 'dp_booking')
                ->lockForUpdate()
                ->get();

            /*
             * Hitung hanya DP yang benar-benar sudah disetujui.
             */
            $totalDpTerverifikasi = (int) $pembayaranDp
                ->where('status', 'disetujui')
                ->sum('jumlah_bayar');

            /*
             * Cegah pembuatan refund lebih dari satu kali.
             */
            $refundSebelumnya = Pembayaran::query()
                ->where('booking_id', $booking->id)
                ->where('jenis_pembayaran', 'refund')
                ->lockForUpdate()
                ->exists();

            if ($refundSebelumnya) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'message' => 'Catatan refund untuk booking ini sudah pernah dibuat. Pembatalan tidak dapat diproses ulang.',
                ];
            }

            /*
             * Pembayaran DP yang belum diverifikasi otomatis
             * ditolak karena booking dibatalkan oleh Admin.
             */
            foreach (
                $pembayaranDp->where(
                    'status',
                    'menunggu_verifikasi'
                ) as $pembayaran
            ) {
                $pembayaran->update([
                    'status' => 'ditolak',
                    'diverifikasi_oleh' => $admin->id,
                    'tanggal_verifikasi' => now(),
                    'catatan' => 'Pengajuan DP ditolak otomatis karena booking dibatalkan oleh Admin.',
                ]);
            }

            /*
             * Simpan pembatalan booking.
             *
             * Karena pembatalan dilakukan Admin,
             * seluruh DP wajib dikembalikan.
             */
            $booking->update([
                'status' => 'dibatalkan',
                'dp_hangus' => 0,
                'dibatalkan_at' => now(),
                'alasan_penolakan' => $alasan
                    ? trim($alasan)
                    : 'Booking DP dibatalkan oleh Admin: '
                        . $admin->name,
            ]);

            /*
             * Buat transaksi refund baru.
             *
             * Refund belum dihitung sebagai uang keluar
             * sampai Admin/Petugas benar-benar mengembalikan
             * uang dan mengonfirmasi transaksi.
             */
            $refund = null;

            if ($totalDpTerverifikasi > 0) {
                $pembayaranDpPertama = $pembayaranDp
                    ->where('status', 'disetujui')
                    ->sortBy('id')
                    ->first();

                if (!$pembayaranDpPertama) {
                    throw new \RuntimeException(
                        'Pembayaran DP terverifikasi tidak ditemukan.'
                    );
                }

                $refund = Pembayaran::create([
                    'tagihan_id' => null,
                    'booking_id' => $booking->id,
                    'jenis_pembayaran' => 'refund',
                    'user_id' => $booking->user_id,
                    'metode_pembayaran' => $pembayaranDpPertama->metode_pembayaran,
                    'jumlah_bayar' => $totalDpTerverifikasi,
                    'tanggal_pembayaran' => today()->toDateString(),
                    'status' => 'menunggu_verifikasi',
                    'diverifikasi_oleh' => null,
                    'tanggal_verifikasi' => null,
                    'catatan' => 'Refund DP 100% karena booking dibatalkan oleh Admin '
                        . $admin->name
                        . '. Total refund: Rp '
                        . number_format(
                            $totalDpTerverifikasi,
                            0,
                            ',',
                            '.'
                        )
                        . '. Menunggu pengembalian uang dan konfirmasi Admin/Petugas.',
                ]);
            }

            /*
             * Riwayat tagihan dan pembayaran tetap disimpan.
             * Tagihan yang sudah lunas tidak diubah.
             */
            Tagihan::query()
                ->where('booking_id', $booking->id)
                ->where('status', '!=', 'lunas')
                ->update([
                    'status' => 'dibatalkan',
                ]);

            /*
             * Perbarui status kamar setelah booking dibatalkan.
             */
            $lockedKamar->perbaruiStatusOtomatis();

            $pesan = 'Booking DP berhasil dibatalkan oleh Admin. DP hangus Rp 0.';

            if ($totalDpTerverifikasi > 0) {
                $pesan .= ' Refund 100% sebesar Rp '
                    . number_format(
                        $totalDpTerverifikasi,
                        0,
                        ',',
                        '.'
                    )
                    . ' berhasil dicatat dan menunggu pengembalian uang serta konfirmasi Admin/Petugas.';
            } else {
                $pesan .= ' Tidak ada pembayaran DP terverifikasi yang perlu dikembalikan.';
            }

            return [
                'ok' => true,
                'status' => 200,
                'message' => $pesan,
                'total_dp_terverifikasi' => $totalDpTerverifikasi,
                'dp_hangus' => 0,
                'refund' => $refund?->fresh(),
                'kamar' => $lockedKamar->fresh('facilities'),
                'booking' => $booking->fresh(),
            ];
        }, 3);
    }
}
