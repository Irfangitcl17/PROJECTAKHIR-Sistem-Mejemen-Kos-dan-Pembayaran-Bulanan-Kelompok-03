<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Models\Booking;
use App\Models\Complaint;
use App\Models\Contract;
use App\Models\ContractExtension;
use App\Models\ContractTermination;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\TerminationRequest;
use App\Services\KosBusinessService;
use App\Services\MidtransService;
use App\Services\TagihanBulananService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected TagihanBulananService $tagihanBulananService,
        protected KosBusinessService $kosService,
        protected MidtransService $midtransService
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user()->loadMissing('tenantProfile');

        // Sinkronkan tagihan otomatis & status Midtrans yang masih menunggu saat user membuka dashboard.
        $this->tagihanBulananService->terbitkanUntukUser($user);

        if ($this->midtransService->isConfigured()) {
            $pendingMidtrans = Pembayaran::query()
                ->where('user_id', $user->id)
                ->where('metode_pembayaran', 'midtrans')
                ->where('status', 'menunggu_verifikasi')
                ->whereNotNull('referensi_gateway')
                ->latest('id')
                ->take(3)
                ->get();

            foreach ($pendingMidtrans as $pending) {
                try {
                    $this->midtransService->syncStatusByOrderId($pending->referensi_gateway);
                } catch (\Throwable) {
                    // Abaikan jika gagal koneksi
                }
            }
        }

        // Booking aktif milik user yang sedang login.
        $bookingAktif = Booking::query()
            ->with(['kamar', 'contract'])
            ->where('user_id', $user->id)
            ->where('status', 'disetujui')
            ->where(function ($query) {
                $query->whereNull('tanggal_keluar')
                    ->orWhereDate('tanggal_keluar', '>=', today());
            })
            ->latest('tanggal_masuk')
            ->first();

        $bookingTerakhir = $bookingAktif ?? Booking::query()
            ->with(['kamar', 'contract'])
            ->where('user_id', $user->id)
            ->where('status', 'disetujui')
            ->latest('tanggal_masuk')
            ->latest('id')
            ->first();

        // Booking menunggu / DP milik user.
        $bookingMenunggu = Booking::query()
            ->with('kamar')
            ->where('user_id', $user->id)
            ->where('status', 'menunggu')
            ->latest('id')
            ->first();

        // Kontrak aktif, perpanjangan & pemberhentian kontrak (untuk view terbaru).
        $kontrakPenghuni = Schema::hasTable('contracts')
            ? Contract::query()
                ->with(['kamar', 'booking'])
                ->where('user_id', $user->id)
                ->where('status', 'aktif')
                ->orderByDesc('tanggal_akhir')
                ->orderByDesc('id')
                ->first()
            : null;

        if (! $kontrakPenghuni && $bookingAktif && Schema::hasTable('contracts')) {
            $kontrakPenghuni = $this->kosService->ensureActiveContractForBooking($bookingAktif);
            $kontrakPenghuni?->loadMissing(['kamar', 'booking']);
        }

        $riwayatPerpanjangan = Schema::hasTable('contract_extensions')
            ? ContractExtension::query()
                ->with(['contract.kamar', 'diprosesOleh'])
                ->where('user_id', $user->id)
                ->latest('created_at')
                ->latest('id')
                ->take(10)
                ->get()
            : collect();

        $pengajuanPerpanjanganMenunggu = ($kontrakPenghuni && Schema::hasTable('contract_extensions'))
            ? ContractExtension::query()
                ->where('contract_id', $kontrakPenghuni->id)
                ->where('user_id', $user->id)
                ->where('status', 'menunggu')
                ->exists()
            : false;

        $pengajuanPerpanjanganDisetujuiTerbaru = ($kontrakPenghuni && Schema::hasTable('contract_extensions'))
            ? ContractExtension::query()
                ->where('contract_id', $kontrakPenghuni->id)
                ->where('user_id', $user->id)
                ->where('status', 'disetujui')
                ->latest('diproses_at')
                ->latest('id')
                ->first()
            : null;

        $riwayatPemberhentian = Schema::hasTable('contract_terminations')
            ? ContractTermination::query()
                ->with(['contract.kamar', 'diprosesOleh'])
                ->where('user_id', $user->id)
                ->latest('created_at')
                ->latest('id')
                ->take(10)
                ->get()
            : collect();

        $pengajuanPemberhentianMenunggu = ($kontrakPenghuni && Schema::hasTable('contract_terminations'))
            ? ContractTermination::query()
                ->where('contract_id', $kontrakPenghuni->id)
                ->where('user_id', $user->id)
                ->whereIn('status', ['menunggu', 'disetujui'])
                ->exists()
            : false;

        $pengajuanPemberhentianDisetujui = ($kontrakPenghuni && Schema::hasTable('contract_terminations'))
            ? ContractTermination::query()
                ->where('contract_id', $kontrakPenghuni->id)
                ->where('user_id', $user->id)
                ->where('status', 'disetujui')
                ->latest('diproses_at')
                ->latest('id')
                ->first()
            : null;

        $bisaAjukanPerpanjangan = $kontrakPenghuni !== null
            && ! $pengajuanPerpanjanganMenunggu
            && ! $pengajuanPemberhentianMenunggu
            && $pengajuanPemberhentianDisetujui === null;

        $bisaAjukanPemberhentian = $kontrakPenghuni !== null
            && ! $pengajuanPemberhentianMenunggu
            && $pengajuanPemberhentianDisetujui === null
            && ! $pengajuanPerpanjanganMenunggu;

        // Seluruh tagihan aktif/valid milik user (kecuali yang dibatalkan / booking dibatalkan/ditolak).
        $tagihans = Tagihan::query()
            ->with(['booking.kamar', 'contract.kamar', 'pembayarans'])
            ->where('status', '!=', 'dibatalkan')
            ->where(function ($query) use ($user) {
                $query->whereHas('booking', function ($bookingQuery) use ($user) {
                    $bookingQuery->where('user_id', $user->id)
                        ->whereNotIn('status', ['dibatalkan', 'ditolak']);
                })->orWhereHas('contract', function ($contractQuery) use ($user) {
                    $contractQuery->where('user_id', $user->id);
                });
            })
            ->orderByDesc('periode')
            ->orderByDesc('id')
            ->get()
            ->map(function (Tagihan $tagihan) {
                $adaMenunggu = $tagihan->pembayarans->contains('status', 'menunggu_verifikasi');
                if (! in_array($tagihan->status, ['lunas', 'menunggu_verifikasi', 'dibatalkan'], true) && ! $adaMenunggu) {
                    $tagihan = $this->kosService->hitungDendaKeterlambatan($tagihan);
                    $tagihan->loadMissing('booking.kamar', 'contract.kamar', 'pembayarans');
                }
                return $tagihan;
            });

        $tagihanBelumLunas = $tagihans->filter(fn (Tagihan $t) => $t->sisa_tagihan > 0);
        $totalSisaTagihan = (int) $tagihanBelumLunas->sum(fn (Tagihan $t) => $t->sisa_tagihan);
        $totalDendaAktif = (int) $tagihanBelumLunas->sum(fn (Tagihan $t) => (int) $t->denda);

        $jumlahTagihanBelumLunas = $tagihans
            ->filter(fn (Tagihan $tagihan) => in_array(
                $tagihan->status,
                ['belum_dibayar', 'menunggu_verifikasi', 'dibayar_sebagian', 'terlambat'],
                true
            ))
            ->count();

        $tagihanBulanIni = $tagihans->firstWhere('periode', now()->format('Y-m'));
        $tagihanUtama = $tagihanBelumLunas->first() ?? $tagihanBulanIni ?? $tagihans->first();

        // Riwayat pembayaran milik user.
        $riwayatPembayaran = $user->pembayarans()
            ->with(['tagihan.booking.kamar', 'booking.kamar', 'verifikator'])
            ->latest('tanggal_pembayaran')
            ->latest('id')
            ->get();

        $jumlahPembayaranMenunggu = $riwayatPembayaran
            ->where('status', 'menunggu_verifikasi')
            ->count();

        // Keluhan & pengajuan pemberhentian ngekos milik user.
        $keluhanList = Schema::hasTable('complaints')
            ? Complaint::query()
                ->with(['kamar', 'petugas'])
                ->where('user_id', $user->id)
                ->latest()
                ->get()
            : collect();

        $pengajuanBerhenti = Schema::hasTable('termination_requests')
            ? TerminationRequest::query()
                ->with(['kamar', 'peninjau'])
                ->where('user_id', $user->id)
                ->latest()
                ->get()
            : collect();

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

        $bankAccounts = Schema::hasTable('bank_accounts')
            ? BankAccount::query()
                ->where('is_aktif', true)
                ->orderBy('nama_bank')
                ->get()
            : collect();

        return view('penghuni.dashboard', [
            'user' => $user,
            'bookingAktif' => $bookingAktif,
            'bookingTerakhir' => $bookingTerakhir,
            'bookingMenunggu' => $bookingMenunggu,
            'kamar' => $kamar,
            'kamarsTersedia' => $kamarsTersedia,
            'bankAccounts' => $bankAccounts,
            'kontrakPenghuni' => $kontrakPenghuni,
            'riwayatPerpanjangan' => $riwayatPerpanjangan,
            'pengajuanPerpanjanganMenunggu' => $pengajuanPerpanjanganMenunggu,
            'pengajuanPerpanjanganDisetujuiTerbaru' => $pengajuanPerpanjanganDisetujuiTerbaru,
            'bisaAjukanPerpanjangan' => $bisaAjukanPerpanjangan,
            'riwayatPemberhentian' => $riwayatPemberhentian,
            'pengajuanPemberhentianMenunggu' => $pengajuanPemberhentianMenunggu,
            'pengajuanPemberhentianDisetujui' => $pengajuanPemberhentianDisetujui,
            'bisaAjukanPemberhentian' => $bisaAjukanPemberhentian,
            'tagihans' => $tagihans,
            'tagihanBulanIni' => $tagihanBulanIni,
            'tagihanUtama' => $tagihanUtama,
            'totalSisaTagihan' => $totalSisaTagihan,
            'totalDendaAktif' => $totalDendaAktif,
            'jumlahTagihanBelumLunas' => $jumlahTagihanBelumLunas,
            'jumlahPembayaranMenunggu' => $jumlahPembayaranMenunggu,
            'riwayatPembayaran' => $riwayatPembayaran,
            'keluhanList' => $keluhanList,
            'pengajuanBerhenti' => $pengajuanBerhenti,
            'fasilitasKamar' => $fasilitasKamar,
            'unreadNotificationsCount' => $user->unreadNotifications()->count(),
        ]);
    }
}
