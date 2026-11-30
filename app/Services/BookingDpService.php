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
    public const MIN_DP_NOMINAL = 300000;

    public static function hitungMinimalDp(int $hargaKamar): int
    {
        if ($hargaKamar <= 0) {
            return 0;
        }

        $minPersen = (int) ceil($hargaKamar * self::MIN_DP_PERCENT);
        $minimal = max(self::MIN_DP_NOMINAL, $minPersen);

        return min($hargaKamar, $minimal);
    }

    /**
     * Membuat booking kamar baru dengan DP (uang muka) dari admin/petugas.
     *
     * @return array{ok: bool, status: int, message: string, field?: string, booking?: Booking, tagihan?: Tagihan, pembayaran?: Pembayaran, kamar?: Kamar}
     */
    public function buatBookingDenganDp(Kamar $kamar, array $data, User $admin): array
    {
        return DB::transaction(function () use ($kamar, $data, $admin) {
            $lockedKamar = Kamar::query()
                ->whereKey($kamar->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedKamar->status !== 'tersedia' || $lockedKamar->jumlah_penghuni >= $lockedKamar->kapasitas) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'message' => 'Kamar ini sudah tidak tersedia (mungkin sudah dibooking atau terisi).',
                ];
            }

            $hargaKamar = (int) $lockedKamar->harga;
            $nominalDp = (int) $data['nominal_dp'];
            $minimalDp = self::hitungMinimalDp($hargaKamar);

            if ($nominalDp < $minimalDp) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'field' => 'nominal_dp',
                    'message' => 'Nominal DP minimal Rp ' . number_format($minimalDp, 0, ',', '.') . ' (30% dari harga kamar).',
                ];
            }

            if ($nominalDp > $hargaKamar) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'field' => 'nominal_dp',
                    'message' => 'Nominal DP tidak boleh melebihi harga sewa kamar (Rp ' . number_format($hargaKamar, 0, ',', '.') . ').',
                ];
            }

            $phoneNormalized = preg_replace('/[^0-9+]/', '', trim((string) $data['no_whatsapp']));
            $namaLengkap = trim((string) $data['nama_lengkap']);

            // Cari akun penghuni berdasarkan nomor WA atau buat akun calon penghuni baru
            $penghuni = User::query()
                ->where('role', 'penghuni')
                ->where('phone', $phoneNormalized)
                ->first();

            if (! $penghuni) {
                $slug = Str::slug($namaLengkap, '.') ?: 'penghuni';
                $digits = preg_replace('/\D/', '', $phoneNormalized) ?: (string) random_int(1000, 9999);
                $baseEmail = $slug . '.' . substr($digits, -4) . '@koshaven.test';
                $email = $baseEmail;
                $counter = 1;
                while (User::where('email', $email)->exists()) {
                    $email = $slug . '.' . substr($digits, -4) . '.' . $counter . '@koshaven.test';
                    $counter++;
                }

                $penghuni = User::create([
                    'name' => $namaLengkap,
                    'email' => $email,
                    'phone' => $phoneNormalized,
                    'password' => Hash::make(Str::random(12)),
                    'role' => 'penghuni',
                ]);
            } else {
                $penghuni->update([
                    'name' => $namaLengkap,
                ]);
            }

            TenantProfile::updateOrCreate(
                ['user_id' => $penghuni->id],
                ['status_penghuni' => 'calon']
            );

            $rencanaCheckIn = Carbon::parse($data['rencana_checkin']);
            $tanggalBayarDp = Carbon::parse($data['tanggal_bayar_dp']);
            $periode = $rencanaCheckIn->format('Y-m');

            $booking = Booking::create([
                'user_id' => $penghuni->id,
                'kamar_id' => $lockedKamar->id,
                'tanggal_booking' => today()->toDateString(),
                'tanggal_masuk' => $rencanaCheckIn->toDateString(),
                'nominal_dp' => $nominalDp,
                'kebijakan_dp' => 'DP minimal 30% dari harga kamar. Sisa pelunasan dibayarkan saat check-in.',
                'status' => 'menunggu',
                'catatan' => 'Booking dengan DP oleh ' . $admin->name . ' (' . $namaLengkap . ' / ' . $phoneNormalized . ').',
            ]);

            // Ubah status kamar menjadi Booked (DP)
            $lockedKamar->update([
                'status' => 'booked_dp',
            ]);

            $statusTagihan = $nominalDp >= $hargaKamar ? 'lunas' : 'dibayar_sebagian';

            $tagihan = Tagihan::create([
                'booking_id' => $booking->id,
                'periode' => $periode,
                'jumlah' => $hargaKamar,
                'denda' => 0,
                'tanggal_terbit' => $tanggalBayarDp->toDateString(),
                'tanggal_jatuh_tempo' => $rencanaCheckIn->toDateString(),
                'status' => $statusTagihan,
                'keterangan' => 'Tagihan bulan pertama Kamar ' . $lockedKamar->nomor_kamar . ' (DP Booking)',
            ]);

            $tagihan->forceFill([
                'nomor_invoice' => 'INV-' . $rencanaCheckIn->format('Ym') . '-' . str_pad((string) $tagihan->id, 4, '0', STR_PAD_LEFT),
            ])->save();

            $pembayaran = Pembayaran::create([
                'tagihan_id' => $tagihan->id,
                'booking_id' => $booking->id,
                'jenis_pembayaran' => 'dp_booking',
                'user_id' => $penghuni->id,
                'metode_pembayaran' => $data['metode_pembayaran'],
                'jumlah_bayar' => $nominalDp,
                'tanggal_pembayaran' => $tanggalBayarDp->toDateString(),
                'status' => 'disetujui',
                'diverifikasi_oleh' => $admin->id,
                'tanggal_verifikasi' => now(),
                'catatan' => 'Pembayaran DP Booking Kamar ' . $lockedKamar->nomor_kamar,
            ]);

            $pembayaran->terbitkanKuitansi();

            return [
                'ok' => true,
                'status' => 201,
                'message' => 'Booking Kamar ' . $lockedKamar->nomor_kamar . ' dengan DP berhasil disimpan. Status kamar kini Booked (DP).',
                'booking' => $booking->fresh(),
                'tagihan' => $tagihan->fresh(),
                'pembayaran' => $pembayaran->fresh(),
                'kamar' => $lockedKamar->fresh('facilities'),
            ];
        }, 3);
    }

    /**
     * Melunasi sisa tagihan DP & memproses check-in kamar menjadi Terisi.
     *
     * @return array{ok: bool, status: int, message: string, kamar?: Kamar, booking?: Booking, tagihan?: Tagihan, pembayaran?: Pembayaran|null}
     */
    public function pelunasanDanCheckIn(Kamar $kamar, array $data, User $admin): array
    {
        return DB::transaction(function () use ($kamar, $data, $admin) {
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

            $booking = Booking::query()
                ->where('kamar_id', $lockedKamar->id)
                ->where('status', 'menunggu')
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (! $booking) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'message' => 'Data booking DP aktif untuk kamar ini tidak ditemukan.',
                ];
            }

            $dpTerverifikasi = Pembayaran::query()
                ->where('booking_id', $booking->id)
                ->where('jenis_pembayaran', 'dp_booking')
                ->where('status', 'disetujui')
                ->exists();

            if (! $dpTerverifikasi) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'message' => 'Check-in belum dapat diproses karena pembayaran DP belum diverifikasi dan disetujui Admin.',
                ];
            }

            $tagihan = Tagihan::query()
                ->where('booking_id', $booking->id)
                ->latest('id')
                ->lockForUpdate()
                ->first();

            $pembayaranPelunasan = null;

            if ($tagihan) {
                $sisa = $tagihan->sisa_tagihan;

                if ($sisa > 0) {
                    $pembayaranPelunasan = Pembayaran::create([
                        'tagihan_id' => $tagihan->id,
                        'booking_id' => $booking->id,
                        'jenis_pembayaran' => 'cicilan_tagihan',
                        'user_id' => $booking->user_id,
                        'metode_pembayaran' => $data['metode_pembayaran'] ?? 'tunai',
                        'jumlah_bayar' => $sisa,
                        'tanggal_pembayaran' => $data['tanggal_pembayaran'] ?? today()->toDateString(),
                        'status' => 'disetujui',
                        'diverifikasi_oleh' => $admin->id,
                        'tanggal_verifikasi' => now(),
                        'catatan' => 'Pelunasan sisa tagihan saat check-in Kamar ' . $lockedKamar->nomor_kamar,
                    ]);

                    $pembayaranPelunasan->terbitkanKuitansi();
                }

                $tagihan->update(['status' => 'lunas']);
            }

            $booking->update([
                'status' => 'disetujui',
                'tanggal_masuk' => $data['tanggal_checkin'] ?? $booking->tanggal_masuk ?? today()->toDateString(),
            ]);

            TenantProfile::updateOrCreate(
                ['user_id' => $booking->user_id],
                ['status_penghuni' => 'aktif']
            );

            $jumlahPenghuniBaru = min($lockedKamar->kapasitas, $lockedKamar->jumlah_penghuni + 1);
            $lockedKamar->update([
                'jumlah_penghuni' => $jumlahPenghuniBaru,
                'status' => 'terisi',
            ]);

            return [
                'ok' => true,
                'status' => 200,
                'message' => 'Pelunasan & Check-in berhasil. Tagihan telah Lunas dan Kamar ' . $lockedKamar->nomor_kamar . ' berstatus Terisi.',
                'kamar' => $lockedKamar->fresh('facilities'),
                'booking' => $booking->fresh(),
                'tagihan' => $tagihan?->fresh(),
                'pembayaran' => $pembayaranPelunasan?->fresh(),
            ];
        }, 3);
    }

    /**
     * Membatalkan booking DP dan mengembalikan status kamar menjadi Tersedia.
     *
     * @return array{ok: bool, status: int, message: string, kamar?: Kamar, booking?: Booking}
     */
    public function batalkanBookingDp(Kamar $kamar, ?string $alasan, User $admin): array
    {
        return DB::transaction(function () use ($kamar, $alasan, $admin) {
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

            $booking = Booking::query()
                ->where('kamar_id', $lockedKamar->id)
                ->where('status', 'menunggu')
                ->latest('id')
                ->lockForUpdate()
                ->first();

            $dpHangus = 0;

            if ($booking) {
                $pembayaranDp = Pembayaran::query()
                    ->where('booking_id', $booking->id)
                    ->where('jenis_pembayaran', 'dp_booking')
                    ->lockForUpdate()
                    ->get();

                // DP yang sudah disetujui mengikuti kebijakan hangus.
                $dpHangus = (int) $pembayaranDp
                    ->where('status', 'disetujui')
                    ->sum('jumlah_bayar');

                // DP yang belum diverifikasi ditolak otomatis dan tidak dihitung hangus.
                foreach ($pembayaranDp->where('status', 'menunggu_verifikasi') as $pembayaran) {
                    $pembayaran->update([
                        'status' => 'ditolak',
                        'tanggal_verifikasi' => now(),
                        'catatan' => 'Pengajuan DP ditolak otomatis karena booking dibatalkan oleh Admin.',
                    ]);
                }

                $booking->update([
                    'status' => 'dibatalkan',
                    'dp_hangus' => $dpHangus,
                    'dibatalkan_at' => now(),
                    'alasan_penolakan' => $alasan
                        ? trim($alasan)
                        : ('Booking DP dibatalkan oleh ' . $admin->name),
                ]);

                Tagihan::query()
                    ->where('booking_id', $booking->id)
                    ->where('status', '!=', 'lunas')
                    ->update(['status' => 'dibatalkan']);
            }

            // Perbarui status berdasarkan kapasitas dan booking lain yang masih menunggu.
            $lockedKamar->perbaruiStatusOtomatis();

            return [
                'ok' => true,
                'status' => 200,
                'message' => 'Booking DP berhasil dibatalkan. DP terverifikasi yang hangus: Rp '
                    . number_format($dpHangus, 0, ',', '.')
                    . '. Status kamar telah diperbarui.',
                'kamar' => $lockedKamar->fresh('facilities'),
                'booking' => $booking?->fresh(),
            ];
        }, 3);
    }
}
