<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Contract;
use App\Models\ContractExtension;
use App\Models\ContractTermination;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $hariIni = Carbon::today();

        /*
        |--------------------------------------------------------------------------
        | 1. DATA BOOKING PENGHUNI
        |--------------------------------------------------------------------------
        */

        $daftarBooking = Booking::query()
            ->with(['kamar', 'contract'])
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

        // Sinkronisasi otomatis kontrak aktif bagi penghuni yang sudah memiliki booking disetujui
        // agar fitur Perpanjangan Masa Sewa & Pembatalan Kontrak langsung siap digunakan.
        if (!$kontrakPenghuni && $bookingAktif && $bookingAktif->kamar) {
            $tanggalMulai = $bookingAktif->tanggal_masuk
                ? Carbon::parse($bookingAktif->tanggal_masuk)
                : today();
            $durasiBulan = max(1, (int) ($bookingAktif->durasi_sewa_bulan ?? 1));
            $tanggalAkhir = $bookingAktif->tanggal_keluar
                ? Carbon::parse($bookingAktif->tanggal_keluar)
                : $tanggalMulai->copy()->addMonths($durasiBulan);

            $kontrakPenghuni = Contract::firstOrCreate(
                ['booking_id' => $bookingAktif->id],
                [
                    'user_id' => $user->id,
                    'kamar_id' => $bookingAktif->kamar_id,
                    'tanggal_mulai' => $tanggalMulai->toDateString(),
                    'tanggal_akhir' => $tanggalAkhir->toDateString(),
                    'harga_sewa' => (int) $bookingAktif->kamar->harga,
                    'durasi_bulan' => $durasiBulan,
                    'skema_pembayaran' => $bookingAktif->skema_pembayaran ?? 'bulanan',
                    'siklus_tagihan' => 'bulanan',
                    'status' => 'aktif',
                ]
            );

            $kontrakPenghuni->loadMissing(['kamar', 'booking']);
        }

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
        $pengajuanPerpanjanganDisetujuiTerbaru = null;

        if ($kontrakPenghuni) {
            $pengajuanPerpanjanganMenunggu =
                ContractExtension::query()
                    ->where('contract_id', $kontrakPenghuni->id)
                    ->where('user_id', $user->id)
                    ->where('status', 'menunggu')
                    ->exists();

            $pengajuanPerpanjanganDisetujuiTerbaru =
                ContractExtension::query()
                    ->where('contract_id', $kontrakPenghuni->id)
                    ->where('user_id', $user->id)
                    ->where('status', 'disetujui')
                    ->latest('diproses_at')
                    ->latest('id')
                    ->first();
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
        $pengajuanPemberhentianDisetujui = null;

        if ($kontrakPenghuni) {
            $pengajuanPemberhentianMenunggu =
                ContractTermination::query()
                    ->where('contract_id', $kontrakPenghuni->id)
                    ->where('user_id', $user->id)
                    ->where('status', 'menunggu')
                    ->exists();

            $pengajuanPemberhentianDisetujui =
                ContractTermination::query()
                    ->where('contract_id', $kontrakPenghuni->id)
                    ->where('user_id', $user->id)
                    ->where('status', 'disetujui')
                    ->latest('diproses_at')
                    ->latest('id')
                    ->first();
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
            && !$pengajuanPemberhentianMenunggu
            && $pengajuanPemberhentianDisetujui === null;

        $bisaAjukanPemberhentian = $kontrakPenghuni !== null
            && !$pengajuanPemberhentianMenunggu
            && $pengajuanPemberhentianDisetujui === null
            && !$pengajuanPerpanjanganMenunggu;

        /*
        |--------------------------------------------------------------------------
        | 8. TAGIHAN PENGHUNI
        |--------------------------------------------------------------------------
        */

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
            ->latest('tanggal_pembayaran')
            ->latest('id')
            ->take(8)
            ->get();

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

        return view('penghuni.dashboard', [
            'user' => $user,

            // Booking
            'bookingAktif' => $bookingAktif,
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
            'pengajuanPerpanjanganDisetujuiTerbaru' =>
                $pengajuanPerpanjanganDisetujuiTerbaru,
            'bisaAjukanPerpanjangan' =>
                $bisaAjukanPerpanjangan,

            // Pemberhentian
            'riwayatPemberhentian' => $riwayatPemberhentian,
            'pengajuanPemberhentianMenunggu' =>
                $pengajuanPemberhentianMenunggu,
            'pengajuanPemberhentianDisetujui' =>
                $pengajuanPemberhentianDisetujui,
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
        ]);
    }
}
