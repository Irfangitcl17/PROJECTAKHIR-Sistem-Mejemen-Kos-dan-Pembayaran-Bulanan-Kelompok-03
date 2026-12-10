<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | 1. VALIDASI FILTER BULAN DAN TAHUN
        |--------------------------------------------------------------------------
        */

        $tahunInput = $request->input('tahun', now()->year);
        $bulanInput = $request->input('bulan', now()->format('m'));

        $tahun = filter_var($tahunInput, FILTER_VALIDATE_INT);

        if ($tahun === false || $tahun < 2000 || $tahun > 2100) {
            $tahun = now()->year;
        }

        $bulan = is_string($bulanInput)
            ? trim($bulanInput)
            : now()->format('m');

        if ($bulan !== 'all') {
            if (!ctype_digit($bulan)) {
                $bulan = now()->format('m');
            } else {
                $bulan = str_pad(
                    (string) (int) $bulan,
                    2,
                    '0',
                    STR_PAD_LEFT
                );

                if ((int) $bulan < 1 || (int) $bulan > 12) {
                    $bulan = now()->format('m');
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 2. RENTANG TANGGAL LAPORAN
        |--------------------------------------------------------------------------
        */

        $tanggalMulai = $bulan === 'all'
            ? Carbon::create($tahun, 1, 1)->startOfDay()
            : Carbon::create($tahun, (int) $bulan, 1)->startOfMonth();

        $tanggalAkhir = $bulan === 'all'
            ? Carbon::create($tahun, 12, 31)->endOfDay()
            : Carbon::create($tahun, (int) $bulan, 1)->endOfMonth();

        $hariIni = Carbon::today();

        $tanggalMulaiString = $tanggalMulai->toDateString();
        $tanggalAkhirString = $tanggalAkhir->toDateString();

        /*
        |--------------------------------------------------------------------------
        | 3. RINGKASAN TAGIHAN BERDASARKAN TANGGAL TERBIT
        |--------------------------------------------------------------------------
        */

        $semuaTagihan = $this->ambilDataTagihan(
            $tanggalMulaiString,
            $tanggalAkhirString
        );

        $totalTagihan = $semuaTagihan->count();

        $tagihanLunas = $semuaTagihan
            ->where('status_tampilan', 'lunas')
            ->count();

        $tagihanTerlambat = $semuaTagihan
            ->where('status_tampilan', 'terlambat')
            ->count();

        $tagihanTertunda = $semuaTagihan
            ->whereIn('status_tampilan', [
                'belum_dibayar',
                'menunggu_verifikasi',
                'dibayar_sebagian',
            ])
            ->count();

        $totalTagihanBelumLunas = $semuaTagihan
            ->where('status_tampilan', '!=', 'lunas')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | 4. DATA PEMBAYARAN DAN PENDAPATAN
        |--------------------------------------------------------------------------
        */

        $pembayaranQuery = DB::table('pembayarans')
            ->whereRaw(
                'DATE(COALESCE(tanggal_pembayaran, created_at)) BETWEEN ? AND ?',
                [
                    $tanggalMulaiString,
                    $tanggalAkhirString,
                ]
            );

        // Pendapatan hanya dari DP booking dan cicilan tagihan.
        // Deposit dan refund tidak termasuk pendapatan.
        $queryPendapatan = DB::table('pembayarans')
            ->where('status', 'disetujui')
            ->whereIn('jenis_pembayaran', [
                'dp_booking',
                'cicilan_tagihan',
            ])
            ->whereRaw(
                'DATE(COALESCE(tanggal_pembayaran, created_at)) BETWEEN ? AND ?',
                [
                    $tanggalMulaiString,
                    $tanggalAkhirString,
                ]
            );

        $totalPendapatan = (int) $queryPendapatan
            ->sum('jumlah_bayar');

        /*
        |--------------------------------------------------------------------------
        | 5. PENGELUARAN OPERASIONAL DAN REFUND
        |--------------------------------------------------------------------------
        */

        // Pengeluaran operasional dari tabel expenses.
        $totalPengeluaranOperasional = (int) DB::table('expenses')
            ->whereBetween('tanggal_pengeluaran', [
                $tanggalMulaiString,
                $tanggalAkhirString,
            ])
            ->sum('nominal');

        // Refund yang sudah disetujui dihitung sebagai pengeluaran.
        $totalPengembalianDp = (int) DB::table('pembayarans')
            ->where('jenis_pembayaran', 'refund')
            ->where('status', 'disetujui')
            ->whereRaw(
                'DATE(COALESCE(tanggal_pembayaran, created_at)) BETWEEN ? AND ?',
                [
                    $tanggalMulaiString,
                    $tanggalAkhirString,
                ]
            )
            ->sum('jumlah_bayar');

        $totalPengeluaran = $totalPengeluaranOperasional
            + $totalPengembalianDp;

        $pendapatanBersih = $totalPendapatan
            - $totalPengeluaran;

        /*
        |--------------------------------------------------------------------------
        | 6. STATISTIK PEMBAYARAN
        |--------------------------------------------------------------------------
        */

        $statistikPembayaran = (clone $pembayaranQuery)
            ->selectRaw('COUNT(*) as total_pembayaran')
            ->selectRaw("
                SUM(
                    CASE WHEN status = 'disetujui'
                    THEN 1 ELSE 0 END
                ) as jumlah_terverifikasi
            ")
            ->selectRaw("
                SUM(
                    CASE WHEN status = 'menunggu_verifikasi'
                    THEN 1 ELSE 0 END
                ) as pembayaran_menunggu
            ")
            ->selectRaw("
                SUM(
                    CASE WHEN status = 'ditolak'
                    THEN 1 ELSE 0 END
                ) as pembayaran_ditolak
            ")
            ->first();

        $totalPembayaran = (int) ($statistikPembayaran->total_pembayaran ?? 0);
        $jumlahTerverifikasi = (int) ($statistikPembayaran->jumlah_terverifikasi ?? 0);
        $pembayaranMenunggu = (int) ($statistikPembayaran->pembayaran_menunggu ?? 0);
        $pembayaranDitolak = (int) ($statistikPembayaran->pembayaran_ditolak ?? 0);

        /*
        |--------------------------------------------------------------------------
        | 7. DATA KAMAR
        |--------------------------------------------------------------------------
        */

        $statistikKamar = DB::table('kamars')
            ->selectRaw('COUNT(*) as total_kamar')
            ->selectRaw("
                SUM(
                    CASE WHEN status = 'terisi'
                    THEN 1 ELSE 0 END
                ) as kamar_terisi
            ")
            ->selectRaw("
                SUM(
                    CASE WHEN status = 'tersedia'
                    THEN 1 ELSE 0 END
                ) as kamar_tersedia
            ")
            ->selectRaw("
                SUM(
                    CASE WHEN status = 'maintenance'
                    THEN 1 ELSE 0 END
                ) as kamar_maintenance
            ")
            ->first();

        $totalKamar = (int) ($statistikKamar->total_kamar ?? 0);
        $kamarTerisi = (int) ($statistikKamar->kamar_terisi ?? 0);
        $kamarTersedia = (int) ($statistikKamar->kamar_tersedia ?? 0);
        $kamarMaintenance = (int) ($statistikKamar->kamar_maintenance ?? 0);

        /*
        |--------------------------------------------------------------------------
        | 8. DATA PENGHUNI AKTIF
        |--------------------------------------------------------------------------
        */

        $totalPenghuniAktif = DB::table('bookings as b')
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

        /*
        |--------------------------------------------------------------------------
        | 9. PERSENTASE STATUS TAGIHAN
        |--------------------------------------------------------------------------
        */

        $persentaseLunas = $totalTagihan > 0
            ? round(($tagihanLunas / $totalTagihan) * 100)
            : 0;

        $persentaseTertunda = $totalTagihan > 0
            ? round(($tagihanTertunda / $totalTagihan) * 100)
            : 0;

        $persentaseTerlambat = $totalTagihan > 0
            ? round(($tagihanTerlambat / $totalTagihan) * 100)
            : 0;

        /*
        |--------------------------------------------------------------------------
        | 10. RIWAYAT TRANSAKSI PEMBAYARAN
        |--------------------------------------------------------------------------
        */

        $pembayaran = DB::table('pembayarans')
            ->leftJoin(
                'users',
                'users.id',
                '=',
                'pembayarans.user_id'
            )
            ->leftJoin(
                'tagihans',
                'tagihans.id',
                '=',
                'pembayarans.tagihan_id'
            )
            ->leftJoin(
                'bookings',
                'bookings.id',
                '=',
                DB::raw('COALESCE(pembayarans.booking_id, tagihans.booking_id)')
            )
            ->leftJoin(
                'kamars',
                'kamars.id',
                '=',
                'bookings.kamar_id'
            )
            ->whereRaw(
                'DATE(COALESCE(pembayarans.tanggal_pembayaran, pembayarans.created_at)) BETWEEN ? AND ?',
                [
                    $tanggalMulaiString,
                    $tanggalAkhirString,
                ]
            )
            ->select(
                'pembayarans.id',
                'users.name as nama_penghuni',
                'kamars.nomor_kamar',
                'pembayarans.jenis_pembayaran',
                'pembayarans.metode_pembayaran as metode',
                'pembayarans.jumlah_bayar',
                'pembayarans.status',
                'pembayarans.bukti_pembayaran',
                'pembayarans.tanggal_pembayaran',
                'pembayarans.created_at'
            )
            ->selectRaw(
                'DATE(COALESCE(pembayarans.tanggal_pembayaran, pembayarans.created_at)) as tanggal_laporan'
            )
            ->orderByRaw(
                'COALESCE(pembayarans.tanggal_pembayaran, pembayarans.created_at) DESC'
            )
            ->orderByDesc('pembayarans.id')
            ->limit(200)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 11. DATA GRAFIK PENDAPATAN
        |--------------------------------------------------------------------------
        */

        $dataGrafik = DB::table('pembayarans')
            ->where('status', 'disetujui')
            ->whereIn('jenis_pembayaran', [
                'dp_booking',
                'cicilan_tagihan',
            ])
            ->whereRaw(
                'DATE(COALESCE(tanggal_pembayaran, created_at)) BETWEEN ? AND ?',
                [
                    $tanggalMulaiString,
                    $tanggalAkhirString,
                ]
            )
            ->selectRaw(
                'DATE(COALESCE(tanggal_pembayaran, created_at)) as tanggal'
            )
            ->selectRaw('SUM(jumlah_bayar) as total')
            ->groupByRaw(
                'DATE(COALESCE(tanggal_pembayaran, created_at))'
            )
            ->get();

        $chartData = [];

        if ($bulan === 'all') {
            $namaBulan = [
                'Jan', 'Feb', 'Mar', 'Apr',
                'Mei', 'Jun', 'Jul', 'Agu',
                'Sep', 'Okt', 'Nov', 'Des',
            ];

            $chartLabels = $namaBulan;
            $pendapatanBulanan = array_fill(1, 12, 0);

            foreach ($dataGrafik as $item) {
                $nomorBulan = (int) Carbon::parse($item->tanggal)
                    ->format('n');

                $pendapatanBulanan[$nomorBulan] += (int) $item->total;
            }

            foreach (range(1, 12) as $nomorBulan) {
                $chartData[] = $pendapatanBulanan[$nomorBulan];
            }
        } else {
            $jumlahHari = $tanggalMulai->daysInMonth;

            $chartLabels = range(1, $jumlahHari);
            $pendapatanHarian = array_fill(1, $jumlahHari, 0);

            foreach ($dataGrafik as $item) {
                $nomorHari = (int) Carbon::parse($item->tanggal)
                    ->format('j');

                $pendapatanHarian[$nomorHari] += (int) $item->total;
            }

            foreach ($chartLabels as $hari) {
                $chartData[] = $pendapatanHarian[$hari];
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 12. LABEL PERIODE LAPORAN
        |--------------------------------------------------------------------------
        */

        $periodeLabel = $bulan === 'all'
            ? 'Tahun ' . $tahun
            : Carbon::create($tahun, (int) $bulan, 1)
                ->translatedFormat('F Y');

        /*
        |--------------------------------------------------------------------------
        | 13. KIRIM DATA KE HALAMAN LAPORAN
        |--------------------------------------------------------------------------
        */

        return view('admin.laporan.index', compact(
            'tahun',
            'bulan',
            'periodeLabel',

            'totalTagihan',
            'totalTagihanBelumLunas',
            'tagihanLunas',
            'tagihanTertunda',
            'tagihanTerlambat',

            'totalPendapatan',
            'totalPengeluaranOperasional',
            'totalPengembalianDp',
            'totalPengeluaran',
            'pendapatanBersih',

            'totalPembayaran',
            'jumlahTerverifikasi',
            'pembayaranMenunggu',
            'pembayaranDitolak',

            'totalKamar',
            'kamarTerisi',
            'kamarTersedia',
            'kamarMaintenance',

            'totalPenghuniAktif',

            'persentaseLunas',
            'persentaseTertunda',
            'persentaseTerlambat',

            'pembayaran',

            'chartLabels',
            'chartData'
        ));
    }

    /**
     * Mengambil tagihan berdasarkan tanggal terbit.
     */
    private function ambilDataTagihan(
        string $tanggalMulai,
        string $tanggalAkhir
    ): Collection {
        $pembayaranDisetujui = DB::table('pembayarans')
            ->select('tagihan_id')
            ->selectRaw('SUM(jumlah_bayar) as total_terbayar')
            ->where('status', 'disetujui')
            ->where('jenis_pembayaran', 'cicilan_tagihan')
            ->whereNotNull('tagihan_id')
            ->groupBy('tagihan_id');

        $pembayaranMenunggu = DB::table('pembayarans')
            ->select('tagihan_id')
            ->selectRaw('COUNT(*) as jumlah_menunggu')
            ->where('status', 'menunggu_verifikasi')
            ->where('jenis_pembayaran', 'cicilan_tagihan')
            ->whereNotNull('tagihan_id')
            ->groupBy('tagihan_id');

        return DB::table('tagihans as t')
            ->leftJoinSub($pembayaranDisetujui, 'pd', function ($join) {
                $join->on('pd.tagihan_id', '=', 't.id');
            })
            ->leftJoinSub($pembayaranMenunggu, 'pm', function ($join) {
                $join->on('pm.tagihan_id', '=', 't.id');
            })
            ->whereBetween('t.tanggal_terbit', [
                $tanggalMulai,
                $tanggalAkhir,
            ])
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
            ->map(function ($tagihan) {
                $tagihan->status_tampilan = $this->tentukanStatusTagihan(
                    $tagihan
                );

                return $tagihan;
            });
    }

    /**
     * Menentukan status tagihan.
     */
    private function tentukanStatusTagihan(object $tagihan): string
    {
        $totalKewajiban = (int) $tagihan->jumlah
            + (int) $tagihan->denda;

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
                ->lt(Carbon::today())
        ) {
            return 'terlambat';
        }

        if ($totalTerbayar > 0) {
            return 'dibayar_sebagian';
        }

        return 'belum_dibayar';
    }
}
