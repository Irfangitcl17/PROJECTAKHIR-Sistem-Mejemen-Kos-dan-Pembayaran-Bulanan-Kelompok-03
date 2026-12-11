<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\TenantProfile;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    private function buildInitials(string $name, string $fallback = 'KH'): string
    {
        $initials = collect(preg_split('/\s+/', trim($name)))
            ->filter()
            ->take(2)
            ->map(fn (string $word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('');

        return $initials !== '' ? $initials : $fallback;
    }

    public function showAdmin(Request $request): View
    {
        $user = $request->user();

        return view('admin.profil.index', [
            'user' => $user,
            'profileData' => [
                'id' => $user->id,
                'kodeIdentitas' => $user->kode_identitas,
                'fullName' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? '',
                'role' => 'Owner KosHaven',
                'initials' => $this->buildInitials($user->name, 'OW'),
                'joinedAt' => $user->created_at?->locale('id')->translatedFormat('F Y') ?? '-',
            ],
        ]);
    }

    public function showPetugas(Request $request): View
    {
        $user = $request->user();

        return view('petugas.profil', [
            'user' => $user,
            'profileData' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? '',
                'address' => '',
                'role' => 'Petugas KosHaven',
                'initials' => $this->buildInitials($user->name, 'PT'),
                'joinedAt' => $user->created_at?->locale('id')->translatedFormat('F Y') ?? '-',
            ],
        ]);
    }

    public function showPenghuni(Request $request): View
    {
        $user = $request->user()->loadMissing('tenantProfile');

        $bookingAktif = Booking::query()
            ->with('kamar')
            ->where('user_id', $user->id)
            ->where('status', 'disetujui')
            ->where(function ($query) {
                $query->whereNull('tanggal_keluar')
                    ->orWhereDate('tanggal_keluar', '>=', today());
            })
            ->latest('tanggal_masuk')
            ->first();

        $joinDate = $bookingAktif?->tanggal_masuk
            ? $bookingAktif->tanggal_masuk->locale('id')->translatedFormat('d F Y')
            : ($user->created_at?->locale('id')->translatedFormat('F Y') ?? '-');

        return view('penghuni.profil', [
            'user' => $user,
            'profileData' => [
                'id' => $user->id,
                'kodeIdentitas' => $user->kode_identitas,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? '',
                'gender' => $user->tenantProfile?->jenis_kelamin ?? '',
                'address' => $user->tenantProfile?->alamat_asal ?? '',
                'pekerjaan' => $user->tenantProfile?->pekerjaan ?? '',
                'room' => $bookingAktif?->kamar?->nomor_kamar ?? 'Belum ada kamar',
                'joinDate' => $joinDate,
                'initials' => $this->buildInitials($user->name, 'US'),
                'statusPenghuni' => $user->tenantProfile?->status_penghuni ?? 'aktif',
                'photo' => $user->foto_url ?? '',
            ],
        ]);
    }

    public function showFoto(User $user): Response
    {
        if (empty($user->foto_data)) {
            abort(404);
        }

        $binary = base64_decode((string) $user->foto_data, true);
        if ($binary === false || $binary === '') {
            abort(404);
        }

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        return response($binary, 200)
            ->header('Content-Type', $user->foto_mime ?: 'image/jpeg')
            ->header('Content-Length', (string) strlen($binary))
            ->header('Cache-Control', 'public, max-age=86400');
    }

    public function update(Request $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => [
                'required',
                'string',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^(\+?[0-9\s\-]{8,20})?$/'],
            'gender' => ['nullable', 'string', Rule::in(['Laki-laki', 'Perempuan', ''])],
            'address' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
            'photo_data' => ['nullable', 'string', 'max:2000000'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal 3 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email sudah digunakan oleh akun lain.',
            'phone.regex' => 'Format nomor telepon tidak valid.',
            'gender.in' => 'Pilih jenis kelamin yang tersedia.',
            'photo.image' => 'File foto profil harus berupa gambar.',
            'photo.mimes' => 'Format foto profil harus JPG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto profil maksimal 1 MB.',
        ]);

        $userUpdate = [
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'phone' => isset($validated['phone']) && trim((string) $validated['phone']) !== ''
                ? trim((string) $validated['phone'])
                : null,
        ];

        if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
            $file = $request->file('photo');
            $raw = @file_get_contents($file->getRealPath());
            if ($raw !== false && $raw !== '') {
                $userUpdate['foto_data'] = base64_encode($raw);
                $userUpdate['foto_mime'] = $file->getMimeType() ?: 'image/jpeg';
            }
        } elseif (! empty($validated['photo_data']) && preg_match('/^data:(image\/(?:jpeg|jpg|png|webp));base64,([A-Za-z0-9+\/=]+)$/', (string) $validated['photo_data'], $matches)) {
            $binary = base64_decode($matches[2], true);
            if ($binary !== false && $binary !== '' && strlen($binary) <= 1048576) {
                $userUpdate['foto_data'] = base64_encode($binary);
                $userUpdate['foto_mime'] = $matches[1] === 'image/jpg' ? 'image/jpeg' : $matches[1];
            }
        }

        $user->update($userUpdate);

        if ($user->isUser() && (array_key_exists('address', $validated) || array_key_exists('gender', $validated))) {
            $profileUpdate = [];
            if (array_key_exists('address', $validated)) {
                $profileUpdate['alamat_asal'] = trim((string) ($validated['address'] ?? ''));
            }
            if (array_key_exists('gender', $validated)) {
                $genderValue = trim((string) ($validated['gender'] ?? ''));
                $profileUpdate['jenis_kelamin'] = $genderValue !== '' ? $genderValue : null;
            }

            TenantProfile::updateOrCreate(
                ['user_id' => $user->id],
                $profileUpdate
            );
        }

        $freshUser = $user->fresh('tenantProfile');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Profil berhasil diperbarui.',
                'profile' => [
                    'id' => $freshUser->id,
                    'name' => $freshUser->name,
                    'fullName' => $freshUser->name,
                    'email' => $freshUser->email,
                    'phone' => $freshUser->phone ?? '',
                    'gender' => $freshUser->tenantProfile?->jenis_kelamin ?? '',
                    'address' => $freshUser->tenantProfile?->alamat_asal ?? '',
                    'initials' => $this->buildInitials($freshUser->name),
                    'photo' => $freshUser->foto_url ?? '',
                ],
            ]);
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        if (! Hash::check($validated['current_password'], $user->password)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Password lama tidak sesuai.',
                    'errors' => [
                        'current_password' => ['Password lama tidak sesuai.'],
                    ],
                ], 422);
            }

            return back()->withErrors([
                'current_password' => 'Password lama tidak sesuai.',
            ]);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Password berhasil diperbarui.',
            ]);
        }

        return back()->with('success', 'Password berhasil diperbarui.');
    }
}
