<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Menyamakan nama role lama dengan role baru.
     */
    private function normalizeRole(?string $role): ?string
    {
        return match ($role) {
            'admin' => 'owner',
            'penghuni' => 'user',
            default => $role,
        };
    }

    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        $user = $request->user();

        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Unauthenticated.',
                ], 401);
            }

            return redirect()->route('login');
        }

        // Normalisasi role pengguna lama.
        $userRole = $this->normalizeRole($user->role);

        // Normalisasi role yang diizinkan oleh route.
        $allowedRoles = array_map(
            fn ($role) => $this->normalizeRole($role),
            $roles
        );

        if (!in_array($userRole, $allowedRoles, true)) {
            // Permintaan API/JSON harus menerima 403,
            // bukan redirect 302.
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Kamu tidak memiliki akses ke halaman tersebut.',
                ], 403);
            }

            $dashboard = match ($userRole) {
                'owner' => 'admin.dashboard',
                'petugas' => 'petugas.dashboard',
                'user' => 'penghuni.dashboard',
                default => 'home',
            };

            return redirect()
                ->route($dashboard)
                ->with(
                    'error',
                    'Kamu tidak memiliki akses ke halaman tersebut.'
                );
        }

        return $next($request);
    }
}
