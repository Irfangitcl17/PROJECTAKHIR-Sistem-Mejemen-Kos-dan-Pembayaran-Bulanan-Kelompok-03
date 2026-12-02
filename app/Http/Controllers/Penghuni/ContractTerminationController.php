<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\ContractExtension;
use App\Models\ContractTermination;
use App\Models\Tagihan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ContractTerminationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_pengajuan_keluar' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'alasan_penghentian' => [
                'required',
                'string',
                'min:10',
                'max:1000',
            ],
        ], [
            'tanggal_pengajuan_keluar.required' => 'Tanggal rencana keluar wajib diisi.',
            'tanggal_pengajuan_keluar.after_or_equal' => 'Tanggal keluar tidak boleh sebelum hari ini.',
            'alasan_penghentian.required' => 'Alasan pemberhentian wajib diisi.',
            'alasan_penghentian.min' => 'Alasan minimal 10 karakter.',
            'alasan_penghentian.max' => 'Alasan maksimal 1000 karakter.',
        ]);

        $userId = Auth::id();

        DB::transaction(function () use ($validated, $userId) {
            $contract = Contract::query()
                ->where('user_id', $userId)
                ->where('status', 'aktif')
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (!$contract) {
                throw ValidationException::withMessages([
                    'tanggal_pengajuan_keluar' => 'Kamu belum memiliki kontrak aktif.',
                ]);
            }

            if (!$contract->tanggal_mulai || !$contract->tanggal_akhir) {
                throw ValidationException::withMessages([
                    'tanggal_pengajuan_keluar' => 'Data tanggal kontrak belum lengkap.',
                ]);
            }

            $tanggalKeluar = Carbon::parse(
                $validated['tanggal_pengajuan_keluar']
            );

            $tanggalAkhirKontrak = Carbon::parse($contract->tanggal_akhir);

            if ($tanggalKeluar->gt($tanggalAkhirKontrak)) {
                throw ValidationException::withMessages([
                    'tanggal_pengajuan_keluar' => 'Tanggal keluar tidak boleh melewati tanggal akhir kontrak.',
                ]);
            }

            $sudahMengajukan = ContractTermination::query()
                ->where('contract_id', $contract->id)
                ->where('user_id', $userId)
                ->whereIn('status', ['menunggu', 'disetujui'])
                ->exists();

            if ($sudahMengajukan) {
                throw ValidationException::withMessages([
                    'tanggal_pengajuan_keluar' => 'Masih ada pengajuan pemberhentian yang sedang diproses.',
                ]);
            }

            $perpanjanganMenunggu = ContractExtension::query()
                ->where('contract_id', $contract->id)
                ->where('user_id', $userId)
                ->where('status', 'menunggu')
                ->exists();

            if ($perpanjanganMenunggu) {
                throw ValidationException::withMessages([
                    'tanggal_pengajuan_keluar' => 'Selesaikan pengajuan perpanjangan kontrak terlebih dahulu.',
                ]);
            }

            // Hitung seluruh masa sewa sampai akhir kontrak awal.
            $tanggalMulai = Carbon::parse($contract->tanggal_mulai);
            $jumlahBulan = max(
                1,
                (int) ceil($tanggalMulai->diffInMonths($tanggalAkhirKontrak))
            );

            $totalKewajiban = (int) $contract->harga_sewa * $jumlahBulan;

            // Ambil tagihan yang terkait dengan kontrak atau booking ini.
            $tagihans = Tagihan::query()
                ->where(function ($query) use ($contract) {
                    $query->where('contract_id', $contract->id);

                    if ($contract->booking_id) {
                        $query->orWhere('booking_id', $contract->booking_id);
                    }
                })
                ->with([
                    'pembayarans' => function ($query) {
                        $query->where('status', 'disetujui');
                    },
                ])
                ->get();

            // Hanya pembayaran yang sudah disetujui yang menjadi kredit.
            $totalSudahDibayar = (int) $tagihans->sum(
                fn ($tagihan) => $tagihan->pembayarans->sum('jumlah_bayar')
            );

            $totalSudahDibayar = min(
                $totalSudahDibayar,
                $totalKewajiban
            );

            ContractTermination::create([
                'contract_id' => $contract->id,
                'user_id' => $userId,
                'tanggal_pengajuan_keluar' => $tanggalKeluar->toDateString(),
                'alasan_penghentian' => $validated['alasan_penghentian'],
                'total_kewajiban_sewa' => $totalKewajiban,
                'total_sudah_dibayar' => $totalSudahDibayar,
                'sisa_kewajiban' => max(
                    0,
                    $totalKewajiban - $totalSudahDibayar
                ),
                'status' => 'menunggu',
            ]);
        });

        return redirect()
            ->route('penghuni.dashboard')
            ->with(
                'success',
                'Pengajuan pemberhentian kontrak berhasil dikirim. Silakan tunggu persetujuan owner.'
            );
    }
}