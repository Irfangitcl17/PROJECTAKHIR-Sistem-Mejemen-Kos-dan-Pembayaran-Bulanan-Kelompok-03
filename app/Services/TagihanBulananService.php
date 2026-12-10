<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Tagihan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TagihanBulananService
{
    public function __construct(
        protected ?KosBusinessService $kosService = null
    ) {
        $this->kosService ??= app(KosBusinessService::class);
    }

    /**
     * Membuat tagihan otomatis (bulanan / 6 bulan) untuk semua booking yang memenuhi syarat.
     */
    public function terbitkanSemua(): array
    {
        $hasil = [
            'diperiksa' => 0,
            'dibuat' => 0,
            'terlambat' => 0,
        ];

        Booking::with(['kamar', 'contract'])
            ->where('status', 'disetujui')
            ->orderBy('id')
            ->chunkById(100, function ($bookings) use (&$hasil) {
                foreach ($bookings as $booking) {
                    $hasil['diperiksa']++;

                    $jumlah = $this->terbitkanUntukBooking($booking);

                    $hasil['dibuat'] += $jumlah['dibuat'];
                    $hasil['terlambat'] += $jumlah['terlambat'];
                }
            });

        return $hasil;
    }

    /**
     * Sinkronisasi tagihan otomatis khusus untuk satu User saat mengakses portal.
     */
    public function terbitkanUntukUser(User $user): array
    {
        $hasil = [
            'diperiksa' => 0,
            'dibuat' => 0,
            'terlambat' => 0,
        ];

        $bookings = Booking::with(['kamar', 'contract'])
            ->where('user_id', $user->id)
            ->where('status', 'disetujui')
            ->orderBy('id')
            ->get();

        foreach ($bookings as $booking) {
            $hasil['diperiksa']++;
            $jumlah = $this->terbitkanUntukBooking($booking);
            $hasil['dibuat'] += $jumlah['dibuat'];
            $hasil['terlambat'] += $jumlah['terlambat'];
        }

        return $hasil;
    }

    /**
     * Membuat tagihan otomatis sesuai siklus tagihan (bulanan atau per_6_bulan) untuk satu booking.
     */
    public function terbitkanUntukBooking(Booking $booking): array
    {
        return DB::transaction(function () use ($booking) {
            $booking = Booking::with(['kamar', 'contract'])
                ->lockForUpdate()
                ->findOrFail($booking->id);

            $hasil = [
                'dibuat' => 0,
                'terlambat' => 0,
            ];

            if ($booking->status !== 'disetujui') {
                return $hasil;
            }

            if (! $booking->kamar || ! $booking->tanggal_masuk) {
                return $hasil;
            }

            $tanggalMasuk = Carbon::parse($booking->tanggal_masuk)->startOfDay();
            $tanggalKeluar = $booking->tanggal_keluar
                ? Carbon::parse($booking->tanggal_keluar)->startOfDay()
                : null;
            $hariIni = today();

            // Booking yang belum dimulai tidak boleh ditagih.
            if ($tanggalMasuk->gt($hariIni)) {
                return $hasil;
            }

            if ($tanggalKeluar && $tanggalKeluar->lt($tanggalMasuk)) {
                return $hasil;
            }

            $siklus = $booking->contract?->siklus_tagihan
                ?? $booking->siklus_tagihan
                ?? 'bulanan';

            $intervalBulan = match ($siklus) {
                'per_6_bulan' => 6,
                'per_3_bulan' => 3,
                'tahunan' => 12,
                default => 1,
            };

            $nominalTagihan = (int) $booking->kamar->harga * $intervalBulan;

            $periodeAwal = $tanggalMasuk->copy()->startOfMonth();
            $periodeAkhir = $hariIni->copy()->startOfMonth();

            if ($tanggalKeluar) {
                $bulanKeluar = $tanggalKeluar->copy()->startOfMonth();
                if ($bulanKeluar->lt($periodeAkhir)) {
                    $periodeAkhir = $bulanKeluar;
                }
            }

            for (
                $periode = $periodeAwal->copy();
                $periode->lte($periodeAkhir);
                $periode->addMonths($intervalBulan)
            ) {
                $tanggalTerbit = $this->tanggalBulanan($tanggalMasuk, $periode);

                if ($tanggalTerbit->gt($hariIni)) {
                    continue;
                }

                if ($tanggalKeluar && $tanggalTerbit->gt($tanggalKeluar)) {
                    continue;
                }

                $kodePeriode = $periode->format('Y-m');
                $labelSiklus = $intervalBulan === 6
                    ? 'Paket 6 Bulan (' . $periode->format('Y-m') . ' s/d ' . $periode->copy()->addMonths(5)->format('Y-m') . ')'
                    : 'Periode ' . $kodePeriode;

                $tagihan = Tagihan::firstOrCreate(
                    [
                        'booking_id' => $booking->id,
                        'periode' => $kodePeriode,
                    ],
                    [
                        'contract_id' => $booking->contract?->id,
                        'jumlah' => $nominalTagihan,
                        'denda' => 0,
                        'tanggal_terbit' => $tanggalTerbit->toDateString(),
                        'tanggal_jatuh_tempo' => $tanggalTerbit->copy()->addDays(7)->toDateString(),
                        'status' => 'belum_dibayar',
                        'keterangan' => 'Tagihan otomatis sewa kamar ' . $booking->kamar->nomor_kamar . ' - ' . $labelSiklus,
                    ]
                );

                if (empty($tagihan->nomor_invoice)) {
                    $tagihan->forceFill([
                        'nomor_invoice' => 'INV-' . $periode->format('Ym') . '-' . str_pad((string) $tagihan->id, 4, '0', STR_PAD_LEFT),
                    ])->save();
                }

                if ($tagihan->wasRecentlyCreated) {
                    $hasil['dibuat']++;
                }

                if (
                    ! in_array($tagihan->status, ['lunas', 'menunggu_verifikasi', 'dibatalkan'], true)
                    && $tagihan->tanggal_jatuh_tempo
                    && $tagihan->tanggal_jatuh_tempo->lt($hariIni)
                ) {
                    $tagihan = $this->kosService->hitungDendaKeterlambatan($tagihan);
                    if ($tagihan->status === 'terlambat') {
                        $hasil['terlambat']++;
                    }
                }
            }

            return $hasil;
        }, 3);
    }

    /**
     * Menentukan tanggal penagihan bulanan.
     */
    private function tanggalBulanan(Carbon $tanggalMasuk, Carbon $periode): Carbon
    {
        $tanggal = $periode->copy()->startOfMonth();

        $hari = min(
            $tanggalMasuk->day,
            $tanggal->daysInMonth
        );

        return $tanggal->day($hari)->startOfDay();
    }
}
