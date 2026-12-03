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
            && (bool) $user->is_master;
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
            ->orderByRaw("
                CASE
                    WHEN role = 'owner' AND is_master = TRUE THEN 1
                    WHEN role = 'owner' THEN 2
                    WHEN role = 'petugas' AND is_master = TRUE THEN 3
                    WHEN role = 'petugas' THEN 4
                    WHEN role = 'user' THEN 5
                    ELSE 6
                END ASC
            ")
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc')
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
     * Hanya Owner Master yang boleh membuat akun Owner.
     * Akun baru tidak otomatis menjadi akun Master.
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

        // is_master tidak diambil dari form.
        // Akun baru mengikuti nilai default database, yaitu false.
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

        // Owner Master selalu dilindungi.
        if (
            $pengguna->role === 'owner'
            && (bool) $pengguna->is_master
        ) {
            return back()->with(
                'error',
                'Akun Owner Master dilindungi dan tidak dapat diubah.'
            );
        }

        // Petugas Master hanya dapat dikelola oleh Owner Master.
        if (
            $pengguna->role === 'petugas'
            && (bool) $pengguna->is_master
            && !$isMaster
        ) {
            return back()->with(
                'error',
                'Hanya Owner Master yang dapat mengubah akun Petugas Master.'
            );
        }

        // Owner tambahan hanya dapat dikelola oleh Owner Master.
        if (
            $pengguna->role === 'owner'
            && !$isMaster
        ) {
            return back()->with(
                'error',
                'Hanya Owner Master yang dapat mengelola akun Owner.'
            );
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

        // Akun sendiri tidak boleh mengganti role.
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

        // Role Petugas Master harus tetap Petugas.
        if (
            $pengguna->role === 'petugas'
            && (bool) $pengguna->is_master
            && $validated['role'] !== 'petugas'
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'role' => 'Role akun Petugas Master tidak dapat diubah.',
                ]);
        }

        // Role akun Master lainnya juga tidak boleh diubah.
        if (
            (bool) $pengguna->is_master
            && $pengguna->role !== 'petugas'
            && $pengguna->role !== $validated['role']
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'role' => 'Role akun Master tidak dapat diubah.',
                ]);
        }

        // Hanya Owner Master yang boleh menetapkan role Owner.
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

        // Jangan menerima perubahan is_master dari form.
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

        // Owner Master selalu dilindungi.
        if (
            $pengguna->role === 'owner'
            && (bool) $pengguna->is_master
        ) {
            return back()->with(
                'error',
                'Akun Owner Master dilindungi dan tidak dapat dihapus.'
            );
        }

        // Petugas Master hanya dapat dihapus oleh Owner Master.
        if (
            $pengguna->role === 'petugas'
            && (bool) $pengguna->is_master
            && !$isMaster
        ) {
            return back()->with(
                'error',
                'Hanya Owner Master yang dapat menghapus akun Petugas Master.'
            );
        }

        // Owner tambahan hanya dapat dihapus oleh Owner Master.
        if (
            $pengguna->role === 'owner'
            && !$isMaster
        ) {
            return back()->with(
                'error',
                'Hanya Owner Master yang dapat menghapus akun Owner.'
            );
        }

        // Periksa relasi dan riwayat sebelum penghapusan.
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
