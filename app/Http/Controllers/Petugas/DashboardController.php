<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Complaint;
use App\Models\Contract;
use App\Models\DapurLog;
use App\Models\Kamar;
use App\Models\OccupancyReview;
use App\Models\Pembayaran;
use App\Models\PetugasActivity;
use App\Models\PetugasTask;
use App\Models\Tagihan;
use App\Models\TerminationRequest;
use App\Services\KosBusinessService;
use App\Services\TagihanBulananService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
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

        $hariIni = Carbon::today();
        $awalBulan = Carbon::now()->startOfMonth();
        $awalBulanDepan = Carbon::now()->addMonth()->startOfMonth();

        $kamars = Kamar::orderBy('nomor_kamar')->get();
        $totalKamar = $kamars->count();
        $kamarTersedia = $kamars->where('status', 'tersedia')->count();
        $kamarKosong = $kamarTersedia;
        $kamarTerisi = $kamars->where('status', 'terisi')->count();
        $kamarBookedDp = $kamars->where('status', 'booked_dp')->count();
        $kamarBooked = $kamarBookedDp;
        $kamarMaintenance = $kamars->where('status', 'maintenance')->count();
        $persentaseTerisi = $totalKamar > 0
            ? round(($kamarTerisi / $totalKamar) * 100)
            : 0;

        $totalPenghuni = Booking::where('status', 'disetujui')
            ->whereDate('tanggal_masuk', '<=', $hariIni)
            ->where(function ($query) use ($hariIni) {
                $query->whereNull('tanggal_keluar')
                    ->orWhereDate('tanggal_keluar', '>=', $hariIni);
            })
            ->distinct('user_id')
            ->count('user_id');

        $tagihanBelumDibayar = Tagihan::whereIn('status', [
            'belum_dibayar',
            'menunggu_verifikasi',
            'dibayar_sebagian',
            'terlambat',
        ])->count();

        $pembayaranBulanIniQuery = Pembayaran::where('status', 'disetujui')
            ->whereNotNull('tanggal_verifikasi')
            ->where('tanggal_verifikasi', '>=', $awalBulan)
            ->where('tanggal_verifikasi', '<', $awalBulanDepan);

        $pembayaranBulanIni = (clone $pembayaranBulanIniQuery)->count();
        $nominalPembayaranBulanIni = (clone $pembayaranBulanIniQuery)->sum('jumlah_bayar');

        $aktivitasTerbaru = Schema::hasTable('petugas_activities')
            ? PetugasActivity::query()
                ->latest('created_at')
                ->latest('id')
                ->take(6)
                ->get()
            : collect();

        $penghuniTerbaru = Schema::hasTable('contracts')
            ? Contract::with(['user', 'kamar', 'booking'])
                ->latest('created_at')
                ->latest('id')
                ->take(5)
                ->get()
            : collect();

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

        $tagihans = Tagihan::with(['booking.user', 'booking.kamar', 'contract.user', 'contract.kamar', 'pembayarans'])
            ->orderByDesc('tanggal_terbit')
            ->limit(12)
            ->get()
            ->map(function (Tagihan $t) {
                if (! in_array($t->status, ['lunas', 'menunggu_verifikasi', 'dibatalkan'], true)) {
                    $t = $this->kosService->hitungDendaKeterlambatan($t);
                    $t->loadMissing('booking.user', 'booking.kamar', 'contract.user', 'contract.kamar', 'pembayarans');
                }
                return $t;
            });

        $tagihanTerbaru = $tagihans->take(5);

        $pembayaranMenunggu = Pembayaran::with(['user', 'tagihan.booking.kamar'])
            ->where('status', 'menunggu_verifikasi')
            ->latest()
            ->get();

        $keluhanAktif = Schema::hasTable('complaints')
            ? Complaint::with(['user', 'kamar'])
                ->whereIn('status', ['baru', 'diproses'])
                ->latest()
                ->get()
            : collect();

        $pemberhentianMenunggu = Schema::hasTable('termination_requests')
            ? TerminationRequest::with(['user', 'kamar'])
                ->where('status', 'menunggu')
                ->latest()
                ->get()
            : collect();

        $peninjauanAktif = Schema::hasTable('occupancy_reviews')
            ? OccupancyReview::with(['user', 'kamar'])
                ->whereIn('status_tinjauan', ['perlu_tinjauan', 'sedang_ditinjau'])
                ->latest()
                ->get()
            : collect();

        $dapurTerbaru = Schema::hasTable('dapur_logs')
            ? DapurLog::with('petugas')->latest()->first()
            : null;

        $tugasHariIni = Schema::hasTable('petugas_tasks')
            ? PetugasTask::with('kamar')
                ->whereIn('status', ['terjadwal', 'dikerjakan'])
                ->orderBy('tanggal_tugas')
                ->limit(6)
                ->get()
            : collect();

        return view('petugas.dashboard', [
            'petugas' => $user,
            'kamars' => $kamars,
            'totalKamar' => $totalKamar,
            'totalPenghuni' => $totalPenghuni,
            'tagihanBelumDibayar' => $tagihanBelumDibayar,
            'pembayaranBulanIni' => $pembayaranBulanIni,
            'nominalPembayaranBulanIni' => $nominalPembayaranBulanIni,
            'kamarTersedia' => $kamarTersedia,
            'kamarKosong' => $kamarKosong,
            'kamarTerisi' => $kamarTerisi,
            'kamarBookedDp' => $kamarBookedDp,
            'kamarBooked' => $kamarBooked,
            'kamarMaintenance' => $kamarMaintenance,
            'persentaseTerisi' => $persentaseTerisi,
            'aktivitasTerbaru' => $aktivitasTerbaru,
            'penghuniTerbaru' => $penghuniTerbaru,
            'tagihanTerbaru' => $tagihanTerbaru,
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
