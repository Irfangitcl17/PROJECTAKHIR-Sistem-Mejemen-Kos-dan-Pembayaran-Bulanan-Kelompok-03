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
     *
     * Urutan akun dibuat tetap:
     * 1. Owner Master
     * 2. Owner tambahan
     * 3. Petugas Master
     * 4. Petugas tambahan
     * 5. User / Penghuni
     *
     * Urutan ini tetap berlaku ketika pencarian dan filter role digunakan.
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
            $roleFilter = $request->role;
            if (in_array($roleFilter, ['owner', 'admin'], true)) {
                $query->whereIn('role', ['owner', 'admin']);
            } elseif (in_array($roleFilter, ['user', 'penghuni'], true)) {
                $query->whereIn('role', ['user', 'penghuni']);
            } else {
                $query->where('role', $roleFilter);
            }
        }

        $pengguna = $query
            ->withCount([
                'bookings',
                'pembayarans',
                'pembayaranDiverifikasi',
            ])

            // PostgreSQL dan MySQL sama-sama mendukung TRUE.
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

            // Dalam kelompok yang sama, akun yang lebih dahulu dibuat
            // ditampilkan lebih dahulu.
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc')

            ->paginate(10)
            ->withQueryString();

        $ringkasan = [
            'total' => User::count(),
<<<<<<< HEAD
            'owner' => User::whereIn('role', ['owner', 'admin'])->count(),
            'admin' => User::whereIn('role', ['owner', 'admin'])->count(),
            'petugas' => User::where('role', 'petugas')->count(),
            'user' => User::whereIn('role', ['user', 'penghuni'])->count(),
            'penghuni' => User::whereIn('role', ['user', 'penghuni'])->count(),
=======
            'owner' => User::where('role', 'owner')->count(),
            'petugas' => User::where('role', 'petugas')->count(),
            'user' => User::where('role', 'user')->count(),
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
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
<<<<<<< HEAD
                Rule::in(['owner', 'admin', 'petugas', 'user', 'penghuni']),
=======
                Rule::in(['owner', 'petugas', 'user']),
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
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
        $validated['role'] = match ($validated['role']) {
            'admin' => 'owner',
            'penghuni' => 'user',
            default => $validated['role'],
        };

        // is_master tidak diambil dari form.
        // Database otomatis memberikan nilai default false.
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

        // Akun Master dilindungi dari pengelolaan Owner tambahan.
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
<<<<<<< HEAD
                Rule::in(['owner', 'admin', 'petugas', 'user', 'penghuni']),
=======
                Rule::in(['owner', 'petugas', 'user']),
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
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

<<<<<<< HEAD
        $validated['role'] = match ($validated['role']) {
            'admin' => 'owner',
            'penghuni' => 'user',
            default => $validated['role'],
        };

        $userLogin = $request->user();

        // Owner/Admin tidak boleh mengubah role akunnya sendiri menjadi non-owner.
        if (
            $userLogin &&
            $userLogin->id === $pengguna->id &&
            $validated['role'] !== 'owner'
=======
        // Akun yang sedang digunakan tidak boleh mengganti role sendiri.
        if (
            $userLogin->id === $pengguna->id
            && $validated['role'] !== $pengguna->role
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'role' => 'Role akun yang sedang digunakan tidak dapat diubah.',
                ]);
        }

<<<<<<< HEAD
        // Lindungi satu-satunya akun Owner/Admin.
        if (
            $pengguna->isOwner() &&
            $validated['role'] !== 'owner' &&
            User::whereIn('role', ['owner', 'admin'])->count() <= 1
=======
        // Role akun Master tidak boleh diubah.
        if (
            $pengguna->is_master
            && (
                $pengguna->id === $userLogin->id
                || $pengguna->role !== $validated['role']
            )
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
        ) {
            return back()
                ->withInput()
                ->withErrors([
<<<<<<< HEAD
                    'role' => 'Tidak dapat mengubah role karena sistem harus memiliki minimal satu Owner/Admin.',
=======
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
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
                ]);
        }

        $validated['name'] = trim($validated['name']);
        $validated['email'] = strtolower(trim($validated['email']));
        $validated['phone'] = isset($validated['phone'])
            ? trim($validated['phone'])
            : null;
        $validated['role'] = match ($validated['role']) {
            'admin' => 'owner',
            'penghuni' => 'user',
            default => $validated['role'],
        };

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

<<<<<<< HEAD
        // Lindungi Owner/Admin terakhir.
        if (
            $pengguna->isOwner() &&
            User::whereIn('role', ['owner', 'admin'])->count() <= 1
        ) {
            return back()->with(
                'error',
                'Akun Owner/Admin terakhir tidak dapat dihapus.'
=======
        // Akun Master tidak boleh dihapus oleh siapa pun.
        if ($pengguna->is_master) {
            return back()->with(
                'error',
                'Akun Master dilindungi dan tidak dapat dihapus.'
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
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
