<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Models\Booking;
<<<<<<< HEAD
use App\Models\Complaint;
use App\Models\Kamar;
=======
use App\Models\Contract;
use App\Models\ContractExtension;
use App\Models\ContractTermination;
use App\Models\Kamar;
use App\Models\Pembayaran;
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
use App\Models\Tagihan;
use App\Models\TerminationRequest;
use App\Services\KosBusinessService;
use App\Services\TagihanBulananService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected TagihanBulananService $tagihanBulananService,
        protected KosBusinessService $kosService
    ) {}

    public function index(Request $request): View
    {
<<<<<<< HEAD
        $user = $request->user()->loadMissing('tenantProfile');

        // Sinkronkan tagihan otomatis & hitung denda keterlambatan saat user membuka dashboard.
        $this->tagihanBulananService->terbitkanUntukUser($user);

        // Booking aktif milik user yang sedang login.
        $bookingAktif = Booking::query()
            ->with('kamar')
=======
        $user = $request->user();
        $hariIni = Carbon::today();

        /*
        |--------------------------------------------------------------------------
        | 1. DATA BOOKING PENGHUNI
        |--------------------------------------------------------------------------
        */

        $daftarBooking = Booking::query()
            ->with(['kamar', 'contract'])
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
            ->where('user_id', $user->id)
            ->where('status', 'disetujui')
            ->latest('tanggal_masuk')
            ->latest('id')
            ->get();

        $bookingAktif = $daftarBooking->first(
            function ($booking) use ($hariIni) {
                $tanggalMulai = $booking->contract?->tanggal_mulai
                    ?? $booking->tanggal_masuk;

                $tanggalAkhir = $booking->contract?->tanggal_akhir
                    ?? $booking->tanggal_keluar;

                if (!$tanggalMulai) {
                    return false;
                }

                $mulai = Carbon::parse($tanggalMulai)->startOfDay();

                $akhir = $tanggalAkhir
                    ? Carbon::parse($tanggalAkhir)->endOfDay()
                    : null;

                return $mulai->lte($hariIni)
                    && (!$akhir || $akhir->gte($hariIni));
            }
        );

        $bookingTerakhir = $bookingAktif
            ?? $daftarBooking->first();

        $bookingMenunggu = Booking::query()
            ->with('kamar')
            ->where('user_id', $user->id)
            ->where('status', 'menunggu')
            ->latest('id')
            ->first();

        $kamar = $bookingAktif?->kamar;

        /*
        |--------------------------------------------------------------------------
        | 2. FASILITAS KAMAR
        |--------------------------------------------------------------------------
        */

        $fasilitasKamar = $kamar?->fasilitas ?? [];

        if (!is_array($fasilitasKamar)) {
            $fasilitasKamar = [];
        }

        /*
        |--------------------------------------------------------------------------
        | 3. REKOMENDASI KAMAR TERSEDIA
        |--------------------------------------------------------------------------
        */

        $kamarsTersedia = Kamar::query()
            ->select([
                'id',
                'nomor_kamar',
                'lantai',
                'tipe',
                'harga',
                'kapasitas',
                'jumlah_penghuni',
                'jenis_kamar_mandi',
                'foto',
                'deskripsi',
                'fasilitas',
                'status',
            ])
            ->where('status', 'tersedia')
            ->whereColumn('jumlah_penghuni', '<', 'kapasitas')
            ->orderBy('tipe')
            ->orderBy('nomor_kamar')
            ->take(2)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 4. KONTRAK PENGHUNI
        |--------------------------------------------------------------------------
        */

        $kontrakPenghuni = Contract::query()
            ->with(['kamar', 'booking'])
            ->where('user_id', $user->id)
            ->where('status', 'aktif')
            ->orderByDesc('tanggal_akhir')
            ->orderByDesc('id')
            ->first();

        /*
        |--------------------------------------------------------------------------
        | 5. RIWAYAT PERPANJANGAN KONTRAK
        |--------------------------------------------------------------------------
        */

        $riwayatPerpanjangan = ContractExtension::query()
            ->with([
                'contract.kamar',
                'diprosesOleh',
            ])
            ->where('user_id', $user->id)
            ->latest('created_at')
            ->latest('id')
            ->take(10)
            ->get();

        $pengajuanPerpanjanganMenunggu = false;

        if ($kontrakPenghuni) {
            $pengajuanPerpanjanganMenunggu =
                ContractExtension::query()
                    ->where('contract_id', $kontrakPenghuni->id)
                    ->where('user_id', $user->id)
                    ->where('status', 'menunggu')
                    ->exists();
        }

        /*
        |--------------------------------------------------------------------------
        | 6. RIWAYAT PEMBERHENTIAN KONTRAK
        |--------------------------------------------------------------------------
        */

        $riwayatPemberhentian = ContractTermination::query()
            ->with([
                'contract.kamar',
                'diprosesOleh',
            ])
            ->where('user_id', $user->id)
            ->latest('created_at')
            ->latest('id')
            ->take(10)
            ->get();

        $pengajuanPemberhentianMenunggu = false;

        if ($kontrakPenghuni) {
            $pengajuanPemberhentianMenunggu =
                ContractTermination::query()
                    ->where('contract_id', $kontrakPenghuni->id)
                    ->where('user_id', $user->id)
                    ->whereIn('status', [
                        'menunggu',
                        'disetujui',
                    ])
                    ->exists();
        }

        /*
        |--------------------------------------------------------------------------
        | 7. HAK PENGAJUAN PENGHUNI
        |--------------------------------------------------------------------------
        |
        | Perpanjangan dan pemberhentian tidak dapat diajukan
        | secara bersamaan.
        |
        */

        $bisaAjukanPerpanjangan = $kontrakPenghuni !== null
            && !$pengajuanPerpanjanganMenunggu
            && !$pengajuanPemberhentianMenunggu;

        $bisaAjukanPemberhentian = $kontrakPenghuni !== null
            && !$pengajuanPemberhentianMenunggu
            && !$pengajuanPerpanjanganMenunggu;

        /*
        |--------------------------------------------------------------------------
        | 8. TAGIHAN PENGHUNI
        |--------------------------------------------------------------------------
        */

<<<<<<< HEAD
        // Booking menunggu / DP milik user.
        $bookingMenunggu = Booking::query()
            ->with('kamar')
            ->where('user_id', $user->id)
            ->where('status', 'menunggu')
            ->latest('id')
            ->first();

        // Seluruh tagihan milik user.
=======
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
        $tagihans = Tagihan::query()
            ->with([
                'booking.kamar',
                'contract.kamar',
                'pembayarans',
            ])
            ->where(function ($query) use ($user) {
                $query->whereHas(
                    'booking',
                    function ($bookingQuery) use ($user) {
                        $bookingQuery->where('user_id', $user->id);
                    }
                )->orWhereHas(
                    'contract',
                    function ($contractQuery) use ($user) {
                        $contractQuery->where('user_id', $user->id);
                    }
                );
            })
            ->orderByDesc('periode')
            ->orderByDesc('id')
<<<<<<< HEAD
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
=======
            ->get();

        $tagihanBulanIni = $tagihans->firstWhere(
            'periode',
            now()->format('Y-m')
        );

        $tagihanUtama = $tagihanBulanIni
            ?? $tagihans->first();

        /*
        |--------------------------------------------------------------------------
        | 9. RIWAYAT PEMBAYARAN
        |--------------------------------------------------------------------------
        */

        $queryPembayaranPenghuni = function () use ($user) {
            return Pembayaran::query()
                ->where(function ($query) use ($user) {
                    $query->where('user_id', $user->id)
                        ->orWhereHas(
                            'booking',
                            function ($bookingQuery) use ($user) {
                                $bookingQuery->where(
                                    'user_id',
                                    $user->id
                                );
                            }
                        )
                        ->orWhereHas(
                            'tagihan.booking',
                            function ($bookingQuery) use ($user) {
                                $bookingQuery->where(
                                    'user_id',
                                    $user->id
                                );
                            }
                        )
                        ->orWhereHas(
                            'tagihan.contract',
                            function ($contractQuery) use ($user) {
                                $contractQuery->where(
                                    'user_id',
                                    $user->id
                                );
                            }
                        );
                });
        };

        // Hitung seluruh pembayaran yang menunggu verifikasi.
        $jumlahPembayaranMenunggu = (clone $queryPembayaranPenghuni())
            ->where('status', 'menunggu_verifikasi')
            ->count();

        // Tampilkan maksimal 8 pembayaran terbaru.
        $riwayatPembayaran = $queryPembayaranPenghuni()
            ->with([
                'tagihan',
                'booking.kamar',
                'tagihan.booking.kamar',
                'verifikator',
            ])
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
            ->latest('tanggal_pembayaran')
            ->latest('id')
            ->take(8)
            ->get();

<<<<<<< HEAD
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
=======
        /*
        |--------------------------------------------------------------------------
        | 10. STATISTIK TAGIHAN
        |--------------------------------------------------------------------------
        */

        $jumlahTagihanBelumLunas = $tagihans
            ->filter(function ($tagihan) {
                return in_array(
                    $tagihan->status,
                    [
                        'belum_dibayar',
                        'menunggu_verifikasi',
                        'dibayar_sebagian',
                        'terlambat',
                    ],
                    true
                );
            })
            ->count();

        /*
        |--------------------------------------------------------------------------
        | 11. KIRIM DATA KE DASHBOARD
        |--------------------------------------------------------------------------
        */
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e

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

            // Booking
            'bookingAktif' => $bookingAktif,
<<<<<<< HEAD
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
=======
            'bookingTerakhir' => $bookingTerakhir,
            'bookingMenunggu' => $bookingMenunggu,

            // Kamar
            'kamar' => $kamar,
            'fasilitasKamar' => $fasilitasKamar,
            'kamarsTersedia' => $kamarsTersedia,

            // Kontrak
            'kontrakPenghuni' => $kontrakPenghuni,

            // Perpanjangan
            'riwayatPerpanjangan' => $riwayatPerpanjangan,
            'pengajuanPerpanjanganMenunggu' =>
                $pengajuanPerpanjanganMenunggu,
            'bisaAjukanPerpanjangan' =>
                $bisaAjukanPerpanjangan,

            // Pemberhentian
            'riwayatPemberhentian' => $riwayatPemberhentian,
            'pengajuanPemberhentianMenunggu' =>
                $pengajuanPemberhentianMenunggu,
            'bisaAjukanPemberhentian' =>
                $bisaAjukanPemberhentian,

            // Tagihan
            'tagihans' => $tagihans,
            'tagihanBulanIni' => $tagihanBulanIni,
            'tagihanUtama' => $tagihanUtama,

            // Pembayaran
            'riwayatPembayaran' => $riwayatPembayaran,

            // Statistik
            'jumlahTagihanBelumLunas' =>
                $jumlahTagihanBelumLunas,
            'jumlahPembayaranMenunggu' =>
                $jumlahPembayaranMenunggu,
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
        ]);
    }
}
