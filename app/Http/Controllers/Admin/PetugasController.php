<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PetugasController extends Controller
{
    /**
     * Memeriksa apakah pengguna merupakan Owner.
     */
    private function isOwner(?User $user): bool
    {
        return $user !== null && $user->role === 'owner';
    }

    /**
     * Memeriksa apakah pengguna merupakan Petugas Master.
     */
    private function isPetugasMaster(?User $user): bool
    {
        return $user !== null
            && $user->role === 'petugas'
            && $user->is_master === true;
    }

    /**
     * Memastikan pengguna memiliki hak mengelola akun Petugas.
     */
    private function authorizeManager(Request $request): User
    {
        $user = $request->user();

        abort_unless(
            $this->isOwner($user) || $this->isPetugasMaster($user),
            403,
            'Kamu tidak memiliki izin untuk mengelola akun Petugas.'
        );

        return $user;
    }

    /**
     * Menentukan halaman berdasarkan role yang sedang login.
     */
    private function indexRoute(User $user): string
    {
        return $user->role === 'owner'
            ? 'admin.petugas.index'
            : 'petugas.akun.index';
    }

    /**
     * Menampilkan seluruh data Petugas.
     */
    public function index(Request $request)
    {
        $user = $this->authorizeManager($request);

        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim((string) $request->input('search', ''));

        $query = User::query()
            ->select([
                'id',
                'name',
                'email',
                'phone',
                'is_master',
            ])
            ->where('role', 'petugas');

        // Pencarian nama, email, dan nomor telepon.
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $petugas = $query
            // Petugas Master selalu ditampilkan paling atas.
            ->orderByDesc('is_master')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        // Total seluruh Petugas, tidak terpengaruh pencarian.
        $totalPetugas = User::query()
            ->where('role', 'petugas')
            ->count();

        // Halaman khusus Petugas Master akan dibuat pada tahap berikutnya.
        $view = $user->role === 'owner'
            ? 'admin.petugas.index'
            : 'petugas.akun.index';

        return view($view, compact(
            'user',
            'petugas',
            'totalPetugas',
            'search'
        ));
    }

    /**
     * Menambahkan akun Petugas.
     *
     * Akun baru selalu dibuat sebagai Petugas tambahan,
     * bukan Petugas Master.
     */
    public function store(Request $request)
    {
        $user = $this->authorizeManager($request);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:255',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'phone' => [
                'required',
                'string',
                'max:20',
                'unique:users,phone',
                'regex:/^[0-9+\-\s()]+$/',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'max:72',
                'confirmed',
            ],
        ], [
            'name.required' => 'Nama Petugas wajib diisi.',
            'name.min' => 'Nama Petugas minimal 3 karakter.',
            'name.max' => 'Nama Petugas maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.unique' => 'Nomor telepon sudah digunakan.',
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka dan tanda +, -, atau tanda kurung.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.max' => 'Password maksimal 72 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'phone' => trim($validated['phone']),
            'password' => Hash::make($validated['password']),
            'role' => 'petugas',
            'is_master' => false,
        ]);

        return redirect()
            ->route($this->indexRoute($user))
            ->with('success', 'Akun Petugas berhasil ditambahkan.');
    }

    /**
     * Memperbarui data Petugas.
     */
    public function update(Request $request, User $petugas)
    {
        $user = $this->authorizeManager($request);

        abort_unless($petugas->role === 'petugas', 404);

        // Petugas Master tidak boleh diubah oleh Petugas lain,
        // termasuk melalui manipulasi request langsung.
        if (
            $petugas->is_master
            && $user->role === 'petugas'
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'petugas' => 'Akun Petugas Master dilindungi dan tidak dapat diubah oleh Petugas tambahan.',
                ]);
        }

        // Petugas Master tidak mengelola profil akunnya sendiri
        // melalui halaman pengelolaan akun Petugas.
        if ($user->id === $petugas->id) {
            return back()
                ->withInput()
                ->withErrors([
                    'petugas' => 'Akun sendiri tidak dapat diubah melalui halaman pengelolaan Petugas.',
                ]);
        }

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:255',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($petugas->id),
            ],
            'phone' => [
                'required',
                'string',
                'max:20',
                'regex:/^[0-9+\-\s()]+$/',
                Rule::unique('users', 'phone')->ignore($petugas->id),
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
                'max:72',
                'confirmed',
            ],
        ], [
            'name.required' => 'Nama Petugas wajib diisi.',
            'name.min' => 'Nama Petugas minimal 3 karakter.',
            'name.max' => 'Nama Petugas maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.unique' => 'Nomor telepon sudah digunakan.',
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka dan tanda +, -, atau tanda kurung.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.max' => 'Password maksimal 72 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $data = [
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'phone' => trim($validated['phone']),
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        // is_master dan role tidak pernah diubah dari form ini.
        $petugas->update($data);

        return redirect()
            ->route($this->indexRoute($user))
            ->with('success', 'Data Petugas berhasil diperbarui.');
    }

    /**
     * Menghapus akun Petugas.
     */
    public function destroy(Request $request, User $petugas)
    {
        $user = $this->authorizeManager($request);

        abort_unless($petugas->role === 'petugas', 404);

        // Akun Master tidak boleh dihapus.
        if ($petugas->is_master) {
            return back()->with(
                'error',
                'Akun Petugas Master dilindungi dan tidak dapat dihapus.'
            );
        }

        // Akun sendiri tidak boleh dihapus.
        if ($user->id === $petugas->id) {
            return back()->with(
                'error',
                'Akun yang sedang digunakan tidak dapat dihapus.'
            );
        }

        // Lindungi riwayat verifikasi pembayaran.
        if ($petugas->pembayaranDiverifikasi()->exists()) {
            return redirect()
                ->route($this->indexRoute($user))
                ->with(
                    'error',
                    'Akun tidak dapat dihapus karena masih tercatat sebagai Petugas yang memverifikasi pembayaran.'
                );
        }

        DB::transaction(function () use ($petugas) {
            $petugas->delete();
        });

        return redirect()
            ->route($this->indexRoute($user))
            ->with('success', 'Akun Petugas berhasil dihapus.');
    }
}
