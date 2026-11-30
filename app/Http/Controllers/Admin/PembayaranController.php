<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pembayaran\TolakPembayaranRequest;
use App\Models\Pembayaran;
use App\Services\PembayaranService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    public function __construct(
        protected PembayaranService $pembayaranService
    ) {}

    /**
     * Menampilkan daftar pembayaran dan statistik.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => [
                'nullable',
                'in:menunggu_verifikasi,disetujui,ditolak',
            ],
            'bulan' => [
                'nullable',
                'regex:/^\d{4}-(0[1-9]|1[0-2])$/',
            ],
        ]);

        $query = Pembayaran::query()
            ->select([
                'id',
                'user_id',
                'tagihan_id',
                'booking_id',
                'metode_pembayaran',
                'jumlah_bayar',
                'tanggal_pembayaran',
                'bukti_pembayaran',
                'status',
                'diverifikasi_oleh',
                'tanggal_verifikasi',
                'catatan',
                'nomor_kuitansi',
                'created_at',
            ])
            ->with([
                'user' => function ($userQuery) {
                    $userQuery->select([
                        'id',
                        'name',
                        'email',
                    ]);
                },
                'tagihan' => function ($tagihanQuery) {
                    $tagihanQuery->select([
                        'id',
                        'booking_id',
                        'periode',
                    ]);
                },
                'tagihan.booking' => function ($bookingQuery) {
                    $bookingQuery->select([
                        'id',
                        'kamar_id',
                    ]);
                },
                'tagihan.booking.kamar' => function ($kamarQuery) {
                    $kamarQuery->select([
                        'id',
                        'nomor_kamar',
                    ]);
                },
                'verifikator' => function ($verifikatorQuery) {
                    $verifikatorQuery->select([
                        'id',
                        'name',
                    ]);
                },
            ])
            ->latest();

        // Pencarian nama, email, dan nomor kamar.
        if (!empty($validated['search'])) {
            $keyword = trim($validated['search']);

            $query->where(function ($q) use ($keyword) {
                $q->whereHas('user', function ($userQuery) use ($keyword) {
                    $userQuery->where('name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%");
                })->orWhereHas(
                    'tagihan.booking.kamar',
                    function ($kamarQuery) use ($keyword) {
                        $kamarQuery->where(
                            'nomor_kamar',
                            'like',
                            "%{$keyword}%"
                        );
                    }
                )->orWhereHas(
                    'booking.kamar',
                    function ($kamarQuery) use ($keyword) {
                        $kamarQuery->where(
                            'nomor_kamar',
                            'like',
                            "%{$keyword}%"
                        );
                    }
                );
            });
        }

        // Filter status pembayaran.
        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        // Filter periode pembayaran.
        if (!empty($validated['bulan'])) {
            $query->whereHas('tagihan', function ($tagihanQuery) use ($validated) {
                $tagihanQuery->where('periode', $validated['bulan']);
            });
        }

        /*
         * Statistik pembayaran digabung menjadi satu query.
         * Sebelumnya masing-masing statistik menjalankan query terpisah.
         */
        $statistik = DB::table('pembayarans')
            ->selectRaw("
                COUNT(*) AS total_pembayaran,
                COALESCE(
                    SUM(
                        CASE
                            WHEN status = 'disetujui'
                            THEN jumlah_bayar
                            ELSE 0
                        END
                    ),
                    0
                ) AS total_diterima,
                COALESCE(
                    SUM(
                        CASE
                            WHEN status = 'disetujui'
                            THEN 1
                            ELSE 0
                        END
                    ),
                    0
                ) AS jumlah_terverifikasi,
                COALESCE(
                    SUM(
                        CASE
                            WHEN status = 'menunggu_verifikasi'
                            THEN 1
                            ELSE 0
                        END
                    ),
                    0
                ) AS jumlah_menunggu,
                COALESCE(
                    SUM(
                        CASE
                            WHEN status = 'ditolak'
                            THEN 1
                            ELSE 0
                        END
                    ),
                    0
                ) AS jumlah_ditolak
            ")
            ->first();

        $totalPembayaran = (int) $statistik->total_pembayaran;
        $totalDiterima = (int) $statistik->total_diterima;
        $jumlahTerverifikasi = (int) $statistik->jumlah_terverifikasi;
        $jumlahMenunggu = (int) $statistik->jumlah_menunggu;
        $jumlahDitolak = (int) $statistik->jumlah_ditolak;

        $pembayarans = $query->paginate(10)->withQueryString();

        return view('admin.pembayaran.index', compact(
            'pembayarans',
            'totalPembayaran',
            'totalDiterima',
            'jumlahTerverifikasi',
            'jumlahMenunggu',
            'jumlahDitolak'
        ));
    }

    /**
     * Memverifikasi pembayaran penghuni
     * (mendukung DP Booking maupun Cicilan Tagihan).
     */
    public function verifikasi(Request $request, Pembayaran $pembayaran)
    {
        $hasil = $this->pembayaranService->verifikasiPembayaran(
            $pembayaran,
            $request->user()
        );

        if (!$hasil['ok']) {
            return back()->with('error', $hasil['message']);
        }

        return back()->with('success', $hasil['message']);
    }

    /**
     * Menolak pembayaran penghuni dan menghitung ulang saldo tagihan.
     */
    public function tolak(
        TolakPembayaranRequest $request,
        Pembayaran $pembayaran
    ) {
        $hasil = $this->pembayaranService->tolakPembayaran(
            $pembayaran,
            $request->user(),
            $request->validated('catatan')
        );

        if (!$hasil['ok']) {
            return back()->with('error', $hasil['message']);
        }

        return back()->with('success', $hasil['message']);
    }
}
