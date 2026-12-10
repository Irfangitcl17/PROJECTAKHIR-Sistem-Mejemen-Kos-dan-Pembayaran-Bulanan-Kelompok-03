<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\DapurLog;
use App\Models\Kamar;
use App\Models\PetugasActivity;
use App\Models\PetugasTask;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AktivitasController extends Controller
{
    public function index(): View
    {
        $activities = Schema::hasTable('petugas_activities')
            ? PetugasActivity::query()
                ->latest()
                ->get()
                ->map(function (PetugasActivity $activity): array {
                    return [
                        'id' => 'ACT-' . str_pad((string) $activity->id, 5, '0', STR_PAD_LEFT),
                        'title' => $activity->title,
                        'description' => $activity->description ?? '',
                        'category' => $activity->category,
                        'actor' => $activity->actor,
                        'date' => $activity->created_at?->toIso8601String(),
                    ];
                })
                ->values()
            : collect();

        $keluhanList = Schema::hasTable('complaints')
            ? Complaint::with(['user', 'kamar', 'petugas'])
                ->orderByRaw("CASE WHEN status = 'baru' THEN 0 WHEN status = 'diproses' THEN 1 ELSE 2 END")
                ->latest()
                ->get()
            : collect();

        $tugasList = Schema::hasTable('petugas_tasks')
            ? PetugasTask::with(['petugas', 'kamar'])
                ->orderByRaw("CASE WHEN status = 'terjadwal' THEN 0 WHEN status = 'dikerjakan' THEN 1 ELSE 2 END")
                ->latest('tanggal_tugas')
                ->latest('id')
                ->get()
            : collect();

        $dapurLogs = Schema::hasTable('dapur_logs')
            ? DapurLog::with('petugas')
                ->latest()
                ->take(10)
                ->get()
            : collect();

        $kamars = Kamar::orderBy('nomor_kamar')->get();

        return view('petugas.aktivitas', [
            'activities' => $activities,
            'keluhanList' => $keluhanList,
            'tugasList' => $tugasList,
            'dapurLogs' => $dapurLogs,
            'kamars' => $kamars,
        ]);
    }

    public function updateKeluhan(Request $request, Complaint $complaint): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:baru,diproses,selesai'],
            'catatan_petugas' => ['nullable', 'string', 'max:1000'],
        ]);

        $complaint->update([
            'status' => $validated['status'],
            'ditangani_oleh' => $request->user()->id,
            'catatan_petugas' => $validated['catatan_petugas']
                ? trim($validated['catatan_petugas'])
                : $complaint->catatan_petugas,
        ]);

        return back()->with('success', 'Status keluhan berhasil diperbarui.');
    }

    public function storeTugas(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'peran_tugas' => ['required', 'in:penjaga,pembersih,pengelola'],
            'kamar_id' => ['nullable', 'integer', 'exists:kamars,id'],
            'judul' => ['required', 'string', 'min:3', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:terjadwal,dikerjakan,selesai'],
            'tanggal_tugas' => ['required', 'date'],
            'catatan_hasil' => ['nullable', 'string', 'max:500'],
        ]);

        PetugasTask::create([
            'petugas_id' => $request->user()->id,
            'kamar_id' => $validated['kamar_id'] ?? null,
            'peran_tugas' => $validated['peran_tugas'],
            'judul' => trim($validated['judul']),
            'deskripsi' => $validated['deskripsi'] ?? null,
            'status' => $validated['status'],
            'tanggal_tugas' => $validated['tanggal_tugas'],
            'catatan_hasil' => $validated['catatan_hasil'] ?? null,
        ]);

        return back()->with('success', 'Aktivitas tugas petugas berhasil dicatat.');
    }

    public function updateTugas(Request $request, PetugasTask $petugasTask): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:terjadwal,dikerjakan,selesai'],
            'catatan_hasil' => ['nullable', 'string', 'max:500'],
        ]);

        $petugasTask->update([
            'status' => $validated['status'],
            'catatan_hasil' => $validated['catatan_hasil'] ?? $petugasTask->catatan_hasil,
        ]);

        return back()->with('success', 'Status tugas petugas berhasil diperbarui.');
    }
}
