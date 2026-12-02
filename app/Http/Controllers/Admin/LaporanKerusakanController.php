<?php

namespace App\Http\Controllers\Admin;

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
     * Menampilkan seluruh laporan kerusakan dari penghuni.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => [
                'nullable',
                Rule::in(['baru', 'diproses', 'selesai']),
            ],
        ]);

        $query = Complaint::with([
            'user',
            'kamar',
            'petugas',
        ]);

        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhere('catatan_petugas', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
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

        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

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

        $totalLaporan = Complaint::count();

        $laporanBaru = Complaint::where('status', 'baru')->count();

        $laporanDiproses = Complaint::where('status', 'diproses')->count();

        $laporanSelesai = Complaint::where('status', 'selesai')->count();

        return view('admin.laporan-kerusakan.index', compact(
            'laporans',
            'totalLaporan',
            'laporanBaru',
            'laporanDiproses',
            'laporanSelesai'
        ));
    }

    /**
     * Admin mengambil alih atau memperbarui penanganan laporan.
     */
    public function update(
        Request $request,
        Complaint $complaint
    ): RedirectResponse {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['diproses', 'selesai']),
            ],
            'catatan_petugas' => [
                'required',
                'string',
                'min:3',
                'max:1000',
            ],
        ], [
            'status.required' => 'Status penanganan wajib dipilih.',
            'status.in' => 'Status penanganan tidak valid.',
            'catatan_petugas.required' => 'Catatan penanganan wajib diisi.',
            'catatan_petugas.min' => 'Catatan minimal 3 karakter.',
            'catatan_petugas.max' => 'Catatan maksimal 1.000 karakter.',
        ]);

        DB::transaction(function () use ($complaint, $validated) {
            $laporan = Complaint::with('petugas')
                ->whereKey($complaint->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($laporan->status === 'selesai') {
                throw ValidationException::withMessages([
                    'status' => 'Laporan yang sudah selesai tidak dapat diubah kembali.',
                ]);
            }

            $admin = Auth::user();
            $waktu = now()->format('d-m-Y H:i');

            $riwayat = [];

            // Catat penangan sebelumnya sebelum Admin mengambil alih.
            if ($laporan->ditangani_oleh) {
                $penanganLama = $laporan->petugas;

                if ($penanganLama) {
                    $namaPenanganLama = $penanganLama->name;

                    $jenisPenanganLama = $penanganLama->role === 'owner'
                        ? 'Admin/Owner'
                        : 'Petugas';

                    if ((int) $laporan->ditangani_oleh !== (int) $admin->id) {
                        $riwayat[] = "[{$waktu}] Pengambilalihan oleh Admin/Owner: {$admin->name}. Sebelumnya ditangani oleh {$jenisPenanganLama}: {$namaPenanganLama}.";
                    }
                }
            }

            $riwayat[] = "[{$waktu}] Catatan Admin/Owner ({$admin->name}): {$validated['catatan_petugas']}";

            $catatanLama = trim((string) $laporan->catatan_petugas);

            $catatanBaru = $catatanLama !== ''
                ? $catatanLama . "\n\n" . implode("\n", $riwayat)
                : implode("\n", $riwayat);

            $laporan->update([
                'ditangani_oleh' => $admin->id,
                'status' => $validated['status'],
                'catatan_petugas' => $catatanBaru,
            ]);
        });

        return redirect()
            ->route('admin.laporan-kerusakan.index')
            ->with('success', 'Penanganan laporan berhasil diperbarui.');
    }
}
