<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $allowed = collect($roles)->contains(fn (string $role) => $user->hasRole($role));

        if (! $allowed) {
            $dashboard = match (true) {
                $user->isOwner() => 'admin.dashboard',
                $user->isPetugas() => 'petugas.dashboard',
                $user->isUser() => 'penghuni.dashboard',
                default => 'home',
            };

            return redirect()
                ->route($dashboard)
                ->with('error', 'Kamu tidak memiliki akses ke halaman tersebut.');
        }

        return $next($request);
    }
}
