<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\ContractExtension;
use App\Models\ContractTermination;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Services\KosBusinessService;
use App\Services\TagihanBulananService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Throwable;

class ContractRequestController extends Controller
{
    public function index()
    {
        $perpanjangan = ContractExtension::with([
            'user:id,name,email',
            'contract.kamar:id,nomor_kamar,tipe',
            'diprosesOleh:id,name',
        ])->latest()->paginate(10, ['*'], 'perpanjangan_page');

        $pemberhentian = ContractTermination::with([
            'user:id,name,email',
            'contract.kamar:id,nomor_kamar,tipe',
            'diprosesOleh:id,name',
        ])->latest()->paginate(10, ['*'], 'pemberhentian_page');

        $statistik = [
            'perpanjangan_menunggu' => ContractExtension::where('status', 'menunggu')->count(),
            'perpanjangan_disetujui' => ContractExtension::where('status', 'disetujui')->count(),
            'pemberhentian_menunggu' => ContractTermination::where('status', 'menunggu')->count(),
            'pemberhentian_disetujui' => ContractTermination::where('status', 'disetujui')->count(),
        ];

        return view('admin.pengajuan-kontrak.index', compact(
            'perpanjangan',
            'pemberhentian',
            'statistik'
        ));
    }

    public function approveExtension(
        Request $request,
        ContractExtension $extension,
        TagihanBulananService $tagihanService,
        KosBusinessService $kosService
    ) {
        $validated = $request->validate([
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            DB::transaction(function () use (
                $extension,
                $validated,
                $tagihanService,
                $kosService
            ) {
                $pengajuan = ContractExtension::whereKey($extension->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($pengajuan->status !== 'menunggu') {
                    throw new \RuntimeException('Pengajuan perpanjangan sudah diproses.');
                }

                $contract = Contract::whereKey($pengajuan->contract_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($contract->status !== 'aktif') {
                    throw new \RuntimeException('Kontrak tidak lagi berstatus aktif.');
                }

                $adaPemberhentian = ContractTermination::where('contract_id', $contract->id)
                    ->whereIn('status', ['menunggu', 'disetujui'])
                    ->exists();

                if ($adaPemberhentian) {
                    throw new \RuntimeException(
                        'Perpanjangan tidak dapat disetujui karena ada pengajuan pemberhentian kontrak.'
                    );
                }

                $tanggalAkhirLama = Carbon::parse($contract->tanggal_akhir);
                $tanggalAkhirBaru = Carbon::parse($pengajuan->tanggal_akhir_diajukan);

                if ($tanggalAkhirBaru->lessThanOrEqualTo($tanggalAkhirLama)) {
                    throw new \RuntimeException('Tanggal akhir perpanjangan tidak valid.');
                }

                $contract->update([
                    'tanggal_akhir' => $tanggalAkhirBaru->toDateString(),
                    'durasi_bulan' => (int) $contract->durasi_bulan
                        + (int) $pengajuan->durasi_bulan,
                ]);

                if ($contract->booking && $contract->booking->tanggal_keluar) {
                    $contract->booking->update([
                        'tanggal_keluar' => $tanggalAkhirBaru->toDateString(),
                    ]);
                }

                $pengajuan->update([
                    'status' => 'disetujui',
                    'diproses_oleh' => auth()->id(),
                    'diproses_at' => now(),
                    'catatan_admin' => $validated['catatan_admin'] ?? null,
                ]);

                /*
                 * Kontrak lunas memerlukan tagihan tambahan tersendiri.
                 * Untuk skema lainnya, gunakan penerbitan tagihan kontrak
                 * yang sudah tersedia di TagihanBulananService.
                 */
                if ($contract->skema_pembayaran === 'lunas') {
                    $tanggalPerpanjangan = $tanggalAkhirLama->copy()->addDay();

                    for ($i = 0; $i < (int) $pengajuan->durasi_bulan; $i++) {
                        $periode = $tanggalPerpanjangan
                            ->copy()
                            ->addMonthsNoOverflow($i)
                            ->format('Y-m');

                        $kosService->terbitkanTagihanDenganItem(
                            $contract->fresh(),
                            $periode
                        );
                    }
                } else {
                    $tagihanService->terbitkanUntukKontrak($contract->fresh());
                }
            }, 3);

            return back()->with(
                'success',
                'Pengajuan perpanjangan disetujui dan kontrak berhasil diperbarui.'
            );
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function rejectExtension(Request $request, ContractExtension $extension)
    {
        $validated = $request->validate([
            'catatan_admin' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'catatan_admin.required' => 'Alasan penolakan wajib diisi.',
            'catatan_admin.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $result = DB::transaction(function () use ($extension, $validated) {
            $pengajuan = ContractExtension::whereKey($extension->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pengajuan->status !== 'menunggu') {
                return false;
            }

            $pengajuan->update([
                'status' => 'ditolak',
                'diproses_oleh' => auth()->id(),
                'diproses_at' => now(),
                'catatan_admin' => trim($validated['catatan_admin']),
            ]);

            return true;
        }, 3);

        return back()->with(
            $result ? 'success' : 'error',
            $result
                ? 'Pengajuan perpanjangan berhasil ditolak.'
                : 'Pengajuan perpanjangan sudah diproses sebelumnya.'
        );
    }

    public function approveTermination(
        Request $request,
        ContractTermination $termination
    ) {
        $validated = $request->validate([
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $result = DB::transaction(function () use ($termination, $validated) {
                $pengajuan = ContractTermination::whereKey($termination->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($pengajuan->status !== 'menunggu') {
                    return false;
                }

                $contract = Contract::whereKey($pengajuan->contract_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($contract->status !== 'aktif') {
                    return false;
                }

                $adaPerpanjangan = ContractExtension::where('contract_id', $contract->id)
                    ->where('status', 'menunggu')
                    ->exists();

                if ($adaPerpanjangan) {
                    throw new \RuntimeException(
                        'Pemberhentian tidak dapat disetujui karena masih ada pengajuan perpanjangan yang menunggu.'
                    );
                }

                $pengajuan->update([
                    'status' => 'disetujui',
                    'diproses_oleh' => auth()->id(),
                    'diproses_at' => now(),
                    'catatan_admin' => $validated['catatan_admin'] ?? null,
                ]);

                return true;
            }, 3);

            return back()->with(
                $result ? 'success' : 'error',
                $result
                    ? 'Pengajuan pemberhentian disetujui. Checkout dapat dilakukan setelah tanggal keluar dan kewajiban kontrak terpenuhi.'
                    : 'Pengajuan tidak dapat diproses. Periksa kembali status kontraknya.'
            );
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function rejectTermination(Request $request, ContractTermination $termination)
    {
        $validated = $request->validate([
            'catatan_admin' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'catatan_admin.required' => 'Alasan penolakan wajib diisi.',
            'catatan_admin.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $result = DB::transaction(function () use ($termination, $validated) {
            $pengajuan = ContractTermination::whereKey($termination->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pengajuan->status !== 'menunggu') {
                return false;
            }

            $pengajuan->update([
                'status' => 'ditolak',
                'diproses_oleh' => auth()->id(),
                'diproses_at' => now(),
                'catatan_admin' => trim($validated['catatan_admin']),
            ]);

            return true;
        }, 3);

        return back()->with(
            $result ? 'success' : 'error',
            $result
                ? 'Pengajuan pemberhentian berhasil ditolak.'
                : 'Pengajuan pemberhentian sudah diproses sebelumnya.'
        );
    }

    public function finishTermination(
        Request $request,
        ContractTermination $termination,
        KosBusinessService $kosService
    ) {
        $validated = $request->validate([
            'kondisi_akhir' => ['required', 'string', 'max:1000'],
            'potongan_kerusakan' => ['nullable', 'integer', 'min:0'],
            'catatan_potongan' => ['nullable', 'string', 'max:1000'],
            'status_kamar' => ['required', 'in:tersedia,perbaikan'],
        ]);

        try {
            DB::transaction(function () use (
                $termination,
                $validated,
                $kosService
            ) {
                $pengajuan = ContractTermination::whereKey($termination->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($pengajuan->status !== 'disetujui') {
                    throw new \RuntimeException(
                        'Pengajuan pemberhentian harus disetujui terlebih dahulu.'
                    );
                }

                $tanggalKeluar = Carbon::parse($pengajuan->tanggal_pengajuan_keluar);

                if ($tanggalKeluar->greaterThan(today())) {
                    throw new \RuntimeException(
                        'Checkout belum dapat dilakukan karena tanggal keluar belum tiba.'
                    );
                }

                $contract = Contract::whereKey($pengajuan->contract_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($contract->status !== 'aktif') {
                    throw new \RuntimeException('Kontrak sudah tidak aktif.');
                }

                $tagihanIds = Tagihan::where(function ($query) use ($contract) {
                    $query->where('contract_id', $contract->id);

                    if ($contract->booking_id) {
                        $query->orWhere('booking_id', $contract->booking_id);
                    }
                })->pluck('id');

                $totalDibayar = (int) Pembayaran::where('status', 'disetujui')
                    ->whereIn('jenis_pembayaran', [
                        'dp_booking',
                        'cicilan_tagihan',
                    ])
                    ->where(function ($query) use ($tagihanIds, $contract) {
                        $query->whereIn('tagihan_id', $tagihanIds);

                        if ($contract->booking_id) {
                            $query->orWhere('booking_id', $contract->booking_id);
                        }
                    })
                    ->sum('jumlah_bayar');

                $totalSewaKontrak = (int) $contract->harga_sewa
                    * (int) $contract->durasi_bulan;

                if ($totalDibayar < $totalSewaKontrak) {
                    $sisa = $totalSewaKontrak - $totalDibayar;

                    throw new \RuntimeException(
                        'Checkout belum dapat diselesaikan. Kewajiban sewa kontrak masih tersisa Rp '
                        . number_format($sisa, 0, ',', '.')
                        . '.'
                    );
                }

                $kosService->prosesCheckOut(
                    $contract,
                    $validated['kondisi_akhir'],
                    (int) ($validated['potongan_kerusakan'] ?? 0),
                    $validated['catatan_potongan'] ?? null,
                    $validated['status_kamar']
                );

                $pengajuan->update([
                    'status' => 'selesai',
                    'diselesaikan_at' => now(),
                ]);
            }, 3);

            return back()->with(
                'success',
                'Checkout berhasil diselesaikan. Status kontrak dan kamar sudah diperbarui.'
            );
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
