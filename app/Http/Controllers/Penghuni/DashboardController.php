<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Models\Booking;
use App\Models\Complaint;
use App\Models\Kamar;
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
        $user = $request->user()->loadMissing('tenantProfile');

        // Sinkronkan tagihan otomatis & hitung denda keterlambatan saat user membuka dashboard.
        $this->tagihanBulananService->terbitkanUntukUser($user);

        // Booking aktif milik user yang sedang login.
        $bookingAktif = Booking::query()
            ->with('kamar')
            ->where('user_id', $user->id)
            ->where('status', 'disetujui')
            ->where(function ($query) {
                $query->whereNull('tanggal_keluar')
                    ->orWhereDate('tanggal_keluar', '>=', today());
            })
            ->latest('tanggal_masuk')
            ->first();

        // Booking menunggu / DP milik user.
        $bookingMenunggu = Booking::query()
            ->with('kamar')
            ->where('user_id', $user->id)
            ->where('status', 'menunggu')
            ->latest('id')
            ->first();

        // Seluruh tagihan milik user.
        $tagihans = Tagihan::query()
            ->with(['booking.kamar', 'pembayarans'])
            ->whereHas('booking', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->orderByDesc('periode')
            ->orderByDesc('id')
            ->get()
            ->map(function (Tagihan $tagihan) {
                $adaMenunggu = $tagihan->pembayarans->contains('status', 'menunggu_verifikasi');
                if (! in_array($tagihan->status, ['lunas', 'menunggu_verifikasi', 'dibatalkan'], true) && ! $adaMenunggu) {
                    $tagihan = $this->kosService->hitungDendaKeterlambatan($tagihan);
                    $tagihan->loadMissing('booking.kamar', 'pembayarans');
                }
                return $tagihan;
            });

        $tagihanBelumLunas = $tagihans->filter(fn (Tagihan $t) => $t->sisa_tagihan > 0);
        $totalSisaTagihan = (int) $tagihanBelumLunas->sum(fn (Tagihan $t) => $t->sisa_tagihan);
        $totalDendaAktif = (int) $tagihanBelumLunas->sum(fn (Tagihan $t) => (int) $t->denda);

        $tagihanBulanIni = $tagihans->firstWhere('periode', now()->format('Y-m'));
        $tagihanUtama = $tagihanBelumLunas->first() ?? $tagihanBulanIni ?? $tagihans->first();

        // Riwayat pembayaran milik user.
        $riwayatPembayaran = $user->pembayarans()
            ->with(['tagihan.booking.kamar', 'booking.kamar', 'verifikator'])
            ->latest('tanggal_pembayaran')
            ->latest('id')
            ->get();

        // Keluhan & pengajuan pemberhentian ngekos milik user.
        $keluhanList = Complaint::query()
            ->with(['kamar', 'petugas'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $pengajuanBerhenti = TerminationRequest::query()
            ->with(['kamar', 'peninjau'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $kamar = $bookingAktif?->kamar;

        $fasilitasKamar = $kamar?->fasilitas ?? [];
        if (! is_array($fasilitasKamar)) {
            $fasilitasKamar = [];
        }

        $kamarsTersedia = Kamar::query()
            ->where('status', 'tersedia')
            ->whereColumn('jumlah_penghuni', '<', 'kapasitas')
            ->orderBy('tipe')
            ->orderBy('nomor_kamar')
            ->get();

        $bankAccounts = BankAccount::query()
            ->where('is_aktif', true)
            ->orderBy('nama_bank')
            ->get();

        return view('penghuni.dashboard', [
            'user' => $user,
            'bookingAktif' => $bookingAktif,
            'bookingMenunggu' => $bookingMenunggu,
            'kamar' => $kamar,
            'kamarsTersedia' => $kamarsTersedia,
            'bankAccounts' => $bankAccounts,
            'tagihans' => $tagihans,
            'tagihanBulanIni' => $tagihanBulanIni,
            'tagihanUtama' => $tagihanUtama,
            'totalSisaTagihan' => $totalSisaTagihan,
            'totalDendaAktif' => $totalDendaAktif,
            'riwayatPembayaran' => $riwayatPembayaran,
            'keluhanList' => $keluhanList,
            'pengajuanBerhenti' => $pengajuanBerhenti,
            'fasilitasKamar' => $fasilitasKamar,
            'unreadNotificationsCount' => $user->unreadNotifications()->count(),
        ]);
    }
}
