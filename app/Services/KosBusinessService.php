<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Contract;
use App\Models\InvoiceItem;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\SecurityDeposit;
use App\Models\Setting;
use App\Models\Tagihan;
use App\Models\TenantProfile;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class KosBusinessService
{
    private const SIKLUS_TAGIHAN_VALID = [
        'bulanan',
        'per_3_bulan',
        'per_6_bulan',
        'tahunan',
    ];

    private const DURASI_SEWA_VALID = [1, 3, 6];

    private const JENIS_ITEM_VALID = [
        'sewa_pokok',
        'listrik',
        'air',
        'parkir',
        'kebersihan',
        'denda',
        'lainnya',
    ];

    /**
     * Menghitung dan menyimpan nominal DP booking.
     */
    public function hitungDanSiapkanDp(
        Booking $booking,
        Kamar $kamar
    ): Booking {
        $tenggatJam = max(1, (int) Setting::getVal('tenggat_dp_jam', 24));

        $nominalDp = (int) ceil((int) $kamar->harga * 0.30);
        $kebijakanDp = 'DP tepat 30% dari harga sewa kamar.';

        $booking->update([
            'nominal_dp' => $nominalDp,
            'tenggat_dp' => now()->addHours($tenggatJam),
            'kebijakan_dp' => $kebijakanDp,
        ]);

        return $booking->fresh();
    }

    /**
     * Check-in dan pembuatan kontrak.
     */
    public function prosesCheckInDanKontrak(
        Booking $booking,
        ?string $kondisiAwal = null,
        string $siklusTagihan = 'bulanan',
        ?int $nominalDeposit = null,
        int $durasiSewaBulan = 1,
        string $skemaPembayaran = 'bulanan'
    ): Contract {
        if (!in_array($siklusTagihan, self::SIKLUS_TAGIHAN_VALID, true)) {
            throw new RuntimeException('Siklus tagihan tidak valid.');
        }

        if (!in_array($durasiSewaBulan, self::DURASI_SEWA_VALID, true)) {
            throw new RuntimeException(
                'Durasi sewa harus 1, 3, atau 6 bulan.'
            );
        }

        if (!in_array($skemaPembayaran, ['bulanan', 'lunas', 'cicilan'], true)) {
            throw new RuntimeException('Skema pembayaran harus bulanan, lunas, atau cicilan.');
        }

        if ($durasiSewaBulan === 1 && $skemaPembayaran !== 'bulanan') {
            throw new RuntimeException('Kontrak 1 bulan hanya menggunakan skema pembayaran bulanan.');
        }

        if ($nominalDeposit !== null && $nominalDeposit < 0) {
            throw new RuntimeException(
                'Nominal security deposit tidak boleh negatif.'
            );
        }

        return DB::transaction(function () use (
            $booking,
            $kondisiAwal,
            $siklusTagihan,
            $nominalDeposit,
            $durasiSewaBulan,
            $skemaPembayaran
        ) {
            $booking = Booking::query()
                ->with(['kamar', 'user'])
                ->lockForUpdate()
                ->findOrFail($booking->id);

            $kontrakLama = Contract::query()
                ->where('booking_id', $booking->id)
                ->lockForUpdate()
                ->first();

            if ($kontrakLama) {
                return $kontrakLama;
            }

            if ($booking->status !== 'disetujui') {
                throw new RuntimeException(
                    'Booking harus disetujui sebelum proses check-in.'
                );
            }

            $kamar = $booking->kamar;
<<<<<<< HEAD
            $tanggalMulai = $booking->tanggal_masuk ?? today();
            $siklusTagihan = $booking->siklus_tagihan ?: $siklusTagihan;
            $tanggalAkhir = match ($siklusTagihan) {
                'per_3_bulan' => Carbon::parse($tanggalMulai)->addMonths(3),
                'per_6_bulan' => Carbon::parse($tanggalMulai)->addMonths(6),
                'tahunan' => Carbon::parse($tanggalMulai)->addYear(),
                default => Carbon::parse($tanggalMulai)->addMonth(),
            };

            $nominalSiklus = match ($siklusTagihan) {
                'per_3_bulan' => $kamar->harga * 3,
                'per_6_bulan' => $kamar->harga * 6,
                'tahunan' => $kamar->harga * 12,
                default => $kamar->harga,
            };

            // 1. Buat Kontrak Sewa Aktif
=======

            if (!$kamar || !$booking->user) {
                throw new RuntimeException(
                    'Data kamar atau pengguna pada booking tidak ditemukan.'
                );
            }

            $dpTerverifikasi = (int) Pembayaran::query()
                ->where('booking_id', $booking->id)
                ->where('jenis_pembayaran', 'dp_booking')
                ->where('status', 'disetujui')
                ->sum('jumlah_bayar');

            $dpWajib = (int) ($booking->nominal_dp ?? 0);

            if ($dpWajib > 0 && $dpTerverifikasi < $dpWajib) {
                throw new RuntimeException(
                    'DP booking belum dibayar dan diverifikasi secara penuh.'
                );
            }

            $tanggalMulai = $booking->tanggal_masuk
                ? Carbon::parse($booking->tanggal_masuk)->startOfDay()
                : Carbon::today();

            $tanggalAkhir = $tanggalMulai
                ->copy()
                ->addMonthsNoOverflow($durasiSewaBulan)
                ->subDay();

            if ($tanggalAkhir->lt($tanggalMulai)) {
                throw new RuntimeException(
                    'Tanggal akhir kontrak tidak valid.'
                );
            }

            $kontrakAktifKamar = Contract::query()
                ->where('kamar_id', $kamar->id)
                ->where('status', 'aktif')
                ->lockForUpdate()
                ->exists();

            if ($kontrakAktifKamar) {
                throw new RuntimeException(
                    'Kamar sudah memiliki kontrak aktif.'
                );
            }

>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
            $contract = Contract::create([
                'booking_id' => $booking->id,
                'user_id' => $booking->user_id,
                'kamar_id' => $kamar->id,
<<<<<<< HEAD
                'tanggal_mulai' => $tanggalMulai,
                'tanggal_akhir' => $tanggalAkhir,
                'harga_sewa' => $nominalSiklus,
=======
                'tanggal_mulai' => $tanggalMulai->toDateString(),
                'tanggal_akhir' => $tanggalAkhir->toDateString(),
                'harga_sewa' => (int) $kamar->harga,
                'durasi_bulan' => $durasiSewaBulan,
                'skema_pembayaran' => $skemaPembayaran,
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
                'siklus_tagihan' => $siklusTagihan,
                'kondisi_awal' => $kondisiAwal
                    ?? 'Kamar dalam kondisi bersih, kunci lengkap, dan fasilitas berfungsi baik.',
                'status' => 'aktif',
            ]);

            $depositAmount = $nominalDeposit
                ?? (int) Setting::getVal('nominal_deposit_default', 500000);

            if ($depositAmount < 0) {
                throw new RuntimeException(
                    'Nominal security deposit tidak boleh negatif.'
                );
            }

            SecurityDeposit::create([
                'contract_id' => $contract->id,
                'nominal_deposit' => $depositAmount,
                'potongan_kerusakan' => 0,
                'potongan_tunggakan' => 0,
                'nominal_dikembalikan' => $depositAmount,
                'status' => 'ditahan',
            ]);

            TenantProfile::updateOrCreate(
                ['user_id' => $booking->user_id],
                ['status_penghuni' => 'aktif']
            );

            /*
             * Hubungkan tagihan booking pertama dengan kontrak.
             */
            $periodePertama = $tanggalMulai->format('Y-m');

            $tagihanPertama = Tagihan::query()
                ->where('booking_id', $booking->id)
                ->where('periode', $periodePertama)
                ->lockForUpdate()
                ->first();

            if ($tagihanPertama) {
                $tagihanPertama = $this->hubungkanTagihanKeKontrak(
                    $tagihanPertama,
                    $contract
                );
            } else {
                $tagihanPertama = $this->terbitkanTagihanDenganItem(
                    $contract,
                    $periodePertama
                );
            }

            /*
             * Skema lunas di muka menggunakan satu tagihan untuk
             * seluruh nilai sewa kontrak.
             */
            if ($skemaPembayaran === 'lunas') {
                $totalSewaKontrak = (int) $contract->harga_sewa
                    * (int) $contract->durasi_bulan;

                $tagihanPertama->update([
                    'jumlah' => $totalSewaKontrak,
                    'keterangan' => 'Pelunasan sewa di muka untuk kontrak '
                        . (int) $contract->durasi_bulan
                        . ' bulan (' . $periodePertama . ').',
                ]);

                $tagihanPertama->items()
                    ->where('jenis', 'sewa_pokok')
                    ->update([
                        'nama_item' => 'Total sewa kontrak '
                            . (int) $contract->durasi_bulan . ' bulan',
                        'nominal' => $totalSewaKontrak,
                    ]);

                $tagihanPertama = $this->hitungUlangSaldoTagihan(
                    $tagihanPertama->fresh()
                );
            }

            return $contract->fresh([
                'booking',
                'kamar',
                'deposit',
                'tagihans',
            ]);
        }, 3);
    }

    /**
     * Menghubungkan tagihan lama dengan kontrak.
     */
    private function hubungkanTagihanKeKontrak(
        Tagihan $tagihan,
        Contract $contract
    ): Tagihan {
        $tagihan = Tagihan::query()
            ->lockForUpdate()
            ->findOrFail($tagihan->id);

        if (
            $tagihan->contract_id !== null
            && (int) $tagihan->contract_id !== (int) $contract->id
        ) {
            throw new RuntimeException(
                'Tagihan sudah terhubung dengan kontrak lain.'
            );
        }

        if ((int) $tagihan->booking_id !== (int) $contract->booking_id) {
            throw new RuntimeException(
                'Booking pada tagihan tidak sesuai dengan kontrak.'
            );
        }

        $tagihan->contract_id = $contract->id;
        $tagihan->save();

        $sudahAdaItemSewa = $tagihan->items()
            ->where('jenis', 'sewa_pokok')
            ->exists();

        if (!$sudahAdaItemSewa) {
            InvoiceItem::create([
                'tagihan_id' => $tagihan->id,
                'nama_item' => 'Sewa Pokok Kamar '
                    . $contract->kamar->nomor_kamar
                    . ' (' . $tagihan->periode . ')',
                'jenis' => 'sewa_pokok',
                'nominal' => (int) $contract->harga_sewa,
            ]);
        }

        if ((int) $tagihan->jumlah <= 0) {
            $tagihan->jumlah = (int) $contract->harga_sewa;
            $tagihan->save();
        }

        return $this->hitungUlangSaldoTagihan($tagihan);
    }

    /**
     * Membuat tagihan beserta rincian biaya.
     */
    public function terbitkanTagihanDenganItem(
        Contract $contract,
        string $periode,
        array $biayaTambahan = [],
        bool $potongDpJikaAda = false
    ): Tagihan {
        return DB::transaction(function () use (
            $contract,
            $periode,
            $biayaTambahan,
            $potongDpJikaAda
        ) {
            $contract = Contract::query()
                ->with(['kamar', 'booking'])
                ->lockForUpdate()
                ->findOrFail($contract->id);

            if (!$contract->booking_id) {
                throw new RuntimeException(
                    'Kontrak belum terhubung dengan booking.'
                );
            }

            if (!$contract->kamar) {
                throw new RuntimeException(
                    'Data kamar pada kontrak tidak ditemukan.'
                );
            }

            if (!$contract->booking) {
                throw new RuntimeException(
                    'Data booking pada kontrak tidak ditemukan.'
                );
            }

            try {
                $tanggalPeriode = Carbon::createFromFormat('!Y-m', $periode);
            } catch (\Throwable $e) {
                throw new RuntimeException(
                    'Format periode tagihan harus YYYY-MM.'
                );
            }

            if (
                !$tanggalPeriode
                || $tanggalPeriode->format('Y-m') !== $periode
            ) {
                throw new RuntimeException(
                    'Format periode tagihan tidak valid.'
                );
            }

            $tagihanKontrak = Tagihan::query()
                ->where('contract_id', $contract->id)
                ->where('periode', $periode)
                ->lockForUpdate()
                ->first();

            if ($tagihanKontrak) {
                return $tagihanKontrak->load([
                    'items',
                    'pembayarans',
                ]);
            }

            $tagihanBooking = Tagihan::query()
                ->where('booking_id', $contract->booking_id)
                ->where('periode', $periode)
                ->lockForUpdate()
                ->first();

            if ($tagihanBooking) {
                return $this->hubungkanTagihanKeKontrak(
                    $tagihanBooking,
                    $contract
                )->load([
                    'items',
                    'pembayarans',
                ]);
            }

            $nomorInvoice = 'INV-'
                . str_replace('-', '', $periode)
                . '-'
                . str_pad(
                    (string) $contract->id,
                    4,
                    '0',
                    STR_PAD_LEFT
                )
                . '-'
                . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));

            /*
             * Jatuh tempo tanggal 29 setiap bulan.
             * Februari menggunakan tanggal terakhir bulan tersebut.
             */
            $tanggalJatuhTempo = $tanggalPeriode->copy()->day(
                min(29, $tanggalPeriode->daysInMonth)
            );

            $tagihan = Tagihan::create([
                'nomor_invoice' => $nomorInvoice,
                'booking_id' => $contract->booking_id,
                'contract_id' => $contract->id,
                'periode' => $periode,
                'jumlah' => 0,
                'denda' => 0,
                'tanggal_terbit' => today(),
                'tanggal_jatuh_tempo' => $tanggalJatuhTempo->toDateString(),
                'status' => 'belum_dibayar',
                'keterangan' => 'Tagihan sewa kamar '
                    . $contract->kamar->nomor_kamar
                    . ' periode ' . $periode . '.',
            ]);

            $totalTagihan = 0;

            $hargaSewa = (int) $contract->harga_sewa;

            InvoiceItem::create([
                'tagihan_id' => $tagihan->id,
                'nama_item' => 'Sewa Pokok Kamar '
                    . $contract->kamar->nomor_kamar
                    . ' (' . $periode . ')',
                'jenis' => 'sewa_pokok',
                'nominal' => $hargaSewa,
            ]);

            $totalTagihan += $hargaSewa;

            foreach ($biayaTambahan as $item) {
                $nominal = (int) ($item['nominal'] ?? 0);

                if ($nominal < 0) {
                    throw new RuntimeException(
                        'Nominal biaya tambahan tidak boleh negatif.'
                    );
                }

                if ($nominal === 0) {
                    continue;
                }

                $jenis = $item['jenis'] ?? 'lainnya';

                if (!in_array($jenis, self::JENIS_ITEM_VALID, true)) {
                    throw new RuntimeException(
                        'Jenis biaya tambahan tidak valid.'
                    );
                }

                InvoiceItem::create([
                    'tagihan_id' => $tagihan->id,
                    'nama_item' => $item['nama_item'] ?? 'Biaya Tambahan',
                    'jenis' => $jenis,
                    'nominal' => $nominal,
                    'keterangan' => $item['keterangan'] ?? null,
                ]);

                $totalTagihan += $nominal;
            }

            $tagihan->update([
                'jumlah' => $totalTagihan,
            ]);

            /*
             * DP tidak dipotong lagi di sini karena pembayaran DP
             * yang terhubung dengan tagihan sudah dihitung melalui
             * relasi pembayarans().
             */

            return $this->hitungUlangSaldoTagihan(
                $tagihan
            )->load([
                'items',
                'pembayarans',
            ]);
        }, 3);
    }

    /**
     * Menghitung denda keterlambatan.
     *
     * Denda dimulai sehari setelah tanggal jatuh tempo.
     * Contoh jatuh tempo tanggal 29:
     * tanggal 30 = Rp100.000
     * tanggal 31 = Rp200.000
     *
     * Masa tenggang 5 hari tidak menunda denda.
     * Masa tenggang hanya menjadi batas sebelum penindakan.
     */
<<<<<<< HEAD
    public function hitungDendaKeterlambatan(Tagihan $tagihan): Tagihan
    {
        if (in_array($tagihan->status, ['lunas', 'dibatalkan'], true) || ! $tagihan->tanggal_jatuh_tempo) {
            return $tagihan;
        }

        $masaTenggang = (int) Setting::getVal('masa_tenggang_hari', 0);
        $dendaHarian = (int) Setting::getVal('denda_harian', 25000);
        $batasDenda = $tagihan->tanggal_jatuh_tempo->copy()->addDays($masaTenggang)->startOfDay();

        if (today()->gt($batasDenda)) {
            $hariTerlambat = max(1, (int) $batasDenda->diffInDays(today()));
            $totalDenda = $hariTerlambat * $dendaHarian;

            $tagihan->update([
                'denda' => $totalDenda,
                'status' => $tagihan->total_terbayar > 0 ? 'dibayar_sebagian' : 'terlambat',
            ]);
        }

        return $tagihan->fresh();
    }

    /**
     * POIN 7: Validasi Cicilan & Hitung Ulang Akumulasi Pembayaran + Sisa Tagihan.
     */
    public function hitungUlangSaldoTagihan(Tagihan $tagihan): Tagihan
    {
        $tagihan = $tagihan->fresh();
        $totalKewajiban = $tagihan->jumlah + $tagihan->denda;
=======
    public function hitungDendaKeterlambatan(
        Tagihan $tagihan
    ): Tagihan {
        return DB::transaction(function () use ($tagihan) {
            $tagihan = Tagihan::query()
                ->lockForUpdate()
                ->findOrFail($tagihan->id);

            if (
                in_array($tagihan->status, ['lunas', 'dibatalkan'], true)
                || !$tagihan->tanggal_jatuh_tempo
            ) {
                return $tagihan;
            }

            $dendaHarian = max(
                0,
                (int) Setting::getVal('denda_harian', 100000)
            );

            $hariIni = Carbon::today();

            $tanggalJatuhTempo = Carbon::parse(
                $tagihan->tanggal_jatuh_tempo
            )->startOfDay();

            /*
             * Hari pertama keterlambatan adalah sehari setelah
             * tanggal jatuh tempo.
             */
            $jumlahHariTerlambat = $hariIni->gt($tanggalJatuhTempo)
                ? (int) $tanggalJatuhTempo->diffInDays($hariIni)
                : 0;

            $totalDenda = $jumlahHariTerlambat * $dendaHarian;

            $tagihan->denda = $totalDenda;
            $tagihan->save();

            return $this->hitungUlangSaldoTagihan($tagihan);
        }, 3);
    }

    /**
     * Menghitung tanggal terakhir masa tenggang pembayaran.
     *
     * Contoh:
     * Jatuh tempo tanggal 29.
     * Masa tenggang 5 hari.
     * Hari terakhir masa tenggang adalah tanggal 3 bulan berikutnya.
     */
    public function tanggalAkhirMasaTenggang(
        Tagihan $tagihan
    ): ?Carbon {
        if (!$tagihan->tanggal_jatuh_tempo) {
            return null;
        }

        $masaTenggang = max(
            0,
            (int) Setting::getVal('masa_tenggang_hari', 5)
        );

        return Carbon::parse($tagihan->tanggal_jatuh_tempo)
            ->startOfDay()
            ->addDays($masaTenggang);
    }

    /**
     * Memeriksa apakah tagihan sudah melewati masa tenggang.
     *
     * Penghuni baru dinyatakan melewati masa tenggang setelah
     * hari terakhir masa tenggang berakhir.
     *
     * Method ini hanya memberikan status pemeriksaan.
     * Tidak otomatis mengusir atau membatalkan kontrak penghuni.
     */
    public function sudahMelewatiMasaTenggang(
        Tagihan $tagihan
    ): bool {
        if (
            in_array($tagihan->status, ['lunas', 'dibatalkan'], true)
            || !$tagihan->tanggal_jatuh_tempo
        ) {
            return false;
        }

        $batasMasaTenggang = $this->tanggalAkhirMasaTenggang($tagihan);

        return $batasMasaTenggang !== null
            && Carbon::today()->gt($batasMasaTenggang);
    }

    /**
     * Menghitung ulang saldo tagihan.
     *
     * Hanya pembayaran berstatus disetujui yang dihitung.
     */
    public function hitungUlangSaldoTagihan(
        Tagihan $tagihan
    ): Tagihan {
        $tagihan = $tagihan->fresh();

        if (!$tagihan) {
            throw new RuntimeException(
                'Tagihan tidak ditemukan.'
            );
        }

        if ($tagihan->status === 'dibatalkan') {
            return $tagihan;
        }

        $totalKewajiban = (int) $tagihan->jumlah
            + (int) $tagihan->denda;

>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
        $totalTerbayar = (int) $tagihan->pembayarans()
            ->where('status', 'disetujui')
            ->sum('jumlah_bayar');

        $adaMenungguVerifikasi = $tagihan->pembayarans()
            ->where('status', 'menunggu_verifikasi')
            ->exists();

        if (
            $totalKewajiban > 0
            && $totalTerbayar >= $totalKewajiban
        ) {
            $statusBaru = 'lunas';
        } elseif ($adaMenungguVerifikasi) {
            $statusBaru = 'menunggu_verifikasi';
        } else {
            $tanggalJatuhTempo = $tagihan->tanggal_jatuh_tempo
                ? Carbon::parse($tagihan->tanggal_jatuh_tempo)->startOfDay()
                : null;

            $sudahJatuhTempo = $tanggalJatuhTempo
                && Carbon::today()->gt($tanggalJatuhTempo);

            /*
             * Status terlambat berlaku sejak tanggal 30,
             * meskipun penghuni sudah membayar sebagian.
             */
            if ($sudahJatuhTempo && $totalTerbayar < $totalKewajiban) {
                $statusBaru = 'terlambat';
            } elseif ($totalTerbayar > 0) {
                $statusBaru = 'dibayar_sebagian';
            } else {
                $statusBaru = 'belum_dibayar';
            }
        }

        $tagihan->update([
            'status' => $statusBaru,
        ]);

        return $tagihan->fresh();
    }

    /**
     * Check-out penghuni.
     *
     * Check-out hanya diselesaikan jika semua tagihan kontrak
     * sudah lunas atau dibatalkan.
     */
    public function prosesCheckOut(
        Contract $contract,
        string $kondisiAkhir,
        int $potonganKerusakan = 0,
        ?string $catatanPotongan = null,
        string $statusKamarSetelahCheckout = 'tersedia'
    ): array {
        if ($potonganKerusakan < 0) {
            throw new RuntimeException(
                'Potongan kerusakan tidak boleh negatif.'
            );
        }

        if (!in_array(
            $statusKamarSetelahCheckout,
            ['tersedia', 'maintenance'],
            true
        )) {
            throw new RuntimeException(
                'Status kamar setelah check-out tidak valid.'
            );
        }

        return DB::transaction(function () use (
            $contract,
            $kondisiAkhir,
            $potonganKerusakan,
            $catatanPotongan,
            $statusKamarSetelahCheckout
        ) {
            $contract = Contract::query()
                ->with([
                    'kamar',
                    'booking',
                    'deposit',
                    'tagihans.pembayarans',
                ])
                ->lockForUpdate()
                ->findOrFail($contract->id);

            if ($contract->status !== 'aktif') {
                throw new RuntimeException(
                    'Kontrak ini sudah tidak aktif.'
                );
            }

            /*
             * Periksa seluruh kewajiban kontrak.
             * Deposit keamanan tidak digunakan untuk menutup tunggakan.
             */
            $totalSewaKontrak = (int) $contract->harga_sewa
                * max(1, (int) ($contract->durasi_bulan ?? 1));

            $queryTagihanKontrak = function ($query) use ($contract) {
                $query->where('contract_id', $contract->id);

                if ($contract->booking_id) {
                    $query->orWhere('booking_id', $contract->booking_id);
                }
            };

            $totalDendaKontrak = (int) Tagihan::query()
                ->where($queryTagihanKontrak)
                ->sum('denda');

            $totalPembayaranDisetujui = (int) Pembayaran::query()
                ->where('status', 'disetujui')
                ->whereIn('jenis_pembayaran', ['dp_booking', 'cicilan_tagihan'])
                ->whereHas('tagihan', $queryTagihanKontrak)
                ->sum('jumlah_bayar');

            $sisaTunggakan = max(
                0,
                $totalSewaKontrak
                    + $totalDendaKontrak
                    - $totalPembayaranDisetujui
            );

            if ($sisaTunggakan > 0) {
                throw new RuntimeException(
                    'Check-out belum dapat diselesaikan karena masih terdapat tunggakan sebesar Rp'
                    . number_format($sisaTunggakan, 0, ',', '.')
                    . '. Lunasi seluruh tagihan terlebih dahulu.'
                );
            }

            $deposit = $contract->deposit;
            $ringkasanDeposit = null;

            if ($deposit) {
                $nominalDeposit = (int) $deposit->nominal_deposit;

                if ($potonganKerusakan > $nominalDeposit) {
                    throw new RuntimeException(
                        'Potongan kerusakan melebihi nominal deposit.'
                    );
                }

                $dikembalikan = max(
                    0,
                    $nominalDeposit - $potonganKerusakan
                );

                $statusDeposit = match (true) {
                    $dikembalikan === $nominalDeposit
                        => 'dikembalikan_penuh',

                    $dikembalikan > 0
                        => 'dikembalikan_sebagian',

                    default => 'hangus',
                };

                $deposit->update([
                    'potongan_kerusakan' => $potonganKerusakan,
                    'potongan_tunggakan' => 0,
                    'nominal_dikembalikan' => $dikembalikan,
                    'catatan_potongan' => $catatanPotongan,
                    'status' => $statusDeposit,
                    'tanggal_pengembalian' => today(),
                ]);

                $ringkasanDeposit = $deposit->fresh();
            }

            $contract->update([
                'kondisi_akhir' => $kondisiAkhir,
                'status' => 'selesai',
            ]);

            if ($contract->booking) {
                $contract->booking->update([
                    'tanggal_keluar' => today(),
                    'status' => 'selesai',
                ]);
            }

            TenantProfile::query()
                ->where('user_id', $contract->user_id)
                ->update([
                    'status_penghuni' => 'keluar',
                ]);

            $kamar = $contract->kamar;

            if ($kamar) {
                $kamar->jumlah_penghuni = max(
                    0,
                    (int) $kamar->jumlah_penghuni - 1
                );

                $kamar->status = $statusKamarSetelahCheckout;
                $kamar->save();

                if ($statusKamarSetelahCheckout === 'tersedia') {
                    $kamar->perbaruiStatusOtomatis();
                }
            }

            return [
                'contract' => $contract->fresh(),
                'deposit' => $ringkasanDeposit,
                'sisa_tunggakan' => $sisaTunggakan,
            ];
        }, 3);
    }
}
