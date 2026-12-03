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
<<<<<<< HEAD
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
=======
     * Memproses login menggunakan email dan password.
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => [
                'required',
                'string',
                'email',
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
                'max:255',
            ],

            'password' => [
                'required',
                'string',
            ],
        ], [
<<<<<<< HEAD
            'login.required' => 'Email atau nomor telepon wajib diisi.',
            'login.max' => 'Email atau nomor telepon maksimal 255 karakter.',
=======
            'email.required' => 'Email wajib diisi.',
            'email.string' => 'Email harus berupa teks.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',

>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
            'password.required' => 'Password wajib diisi.',
            'password.string' => 'Password harus berupa teks.',
        ]);

<<<<<<< HEAD
        $identifier = trim((string) $validated['login']);
=======
        $email = trim($validated['email']);
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
        $remember = $request->boolean('remember');
        $user = null;

<<<<<<< HEAD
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
=======
        $credentials = [
            'email' => $email,
            'password' => $validated['password'],
        ];

        if (!Auth::guard('web')->attempt($credentials, $remember)) {
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
            return back()
                ->withErrors([
                    'login' => 'Email/nomor telepon atau password yang kamu masukkan salah.',
                ])
<<<<<<< HEAD
                ->onlyInput('login', 'email');
        }

        Auth::guard('web')->login($user, $remember);

        // Memperbarui session setelah login berhasil.
        $request->session()->regenerate();

        $loggedInUser = Auth::guard('web')->user();

        if (! $loggedInUser) {
=======
                ->withInput($request->only('email'));
        }

        // Regenerasi session setelah login berhasil.
        $request->session()->regenerate();

        $authenticatedUser = Auth::guard('web')->user();

        if (!$authenticatedUser) {
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
            Auth::guard('web')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors([
                    'login' => 'Login gagal. Silakan coba kembali.',
                ]);
        }

<<<<<<< HEAD
        return $this->redirectByRole($loggedInUser);
=======
        return $this->redirectByRole($authenticatedUser);
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
    }

    /**
     * Menampilkan halaman registrasi.
     */
    public function showRegister()
    {
        return view('register');
    }

    /**
     * Memproses registrasi akun User.
     *
     * Registrasi publik hanya dapat membuat akun User.
     * Owner dan Petugas dibuat melalui pengelolaan akun
     * oleh pihak yang memiliki kewenangan.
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

<<<<<<< HEAD
        // Membuat akun user baru.
=======
        // Registrasi publik selalu membuat role User.
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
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
<<<<<<< HEAD
            'message' => 'Halo ' . $user->name . ' (ID: ' . $user->kode_identitas . '), selamat bergabung di KosHaven. Semoga nyaman dan betah selama tinggal di sini!',
=======
            'message' => 'Halo ' . $user->name . ', selamat bergabung menjadi bagian dari KosHaven. Semoga nyaman dan betah selama tinggal di sini!',
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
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
     *
     * Nama route lama tetap digunakan sementara
     * agar tidak merusak struktur routes/web.php.
     */
    private function redirectByRole(User $user)
    {
<<<<<<< HEAD
        $route = match (true) {
            $user->isOwner() => 'admin.dashboard',
            $user->isPetugas() => 'petugas.dashboard',
            $user->isUser() => 'penghuni.dashboard',
            default => null,
        };
=======
        $routes = [
            'owner' => 'admin.dashboard',
            'petugas' => 'petugas.dashboard',
            'user' => 'penghuni.dashboard',
        ];
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e

        if (! $route) {
            Auth::guard('web')->logout();

            request()->session()->invalidate();
            request()->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors([
<<<<<<< HEAD
                    'login' => 'Role akun tidak dikenali. Silakan hubungi Owner.',
=======
                    'email' => 'Role akun tidak dikenali. Silakan hubungi pengelola KosHaven.',
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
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
