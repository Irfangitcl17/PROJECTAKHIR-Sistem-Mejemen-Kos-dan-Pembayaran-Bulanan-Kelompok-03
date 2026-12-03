<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LaporanKerusakanController extends Controller
{
    /**
     * Menampilkan daftar laporan kerusakan untuk Petugas.
     *
     * Petugas dapat melihat:
     * - Laporan yang belum ditangani.
     * - Laporan yang sudah menjadi tanggung jawabnya.
     */
    public function index(Request $request): View
    {
        // Validasi filter pencarian.
        $validated = $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:100',
            ],
            'status' => [
                'nullable',
                Rule::in(['baru', 'diproses', 'selesai']),
            ],
        ]);

        $petugasId = Auth::id();

        /*
        |--------------------------------------------------------------------------
        | Query Laporan
        |--------------------------------------------------------------------------
        */

        $query = Complaint::with([
            'user',
            'kamar',
            'petugas',
        ])->where(function ($q) use ($petugasId) {
            $q->whereNull('ditangani_oleh')
                ->orWhere('ditangani_oleh', $petugasId);
        });

        // Pencarian berdasarkan judul, deskripsi, kategori,
        // nama penghuni, dan nomor kamar.
        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where(
                            'name',
                            'like',
                            "%{$search}%"
                        );
                    })
                    ->orWhereHas('kamar', function ($kamarQuery) use ($search) {
                        $kamarQuery->where(
                            'nomor_kamar',
                            'like',
                            "%{$search}%"
                        );
                    });
            });
        }

        // Filter status laporan.
        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        /*
        |--------------------------------------------------------------------------
        | Pengurutan dan Pagination
        |--------------------------------------------------------------------------
        */

        $laporans = $query
            ->orderByRaw("
                CASE
                    WHEN status = 'baru' THEN 1
                    WHEN status = 'diproses' THEN 2
                    WHEN status = 'selesai' THEN 3
                    ELSE 4
                END
            ")
            ->latest()
            ->paginate(10)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Statistik Laporan
        |--------------------------------------------------------------------------
        */

        $statistikQuery = Complaint::where(function ($q) use ($petugasId) {
            $q->whereNull('ditangani_oleh')
                ->orWhere('ditangani_oleh', $petugasId);
        });

        $totalLaporan = (clone $statistikQuery)->count();

        $laporanBaru = (clone $statistikQuery)
            ->where('status', 'baru')
            ->count();

        $laporanDiproses = (clone $statistikQuery)
            ->where('status', 'diproses')
            ->count();

        $laporanSelesai = (clone $statistikQuery)
            ->where('status', 'selesai')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Kirim Data ke Blade
        |--------------------------------------------------------------------------
        */

        return view('petugas.laporan-kerusakan.index', compact(
            'laporans',
            'totalLaporan',
            'laporanBaru',
            'laporanDiproses',
            'laporanSelesai'
        ));
    }

    /**
     * Memperbarui status dan catatan penanganan laporan.
     */
    public function update(
        Request $request,
        Complaint $complaint
    ): RedirectResponse {

        // Validasi input.
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['diproses', 'selesai']),
            ],
            'catatan_petugas' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'status.required' => 'Status penanganan wajib dipilih.',
            'status.in' => 'Status penanganan tidak valid.',
            'catatan_petugas.max' => 'Catatan maksimal 1.000 karakter.',
        ]);

        $petugasId = Auth::id();

        /*
        |--------------------------------------------------------------------------
        | Proses Pembaruan dengan Database Transaction
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $complaint,
            $validated,
            $petugasId
        ) {
            $laporan = Complaint::whereKey($complaint->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan laporan belum ditangani Petugas lain.
            if (
                $laporan->ditangani_oleh !== null &&
                (int) $laporan->ditangani_oleh !== (int) $petugasId
            ) {
                abort(
                    403,
                    'Laporan ini sudah menjadi tanggung jawab Petugas lain.'
                );
            }

            // Laporan selesai tidak boleh diubah kembali.
            if ($laporan->status === 'selesai') {
                throw ValidationException::withMessages([
                    'status' => 'Laporan ini sudah selesai ditangani.',
                ]);
            }

            // Petugas harus memproses laporan sebelum menyelesaikannya.
            if (
                $validated['status'] === 'selesai' &&
                $laporan->status !== 'diproses'
            ) {
                throw ValidationException::withMessages([
                    'status' => 'Laporan harus berstatus Diproses sebelum diselesaikan.',
                ]);
            }

            // Simpan perubahan.
            $laporan->update([
                'status' => $validated['status'],
                'catatan_petugas' => $validated['catatan_petugas'] ?? null,
                'ditangani_oleh' => $petugasId,
            ]);
        });

        /*
        |--------------------------------------------------------------------------
        | Redirect dengan Notifikasi
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('petugas.laporan-kerusakan.index')
            ->with(
                'success',
                'Laporan kerusakan berhasil diperbarui.'
            );
    }
}
