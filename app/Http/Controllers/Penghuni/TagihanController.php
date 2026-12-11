<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pembayaran\StorePembayaranRequest;
use App\Models\BankAccount;
use App\Models\Pembayaran;
use App\Models\Setting;
use App\Models\Tagihan;
use App\Services\KosBusinessService;
use App\Services\MidtransService;
use App\Services\PembayaranService;
use App\Services\TagihanBulananService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TagihanController extends Controller
{
    public function __construct(
        protected KosBusinessService $kosService,
        protected PembayaranService $pembayaranService,
        protected TagihanBulananService $tagihanBulananService,
        protected MidtransService $midtransService
    ) {}

    /**
     * Menampilkan tagihan berdasarkan akun user yang login.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $hariIni = today();

        $this->tagihanBulananService->terbitkanUntukUser($user);

        // Sinkronisasi otomatis transaksi Midtrans yang masih menunggu saat halaman dibuka
        // (sangat membantu untuk pengujian di localhost di mana webhook tidak bisa masuk).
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
                    // Abaikan jika gagal koneksi agar halaman tagihan tetap terbuka normal.
                }
            }
        }
        $tagihanModels = Tagihan::query()
            ->select([
                'id',
                'booking_id',
                'nomor_invoice',
                'periode',
                'jumlah',
                'denda',
                'tanggal_terbit',
                'tanggal_jatuh_tempo',
                'status',
                'keterangan',
            ])
            ->with([
                'booking' => fn ($query) => $query->select([
                    'id',
                    'user_id',
                    'kamar_id',
                ]),
                'booking.kamar' => fn ($query) => $query->select([
                    'id',
                    'nomor_kamar',
                ]),
                'pembayarans' => fn ($query) => $query
                    ->select([
                        'id',
                        'tagihan_id',
                        'jenis_pembayaran',
                        'metode_pembayaran',
                        'jumlah_bayar',
                        'tanggal_pembayaran',
                        'bukti_pembayaran',
                        'referensi_gateway',
                        'snap_token',
                        'gateway_redirect_url',
                        'gateway_status',
                        'status',
                        'nomor_kuitansi',
                        'catatan',
                    ])
                    ->latest('tanggal_pembayaran')
                    ->latest('id'),
            ])
            ->where('status', '!=', 'dibatalkan')
            ->whereHas(
                'booking',
                fn ($query) => $query->where('user_id', $user->id)
                    ->whereNotIn('status', ['dibatalkan', 'ditolak'])
            )
            ->orderByDesc('tanggal_terbit')
            ->orderByDesc('tagihans.id')
            ->get();

        /*
         * Sinkronkan perhitungan denda dengan service utama.
         * Tagihan lunas dan dibatalkan tidak dihitung ulang.
         */
        foreach ($tagihanModels as $tagihan) {
            if (
                !in_array($tagihan->status, ['lunas', 'dibatalkan'], true)
                && $tagihan->tanggal_jatuh_tempo !== null
            ) {
                $tagihanTerbaru = $this->kosService->hitungDendaKeterlambatan($tagihan);

                // Perbarui atribut denda dan status tanpa menghapus relasi/urutan yang sudah dimuat.
                $tagihan->denda = (int) $tagihanTerbaru->denda;
                $tagihan->status = $tagihanTerbaru->status;
            }
        }

        $tagihans = $tagihanModels->map(function (Tagihan $tagihan) use (
            $hariIni
        ) {
            $pembayaranTagihan = $tagihan->pembayarans->filter(
                fn ($pembayaran) => in_array(
                    $pembayaran->jenis_pembayaran ?: 'cicilan_tagihan',
                    ['dp_booking', 'cicilan_tagihan'],
                    true
                )
            );

            $adaMenunggu = $pembayaranTagihan->contains(
                'status',
                'menunggu_verifikasi'
            );

            $totalTagihan = (int) $tagihan->jumlah
                + (int) $tagihan->denda;

            $totalTerbayar = (int) $pembayaranTagihan
                ->where('status', 'disetujui')
                ->sum('jumlah_bayar');

            $sisaTagihan = max(
                0,
                $totalTagihan - $totalTerbayar
            );

            $pembayaranTerakhir = $pembayaranTagihan->first();

            /*
             * Urutan status:
             * 1. Lunas.
             * 2. Menunggu verifikasi.
             * 3. Terlambat.
             * 4. Dibayar sebagian.
             * 5. Belum dibayar.
             */

            if (
                $totalTagihan > 0
                && $totalTerbayar >= $totalTagihan
            ) {
                $statusTampilan = 'lunas';
            } elseif ($adaMenunggu) {
                $statusTampilan = 'menunggu_verifikasi';
            } elseif (
                $tagihan->status === 'terlambat'
                && $sisaTagihan > 0
            ) {
                $statusTampilan = 'terlambat';
            } elseif ($totalTerbayar > 0) {
                $statusTampilan = 'dibayar_sebagian';
            } elseif ($tagihan->status === 'terlambat') {
                $statusTampilan = 'terlambat';
            } else {
                $statusTampilan = 'belum_dibayar';
            }

            // Informasi periode tagihan.
            $bulan = '-';
            $tahun = '';

            if (
                $tagihan->periode
                && preg_match('/^\d{4}-\d{2}$/', $tagihan->periode)
            ) {
                $parsedPeriode = Carbon::createFromFormat(
                    'Y-m',
                    $tagihan->periode
                )->locale('id');

                $bulan = $parsedPeriode->translatedFormat('F');
                $tahun = $parsedPeriode->format('Y');
            } elseif ($tagihan->tanggal_jatuh_tempo) {
                $bulan = $tagihan->tanggal_jatuh_tempo
                    ->locale('id')
                    ->translatedFormat('F');

                $tahun = $tagihan->tanggal_jatuh_tempo->format('Y');
            }

            // Label metode pembayaran.
            $metodeMap = [
                'transfer' => 'Transfer Bank',
                'qris' => 'QRIS KosHaven',
                'tunai' => 'Tunai',
                'midtrans' => 'Midtrans (Online)',
            ];

            // Label status pembayaran.
            $statusPembayaranMap = [
                'disetujui' => 'Disetujui',
                'menunggu_verifikasi' => 'Menunggu Verifikasi',
                'ditolak' => 'Ditolak',
            ];

            $rawMethod = strtolower(
                (string) ($pembayaranTerakhir?->metode_pembayaran ?? '')
            );

            // Riwayat pembayaran dan cicilan.
            $riwayatCicilan = $pembayaranTagihan
                ->map(function ($pembayaran) use (
                    $metodeMap,
                    $statusPembayaranMap
                ) {
                    $metodeKey = strtolower(
                        (string) $pembayaran->metode_pembayaran
                    );

                    return [
                        'id' => $pembayaran->id,

                        'tanggal' => $pembayaran->tanggal_pembayaran
                            ?->toDateString(),

                        'metode' => $pembayaran->metode_label,

                        'jumlah' => (int) $pembayaran->jumlah_bayar,

                        'status' => $pembayaran->status,

                        'status_label' => match (true) {
                            $metodeKey === 'midtrans' && $pembayaran->status === 'menunggu_verifikasi' => 'Menunggu Pembayaran Midtrans',
                            $metodeKey === 'midtrans' && $pembayaran->status === 'disetujui' => 'Berhasil (Otomatis Midtrans)',
                            default => $statusPembayaranMap[$pembayaran->status] ?? ucfirst((string) $pembayaran->status),
                        },

                        'bukti_url' => $pembayaran->bukti_pembayaran
                            ? route('pembayaran.bukti', $pembayaran)
                            : null,

                        'kuitansi_url' => $pembayaran->status === 'disetujui'
                            ? route('kuitansi.show', $pembayaran)
                            : null,

                        'nomor_kuitansi' => $pembayaran->nomor_kuitansi,

                        'midtrans_order_id' => $pembayaran->metode_pembayaran === 'midtrans'
                            ? $pembayaran->referensi_gateway
                            : null,

                        'midtrans_snap_token' => ($pembayaran->metode_pembayaran === 'midtrans' && $pembayaran->status === 'menunggu_verifikasi')
                            ? $pembayaran->snap_token
                            : null,

                        'midtrans_redirect_url' => ($pembayaran->metode_pembayaran === 'midtrans' && $pembayaran->status === 'menunggu_verifikasi')
                            ? $pembayaran->gateway_redirect_url
                            : null,

                        'midtrans_check_url' => ($pembayaran->metode_pembayaran === 'midtrans' && $pembayaran->status === 'menunggu_verifikasi')
                            ? route('penghuni.midtrans.status', $pembayaran)
                            : null,

                        'midtrans_cancel_url' => ($pembayaran->metode_pembayaran === 'midtrans' && $pembayaran->status === 'menunggu_verifikasi')
                            ? route('penghuni.midtrans.cancel', $pembayaran)
                            : null,

                        'catatan' => $pembayaran->catatan ?: '',
                    ];
                })
                ->values();

            return [
                'id' => $tagihan->id,

                'kode' => $tagihan->nomor_invoice
                    ?: (
                        'KH-' . str_pad(
                            (string) $tagihan->id,
                            4,
                            '0',
                            STR_PAD_LEFT
                        )
                    ),

                'periode' => $tagihan->periode,
                'bulan' => $bulan,
                'tahun' => $tahun,

                'nomor_kamar' => $tagihan->booking?->kamar?->nomor_kamar
                    ?? '-',

                'jumlah_pokok' => (int) $tagihan->jumlah,
                'denda' => (int) $tagihan->denda,
                'jumlah' => $totalTagihan,
                'terbayar' => $totalTerbayar,
                'sisa' => $sisaTagihan,

                'jatuh_tempo' => $tagihan->tanggal_jatuh_tempo
                    ?->toDateString(),

                'tanggal_bayar' => $pembayaranTerakhir
                    ?->tanggal_pembayaran
                    ?->toDateString(),

                'status' => $statusTampilan,
                'ada_menunggu' => $adaMenunggu,

                'bisa_bayar' => $sisaTagihan > 0
                    && !$adaMenunggu
                    && $statusTampilan !== 'lunas',

                'keterangan' => $tagihan->keterangan ?: '-',

                'metode' => $pembayaranTerakhir?->metode_label ?? '-',

                'bukti_url' => $pembayaranTerakhir?->bukti_pembayaran
                    ? route('pembayaran.bukti', $pembayaranTerakhir)
                    : null,

                'bukti_nama' => $pembayaranTerakhir?->bukti_pembayaran
                    ? basename($pembayaranTerakhir->bukti_pembayaran)
                    : null,

                'alasan_tolak' => $pembayaranTerakhir?->status === 'ditolak'
                    ? ($pembayaranTerakhir->catatan ?? '')
                    : '',

                'riwayat_cicilan' => $riwayatCicilan,

                'bayar_url' => route(
                    'penghuni.tagihan.bayar',
                    $tagihan
                ),

                'midtrans_url' => route(
                    'penghuni.tagihan.midtrans.create',
                    $tagihan
                ),
            ];
        })->values();

        // Ringkasan tagihan penghuni.
        $ringkasan = [
            'total' => $tagihans->count(),

            'belum_dibayar' => $tagihans
                ->whereIn('status', [
                    'belum_dibayar',
                    'dibayar_sebagian',
                ])
                ->count(),

            'menunggu_verifikasi' => $tagihans
                ->where('status', 'menunggu_verifikasi')
                ->count(),

            'lunas' => $tagihans
                ->where('status', 'lunas')
                ->count(),

            'terlambat' => $tagihans
                ->where('status', 'terlambat')
                ->count(),

            'total_nominal' => $tagihans->sum('jumlah'),

            'total_terbayar' => $tagihans->sum('terbayar'),

            'total_sisa' => $tagihans->sum('sisa'),
        ];

        // Informasi rekening bank aktif.
        $bankAccounts = BankAccount::query()
            ->select([
                'id',
                'nama_bank',
                'nomor_rekening',
                'atas_nama',
            ])
            ->where('is_aktif', true)
            ->orderBy('nama_bank')
            ->orderBy('id')
            ->get()
            ->unique(fn (BankAccount $bank) => strtoupper(trim((string) $bank->nama_bank)) . '|' . trim((string) $bank->nomor_rekening))
            ->map(fn (BankAccount $bank) => [
                'id' => $bank->id,
                'nama_bank' => $bank->nama_bank,
                'nomor_rekening' => $bank->nomor_rekening,
                'atas_nama' => $bank->atas_nama,
            ])
            ->values();

        if ($bankAccounts->isEmpty()) {
            $bankAccounts = collect([
                [
                    'id' => null,
                    'nama_bank' => 'BCA',
                    'nomor_rekening' => '1234567890',
                    'atas_nama' => 'KosHaven - Hunian Nyaman',
                ],
                [
                    'id' => null,
                    'nama_bank' => 'BRI',
                    'nomor_rekening' => '0987654321',
                    'atas_nama' => 'KosHaven - Hunian Nyaman',
                ],
            ]);
        }

        // Informasi kos.
        $settingKos = Setting::query()
            ->whereIn('key', [
                'nama_kos',
                'slogan_kos',
                'whatsapp_pengelola',
            ])
            ->pluck('value', 'key');

        $kosInfo = [
            'nama_kos' => $settingKos['nama_kos']
                ?? 'KosHaven - Hunian Nyaman',

            'slogan_kos' => $settingKos['slogan_kos']
                ?? 'Hunian Nyaman, Hidup Lebih Tenang.',

            'whatsapp' => $settingKos['whatsapp_pengelola']
                ?? '628815693992',
        ];

        return view('penghuni.tagihan', [
            'tagihans' => $tagihans,
            'midtransConfig' => [
                'enabled' => $this->midtransService->isConfigured(),
                'client_key' => $this->midtransService->clientKey(),
                'is_production' => $this->midtransService->isProduction(),
                'snap_script_url' => $this->midtransService->snapScriptUrl(),
            ],
            'ringkasan' => $ringkasan,
            'bankAccounts' => $bankAccounts,
            'kosInfo' => $kosInfo,
        ]);
    }

    /**
     * Memproses pengajuan pembayaran tagihan oleh penghuni.
     */
    public function bayar(
        StorePembayaranRequest $request,
        Tagihan $tagihan
    ): JsonResponse|RedirectResponse {
        $hasil = $this->pembayaranService->ajukanPembayaranTagihan(
            $request->user(),
            $tagihan,
            $request->validated(),
            $request->file('bukti_pembayaran')
        );

        if ($request->expectsJson()) {
            $payload = [
                'message' => $hasil['message'],
                'pembayaran_id' => $hasil['pembayaran']?->id ?? null,
                'status_tagihan' => $hasil['tagihan']?->status ?? null,
            ];

            if (!$hasil['ok'] && !empty($hasil['field'])) {
                $payload['errors'] = [
                    $hasil['field'] => [$hasil['message']],
                ];
            }

            return response()->json($payload, $hasil['status']);
        }

        if (!$hasil['ok']) {
            return back()->with('error', $hasil['message']);
        }

        return back()->with('success', $hasil['message']);
    }
}
