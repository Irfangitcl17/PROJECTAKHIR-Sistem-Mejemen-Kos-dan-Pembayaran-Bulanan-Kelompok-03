<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Contract;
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

            $hasil = $this->hasilKosong();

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

    /**
     * Menerbitkan tagihan untuk kontrak aktif.
     */
    public function terbitkanUntukKontrak(Contract $contract): array
    {
        return DB::transaction(function () use ($contract) {
            $contract = Contract::query()
                ->with(['booking', 'kamar'])
                ->lockForUpdate()
                ->findOrFail($contract->id);

            $hasil = $this->hasilKosong();

            if (
                $contract->status !== 'aktif'
                || !$contract->booking_id
                || !$contract->booking
                || !$contract->tanggal_mulai
                || !$contract->tanggal_akhir
                || (int) $contract->harga_sewa <= 0
            ) {
                return $hasil;
            }

            $tanggalMulai = Carbon::parse(
                $contract->tanggal_mulai
            )->startOfDay();

            $tanggalAkhir = Carbon::parse(
                $contract->tanggal_akhir
            )->startOfDay();

            $hariIni = today();

            if (
                $tanggalAkhir->lt($tanggalMulai)
                || $tanggalMulai->gt($hariIni)
            ) {
                return $hasil;
            }

            $jumlahBulanKontrak = (int) ($contract->durasi_bulan ?? 0);

            if ($jumlahBulanKontrak <= 0) {
                $jumlahBulanKontrak =
                    (($tanggalAkhir->year - $tanggalMulai->year) * 12)
                    + ($tanggalAkhir->month - $tanggalMulai->month);
            }

            if (
                $jumlahBulanKontrak <= 1
                || ($contract->skema_pembayaran ?? 'bulanan') === 'lunas'
            ) {
                return $hasil;
            }

            $jumlahBulanSiklus = $this->jumlahBulanSiklus(
                $contract->siklus_tagihan
            );

            $indeksAwalSiklus = 1;

            while ($indeksAwalSiklus < $jumlahBulanKontrak) {
                $sisaBulanKontrak = $jumlahBulanKontrak
                    - $indeksAwalSiklus;

                $bulanDitagihkan = min(
                    $jumlahBulanSiklus,
                    $sisaBulanKontrak
                );

                if ($bulanDitagihkan <= 0) {
                    break;
                }

                $periodeAwalSiklus = $tanggalMulai
                    ->copy()
                    ->startOfMonth()
                    ->addMonthsNoOverflow($indeksAwalSiklus);

                $tanggalTerbit = $this->tanggalTerbitBulanan(
                    $periodeAwalSiklus
                );

                if ($tanggalTerbit->gt($hariIni)) {
                    break;
                }

                $tanggalAkhirSiklus = $tanggalMulai
                    ->copy()
                    ->startOfMonth()
                    ->addMonthsNoOverflow(
                        $indeksAwalSiklus + $bulanDitagihkan
                    )
                    ->subDay()
                    ->startOfDay();

                if ($tanggalAkhirSiklus->gt($tanggalAkhir)) {
                    $tanggalAkhirSiklus = $tanggalAkhir->copy();
                }

                $periodeAwal = $periodeAwalSiklus->copy();

                /*
                 * Periksa seluruh bulan dalam siklus.
                 * Jangan hanya memeriksa bulan pertama.
                 */
                $tagihanLamaDitemukan = false;

                for ($i = 0; $i < $bulanDitagihkan; $i++) {
                    $periode = $periodeAwal
                        ->copy()
                        ->addMonthsNoOverflow($i);

                    $tagihanLama = $this->cariTagihanPeriode(
                        $contract,
                        $periode->format('Y-m')
                    );

                    if ($tagihanLama) {
                        $tagihanLamaDitemukan = true;
                        break;
                    }
                }

                if ($tagihanLamaDitemukan) {
                    /*
                     * Tagihan lama tidak digabung atau diubah.
                     * Periode kosong dalam siklus dibuat bulanan.
                     */
                    for ($i = 0; $i < $bulanDitagihkan; $i++) {
                        $periode = $periodeAwal
                            ->copy()
                            ->addMonthsNoOverflow($i);

                        $kodePeriode = $periode->format('Y-m');

                        $tanggalTerbitPeriode = $this
                            ->tanggalTerbitBulanan($periode);

                        if ($tanggalTerbitPeriode->gt($hariIni)) {
                            continue;
                        }

                        $tagihan = $this->cariTagihanPeriode(
                            $contract,
                            $kodePeriode
                        );

                        if (!$tagihan) {
                            $tagihan = $this->buatTagihanKontrak(
                                $contract,
                                $kodePeriode,
                                (int) $contract->harga_sewa,
                                $tanggalTerbitPeriode,
                                $periode,
                                'Tagihan sewa kamar periode '
                                    . $kodePeriode . '.'
                            );

                            $hasil['dibuat']++;
                        } else {
                            $tagihan = $this->hubungkanTagihanLama(
                                $tagihan,
                                $contract
                            );
                        }

                        if (
                            $tagihan
                            && $this->perbaruiStatusTerlambat($tagihan)
                        ) {
                            $hasil['terlambat']++;
                        }
                    }

                    $indeksAwalSiklus += $jumlahBulanSiklus;

                    continue;
                }

                /*
                 * Tidak ditemukan tagihan lama dalam siklus.
                 * Buat satu tagihan sesuai jumlah bulan siklus.
                 */
                $kodePeriode = $periodeAwalSiklus->format('Y-m');

                $nominalTagihan = (int) $contract->harga_sewa
                    * $bulanDitagihkan;

                $tagihan = $this->buatTagihanKontrak(
                    $contract,
                    $kodePeriode,
                    $nominalTagihan,
                    $tanggalTerbit,
                    $periodeAwalSiklus,
                    $this->buatKeteranganSiklus(
                        $periodeAwalSiklus,
                        $tanggalAkhirSiklus,
                        $bulanDitagihkan
                    )
                );

                $hasil['dibuat']++;

                if ($this->perbaruiStatusTerlambat($tagihan)) {
                    $hasil['terlambat']++;
                }

                $indeksAwalSiklus += $jumlahBulanSiklus;
            }

            return $hasil;
        }, 3);
    }

    /**
     * Mencari tagihan berdasarkan kontrak atau booking dan periode.
     */
    private function cariTagihanPeriode(
        Contract $contract,
        string $periode
    ): ?Tagihan {
        $tagihan = Tagihan::query()
            ->where('contract_id', $contract->id)
            ->where('periode', $periode)
            ->lockForUpdate()
            ->first();

        if ($tagihan) {
            return $tagihan;
        }

        return Tagihan::query()
            ->where('booking_id', $contract->booking_id)
            ->where('periode', $periode)
            ->lockForUpdate()
            ->first();
    }

    /**
     * Menghubungkan tagihan booking lama ke kontrak.
     *
     * Nominal dan riwayat pembayaran tidak diubah.
     */
    private function hubungkanTagihanLama(
        Tagihan $tagihan,
        Contract $contract
    ): ?Tagihan {
        if (
            $tagihan->contract_id !== null
            && (int) $tagihan->contract_id !== (int) $contract->id
        ) {
            return null;
        }

        if ((int) $tagihan->booking_id !== (int) $contract->booking_id) {
            return null;
        }

        if ($tagihan->contract_id === null) {
            $tagihan->contract_id = $contract->id;
            $tagihan->save();
        }

        return $tagihan->fresh();
    }

    /**
     * Membuat tagihan baru untuk kontrak.
     */
    private function buatTagihanKontrak(
        Contract $contract,
        string $periode,
        int $nominal,
        Carbon $tanggalTerbit,
        Carbon $tanggalPeriode,
        string $keterangan
    ): Tagihan {
        return Tagihan::create([
            'booking_id' => $contract->booking_id,
            'contract_id' => $contract->id,
            'periode' => $periode,
            'jumlah' => $nominal,
            'denda' => 0,
            'tanggal_terbit' => $tanggalTerbit->toDateString(),
            'tanggal_jatuh_tempo' => $this
                ->tanggalJatuhTempo($tanggalPeriode)
                ->toDateString(),
            'status' => 'belum_dibayar',
            'keterangan' => $keterangan,
        ]);
    }

    /**
     * Mengubah siklus menjadi jumlah bulan.
     */
    private function jumlahBulanSiklus(?string $siklus): int
    {
        return match ($siklus) {
            'per_3_bulan' => 3,
            'per_6_bulan' => 6,
            default => 1,
        };
    }

    /**
     * Membuat keterangan tagihan berdasarkan periode siklus.
     */
    private function buatKeteranganSiklus(
        Carbon $tanggalMulai,
        Carbon $tanggalAkhir,
        int $jumlahBulan
    ): string {
        return 'Tagihan sewa kamar periode '
            . $tanggalMulai->translatedFormat('F Y')
            . ' sampai '
            . $tanggalAkhir->translatedFormat('F Y')
            . ' ('
            . $jumlahBulan
            . ' bulan).';
    }

    /**
     * Menentukan tanggal penerbitan tagihan, yaitu tanggal 25.
     */
    private function tanggalTerbitBulanan(Carbon $periode): Carbon
    {
        $tanggal = $periode->copy()->startOfMonth();

        return $tanggal
            ->day(min(25, $tanggal->daysInMonth))
            ->startOfDay();
    }

    /**
     * Menentukan tanggal jatuh tempo, yaitu tanggal 29
     * atau hari terakhir bulan jika kurang dari 29 hari.
     */
    private function tanggalJatuhTempo(Carbon $periode): Carbon
    {
        $tanggal = $periode->copy()->startOfMonth();

        return $tanggal
            ->day(min(29, $tanggal->daysInMonth))
            ->startOfDay();
    }

    /**
     * Memperbarui status tagihan yang sudah melewati jatuh tempo.
     */
    private function perbaruiStatusTerlambat(Tagihan $tagihan): bool
    {
        $tagihan->refresh();

        if (
            in_array(
                $tagihan->status,
                ['lunas', 'dibatalkan', 'menunggu_verifikasi'],
                true
            )
            || !$tagihan->tanggal_jatuh_tempo
        ) {
            return false;
        }

        $adaPembayaranMenunggu = $tagihan->pembayarans()
            ->where('status', 'menunggu_verifikasi')
            ->exists();

        if ($adaPembayaranMenunggu) {
            return false;
        }

        $jatuhTempo = Carbon::parse(
            $tagihan->tanggal_jatuh_tempo
        )->startOfDay();

        if (!$jatuhTempo->lt(today())) {
            return false;
        }

        if (!in_array(
            $tagihan->status,
            ['belum_dibayar', 'dibayar_sebagian'],
            true
        )) {
            return false;
        }

        $tagihan->update([
            'status' => 'terlambat',
        ]);

        return true;
    }

    /**
     * Format hasil penerbitan tagihan.
     */
    private function hasilKosong(): array
    {
        return [
            'dibuat' => 0,
            'terlambat' => 0,
        ];
    }
}
