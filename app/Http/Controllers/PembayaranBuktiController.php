<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class PembayaranBuktiController extends Controller
{
    public function __invoke(Request $request, Pembayaran $pembayaran): Response
    {
        return $this->show($request, $pembayaran);
    }

    public function show(Request $request, Pembayaran $pembayaran): Response
    {
        $user = $request->user();

        abort_unless($user, 401);

        $pembayaran->loadMissing(['tagihan.booking', 'booking']);

        $isAdmin = method_exists($user, 'isAdmin') && $user->isAdmin();
        $isPetugas = method_exists($user, 'isPetugas') && $user->isPetugas();
        $isOwner = (int) $pembayaran->user_id === (int) $user->id
            || (int) ($pembayaran->tagihan?->booking?->user_id) === (int) $user->id
            || (int) ($pembayaran->booking?->user_id) === (int) $user->id;

        abort_unless(
            $isAdmin || $isPetugas || $isOwner,
            403,
            'Kamu tidak memiliki akses ke bukti pembayaran ini.'
        );

        // 1. Coba sajikan dari Storage disk (public / local) terlebih dahulu.
        $rawPath = ltrim(str_replace('\\', '/', (string) $pembayaran->bukti_pembayaran), '/');
        $normalizedPath = preg_replace('#^(storage|public)/#', '', $rawPath) ?: $rawPath;

        if ($normalizedPath !== '') {
            $candidates = array_values(array_unique([$normalizedPath, $rawPath]));

            foreach (['public', 'local'] as $diskName) {
                $disk = Storage::disk($diskName);

                foreach ($candidates as $candidate) {
                    if ($disk->exists($candidate)) {
                        $mimeType = $this->resolveMimeType($candidate, $pembayaran->bukti_mime);
                        $filename = basename($candidate);

                        return $disk->response($candidate, $filename, [
                            'Content-Type' => $mimeType,
                            'Content-Disposition' => 'inline; filename="' . $filename . '"',
                            'X-Content-Type-Options' => 'nosniff',
                            'Cache-Control' => 'private, no-store',
                        ]);
                    }
                }
            }
        }

        // 2. Fallback dari database (Base64 data URI maupun raw Base64) untuk container ephemeral (Vercel).
        $buktiData = $pembayaran->bukti_data;

        if (is_string($buktiData) && $buktiData !== '') {
            $mimeType = $pembayaran->bukti_mime ?: $this->resolveMimeType($normalizedPath, null);
            $base64Payload = $buktiData;

            if (preg_match(
                '/^data:(image\/(?:jpeg|png|webp|gif)|application\/pdf);base64,(.+)$/s',
                $buktiData,
                $matches
            )) {
                $mimeType = $matches[1];
                $base64Payload = $matches[2];
            }

            $decoded = base64_decode($base64Payload, true);

            if ($decoded !== false) {
                $filename = basename((string) ($pembayaran->bukti_nama ?: $normalizedPath ?: ('bukti-' . $pembayaran->id)));

                return response($decoded, 200, [
                    'Content-Type' => $mimeType,
                    'Content-Disposition' => 'inline; filename="' . $filename . '"',
                    'X-Content-Type-Options' => 'nosniff',
                    'Cache-Control' => 'private, no-store',
                ]);
            }
        }

        abort(404, 'File bukti pembayaran tidak ditemukan di server.');
    }

    private function resolveMimeType(string $path, ?string $fallbackMime): string
    {
        if (is_string($fallbackMime) && $fallbackMime !== '' && $fallbackMime !== 'application/octet-stream') {
            return $fallbackMime;
        }

        return match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            'pdf' => 'application/pdf',
            default => 'application/octet-stream',
        };
    }
}
