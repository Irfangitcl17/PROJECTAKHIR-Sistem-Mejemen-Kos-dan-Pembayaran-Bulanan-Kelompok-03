<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Contract;
use App\Models\ContractExtension;
use App\Services\KosBusinessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class ContractExtensionController extends Controller
{
    /**
     * Menyimpan pengajuan perpanjangan kontrak dari penghuni.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'durasi_bulan' => [
                'required',
                'integer',
                'min:1',
                'max:12',
            ],
            'catatan_penghuni' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'durasi_bulan.required' => 'Durasi perpanjangan wajib dipilih.',
            'durasi_bulan.integer' => 'Durasi perpanjangan tidak valid.',
            'durasi_bulan.min' => 'Perpanjangan minimal 1 bulan.',
            'durasi_bulan.max' => 'Perpanjangan maksimal 12 bulan.',
            'catatan_penghuni.max' => 'Catatan maksimal 1000 karakter.',
        ]);

        $userId = Auth::id();

        DB::transaction(function () use ($validated, $userId) {

            // Ambil kontrak aktif milik penghuni yang sedang login.
            $contract = Contract::where('user_id', $userId)
                ->where('status', 'aktif')
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (!$contract) {
                $bookingAktif = Booking::query()
                    ->where('user_id', $userId)
                    ->where('status', 'disetujui')
                    ->where(function ($query) {
                        $query->whereNull('tanggal_keluar')
                            ->orWhereDate('tanggal_keluar', '>=', today());
                    })
                    ->latest('tanggal_masuk')
                    ->first();

                if ($bookingAktif) {
                    $contract = app(KosBusinessService::class)->ensureActiveContractForBooking($bookingAktif);
                }
            }

            if (!$contract) {
                throw ValidationException::withMessages([
                    'durasi_bulan' => 'Kamu belum memiliki kontrak aktif yang dapat diperpanjang.',
                ]);
            }

            if (!$contract->tanggal_akhir) {
                throw ValidationException::withMessages([
                    'durasi_bulan' => 'Tanggal akhir kontrak belum tersedia.',
                ]);
            }

            // Pastikan belum ada pengajuan yang masih menunggu.
            $pengajuanMenunggu = ContractExtension::where(
                'contract_id',
                $contract->id
            )
                ->where('user_id', $userId)
                ->where('status', 'menunggu')
                ->exists();

            if ($pengajuanMenunggu) {
                throw ValidationException::withMessages([
                    'durasi_bulan' => 'Kamu masih memiliki pengajuan perpanjangan yang menunggu persetujuan owner.',
                ]);
            }

            $tanggalAkhirLama = Carbon::parse($contract->tanggal_akhir);

            // Tanggal akhir baru dihitung dari akhir kontrak saat ini.
            $tanggalAkhirBaru = $tanggalAkhirLama->copy()
                ->addMonthsNoOverflow((int) $validated['durasi_bulan']);

            ContractExtension::create([
                'contract_id' => $contract->id,
                'user_id' => $userId,
                'tanggal_akhir_sebelumnya' => $tanggalAkhirLama->toDateString(),
                'tanggal_akhir_diajukan' => $tanggalAkhirBaru->toDateString(),
                'durasi_bulan' => (int) $validated['durasi_bulan'],
                'harga_sewa_baru' => null,
                'catatan_penghuni' => $validated['catatan_penghuni'] ?? null,
                'status' => 'menunggu',
            ]);
        });

        return redirect()
            ->route('penghuni.dashboard')
            ->with(
                'success',
                'Pengajuan perpanjangan kontrak berhasil dikirim. Silakan tunggu persetujuan owner.'
            );
    }
}
