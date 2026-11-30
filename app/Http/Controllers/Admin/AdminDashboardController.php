<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $sekarang = Carbon::now();
        $hariIni = $sekarang->copy()->startOfDay();

        // ==========================================
        // STATISTIK UTAMA
        // ==========================================

        $totalKamar = DB::table('kamars')->count();

        // Menghitung booking aktif pada kamar yang sedang terisi.
        $totalPenghuni = DB::table('bookings as b')
            ->join('kamars as k', 'k.id', '=', 'b.kamar_id')
            ->where('b.status', 'disetujui')
            ->where('k.status', 'terisi')
            ->whereDate('b.tanggal_masuk', '<=', $hariIni)
            ->where(function ($query) use ($hariIni) {
                $query->whereNull('b.tanggal_keluar')
                    ->orWhereDate('b.tanggal_keluar', '>=', $hariIni);
            })
            ->distinct()
            ->count('b.id');

        // Mengambil data tagihan beserta status aktualnya.
        $dataTagihan = $this->ambilDataTagihan($hariIni);

        $totalTagihan = $dataTagihan->count();

        $totalTagihanBelumLunas = $dataTagihan
            ->where('status_tampilan', '!=', 'lunas')
            ->count();

        $totalPembayaranDiterima = DB::table('pembayarans')
            ->where('status', 'disetujui')
            ->count();

        // ==========================================
        // RINGKASAN STATUS KAMAR
        // ==========================================

        $kamarTerisi = DB::table('kamars')
            ->where('status', 'terisi')
            ->count();

        $kamarTersedia = DB::table('kamars')
            ->where('status', 'tersedia')
            ->count();

        $kamarMaintenance = DB::table('kamars')
            ->where('status', 'maintenance')
            ->count();

        // ==========================================
        // TOTAL PENDAPATAN
        // ==========================================

        $totalPendapatan = DB::table('pembayarans')
            ->where('status', 'disetujui')
            ->sum('jumlah_bayar');

        // ==========================================
        // PEMBAYARAN TERBARU
        // ==========================================

        $pembayaranTerbaru = DB::table('pembayarans as p')
            ->join('users as u', 'u.id', '=', 'p.user_id')
            ->join('tagihans as t', 't.id', '=', 'p.tagihan_id')
            ->join('bookings as b', 'b.id', '=', 't.booking_id')
            ->join('kamars as k', 'k.id', '=', 'b.kamar_id')
            ->select(
                'p.id',
                'u.name as nama_penghuni',
                'k.nomor_kamar',
                't.periode',
                'p.jumlah_bayar',
                'p.tanggal_pembayaran',
                'p.status'
            )
            ->orderByDesc('p.tanggal_pembayaran')
            ->orderByDesc('p.created_at')
            ->limit(5)
            ->get();

        // ==========================================
        // AKTIVITAS TERBARU
        // ==========================================

        $aktivitasBooking = DB::table('bookings as b')
            ->join('users as u', 'u.id', '=', 'b.user_id')
            ->join('kamars as k', 'k.id', '=', 'b.kamar_id')
            ->select(
                'b.id',
                'u.name as nama_pengguna',
                'k.nomor_kamar',
                'b.status',
                'b.created_at'
            )
            ->orderByDesc('b.created_at')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return [
                    'jenis' => 'booking',
                    'nama' => $item->nama_pengguna,
                    'keterangan' => 'mengajukan booking kamar ' . $item->nomor_kamar,
                    'status' => $item->status,
                    'created_at' => $item->created_at,
                ];
            });

        $aktivitasPembayaran = DB::table('pembayarans as p')
            ->join('users as u', 'u.id', '=', 'p.user_id')
            ->select(
                'p.id',
                'u.name as nama_pengguna',
                'p.jumlah_bayar',
                'p.status',
                'p.created_at'
            )
            ->orderByDesc('p.created_at')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return [
                    'jenis' => 'pembayaran',
                    'nama' => $item->nama_pengguna,
                    'keterangan' => 'mengirim pembayaran sebesar Rp' .
                        number_format($item->jumlah_bayar, 0, ',', '.'),
                    'status' => $item->status,
                    'created_at' => $item->created_at,
                ];
            });

        $aktivitasTerbaru = $aktivitasBooking
            ->concat($aktivitasPembayaran)
            ->sortByDesc(function ($item) {
                return $item['created_at'];
            })
            ->take(5)
            ->values();

        // ==========================================
        // DATA GRAFIK 6 DAN 12 BULAN
        // ==========================================

        $tanggalAwalGrafik = $sekarang->copy()
            ->startOfMonth()
            ->subMonths(11);

        // Menyesuaikan fungsi tanggal dengan database.
        $driverDatabase = DB::connection()->getDriverName();

        if ($driverDatabase === 'pgsql') {
            $ekspresiTahun = 'EXTRACT(YEAR FROM tanggal_pembayaran)::int';
            $ekspresiBulan = 'EXTRACT(MONTH FROM tanggal_pembayaran)::int';
        } else {
            $ekspresiTahun = 'YEAR(tanggal_pembayaran)';
            $ekspresiBulan = 'MONTH(tanggal_pembayaran)';
        }

        // Satu query untuk mengambil pembayaran per bulan.
        $pembayaranPerBulan = DB::table('pembayarans')
            ->selectRaw(
                "{$ekspresiTahun} as tahun, {$ekspresiBulan} as bulan, COUNT(*) as total"
            )
            ->where('status', 'disetujui')
            ->where('tanggal_pembayaran', '>=', $tanggalAwalGrafik)
            ->where('tanggal_pembayaran', '<=', $sekarang->copy()->endOfMonth())
            ->groupByRaw("{$ekspresiTahun}, {$ekspresiBulan}")
            ->get()
            ->mapWithKeys(function ($item) {
                $key = sprintf(
                    '%04d-%02d',
                    $item->tahun,
                    $item->bulan
                );

                return [$key => (int) $item->total];
            });

        $chart6Bulan = $this->buatDataGrafik(
            6,
            $dataTagihan,
            $pembayaranPerBulan,
            $sekarang
        );

        $chart12Bulan = $this->buatDataGrafik(
            12,
            $dataTagihan,
            $pembayaranPerBulan,
            $sekarang
        );

        // ==========================================
        // KIRIM DATA KE DASHBOARD
        // ==========================================

        return view('admin.dashboard', compact(
            'totalKamar',
            'totalPenghuni',
            'totalTagihan',
            'totalTagihanBelumLunas',
            'totalPembayaranDiterima',
            'kamarTerisi',
            'kamarTersedia',
            'kamarMaintenance',
            'totalPendapatan',
            'pembayaranTerbaru',
            'aktivitasTerbaru',
            'chart6Bulan',
            'chart12Bulan'
        ));
    }

    /**
     * Mengambil seluruh tagihan beserta total pembayaran.
     */
    private function ambilDataTagihan(Carbon $hariIni): Collection
    {
        $pembayaranDisetujui = DB::table('pembayarans')
            ->select('tagihan_id')
            ->selectRaw('SUM(jumlah_bayar) as total_terbayar')
            ->where('status', 'disetujui')
            ->groupBy('tagihan_id');

        $pembayaranMenunggu = DB::table('pembayarans')
            ->select('tagihan_id')
            ->selectRaw('COUNT(*) as jumlah_menunggu')
            ->where('status', 'menunggu_verifikasi')
            ->groupBy('tagihan_id');

        return DB::table('tagihans as t')
            ->leftJoinSub($pembayaranDisetujui, 'pd', function ($join) {
                $join->on('pd.tagihan_id', '=', 't.id');
            })
            ->leftJoinSub($pembayaranMenunggu, 'pm', function ($join) {
                $join->on('pm.tagihan_id', '=', 't.id');
            })
            ->select(
                't.id',
                't.jumlah',
                't.denda',
                't.status',
                't.tanggal_terbit',
                't.tanggal_jatuh_tempo'
            )
            ->selectRaw('COALESCE(pd.total_terbayar, 0) as total_terbayar')
            ->selectRaw('COALESCE(pm.jumlah_menunggu, 0) as jumlah_menunggu')
            ->get()
            ->map(function ($tagihan) use ($hariIni) {
                $tagihan->status_tampilan = $this->tentukanStatusTagihan(
                    $tagihan,
                    $hariIni
                );

                return $tagihan;
            });
    }

    /**
     * Menentukan status tagihan berdasarkan pembayaran sebenarnya.
     */
    private function tentukanStatusTagihan(
        object $tagihan,
        Carbon $hariIni
    ): string {
        $totalKewajiban = (int) $tagihan->jumlah + (int) $tagihan->denda;
        $totalTerbayar = (int) $tagihan->total_terbayar;

        $sisaTagihan = max(0, $totalKewajiban - $totalTerbayar);

        if (
            $totalKewajiban > 0 &&
            $totalTerbayar >= $totalKewajiban
        ) {
            return 'lunas';
        }

        if ((int) $tagihan->jumlah_menunggu > 0) {
            return 'menunggu_verifikasi';
        }

        if (
            $sisaTagihan > 0 &&
            !empty($tagihan->tanggal_jatuh_tempo) &&
            Carbon::parse($tagihan->tanggal_jatuh_tempo)
                ->startOfDay()
                ->lt($hariIni)
        ) {
            return 'terlambat';
        }

        if ($totalTerbayar > 0) {
            return 'dibayar_sebagian';
        }

        return 'belum_dibayar';
    }

    /**
     * Membuat data grafik pembayaran dan tagihan.
     */
    private function buatDataGrafik(
        int $jumlahBulan,
        Collection $dataTagihan,
        Collection $pembayaranPerBulan,
        Carbon $sekarang
    ): array {
        $labels = [];
        $pembayaranLunas = [];
        $tagihanBelumLunas = [];

        $tanggalAwal = $sekarang->copy()
            ->startOfMonth()
            ->subMonths($jumlahBulan - 1);

        for ($i = 0; $i < $jumlahBulan; $i++) {
            $tanggal = $tanggalAwal->copy()->addMonths($i);

            $labels[] = $tanggal->format('m/Y');

            $keyBulan = $tanggal->format('Y-m');

            $pembayaranLunas[] = $pembayaranPerBulan->get($keyBulan, 0);

            $tagihanBelumLunas[] = $dataTagihan
                ->filter(function ($tagihan) use ($tanggal) {
                    if (
                        empty($tagihan->tanggal_terbit) ||
                        $tagihan->status_tampilan === 'lunas'
                    ) {
                        return false;
                    }

                    $tanggalTerbit = Carbon::parse($tagihan->tanggal_terbit);

                    return $tanggalTerbit->year === $tanggal->year
                        && $tanggalTerbit->month === $tanggal->month;
                })
                ->count();
        }

        return [
            'labels' => $labels,
            'pembayaran' => $pembayaranLunas,
            'tagihan' => $tagihanBelumLunas,
        ];
    }
}
