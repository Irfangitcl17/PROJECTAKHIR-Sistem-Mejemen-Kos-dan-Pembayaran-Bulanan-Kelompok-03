<?php

namespace App\Http\Controllers;

use App\Models\DapurLog;
use App\Models\Kamar;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $kamars = Kamar::query()
            ->whereIn('tipe', ['single', 'double'])
            ->orderByRaw("CASE WHEN tipe = 'single' THEN 1 ELSE 2 END")
            ->orderBy('nomor_kamar')
            ->get();

        $kamarTersedia = $kamars->filter(function ($kamar) {
            return $kamar->status === 'tersedia'
                && $kamar->jumlah_penghuni < $kamar->kapasitas;
        });

        $totalSingle = $kamarTersedia->where('tipe', 'single')->count();
        $totalDouble = $kamarTersedia->where('tipe', 'double')->count();

        $totalKamar = $kamars->count();
        $totalTersedia = $kamarTersedia->count();
        $totalTerisi = $kamars->where('status', 'terisi')->count();
        $totalBookedDp = $kamars->where('status', 'booked_dp')->count();
        $totalMaintenance = $kamars->where('status', 'maintenance')->count();
        $occupancyPercent = $totalKamar > 0
            ? (int) round((($totalTerisi + $totalBookedDp) / $totalKamar) * 100)
            : 0;

        $dapurTerbaru = Schema::hasTable('dapur_logs')
            ? DapurLog::latest()->first()
            : null;

        // Harga resmi kamar Single dan Double sesuai daftar kamar di database.
        $hargaSingle = (int) ($kamars->where('tipe', 'single')->min('harga') ?: 1500000);
        $hargaDouble = (int) ($kamars->where('tipe', 'double')->min('harga') ?: 2000000);

        return view('home', [
            'kamars' => $kamars,
            'totalSingle' => $totalSingle,
            'totalDouble' => $totalDouble,
            'totalTersedia' => $totalTersedia,
            'totalKamar' => $totalKamar,
            'totalTerisi' => $totalTerisi,
            'totalBookedDp' => $totalBookedDp,
            'totalMaintenance' => $totalMaintenance,
            'occupancyPercent' => $occupancyPercent,
            'dapurTerbaru' => $dapurTerbaru,
            'hargaSingle' => $hargaSingle,
            'hargaDouble' => $hargaDouble,
        ]);
    }
}
