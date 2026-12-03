<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\DapurLog;
use App\Models\Facility;
use Illuminate\View\View;

class FasilitasController extends Controller
{
    public function index(): View
    {
        $dapurTerbaru = DapurLog::query()
            ->with('petugas')
            ->latest()
            ->first();

        $riwayatDapur = DapurLog::query()
            ->with('petugas')
            ->latest()
            ->take(5)
            ->get();

        $fasilitasMaster = Facility::query()
            ->orderBy('kategori')
            ->orderBy('nama')
            ->get();

        return view('penghuni.fasilitas', [
            'dapurTerbaru' => $dapurTerbaru,
            'riwayatDapur' => $riwayatDapur,
            'fasilitasMaster' => $fasilitasMaster,
        ]);
    }
}
