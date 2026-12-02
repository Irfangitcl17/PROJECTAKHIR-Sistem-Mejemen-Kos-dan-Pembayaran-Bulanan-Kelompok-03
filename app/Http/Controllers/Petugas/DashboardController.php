<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Contract;
use App\Models\Booking;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use App\Models\PetugasActivity;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard petugas dengan data asli database.
     */
    public function index()
    {
        $hariIni = Carbon::today();

        $awalBulan = Carbon::now()->startOfMonth();

        $awalBulanDepan = Carbon::now()->addMonth()->startOfMonth();

        /*
        |--------------------------------------------------------------------------
        | 1. STATISTIK KAMAR
        |--------------------------------------------------------------------------
        */

        $totalKamar = Kamar::count();

        $kamarTerisi = Kamar::where('status', 'terisi')
            ->count();

        $kamarKosong = Kamar::where('status', 'tersedia')
            ->count();

        $kamarMaintenance = Kamar::where('status', 'maintenance')
            ->count();

        $kamarBooked = Kamar::where('status', 'booked_dp')
            ->count();

        $persentaseTerisi = $totalKamar > 0
            ? round(($kamarTerisi / $totalKamar) * 100)
            : 0;


        /*
        |--------------------------------------------------------------------------
        | 2. TOTAL PENGHUNI AKTIF
        |--------------------------------------------------------------------------
        | Menggunakan booking karena tabel contracts masih kosong.
        */

        $totalPenghuni = Booking::where('status', 'disetujui')
            ->whereDate('tanggal_masuk', '<=', $hariIni)
            ->where(function ($query) use ($hariIni) {
                $query->whereNull('tanggal_keluar')
                    ->orWhereDate('tanggal_keluar', '>=', $hariIni);
            })
            ->distinct('user_id')
            ->count('user_id');


        /*
        |--------------------------------------------------------------------------
        | 3. TAGIHAN BELUM LUNAS
        |--------------------------------------------------------------------------
        */

        $tagihanBelumDibayar = Tagihan::whereIn('status', [
            'belum_dibayar',
            'menunggu_verifikasi',
            'dibayar_sebagian',
            'terlambat',
        ])->count();


        /*
        |--------------------------------------------------------------------------
        | 4. PEMBAYARAN DITERIMA BULAN INI
        |--------------------------------------------------------------------------
        | Menggunakan tanggal_verifikasi karena pembayaran dihitung
        | berdasarkan kapan petugas menyetujui pembayaran.
        */

        $pembayaranBulanIniQuery = Pembayaran::where('status', 'disetujui')
            ->whereNotNull('tanggal_verifikasi')
            ->where('tanggal_verifikasi', '>=', $awalBulan)
            ->where('tanggal_verifikasi', '<', $awalBulanDepan);

        // Jumlah transaksi yang disetujui bulan ini.
        $pembayaranBulanIni = (clone $pembayaranBulanIniQuery)
            ->count();

        // Total nominal uang dari pembayaran yang disetujui bulan ini.
        $nominalPembayaranBulanIni = (clone $pembayaranBulanIniQuery)
            ->sum('jumlah_bayar');


        /*
        |--------------------------------------------------------------------------
        | 5. AKTIVITAS TERBARU
        |--------------------------------------------------------------------------
        */

        $aktivitasTerbaru = PetugasActivity::query()
            ->latest('created_at')
            ->latest('id')
            ->take(6)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | 6. PENGHUNI TERBARU
        |--------------------------------------------------------------------------
        */

        $penghuniTerbaru = Contract::with([
                'user',
                'kamar',
                'booking',
            ])
            ->latest('created_at')
            ->latest('id')
            ->take(5)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | 7. TAGIHAN TERBARU
        |--------------------------------------------------------------------------
        */

        $tagihanTerbaru = Tagihan::with([
                'contract.user',
                'contract.kamar',
                'booking.user',
                'booking.kamar',
            ])
            ->whereIn('status', [
                'belum_dibayar',
                'menunggu_verifikasi',
                'dibayar_sebagian',
                'terlambat',
                'lunas',
            ])
            ->latest('created_at')
            ->latest('id')
            ->take(5)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | 8. KIRIM DATA KE HALAMAN DASHBOARD
        |--------------------------------------------------------------------------
        */

        return view('petugas.dashboard', compact(
            'totalKamar',
            'totalPenghuni',
            'tagihanBelumDibayar',
            'pembayaranBulanIni',
            'nominalPembayaranBulanIni',

            'kamarTerisi',
            'kamarKosong',
            'kamarMaintenance',
            'kamarBooked',
            'persentaseTerisi',

            'aktivitasTerbaru',
            'penghuniTerbaru',
            'tagihanTerbaru'
        ));
    }
}
