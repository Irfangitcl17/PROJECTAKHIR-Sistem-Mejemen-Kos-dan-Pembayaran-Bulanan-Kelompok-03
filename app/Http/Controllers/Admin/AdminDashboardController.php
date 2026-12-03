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
        $hariIni = Carbon::today();

        // ==========================================
        // STATISTIK KAMAR
        // ==========================================

        $statistikKamar = DB::table('kamars')
            ->select('status')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalKamar = (int) $statistikKamar->sum();

        $kamarTerisi = (int) ($statistikKamar['terisi'] ?? 0);
        $kamarTersedia = (int) ($statistikKamar['tersedia'] ?? 0);
        $kamarMaintenance = (int) ($statistikKamar['maintenance'] ?? 0);

        // ==========================================
        // TOTAL PENGHUNI AKTIF
        // ==========================================

        $totalPenghuni = DB::table('bookings as b')
            ->join('kamars as k', 'k.id', '=', 'b.kamar_id')
            ->where('b.status', 'disetujui')
            ->where('k.status', 'terisi')
            ->whereDate('b.tanggal_masuk', '<=', $hariIni)
            ->where(function ($query) use ($hariIni) {
                $query->whereNull('b.tanggal_keluar')
                    ->orWhereDate('b.tanggal_keluar', '>=', $hariIni);
            })
            ->count('b.id');

        // ==========================================
        // DATA BOOKING
        // ==========================================

        $statistikBooking = DB::table('bookings')
            ->select('status')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalBooking = (int) $statistikBooking->sum();

        $totalBookingMenunggu = (int) (
            $statistikBooking['menunggu'] ?? 0
        );

        $totalBookingDisetujui = (int) (
            $statistikBooking['disetujui'] ?? 0
        );

        $totalBookingDitolak = (int) (
            $statistikBooking['ditolak'] ?? 0
        );

        $totalBookingDibatalkan = (int) (
            $statistikBooking['dibatalkan'] ?? 0
        );

        $totalBookingSelesai = (int) (
            $statistikBooking['selesai'] ?? 0
        );

        // Lima booking terbaru dari seluruh status.
        $bookingTerbaru = DB::table('bookings as b')
            ->join('users as u', 'u.id', '=', 'b.user_id')
            ->join('kamars as k', 'k.id', '=', 'b.kamar_id')
            ->select(
                'b.id',
                'u.name as nama_penghuni',
                'k.nomor_kamar',
                'b.tanggal_booking',
                'b.tanggal_masuk',
                'b.status',
                'b.nominal_dp',
                'b.created_at'
            )
            ->orderByDesc('b.created_at')
            ->limit(5)
            ->get();

        // Lima pengajuan booking yang masih menunggu.
        $bookingMenungguTerbaru = DB::table('bookings as b')
            ->join('users as u', 'u.id', '=', 'b.user_id')
            ->join('kamars as k', 'k.id', '=', 'b.kamar_id')
            ->where('b.status', 'menunggu')
            ->select(
                'b.id',
                'u.name as nama_penghuni',
                'k.nomor_kamar',
                'b.tanggal_booking',
                'b.tanggal_masuk',
                'b.nominal_dp',
                'b.created_at'
            )
            ->orderByDesc('b.created_at')
            ->limit(5)
            ->get();

        // ==========================================
        // DATA TAGIHAN
        // ==========================================

        $dataTagihan = $this->ambilDataTagihan();

        $totalTagihan = $dataTagihan->count();

        // Tagihan lunas dan dibatalkan tidak dihitung
        // sebagai tagihan yang masih harus diselesaikan.
        $totalTagihanBelumLunas = $dataTagihan
            ->whereNotIn('status_tampilan', [
                'lunas',
                'dibatalkan',
            ])
            ->count();

        $totalTagihanTerlambat = $dataTagihan
            ->where('status_tampilan', 'terlambat')
            ->count();

        $totalTagihanMenungguVerifikasi = $dataTagihan
            ->where('status_tampilan', 'menunggu_verifikasi')
            ->count();

        $totalTagihanDibayarSebagian = $dataTagihan
            ->where('status_tampilan', 'dibayar_sebagian')
            ->count();

        $totalTagihanLunas = $dataTagihan
            ->where('status_tampilan', 'lunas')
            ->count();

        // Simpan status hasil perhitungan berdasarkan ID tagihan.
        $statusTagihan = $dataTagihan->keyBy('id');

        // Lima tagihan terbaru.
        $tagihanTerbaru = DB::table('tagihans as t')
            ->join('bookings as b', 'b.id', '=', 't.booking_id')
            ->join('users as u', 'u.id', '=', 'b.user_id')
            ->join('kamars as k', 'k.id', '=', 'b.kamar_id')
            ->select(
                't.id',
                't.nomor_invoice',
                't.booking_id',
                't.periode',
                't.jumlah',
                't.denda',
                't.status',
                't.tanggal_terbit',
                't.tanggal_jatuh_tempo',
                'u.name as nama_penghuni',
                'k.nomor_kamar'
            )
            ->orderByDesc('t.created_at')
            ->limit(5)
            ->get()
            ->map(function ($tagihan) use ($statusTagihan) {
                $data = $statusTagihan->get($tagihan->id);

                $tagihan->status_tampilan = $data
                    ? $data->status_tampilan
                    : $tagihan->status;

                $tagihan->total_kewajiban =
                    (int) $tagihan->jumlah + (int) $tagihan->denda;

                $tagihan->total_terbayar = $data
                    ? (int) $data->total_terbayar
                    : 0;

                $tagihan->sisa_tagihan = max(
                    0,
                    $tagihan->total_kewajiban
                        - $tagihan->total_terbayar
                );

                return $tagihan;
            });

        // ==========================================
        // STATISTIK PEMBAYARAN
        // ==========================================

        $statistikPembayaran = DB::table('pembayarans')
            ->where('status', 'disetujui')
            ->selectRaw('COUNT(*) as total_pembayaran')
            ->selectRaw('COALESCE(SUM(jumlah_bayar), 0) as total_pendapatan')
            ->first();

        $totalPembayaranDiterima = (int) (
            $statistikPembayaran->total_pembayaran ?? 0
        );

        $totalPendapatan = (float) (
            $statistikPembayaran->total_pendapatan ?? 0
        );

        $totalPembayaranMenunggu = DB::table('pembayarans')
            ->where('status', 'menunggu_verifikasi')
            ->count();

        // ==========================================
        // PEMBAYARAN TERBARU
        // ==========================================

        $pembayaranTerbaru = DB::table('pembayarans as p')
            ->join('users as u', 'u.id', '=', 'p.user_id')
            ->leftJoin('tagihans as t', 't.id', '=', 'p.tagihan_id')
            ->leftJoin('bookings as b', 'b.id', '=', 'p.booking_id')
            ->leftJoin('kamars as k', 'k.id', '=', 'b.kamar_id')
            ->select(
                'p.id',
                'u.name as nama_penghuni',
                'k.nomor_kamar',
                't.periode',
                'p.jenis_pembayaran',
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
                    'keterangan' => 'mengajukan booking kamar '
                        . $item->nomor_kamar,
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
                    'keterangan' => 'mengirim pembayaran sebesar Rp'
                        . number_format(
                            $item->jumlah_bayar,
                            0,
                            ',',
                            '.'
                        ),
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
        // DATA GRAFIK
        // ==========================================

        $chart6Bulan = $this->buatDataGrafik(6, $dataTagihan);
        $chart12Bulan = $this->buatDataGrafik(12, $dataTagihan);

        // ==========================================
        // TAMPILKAN DASHBOARD
        // ==========================================

        return view('admin.dashboard', compact(
            'totalKamar',
            'totalPenghuni',
            'totalTagihan',
            'totalTagihanBelumLunas',
            'totalTagihanTerlambat',
            'totalTagihanMenungguVerifikasi',
            'totalTagihanDibayarSebagian',
            'totalTagihanLunas',
            'totalPembayaranDiterima',
            'totalPembayaranMenunggu',
            'totalBooking',
            'totalBookingMenunggu',
            'totalBookingDisetujui',
            'totalBookingDitolak',
            'totalBookingDibatalkan',
            'totalBookingSelesai',
            'kamarTerisi',
            'kamarTersedia',
            'kamarMaintenance',
            'totalPendapatan',
            'bookingTerbaru',
            'bookingMenungguTerbaru',
            'tagihanTerbaru',
            'pembayaranTerbaru',
            'aktivitasTerbaru',
            'chart6Bulan',
            'chart12Bulan'
        ));
    }

    /**
     * Mengambil tagihan beserta total pembayaran yang disetujui
     * dan jumlah pembayaran yang menunggu verifikasi.
     */
    private function ambilDataTagihan(): Collection
    {
        $pembayaranDisetujui = DB::table('pembayarans')
            ->select('tagihan_id')
            ->selectRaw('SUM(jumlah_bayar) as total_terbayar')
            ->where('status', 'disetujui')
            ->whereNotNull('tagihan_id')
            ->groupBy('tagihan_id');

        $pembayaranMenunggu = DB::table('pembayarans')
            ->select('tagihan_id')
            ->selectRaw('COUNT(*) as jumlah_menunggu')
            ->where('status', 'menunggu_verifikasi')
            ->whereNotNull('tagihan_id')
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
                't.booking_id',
                't.periode',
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
     * Menentukan status tagihan berdasarkan pembayaran sebenarnya.
     */
    private function tentukanStatusTagihan(object $tagihan): string
    {
        // Tagihan yang dibatalkan tidak boleh dianggap sebagai
        // tagihan aktif atau tagihan belum lunas.
        if ($tagihan->status === 'dibatalkan') {
            return 'dibatalkan';
        }

        $totalKewajiban = (int) $tagihan->jumlah
            + (int) $tagihan->denda;

        $totalTerbayar = (int) $tagihan->total_terbayar;

        $sisaTagihan = max(
            0,
            $totalKewajiban - $totalTerbayar
        );

        if (
            $totalKewajiban > 0
            && $totalTerbayar >= $totalKewajiban
        ) {
            return 'lunas';
        }

        if ((int) $tagihan->jumlah_menunggu > 0) {
            return 'menunggu_verifikasi';
        }

        if (
            $sisaTagihan > 0
            && !empty($tagihan->tanggal_jatuh_tempo)
            && Carbon::parse($tagihan->tanggal_jatuh_tempo)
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

    /**
     * Membuat data grafik pembayaran dan tagihan.
     */
    private function buatDataGrafik(
        int $jumlahBulan,
        Collection $dataTagihan
    ): array {
        $labels = [];
        $pembayaranLunas = [];
        $tagihanBelumLunas = [];

        $tanggalAwal = Carbon::now()
            ->startOfMonth()
            ->subMonths($jumlahBulan - 1);

        $tanggalAkhir = Carbon::now()->endOfMonth();

        $bulanGrafik = [];

        for ($i = 0; $i < $jumlahBulan; $i++) {
            $tanggal = $tanggalAwal->copy()->addMonths($i);
            $key = $tanggal->format('Y-m');

            $labels[] = $tanggal->format('m/Y');
            $pembayaranLunas[] = 0;
            $tagihanBelumLunas[] = 0;

            $bulanGrafik[$key] = $i;
        }

        // Satu query untuk seluruh pembayaran pada rentang grafik.
        // Mendukung MySQL dan PostgreSQL.
        $driver = DB::connection()->getDriverName();

        $tahunExpression = $driver === 'pgsql'
            ? 'EXTRACT(YEAR FROM tanggal_pembayaran)'
            : 'YEAR(tanggal_pembayaran)';

        $bulanExpression = $driver === 'pgsql'
            ? 'EXTRACT(MONTH FROM tanggal_pembayaran)'
            : 'MONTH(tanggal_pembayaran)';

        $dataPembayaranBulanan = DB::table('pembayarans')
            ->where('status', 'disetujui')
            ->whereNotNull('tanggal_pembayaran')
            ->whereBetween('tanggal_pembayaran', [
                $tanggalAwal->toDateString(),
                $tanggalAkhir->toDateString(),
            ])
            ->selectRaw("$tahunExpression as tahun")
            ->selectRaw("$bulanExpression as bulan")
            ->selectRaw('COUNT(*) as total')
            ->groupByRaw("$tahunExpression, $bulanExpression")
            ->get();

        // Memasukkan hasil query pembayaran ke grafik.
        foreach ($dataPembayaranBulanan as $item) {
            $key = sprintf(
                '%04d-%02d',
                (int) $item->tahun,
                (int) $item->bulan
            );

            if (isset($bulanGrafik[$key])) {
                $index = $bulanGrafik[$key];

                $pembayaranLunas[$index] = (int) $item->total;
            }
        }

        // Hitung tagihan yang belum lunas berdasarkan tanggal terbit.
        foreach ($dataTagihan as $tagihan) {
            if (
                empty($tagihan->tanggal_terbit)
                || in_array(
                    $tagihan->status_tampilan,
                    ['lunas', 'dibatalkan'],
                    true
                )
            ) {
                continue;
            }

            $tanggalTerbit = Carbon::parse(
                $tagihan->tanggal_terbit
            );

            $key = $tanggalTerbit->format('Y-m');

            if (isset($bulanGrafik[$key])) {
                $index = $bulanGrafik[$key];

                $tagihanBelumLunas[$index]++;
            }
        }

        return [
            'labels' => $labels,
            'pembayaran' => $pembayaranLunas,
            'tagihan' => $tagihanBelumLunas,
        ];
    }
}
