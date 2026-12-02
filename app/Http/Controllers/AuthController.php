<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\UserActivityNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
     * Memproses login menggunakan email dan password.
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
            ],

            'password' => [
                'required',
                'string',
            ],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.string' => 'Email harus berupa teks.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',

            'password.required' => 'Password wajib diisi.',
            'password.string' => 'Password harus berupa teks.',
        ]);

        $email = trim($validated['email']);
        $remember = $request->boolean('remember');

        $credentials = [
            'email' => $email,
            'password' => $validated['password'],
        ];

        if (!Auth::guard('web')->attempt($credentials, $remember)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password yang kamu masukkan salah.',
                ])
                ->withInput($request->only('email'));
        }

        // Regenerasi session setelah login berhasil.
        $request->session()->regenerate();

        $authenticatedUser = Auth::guard('web')->user();

        if (!$authenticatedUser) {
            Auth::guard('web')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Login gagal. Silakan coba kembali.',
                ]);
        }

        return $this->redirectByRole($authenticatedUser);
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

            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.letters' => 'Password harus mengandung huruf.',
            'password.numbers' => 'Password harus mengandung angka.',
        ]);

        // Registrasi publik selalu membuat role User.
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => $validated['password'],
            'role' => 'user',
        ]);

        $user->notify(new UserActivityNotification([
            'key' => 'welcome-' . $user->id,
            'title' => 'Selamat Datang di KosHaven!',
            'message' => 'Halo ' . $user->name . ', selamat bergabung menjadi bagian dari KosHaven. Semoga nyaman dan betah selama tinggal di sini!',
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
        $routes = [
            'owner' => 'admin.dashboard',
            'petugas' => 'petugas.dashboard',
            'user' => 'penghuni.dashboard',
        ];

        if (!isset($routes[$user->role])) {
            Auth::guard('web')->logout();

            request()->session()->invalidate();
            request()->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Role akun tidak dikenali. Silakan hubungi pengelola KosHaven.',
                ]);
        }

        return redirect()->route($routes[$user->role]);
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
