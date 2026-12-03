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
<<<<<<< HEAD
     * Membuat tagihan otomatis (bulanan / 6 bulan) untuk semua booking yang memenuhi syarat.
=======
     * Membuat tagihan untuk semua booking dan kontrak yang memenuhi syarat.
     *
     * Kontrak aktif diproses terlebih dahulu.
     * Booking yang sudah memiliki kontrak tidak diproses kembali.
     *
     * Tagihan kontrak dibuat setiap tanggal 25 untuk bulan berikutnya
     * sesuai durasi kontrak.
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
     */
    public function terbitkanSemua(): array
    {
        $hasil = [
            'diperiksa' => 0,
            'dibuat' => 0,
            'terlambat' => 0,
        ];

<<<<<<< HEAD
        Booking::with(['kamar', 'contract'])
=======
        /*
         * Proses seluruh kontrak aktif.
         */
        Contract::query()
            ->where('status', 'aktif')
            ->whereNotNull('booking_id')
            ->orderBy('id')
            ->chunkById(100, function ($contracts) use (&$hasil) {
                foreach ($contracts as $contract) {
                    $hasil['diperiksa']++;

                    $jumlah = $this->terbitkanUntukKontrak($contract);

                    $hasil['dibuat'] += $jumlah['dibuat'];
                    $hasil['terlambat'] += $jumlah['terlambat'];
                }
            });

        /*
         * Proses booking lama yang belum memiliki kontrak.
         * Booking dengan kontrak tidak diproses kembali.
         */
        Booking::query()
            ->with('kamar')
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
            ->where('status', 'disetujui')
            ->whereDoesntHave('contract')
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
<<<<<<< HEAD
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
=======
     * Membuat tagihan untuk satu booking yang belum memiliki kontrak.
     *
     * Method tetap dipertahankan untuk kompatibilitas booking lama.
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
     */
    public function terbitkanUntukBooking(Booking $booking): array
    {
        return DB::transaction(function () use ($booking) {
<<<<<<< HEAD
            $booking = Booking::with(['kamar', 'contract'])
=======
            $booking = Booking::query()
                ->with('kamar')
                ->whereKey($booking->id)
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
                ->lockForUpdate()
                ->firstOrFail();

            $hasil = [
                'dibuat' => 0,
                'terlambat' => 0,
            ];

            if ($booking->status !== 'disetujui') {
                return $hasil;
            }

<<<<<<< HEAD
            if (! $booking->kamar || ! $booking->tanggal_masuk) {
                return $hasil;
            }

            $tanggalMasuk = Carbon::parse($booking->tanggal_masuk)->startOfDay();
=======
            /*
             * Jangan memproses booking yang sudah memiliki kontrak.
             */
            if ($booking->contract()->exists()) {
                return $hasil;
            }

            if (!$booking->kamar || !$booking->tanggal_masuk) {
                return $hasil;
            }

            $tanggalMulai = Carbon::parse(
                $booking->tanggal_masuk
            )->startOfDay();

>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
            $tanggalKeluar = $booking->tanggal_keluar
                ? Carbon::parse($booking->tanggal_keluar)->startOfDay()
                : null;
            $hariIni = today();

            if ($tanggalMulai->gt($hariIni)) {
                return $hasil;
            }

<<<<<<< HEAD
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
=======
            if (
                $tanggalKeluar
                && $tanggalKeluar->lt($tanggalMulai)
            ) {
                return $hasil;
            }

            $periodeAwal = $tanggalMulai->copy()->startOfMonth();
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
            $periodeAkhir = $hariIni->copy()->startOfMonth();

            /*
             * Jika tanggal keluar tersedia, batasi periode
             * sampai bulan sebelum bulan tanggal keluar.
             */
            if ($tanggalKeluar) {
                $bulanKeluar = $tanggalKeluar->copy()->startOfMonth();
                if ($bulanKeluar->lt($periodeAkhir)) {
                    $periodeAkhir = $bulanKeluar;
                }
            }

            for (
                $periode = $periodeAwal->copy();
                $periode->lte($periodeAkhir);
<<<<<<< HEAD
                $periode->addMonths($intervalBulan)
            ) {
                $tanggalTerbit = $this->tanggalBulanan($tanggalMasuk, $periode);
=======
                $periode->addMonthNoOverflow()
            ) {
                $kodePeriode = $periode->format('Y-m');

                /*
                 * Tanggal penerbitan tetap tanggal 25.
                 */
                $tanggalTerbit = $this->tanggalTerbitBulanan($periode);
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e

                if ($tanggalTerbit->gt($hariIni)) {
                    continue;
                }

<<<<<<< HEAD
                if ($tanggalKeluar && $tanggalTerbit->gt($tanggalKeluar)) {
                    continue;
                }

                $kodePeriode = $periode->format('Y-m');
                $labelSiklus = $intervalBulan === 6
                    ? 'Paket 6 Bulan (' . $periode->format('Y-m') . ' s/d ' . $periode->copy()->addMonths(5)->format('Y-m') . ')'
                    : 'Periode ' . $kodePeriode;
=======
                /*
                 * Jangan menerbitkan tagihan jika tanggal terbit
                 * sudah melewati tanggal keluar penghuni.
                 */
                if (
                    $tanggalKeluar
                    && $tanggalTerbit->gt($tanggalKeluar)
                ) {
                    continue;
                }

                /*
                 * Jatuh tempo tanggal 29.
                 * Februari menyesuaikan hari terakhir bulan tersebut.
                 */
                $tanggalJatuhTempo = $this->tanggalJatuhTempo($periode);
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e

                /*
                 * Cegah tagihan ganda berdasarkan booking dan periode.
                 */
                $tagihan = Tagihan::firstOrCreate(
                    [
                        'booking_id' => $booking->id,
                        'periode' => $kodePeriode,
                    ],
                    [
<<<<<<< HEAD
                        'contract_id' => $booking->contract?->id,
                        'jumlah' => $nominalTagihan,
                        'denda' => 0,
                        'tanggal_terbit' => $tanggalTerbit->toDateString(),
                        'tanggal_jatuh_tempo' => $tanggalTerbit->copy()->addDays(7)->toDateString(),
=======
                        'jumlah' => (int) $booking->kamar->harga,
                        'denda' => 0,
                        'tanggal_terbit' => $tanggalTerbit->toDateString(),
                        'tanggal_jatuh_tempo' => $tanggalJatuhTempo->toDateString(),
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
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

<<<<<<< HEAD
                if (
                    ! in_array($tagihan->status, ['lunas', 'menunggu_verifikasi', 'dibatalkan'], true)
                    && $tagihan->tanggal_jatuh_tempo
                    && $tagihan->tanggal_jatuh_tempo->lt($hariIni)
                ) {
                    $tagihan = $this->kosService->hitungDendaKeterlambatan($tagihan);
                    if ($tagihan->status === 'terlambat') {
                        $hasil['terlambat']++;
                    }
=======
                if ($this->perbaruiStatusTerlambat($tagihan)) {
                    $hasil['terlambat']++;
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
                }
            }

            return $hasil;
        }, 3);
    }

    /**
<<<<<<< HEAD
     * Menentukan tanggal penagihan bulanan.
     */
    private function tanggalBulanan(Carbon $tanggalMasuk, Carbon $periode): Carbon
=======
     * Membuat tagihan berdasarkan kontrak aktif.
     *
     * Aturan:
     * - Bulan pertama menggunakan tagihan booking yang sudah tersedia.
     * - Bulan pertama tidak dibuat ulang.
     * - Bulan kedua dan seterusnya ditagihkan penuh setiap bulan.
     * - Tagihan diterbitkan tanggal 25.
     * - Jatuh tempo tanggal 29.
     * - Tagihan hanya dibuat selama durasi kontrak.
     *
     * Nilai siklus_tagihan tidak mengubah frekuensi pembayaran bulanan.
     */
    public function terbitkanUntukKontrak(Contract $contract): array
    {
        return DB::transaction(function () use ($contract) {
            $contract = Contract::query()
                ->with(['booking', 'kamar'])
                ->whereKey($contract->id)
                ->lockForUpdate()
                ->firstOrFail();

            $hasil = [
                'dibuat' => 0,
                'terlambat' => 0,
            ];

            if ($contract->status !== 'aktif') {
                return $hasil;
            }

            /*
             * Tagihan membutuhkan booking_id.
             */
            if (!$contract->booking_id || !$contract->booking) {
                return $hasil;
            }

            if (
                !$contract->tanggal_mulai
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

            if ($tanggalAkhir->lt($tanggalMulai)) {
                return $hasil;
            }

            if ($tanggalMulai->gt($hariIni)) {
                return $hasil;
            }

            /*
             * Hitung durasi kontrak berdasarkan bulan.
             *
             * Contoh:
             * 1 Desember sampai 1 Januari = 1 bulan.
             * 1 Desember sampai 1 Maret = 3 bulan.
             * 1 Desember sampai 1 Juni = 6 bulan.
             *
             * Bulan pertama sudah menggunakan tagihan booking.
             * Generator hanya membuat tagihan bulan berikutnya.
             */
            $jumlahBulanKontrak = (int) ($contract->durasi_bulan ?? 0);

            if ($jumlahBulanKontrak <= 0) {
                $jumlahBulanKontrak =
                    (($tanggalAkhir->year - $tanggalMulai->year) * 12)
                    + ($tanggalAkhir->month - $tanggalMulai->month);
            }

            if ($jumlahBulanKontrak <= 1) {
                return $hasil;
            }

            /*
             * Skema lunas di muka sudah memiliki satu tagihan
             * sebesar total kewajiban kontrak yang dibuat saat check-in.
             * Jangan membuat tagihan bulanan tambahan untuk kontrak ini.
             */
            if (($contract->skema_pembayaran ?? 'bulanan') === 'lunas') {
                return $hasil;
            }

            /*
             * Periode pertama adalah bulan mulai kontrak.
             * Tagihan pertama sudah dibuat ketika booking.
             *
             * Mulai dari indeks 1 agar bulan pertama tidak
             * dibuat menjadi tagihan baru.
             */
            for (
                $indeksBulan = 1;
                $indeksBulan < $jumlahBulanKontrak;
                $indeksBulan++
            ) {
                $periode = $tanggalMulai
                    ->copy()
                    ->startOfMonth()
                    ->addMonthsNoOverflow($indeksBulan);

                $kodePeriode = $periode->format('Y-m');

                /*
                 * Terbit setiap tanggal 25.
                 */
                $tanggalTerbit = $this->tanggalTerbitBulanan($periode);

                /*
                 * Belum waktunya menerbitkan tagihan periode ini.
                 */
                if ($tanggalTerbit->gt($hariIni)) {
                    continue;
                }

                /*
                 * Pastikan periode masih berada dalam durasi kontrak.
                 */
                if ($tanggalTerbit->gt($tanggalAkhir)) {
                    continue;
                }

                /*
                 * Jatuh tempo tanggal 29.
                 */
                $tanggalJatuhTempo = $this->tanggalJatuhTempo($periode);

                /*
                 * Periksa tagihan berdasarkan kontrak terlebih dahulu.
                 */
                $tagihan = Tagihan::query()
                    ->where('contract_id', $contract->id)
                    ->where('periode', $kodePeriode)
                    ->lockForUpdate()
                    ->first();

                /*
                 * Jika belum ditemukan, periksa tagihan booking.
                 * Ini mencegah duplikasi invoice.
                 */
                if (!$tagihan) {
                    $tagihan = Tagihan::query()
                        ->where('booking_id', $contract->booking_id)
                        ->where('periode', $kodePeriode)
                        ->lockForUpdate()
                        ->first();
                }

                if ($tagihan) {
                    /*
                     * Jangan menghubungkan invoice yang sudah
                     * menjadi milik kontrak lain.
                     */
                    if (
                        $tagihan->contract_id !== null
                        && (int) $tagihan->contract_id !== (int) $contract->id
                    ) {
                        continue;
                    }

                    /*
                     * Hubungkan invoice lama jika belum terhubung.
                     */
                    if ($tagihan->contract_id === null) {
                        $tagihan->update([
                            'contract_id' => $contract->id,
                        ]);
                    }

                    /*
                     * Jangan mengubah nominal invoice yang sudah ada.
                     * Pembayaran yang sudah tercatat harus tetap aman.
                     */
                } else {
                    /*
                     * Buat tagihan baru untuk bulan berikutnya.
                     * Nominal selalu harga sewa satu bulan penuh.
                     *
                     * DP booking tidak dipotong lagi pada tagihan
                     * bulan kedua dan seterusnya.
                     */
                    $tagihan = Tagihan::create([
                        'booking_id' => $contract->booking_id,
                        'contract_id' => $contract->id,
                        'periode' => $kodePeriode,
                        'jumlah' => (int) $contract->harga_sewa,
                        'denda' => 0,
                        'tanggal_terbit' => $tanggalTerbit->toDateString(),
                        'tanggal_jatuh_tempo' => $tanggalJatuhTempo->toDateString(),
                        'status' => 'belum_dibayar',
                        'keterangan' => 'Tagihan sewa kamar periode '
                            . $kodePeriode,
                    ]);

                    $hasil['dibuat']++;
                }

                /*
                 * Perbarui status terlambat jika sudah melewati
                 * tanggal jatuh tempo.
                 */
                if ($this->perbaruiStatusTerlambat($tagihan)) {
                    $hasil['terlambat']++;
                }
            }

            return $hasil;
        }, 3);
    }

    /**
     * Menentukan tanggal penerbitan tagihan.
     *
     * Semua tagihan bulanan diterbitkan tanggal 25.
     */
    private function tanggalTerbitBulanan(Carbon $periode): Carbon
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
    {
        $tanggal = $periode->copy()->startOfMonth();

        $hari = min(25, $tanggal->daysInMonth);

        return $tanggal->day($hari)->startOfDay();
    }

    /**
     * Menentukan tanggal jatuh tempo.
     *
     * Jatuh tempo tanggal 29.
     * Februari mengikuti jumlah hari pada bulan tersebut.
     */
    private function tanggalJatuhTempo(Carbon $periode): Carbon
    {
        $tanggal = $periode->copy()->startOfMonth();

        $hari = min(29, $tanggal->daysInMonth);

        return $tanggal->day($hari)->startOfDay();
    }

    /**
     * Memperbarui status tagihan menjadi terlambat.
     *
     * Tagihan mulai terlambat pada tanggal 30,
     * yaitu satu hari setelah tanggal jatuh tempo 29.
     *
     * Tagihan lunas, dibatalkan, dan menunggu verifikasi
     * tidak diubah statusnya.
     */
    private function perbaruiStatusTerlambat(Tagihan $tagihan): bool
    {
        $tagihan->refresh();

        if (in_array(
            $tagihan->status,
            [
                'lunas',
                'dibatalkan',
                'menunggu_verifikasi',
            ],
            true
        )) {
            return false;
        }

        if (!$tagihan->tanggal_jatuh_tempo) {
            return false;
        }

        /*
         * Jangan ubah status selama ada pembayaran
         * yang sedang menunggu verifikasi.
         */
        $adaPembayaranMenunggu = $tagihan->pembayarans()
            ->where('status', 'menunggu_verifikasi')
            ->exists();

        if ($adaPembayaranMenunggu) {
            return false;
        }

        $jatuhTempo = Carbon::parse(
            $tagihan->tanggal_jatuh_tempo
        )->startOfDay();

        /*
         * Tanggal 29 masih belum terlambat.
         * Mulai tanggal 30, status menjadi terlambat.
         */
        if (!$jatuhTempo->lt(today())) {
            return false;
        }

        if ($tagihan->status === 'terlambat') {
            return false;
        }

        if (!in_array(
            $tagihan->status,
            [
                'belum_dibayar',
                'dibayar_sebagian',
            ],
            true
        )) {
            return false;
        }

        $tagihan->update([
            'status' => 'terlambat',
        ]);

        return true;
    }
}