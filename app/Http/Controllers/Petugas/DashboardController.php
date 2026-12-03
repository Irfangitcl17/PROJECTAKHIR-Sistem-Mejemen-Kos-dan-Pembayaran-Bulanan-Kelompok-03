<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
<<<<<<< HEAD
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
=======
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
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
    }
}
