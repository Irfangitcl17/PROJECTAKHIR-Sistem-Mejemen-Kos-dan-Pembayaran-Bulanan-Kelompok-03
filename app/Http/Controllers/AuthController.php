<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\UserActivityNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function showLogin()
    {
        return view('login');
    }

    /**
     * Memproses login pengguna via Email atau Nomor Telepon + Password.
     */
    public function login(Request $request)
    {
        $rawIdentifier = $request->input('login') ?? $request->input('email');
        $request->merge(['login' => is_string($rawIdentifier) ? trim($rawIdentifier) : $rawIdentifier]);

        $validated = $request->validate([
            'login' => [
                'required',
                'string',
                'max:255',
            ],
            'password' => [
                'required',
                'string',
            ],
        ], [
            'login.required' => 'Email atau nomor telepon wajib diisi.',
            'login.max' => 'Email atau nomor telepon maksimal 255 karakter.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $identifier = trim((string) $validated['login']);
        $remember = $request->boolean('remember');
        $user = null;

        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            $user = User::query()
                ->whereRaw('LOWER(email) = ?', [mb_strtolower($identifier)])
                ->first();
        } else {
            $digits = preg_replace('/\D/', '', $identifier) ?: '';
            $candidates = array_values(array_unique(array_filter([
                $identifier,
                $digits,
                str_starts_with($digits, '62') ? '0' . substr($digits, 2) : null,
                str_starts_with($digits, '0') ? '62' . substr($digits, 1) : null,
                str_starts_with($digits, '0') ? '+62' . substr($digits, 1) : null,
                str_starts_with($digits, '62') ? '+' . $digits : null,
            ])));

            if (! empty($candidates)) {
                $user = User::query()
                    ->whereIn('phone', $candidates)
                    ->first();
            }

            if (! $user) {
                $user = User::query()
                    ->whereRaw('LOWER(email) = ?', [mb_strtolower($identifier)])
                    ->first();
            }
        }

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return back()
                ->withErrors([
                    'login' => 'Email/nomor telepon atau password yang kamu masukkan salah.',
                ])
                ->onlyInput('login', 'email');
        }

        Auth::guard('web')->login($user, $remember);

        // Memperbarui session setelah login berhasil.
        $request->session()->regenerate();

        $loggedInUser = Auth::guard('web')->user();

        if (! $loggedInUser) {
            Auth::guard('web')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors([
                    'login' => 'Login gagal. Silakan coba kembali.',
                ]);
        }

        return $this->redirectByRole($loggedInUser);
    }

    /**
     * Menampilkan halaman registrasi.
     */
    public function showRegister()
    {
        return view('register');
    }

    /**
     * Memproses registrasi penghuni.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'regex:/^[A-Za-z0-9._%+-]+@gmail\.com$/i',
                'unique:users,email',
            ],

            'phone' => [
                'required',
                'string',
                'regex:/^08[0-9]{8,11}$/',
                'unique:users,phone',
            ],

            'password' => [
                'required',
                'confirmed',
                Password::min(8)->letters()->numbers(),
            ],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.string' => 'Nama lengkap harus berupa teks.',
            'name.max' => 'Nama maksimal 100 karakter.',

            'email.required' => 'Alamat email wajib diisi.',
            'email.string' => 'Alamat email harus berupa teks.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'email.regex' => 'Email harus menggunakan alamat Gmail dengan akhiran @gmail.com.',
            'email.unique' => 'Email sudah terdaftar. Gunakan email lain.',

            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.string' => 'Nomor HP harus berupa teks.',
            'phone.regex' => 'Nomor HP harus diawali 08 dan terdiri dari 10 sampai 13 digit angka.',
            'phone.unique' => 'Nomor HP sudah terdaftar. Gunakan nomor lain atau langsung masuk.',

            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.letters' => 'Password harus mengandung huruf.',
            'password.numbers' => 'Password harus mengandung angka.',
        ]);

        // Membuat akun user baru.
        $user = User::create([
            'name' => $validated['name'],
            'email' => strtolower(trim($validated['email'])),
            'phone' => trim($validated['phone']),
            'password' => $validated['password'],
            'role' => 'user',
        ]);

        $user->notify(new UserActivityNotification([
            'key' => 'welcome-' . $user->id,
            'title' => 'Selamat Datang di KosHaven!',
            'message' => 'Halo ' . $user->name . ' (ID: ' . $user->kode_identitas . '), selamat bergabung di KosHaven. Semoga nyaman dan betah selama tinggal di sini!',
            'type' => 'welcome',
            'icon' => 'bi-house-heart',
            'url' => route('penghuni.dashboard'),
        ]));

        // Login otomatis setelah registrasi berhasil.
        Auth::guard('web')->login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('penghuni.dashboard')
            ->with('success', 'Registrasi berhasil. Selamat datang di KosHaven!');
    }

    /**
     * Mengarahkan pengguna sesuai role.
     */
    private function redirectByRole(User $user)
    {
        $route = match (true) {
            $user->isOwner() => 'admin.dashboard',
            $user->isPetugas() => 'petugas.dashboard',
            $user->isUser() => 'penghuni.dashboard',
            default => null,
        };

        if (! $route) {
            Auth::guard('web')->logout();

            request()->session()->invalidate();
            request()->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors([
                    'login' => 'Role akun tidak dikenali. Silakan hubungi Owner.',
                ]);
        }

        return redirect()->route($route);
    }

    /**
     * Logout pengguna.
     */
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Kamu berhasil keluar dari akun.');
    }
}
