<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class PenggunaController extends Controller
{
    /**
     * Memastikan akun yang sedang login adalah Owner Master.
     */
    private function isOwnerMaster(?User $user): bool
    {
        return $user !== null
            && $user->role === 'owner'
            && $user->is_master === true;
    }

    /**
     * Menampilkan seluruh akun pengguna.
     */
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'role' => [
                'nullable',
                Rule::in(['owner', 'petugas', 'user']),
            ],
        ]);

        $query = User::query();

        if ($request->filled('search')) {
            $keyword = trim($request->search);

            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%")
                    ->orWhere('phone', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $pengguna = $query
            ->withCount([
                'bookings',
                'pembayarans',
                'pembayaranDiverifikasi',
            ])
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $ringkasan = [
            'total' => User::count(),
            'owner' => User::where('role', 'owner')->count(),
            'petugas' => User::where('role', 'petugas')->count(),
            'user' => User::where('role', 'user')->count(),
        ];

        return view('admin.pengguna.index', compact(
            'pengguna',
            'ringkasan'
        ));
    }

    /**
     * Menambahkan akun pengguna.
     *
     * Hanya Owner Master yang boleh membuat Owner tambahan.
     * Owner biasa hanya boleh membuat akun Petugas dan Penghuni.
     */
    public function store(Request $request)
    {
        $userLogin = $request->user();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:100',
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^[0-9+().\-\s]+$/',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'max:72',
            ],
            'role' => [
                'required',
                Rule::in(['owner', 'petugas', 'user']),
            ],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'name.min' => 'Nama minimal 3 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'phone.regex' => 'Format nomor HP tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'role.required' => 'Role pengguna wajib dipilih.',
            'role.in' => 'Role pengguna tidak valid.',
        ]);

        // Owner biasa tidak boleh membuat akun Owner.
        if (
            $validated['role'] === 'owner'
            && !$this->isOwnerMaster($userLogin)
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'role' => 'Hanya Owner Master yang dapat menambahkan akun Owner.',
                ]);
        }

        $validated['name'] = trim($validated['name']);
        $validated['email'] = strtolower(trim($validated['email']));
        $validated['phone'] = isset($validated['phone'])
            ? trim($validated['phone'])
            : null;

        // Akun baru selalu bukan akun Master.
        // is_master tidak berasal dari input pengguna.
        $validated['is_master'] = false;

        User::create($validated);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    /**
     * Memperbarui akun pengguna.
     */
    public function update(Request $request, User $pengguna)
    {
        $userLogin = $request->user();

        $isMaster = $this->isOwnerMaster($userLogin);

        // Akun Master hanya boleh dikelola oleh dirinya sendiri
        // atau tidak boleh diubah oleh Owner tambahan.
        if ($pengguna->is_master && !$isMaster) {
            return back()
                ->withInput()
                ->withErrors([
                    'role' => 'Akun Master dilindungi dan tidak dapat diubah oleh Owner tambahan.',
                ]);
        }

        // Owner tambahan tidak boleh mengelola akun Owner lain.
        if (
            $pengguna->role === 'owner'
            && !$isMaster
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'role' => 'Hanya Owner Master yang dapat mengelola akun Owner.',
                ]);
        }

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:100',
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($pengguna->id),
            ],
            'phone' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^[0-9+().\-\s]+$/',
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
                'max:72',
            ],
            'role' => [
                'required',
                Rule::in(['owner', 'petugas', 'user']),
            ],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'name.min' => 'Nama minimal 3 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'phone.regex' => 'Format nomor HP tidak valid.',
            'password.min' => 'Password minimal 8 karakter.',
            'role.required' => 'Role pengguna wajib dipilih.',
            'role.in' => 'Role pengguna tidak valid.',
        ]);

        // Akun yang sedang digunakan tidak boleh mengganti role sendiri.
        if (
            $userLogin->id === $pengguna->id
            && $validated['role'] !== $pengguna->role
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'role' => 'Role akun yang sedang digunakan tidak dapat diubah.',
                ]);
        }

        // Status Master tidak boleh diubah menjadi role selain role asalnya.
        if (
            $pengguna->is_master
            && (
                ($pengguna->id === $userLogin->id)
                || $pengguna->role !== $validated['role']
            )
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'role' => 'Role akun Master tidak dapat diubah.',
                ]);
        }

        // Hanya Owner Master yang boleh memberikan role Owner.
        if (
            $validated['role'] === 'owner'
            && !$isMaster
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'role' => 'Hanya Owner Master yang dapat menetapkan role Owner.',
                ]);
        }

        $validated['name'] = trim($validated['name']);
        $validated['email'] = strtolower(trim($validated['email']));
        $validated['phone'] = isset($validated['phone'])
            ? trim($validated['phone'])
            : null;

        // Password kosong berarti password lama dipertahankan.
        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        // Jangan pernah menerima perubahan is_master dari form.
        unset($validated['is_master']);

        $pengguna->update($validated);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Menghapus akun pengguna.
     */
    public function destroy(Request $request, User $pengguna)
    {
        $userLogin = $request->user();

        $isMaster = $this->isOwnerMaster($userLogin);

        // Akun sendiri tidak boleh dihapus.
        if ($userLogin->id === $pengguna->id) {
            return back()->with(
                'error',
                'Akun yang sedang digunakan tidak dapat dihapus.'
            );
        }

        // Akun Master tidak boleh dihapus oleh siapa pun.
        if ($pengguna->is_master) {
            return back()->with(
                'error',
                'Akun Master dilindungi dan tidak dapat dihapus.'
            );
        }

        // Owner tambahan tidak boleh menghapus akun Owner lain.
        if (
            $pengguna->role === 'owner'
            && !$isMaster
        ) {
            return back()->with(
                'error',
                'Hanya Owner Master yang dapat menghapus akun Owner.'
            );
        }

        // Periksa relasi dan riwayat transaksi sebelum penghapusan.
        $memilikiBooking = $pengguna->bookings()->exists();

        $memilikiPembayaran = $pengguna->pembayarans()->exists();

        $pernahMemverifikasi = $pengguna
            ->pembayaranDiverifikasi()
            ->exists();

        $memilikiProfilPenyewa = $pengguna
            ->tenantProfile()
            ->exists();

        $memilikiKontrak = $pengguna
            ->contracts()
            ->exists();

        if (
            $memilikiBooking
            || $memilikiPembayaran
            || $pernahMemverifikasi
            || $memilikiProfilPenyewa
            || $memilikiKontrak
        ) {
            return back()->with(
                'error',
                'Akun tidak dapat dihapus karena masih memiliki riwayat booking, pembayaran, profil penyewa, atau kontrak. Data akun tetap dipertahankan.'
            );
        }

        DB::transaction(function () use ($pengguna) {
            $pengguna->delete();
        });

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }
}
