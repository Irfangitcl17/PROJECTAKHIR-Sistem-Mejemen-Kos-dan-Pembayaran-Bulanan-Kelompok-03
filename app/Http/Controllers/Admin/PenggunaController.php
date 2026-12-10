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
     * Menampilkan seluruh akun pengguna.
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Pencarian nama, email, dan nomor HP.
        if ($request->filled('search')) {
            $keyword = trim($request->search);

            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%")
                    ->orWhere('phone', 'like', "%{$keyword}%");
            });
        }

        // Filter berdasarkan role.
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
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $ringkasan = [
            'total' => User::count(),
            'owner' => User::whereIn('role', ['owner', 'admin'])->count(),
            'admin' => User::whereIn('role', ['owner', 'admin'])->count(),
            'petugas' => User::where('role', 'petugas')->count(),
            'user' => User::whereIn('role', ['user', 'penghuni'])->count(),
            'penghuni' => User::whereIn('role', ['user', 'penghuni'])->count(),
        ];

        return view('admin.pengguna.index', compact(
            'pengguna',
            'ringkasan'
        ));
    }

    /**
     * Menambahkan akun pengguna.
     */
    public function store(Request $request)
    {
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
                Rule::in(['owner', 'admin', 'petugas', 'user', 'penghuni']),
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

        // Password otomatis di-hash melalui cast model User.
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
                Rule::in(['owner', 'admin', 'petugas', 'user', 'penghuni']),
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
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'role' => 'Kamu tidak dapat mengubah role akun yang sedang digunakan.',
                ]);
        }

        // Lindungi satu-satunya akun Owner/Admin.
        if (
            $pengguna->isOwner() &&
            $validated['role'] !== 'owner' &&
            User::whereIn('role', ['owner', 'admin'])->count() <= 1
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'role' => 'Tidak dapat mengubah role karena sistem harus memiliki minimal satu Owner/Admin.',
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

        // Tidak boleh menghapus akun sendiri.
        if ($userLogin && $userLogin->id === $pengguna->id) {
            return back()->with(
                'error',
                'Akun yang sedang digunakan tidak dapat dihapus.'
            );
        }

        // Lindungi Owner/Admin terakhir.
        if (
            $pengguna->isOwner() &&
            User::whereIn('role', ['owner', 'admin'])->count() <= 1
        ) {
            return back()->with(
                'error',
                'Akun Owner/Admin terakhir tidak dapat dihapus.'
            );
        }

        // Cek seluruh relasi yang dapat membuat penghapusan berisiko.
        $memilikiBooking = $pengguna->bookings()->exists();

        $memilikiPembayaran = $pengguna->pembayarans()->exists();

        $PernahMemverifikasi = $pengguna
            ->pembayaranDiverifikasi()
            ->exists();

        if (
            $memilikiBooking ||
            $memilikiPembayaran ||
            $PernahMemverifikasi
        ) {
            return back()->with(
                'error',
                'Akun tidak dapat dihapus karena masih memiliki riwayat booking atau pembayaran. Data akun tetap dipertahankan.'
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
