<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\JadwalKebersihan;
use App\Models\ChecklistKebersihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class JadwalKebersihanController extends Controller
{
    /**
     * Menampilkan jadwal kebersihan yang ditugaskan
     * kepada Petugas yang sedang login.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => [
                'nullable',
                'in:dijadwalkan,dikerjakan,selesai,dibatalkan'
            ],
        ]);

        $query = JadwalKebersihan::with([
            'kamar',
            'checklists',
            'pembuat',
        ])->where('petugas_id', Auth::id());

        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('area', 'like', "%{$search}%")
                    ->orWhere('instruksi', 'like', "%{$search}%");
            });
        }

        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        $jadwals = $query
            ->orderByRaw("
                CASE
                    WHEN status = 'dikerjakan' THEN 1
                    WHEN status = 'dijadwalkan' THEN 2
                    WHEN status = 'selesai' THEN 3
                    ELSE 4
                END
            ")
            ->orderBy('tanggal')
            ->orderBy('waktu_mulai')
            ->paginate(10)
            ->withQueryString();

        $statistik = [
            'total' => JadwalKebersihan::where(
                'petugas_id',
                Auth::id()
            )->count(),

            'dijadwalkan' => JadwalKebersihan::where(
                'petugas_id',
                Auth::id()
            )->where('status', 'dijadwalkan')->count(),

            'dikerjakan' => JadwalKebersihan::where(
                'petugas_id',
                Auth::id()
            )->where('status', 'dikerjakan')->count(),

            'selesai' => JadwalKebersihan::where(
                'petugas_id',
                Auth::id()
            )->where('status', 'selesai')->count(),
        ];

        return view('petugas.jadwal-kebersihan.index', compact(
            'jadwals',
            'statistik'
        ));
    }

    /**
     * Memperbarui checklist tugas kebersihan.
     */
    public function updateChecklist(
        Request $request,
        JadwalKebersihan $jadwalKebersihan,
        ChecklistKebersihan $checklist
    ): RedirectResponse {
        $validated = $request->validate([
            'selesai' => ['required', 'boolean'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        // Pastikan jadwal memang milik Petugas yang login.
        abort_unless(
            (int) $jadwalKebersihan->petugas_id === (int) Auth::id(),
            403,
            'Kamu tidak memiliki akses ke jadwal ini.'
        );

        // Pastikan checklist termasuk dalam jadwal tersebut.
        abort_unless(
            (int) $checklist->jadwal_kebersihan_id === (int) $jadwalKebersihan->id,
            404
        );

        if (in_array(
            $jadwalKebersihan->status,
            ['selesai', 'dibatalkan'],
            true
        )) {
            return back()->with(
                'error',
                'Checklist tidak dapat diubah karena jadwal sudah selesai atau dibatalkan.'
            );
        }

        DB::transaction(function () use (
            $validated,
            $jadwalKebersihan,
            $checklist
        ) {
            $sudahSelesai = (bool) $validated['selesai'];

            $checklist->update([
                'selesai' => $sudahSelesai,
                'catatan' => $validated['catatan'] ?? null,
                'diselesaikan_pada' => $sudahSelesai ? now() : null,
            ]);

            $jadwalKebersihan->load('checklists');

            $totalChecklist = $jadwalKebersihan
                ->checklists()
                ->count();

            $totalSelesai = $jadwalKebersihan
                ->checklists()
                ->where('selesai', true)
                ->count();

            if ($totalChecklist > 0 && $totalChecklist === $totalSelesai) {
                $jadwalKebersihan->update([
                    'status' => 'selesai',
                    'diselesaikan_pada' => now(),
                ]);
            } elseif ($totalSelesai > 0) {
                $jadwalKebersihan->update([
                    'status' => 'dikerjakan',
                    'diselesaikan_pada' => null,
                ]);
            } else {
                $jadwalKebersihan->update([
                    'status' => 'dijadwalkan',
                    'diselesaikan_pada' => null,
                ]);
            }
        });

        return back()->with(
            'success',
            'Checklist berhasil diperbarui.'
        );
    }

    /**
     * Menyimpan catatan Petugas untuk suatu jadwal.
     */
    public function updateCatatan(
        Request $request,
        JadwalKebersihan $jadwalKebersihan
    ): RedirectResponse {
        $validated = $request->validate([
            'catatan_petugas' => ['nullable', 'string', 'max:2000'],
        ]);

        abort_unless(
            (int) $jadwalKebersihan->petugas_id === (int) Auth::id(),
            403,
            'Kamu tidak memiliki akses ke jadwal ini.'
        );

        if (in_array(
            $jadwalKebersihan->status,
            ['selesai', 'dibatalkan'],
            true
        )) {
            return back()->with(
                'error',
                'Catatan tidak dapat diubah karena jadwal sudah selesai atau dibatalkan.'
            );
        }

        $jadwalKebersihan->update([
            'catatan_petugas' => $validated['catatan_petugas'] ?? null,
        ]);

        return back()->with(
            'success',
            'Catatan Petugas berhasil disimpan.'
        );
    }
}
