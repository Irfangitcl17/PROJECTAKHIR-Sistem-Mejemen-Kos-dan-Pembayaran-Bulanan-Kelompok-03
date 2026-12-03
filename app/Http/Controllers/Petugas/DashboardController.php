<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Complaint;
use App\Models\DapurLog;
use App\Models\Kamar;
use App\Models\OccupancyReview;
use App\Models\Pembayaran;
use App\Models\PetugasTask;
use App\Models\Tagihan;
use App\Models\TerminationRequest;
use App\Services\KosBusinessService;
use App\Services\TagihanBulananService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected TagihanBulananService $tagihanBulananService,
        protected KosBusinessService $kosService
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $this->tagihanBulananService->terbitkanSemua();

        $kamars = Kamar::orderBy('nomor_kamar')->get();
        $totalKamar = $kamars->count();
        $kamarTersedia = $kamars->where('status', 'tersedia')->count();
        $kamarTerisi = $kamars->where('status', 'terisi')->count();
        $kamarBookedDp = $kamars->where('status', 'booked_dp')->count();
        $kamarMaintenance = $kamars->where('status', 'maintenance')->count();

        $penghuniAktif = Booking::with(['user', 'kamar'])
            ->where('status', 'disetujui')
            ->latest('tanggal_masuk')
            ->get();

        $dpMenungguPenempatan = Booking::with(['user', 'kamar'])
            ->where('status', 'menunggu')
            ->orderBy('tanggal_masuk')
            ->get();

        $dpLewatJadwal = $dpMenungguPenempatan->filter(
            fn (Booking $b) => $b->tanggal_masuk && $b->tanggal_masuk->lt(today())
        );

        $tagihans = Tagihan::with(['booking.user', 'booking.kamar', 'pembayarans'])
            ->orderByDesc('tanggal_terbit')
            ->limit(12)
            ->get()
            ->map(function (Tagihan $t) {
                if (! in_array($t->status, ['lunas', 'menunggu_verifikasi', 'dibatalkan'], true)) {
                    $t = $this->kosService->hitungDendaKeterlambatan($t);
                    $t->loadMissing('booking.user', 'booking.kamar', 'pembayarans');
                }
                return $t;
            });

        $pembayaranMenunggu = Pembayaran::with(['user', 'tagihan.booking.kamar'])
            ->where('status', 'menunggu_verifikasi')
            ->latest()
            ->get();

        $keluhanAktif = Complaint::with(['user', 'kamar'])
            ->whereIn('status', ['baru', 'diproses'])
            ->latest()
            ->get();

        $pemberhentianMenunggu = TerminationRequest::with(['user', 'kamar'])
            ->where('status', 'menunggu')
            ->latest()
            ->get();

        $peninjauanAktif = OccupancyReview::with(['user', 'kamar'])
            ->whereIn('status_tinjauan', ['perlu_tinjauan', 'sedang_ditinjau'])
            ->latest()
            ->get();

        $dapurTerbaru = DapurLog::with('petugas')->latest()->first();

        $tugasHariIni = PetugasTask::with('kamar')
            ->whereIn('status', ['terjadwal', 'dikerjakan'])
            ->orderBy('tanggal_tugas')
            ->limit(6)
            ->get();

        return view('petugas.dashboard', [
            'petugas' => $user,
            'kamars' => $kamars,
            'totalKamar' => $totalKamar,
            'kamarTersedia' => $kamarTersedia,
            'kamarTerisi' => $kamarTerisi,
            'kamarBookedDp' => $kamarBookedDp,
            'kamarMaintenance' => $kamarMaintenance,
            'penghuniAktif' => $penghuniAktif,
            'dpMenungguPenempatan' => $dpMenungguPenempatan,
            'dpLewatJadwal' => $dpLewatJadwal,
            'tagihans' => $tagihans,
            'pembayaranMenunggu' => $pembayaranMenunggu,
            'keluhanAktif' => $keluhanAktif,
            'pemberhentianMenunggu' => $pemberhentianMenunggu,
            'peninjauanAktif' => $peninjauanAktif,
            'dapurTerbaru' => $dapurTerbaru,
            'tugasHariIni' => $tugasHariIni,
        ]);
    }
}
