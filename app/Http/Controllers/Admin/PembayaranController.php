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

        /*
         * Daftar pembayaran masuk dan refund.
         */
        $query = Pembayaran::query()
            ->select([
                'id',
                'user_id',
                'tagihan_id',
                'booking_id',
                'jenis_pembayaran',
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

                'booking' => function ($bookingQuery) {
                    $bookingQuery->select([
                        'id',
                        'kamar_id',
                    ]);
                },

                'booking.kamar' => function ($kamarQuery) {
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

        /*
         * Pencarian nama, email, dan nomor kamar.
         */
        if (!empty($validated['search'])) {
            $keyword = trim($validated['search']);

            $query->where(function ($q) use ($keyword) {
                $q->whereHas('user', function ($userQuery) use ($keyword) {
                    $userQuery->where('name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%");
                })
                ->orWhereHas(
                    'tagihan.booking.kamar',
                    function ($kamarQuery) use ($keyword) {
                        $kamarQuery->where(
                            'nomor_kamar',
                            'like',
                            "%{$keyword}%"
                        );
                    }
                )
                ->orWhereHas(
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

        /*
         * Filter bulan:
         * Pembayaran biasa berdasarkan periode tagihan.
         * Refund berdasarkan tanggal pengembalian.
         */
        if (!empty($validated['bulan'])) {
            $bulan = $validated['bulan'];

            $query->where(function ($q) use ($bulan) {
                $q->where(function ($paymentQuery) use ($bulan) {
                    $paymentQuery
                        ->where('jenis_pembayaran', '!=', 'refund')
                        ->whereHas('tagihan', function ($tagihanQuery) use ($bulan) {
                            $tagihanQuery->where('periode', $bulan);
                        });
                })
                ->orWhere(function ($refundQuery) use ($bulan) {
                    $refundQuery
                        ->where('jenis_pembayaran', 'refund')
                        ->whereRaw(
                            "DATE_FORMAT(tanggal_pembayaran, '%Y-%m') = ?",
                            [$bulan]
                        );
                });
            });
        }

        /*
         * Statistik pembayaran masuk.
         * Refund tidak dihitung sebagai pendapatan.
         */
        $statistikMasuk = DB::table('pembayarans')
            ->where('jenis_pembayaran', '!=', 'refund')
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

        /*
         * Statistik pengembalian DP.
         */
        $statistikRefund = DB::table('pembayarans')
            ->where('jenis_pembayaran', 'refund')
            ->selectRaw("
                COUNT(*) AS jumlah_refund,

                COALESCE(
                    SUM(
                        CASE
                            WHEN status = 'disetujui'
                            THEN jumlah_bayar
                            ELSE 0
                        END
                    ),
                    0
                ) AS total_pengeluaran,

                COALESCE(
                    SUM(
                        CASE
                            WHEN status = 'menunggu_verifikasi'
                            THEN 1
                            ELSE 0
                        END
                    ),
                    0
                ) AS jumlah_refund_menunggu,

                COALESCE(
                    SUM(
                        CASE
                            WHEN status = 'disetujui'
                            THEN 1
                            ELSE 0
                        END
                    ),
                    0
                ) AS jumlah_refund_disetujui
            ")
            ->first();

        // Statistik pembayaran masuk.
        $totalPembayaran = (int) $statistikMasuk->total_pembayaran;
        $totalDiterima = (int) $statistikMasuk->total_diterima;
        $jumlahTerverifikasi = (int) $statistikMasuk->jumlah_terverifikasi;
        $jumlahMenunggu = (int) $statistikMasuk->jumlah_menunggu;
        $jumlahDitolak = (int) $statistikMasuk->jumlah_ditolak;

        // Statistik refund.
        $jumlahRefund = (int) $statistikRefund->jumlah_refund;
        $totalPengeluaran = (int) $statistikRefund->total_pengeluaran;
        $jumlahRefundMenunggu = (int) $statistikRefund->jumlah_refund_menunggu;
        $jumlahRefundDisetujui = (int) $statistikRefund->jumlah_refund_disetujui;

        // Daftar transaksi.
        $pembayarans = $query
            ->paginate(10)
            ->withQueryString();

        return view('admin.pembayaran.index', compact(
            'pembayarans',
            'totalPembayaran',
            'totalDiterima',
            'jumlahTerverifikasi',
            'jumlahMenunggu',
            'jumlahDitolak',
            'jumlahRefund',
            'totalPengeluaran',
            'jumlahRefundMenunggu',
            'jumlahRefundDisetujui'
        ));
    }

    /**
     * Memverifikasi pembayaran penghuni.
     * Mendukung DP Booking maupun Cicilan Tagihan.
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

    /**
     * Mengonfirmasi pengembalian DP booking yang dibatalkan Owner.
     *
     * Pengembalian harus benar-benar dilakukan terlebih dahulu,
     * kemudian Admin memilih metode pengembalian dan mengonfirmasi.
     */
    public function konfirmasiRefund(
        Request $request,
        Pembayaran $pembayaran
    ) {
        $validated = $request->validate([
            'metode_pengembalian' => [
                'required',
                'in:tunai,transfer',
            ],
        ], [
            'metode_pengembalian.required' => 'Metode pengembalian wajib dipilih.',
            'metode_pengembalian.in' => 'Metode pengembalian harus tunai atau transfer.',
        ]);

        $hasil = $this->pembayaranService->konfirmasiPengembalianDp(
            $pembayaran,
            $request->user(),
            $validated['metode_pengembalian']
        );

        if (!$hasil['ok']) {
            return back()->with('error', $hasil['message']);
        }

        return back()->with('success', $hasil['message']);
    }
}
