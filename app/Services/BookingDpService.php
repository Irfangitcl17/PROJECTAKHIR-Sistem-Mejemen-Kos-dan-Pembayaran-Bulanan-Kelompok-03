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
            $rawSiklus = $data['siklus_tagihan'] ?? 'bulanan';
            $siklusTagihan = in_array($rawSiklus, ['bulanan', 'per_6_bulan'], true)
                ? $rawSiklus
                : 'bulanan';
            $totalSewaPeriode = $siklusTagihan === 'per_6_bulan' ? $hargaKamar * 6 : $hargaKamar;
            $nominalDp = (int) $data['nominal_dp'];
            $minimalDp = self::hitungMinimalDp($hargaKamar);

            if ($nominalDp < $minimalDp) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'field' => 'nominal_dp',
                    'message' => 'Nominal DP minimal Rp ' . number_format($minimalDp, 0, ',', '.') . ' (30% dari harga sewa 1 bulan).',
                ];
            }

            if ($nominalDp > $totalSewaPeriode) {
                return [
                    'ok' => false,
                    'status' => 422,
                    'field' => 'nominal_dp',
                    'message' => 'Nominal DP tidak boleh melebihi total tagihan periode (Rp ' . number_format($totalSewaPeriode, 0, ',', '.') . ').',
                ];
            }

            $phoneNormalized = preg_replace('/[^0-9+]/', '', trim((string) $data['no_whatsapp']));
            $namaLengkap = trim((string) $data['nama_lengkap']);

            // Cari akun user berdasarkan nomor WA atau buat akun calon user baru
            $penghuni = User::query()
                ->whereIn('role', ['user', 'penghuni'])
                ->where('phone', $phoneNormalized)
                ->first();

            if (! $penghuni) {
                $slug = Str::slug($namaLengkap, '.') ?: 'user';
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
                    'role' => 'user',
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
                'penempatan_dikonfirmasi_at' => now(),
                'nominal_dp' => $nominalDp,
                'kebijakan_dp' => 'DP minimal 30% dari harga sewa kamar. Sisa pelunasan dibayarkan saat check-in.',
                'siklus_tagihan' => $siklusTagihan,
                'status' => 'menunggu',
                'catatan' => 'Booking dengan DP oleh ' . $admin->name . ' (' . $namaLengkap . ' / ' . $phoneNormalized . ').',
            ]);

            // Ubah status kamar menjadi Booked (DP)
            $lockedKamar->update([
                'status' => 'booked_dp',
            ]);

            $statusTagihan = $nominalDp >= $totalSewaPeriode ? 'lunas' : 'dibayar_sebagian';
            $labelSiklus = $siklusTagihan === 'per_6_bulan' ? 'Paket 6 Bulan' : 'Bulan Pertama';

            $tagihan = Tagihan::create([
                'booking_id' => $booking->id,
                'periode' => $periode,
                'jumlah' => $totalSewaPeriode,
                'denda' => 0,
                'tanggal_terbit' => $tanggalBayarDp->toDateString(),
                'tanggal_jatuh_tempo' => $rencanaCheckIn->toDateString(),
                'status' => $statusTagihan,
                'keterangan' => 'Tagihan ' . $labelSiklus . ' Kamar ' . $lockedKamar->nomor_kamar . ' (DP Booking)',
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

            if ($booking) {
                $booking->update([
                    'status' => 'dibatalkan',
                    'alasan_penolakan' => $alasan ? trim($alasan) : ('Booking DP dibatalkan oleh ' . $admin->name),
                ]);

                Tagihan::query()
                    ->where('booking_id', $booking->id)
                    ->where('status', '!=', 'lunas')
                    ->update(['status' => 'dibatalkan']);
            }

            $lockedKamar->update([
                'status' => 'tersedia',
            ]);

            return [
                'ok' => true,
                'status' => 200,
                'message' => 'Booking DP berhasil dibatalkan. Kamar ' . $lockedKamar->nomor_kamar . ' kembali berstatus Tersedia.',
                'kamar' => $lockedKamar->fresh('facilities'),
                'booking' => $booking?->fresh(),
            ];
        }, 3);
    }
}
