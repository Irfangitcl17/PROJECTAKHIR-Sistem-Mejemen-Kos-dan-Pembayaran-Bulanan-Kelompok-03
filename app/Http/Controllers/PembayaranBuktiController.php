<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PembayaranBuktiController extends Controller
{
    public function show(Request $request, Pembayaran $pembayaran)
    {
        $user = $request->user();

        abort_unless($user, 401);

        $isAdmin = method_exists($user, 'isAdmin') && $user->isAdmin();
        $isPetugas = method_exists($user, 'isPetugas') && $user->isPetugas();
        $isOwner = (int) $pembayaran->user_id === (int) $user->id;

        abort_unless(
            $isAdmin || $isPetugas || $isOwner,
            403,
            'Kamu tidak memiliki akses ke bukti pembayaran ini.'
        );

        // Bukti dalam format Base64
        $buktiData = $pembayaran->bukti_data;

        if (is_string($buktiData) && $buktiData !== '') {
            if (preg_match(
                '/^data:(image\/(?:jpeg|png|webp|gif)|application\/pdf);base64,(.+)$/s',
                $buktiData,
                $matches
            )) {
                $decoded = base64_decode($matches[2], true);

                abort_unless($decoded !== false, 404);

                return response($decoded, 200, [
                    'Content-Type' => $matches[1],
                    'Content-Disposition' => 'inline',
                    'X-Content-Type-Options' => 'nosniff',
                    'Cache-Control' => 'private, no-store',
                ]);
            }
        }

        // Bukti dari Storage
        $path = $pembayaran->bukti_pembayaran;

        abort_unless(
            is_string($path) && $path !== '',
            404,
            'Bukti pembayaran tidak ditemukan.'
        );

        $disk = Storage::disk('public');

        abort_unless($disk->exists($path), 404);

        $mimeType = match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            'pdf' => 'application/pdf',
            default => 'application/octet-stream',
        };

        abort_unless(
            str_starts_with($mimeType, 'image/')
                || $mimeType === 'application/pdf',
            415,
            'Format bukti pembayaran tidak didukung.'
        );

        return response()->file(
            $disk->path($path),
            [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'inline',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store',
            ]
        );
    }
}
