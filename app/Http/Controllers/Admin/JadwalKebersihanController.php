<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChecklistKebersihan;
use App\Models\JadwalKebersihan;
use App\Models\User;
use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JadwalKebersihanController extends Controller
{
    /**
     * Menampilkan seluruh jadwal kebersihan.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => [
                'nullable',
                Rule::in([
                    'dijadwalkan',
                    'dikerjakan',
                    'selesai',
                    'dibatalkan',
                ]),
            ],
        ]);

        $query = JadwalKebersihan::with([
            'petugas',
            'pembuat',
            'kamar',
            'checklists',
        ])->latest('tanggal');

        if (!empty($validated['search'])) {
            $search = trim($validated['search']);

            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('area', 'like', "%{$search}%")
                    ->orWhereHas('petugas', function ($petugas) use ($search) {
                        $petugas->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        $jadwals = $query->paginate(10)->withQueryString();

        $petugas = User::where('role', 'petugas')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        $kamars = Kamar::orderBy('nomor_kamar')->get([
            'id',
            'nomor_kamar',
        ]);

        $totalJadwal = JadwalKebersihan::count();
        $jadwalMenunggu = JadwalKebersihan::where(
            'status',
            'dijadwalkan'
        )->count();

        $jadwalDikerjakan = JadwalKebersihan::where(
            'status',
            'dikerjakan'
        )->count();

        $jadwalSelesai = JadwalKebersihan::where(
            'status',
            'selesai'
        )->count();

        return view('admin.jadwal-kebersihan.index', compact(
            'jadwals',
            'petugas',
            'kamars',
            'totalJadwal',
            'jadwalMenunggu',
            'jadwalDikerjakan',
            'jadwalSelesai'
        ));
    }

    /**
     * Menyimpan jadwal kebersihan baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'petugas_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', 'petugas'),
            ],
            'kamar_id' => [
                'nullable',
                'integer',
                'exists:kamars,id',
            ],
            'judul' => ['required', 'string', 'max:150'],
            'area' => ['required', 'string', 'max:100'],
            'instruksi' => ['nullable', 'string', 'max:2000'],
            'tanggal' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'waktu_mulai' => ['nullable', 'date_format:H:i'],
            'waktu_selesai' => [
                'nullable',
                'date_format:H:i',
                'after:waktu_mulai',
            ],
            'checklists' => ['required', 'array', 'min:1', 'max:30'],
            'checklists.*' => ['required', 'string', 'max:150'],
        ], [
            'petugas_id.required' => 'Petugas wajib dipilih.',
            'petugas_id.exists' => 'Petugas yang dipilih tidak valid.',
            'judul.required' => 'Judul jadwal wajib diisi.',
            'area.required' => 'Area kebersihan wajib diisi.',
            'tanggal.required' => 'Tanggal kebersihan wajib diisi.',
            'tanggal.after_or_equal' => 'Tanggal tidak boleh sebelum hari ini.',
            'waktu_selesai.after' => 'Waktu selesai harus setelah waktu mulai.',
            'checklists.required' => 'Checklist kebersihan wajib diisi.',
            'checklists.min' => 'Minimal harus ada satu tugas checklist.',
            'checklists.*.required' => 'Nama tugas checklist tidak boleh kosong.',
        ]);

        DB::transaction(function () use ($validated) {
            $jadwal = JadwalKebersihan::create([
                'petugas_id' => $validated['petugas_id'],
                'dibuat_oleh' => Auth::id(),
                'kamar_id' => $validated['kamar_id'] ?? null,
                'judul' => $validated['judul'],
                'area' => $validated['area'],
                'instruksi' => $validated['instruksi'] ?? null,
                'tanggal' => $validated['tanggal'],
                'waktu_mulai' => $validated['waktu_mulai'] ?? null,
                'waktu_selesai' => $validated['waktu_selesai'] ?? null,
                'status' => 'dijadwalkan',
            ]);

            foreach ($validated['checklists'] as $tugas) {
                $jadwal->checklists()->create([
                    'nama_tugas' => trim($tugas),
                ]);
            }
        });

        return back()->with(
            'success',
            'Jadwal kebersihan berhasil dibuat.'
        );
    }

    /**
     * Memperbarui jadwal kebersihan.
     */
    public function update(Request $request, JadwalKebersihan $jadwalKebersihan): RedirectResponse
    {
        $validated = $request->validate([
            'petugas_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', 'petugas'),
            ],
            'kamar_id' => [
                'nullable',
                'integer',
                'exists:kamars,id',
            ],
            'judul' => ['required', 'string', 'max:150'],
            'area' => ['required', 'string', 'max:100'],
            'instruksi' => ['nullable', 'string', 'max:2000'],
            'tanggal' => ['required', 'date'],
            'waktu_mulai' => ['nullable', 'date_format:H:i'],
            'waktu_selesai' => [
                'nullable',
                'date_format:H:i',
                'after:waktu_mulai',
            ],
            'checklists' => ['required', 'array', 'min:1', 'max:30'],
            'checklists.*' => ['required', 'string', 'max:150'],
        ]);

        if (in_array($jadwalKebersihan->status, ['selesai', 'dibatalkan'], true)) {
            return back()->withErrors([
                'jadwal' => 'Jadwal selesai atau dibatalkan tidak dapat diedit.',
            ]);
        }

        DB::transaction(function () use ($jadwalKebersihan, $validated) {
            $jadwalKebersihan->update([
                'petugas_id' => $validated['petugas_id'],
                'kamar_id' => $validated['kamar_id'] ?? null,
                'judul' => $validated['judul'],
                'area' => $validated['area'],
                'instruksi' => $validated['instruksi'] ?? null,
                'tanggal' => $validated['tanggal'],
                'waktu_mulai' => $validated['waktu_mulai'] ?? null,
                'waktu_selesai' => $validated['waktu_selesai'] ?? null,
            ]);

            $jadwalKebersihan->checklists()->delete();

            foreach ($validated['checklists'] as $tugas) {
                $jadwalKebersihan->checklists()->create([
                    'nama_tugas' => trim($tugas),
                ]);
            }
        });

        return back()->with(
            'success',
            'Jadwal kebersihan berhasil diperbarui.'
        );
    }

    /**
     * Membatalkan jadwal kebersihan.
     */
    public function destroy(JadwalKebersihan $jadwalKebersihan): RedirectResponse
    {
        if ($jadwalKebersihan->status === 'dikerjakan') {
            return back()->withErrors([
                'jadwal' => 'Jadwal yang sedang dikerjakan tidak dapat dihapus.',
            ]);
        }

        if ($jadwalKebersihan->status === 'selesai') {
            return back()->withErrors([
                'jadwal' => 'Jadwal yang sudah selesai tidak dapat dihapus.',
            ]);
        }

        $jadwalKebersihan->update([
            'status' => 'dibatalkan',
        ]);

        return back()->with(
            'success',
            'Jadwal kebersihan berhasil dibatalkan.'
        );
    }
}
