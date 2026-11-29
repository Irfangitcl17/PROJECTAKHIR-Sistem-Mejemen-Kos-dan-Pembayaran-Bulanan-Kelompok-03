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
        $user = $request->user();

        if (! $user) {
            abort(403, 'Silakan login terlebih dahulu untuk melihat bukti pembayaran.');
        }

        $pembayaran->loadMissing(['tagihan.booking', 'booking']);

        $isOwner = (int) $pembayaran->user_id === (int) $user->id
            || (int) ($pembayaran->tagihan?->booking?->user_id) === (int) $user->id
            || (int) ($pembayaran->booking?->user_id) === (int) $user->id;

        if (! $user->isAdmin() && ! $user->isPetugas() && ! $isOwner) {
            abort(403, 'Anda tidak memiliki izin untuk melihat bukti pembayaran ini.');
        }

        $rawPath = ltrim(str_replace('\\', '/', (string) $pembayaran->bukti_pembayaran), '/');
        $normalizedPath = preg_replace('#^(storage|public)/#', '', $rawPath) ?: $rawPath;

        if ($normalizedPath !== '') {
            $candidates = array_values(array_unique([$normalizedPath, $rawPath]));

            foreach (['public', 'local'] as $disk) {
                foreach ($candidates as $candidate) {
                    if (Storage::disk($disk)->exists($candidate)) {
                        $mimeType = Storage::disk($disk)->mimeType($candidate) ?: 'application/octet-stream';
                        $filename = basename($candidate);

                        return Storage::disk($disk)->response($candidate, $filename, [
                            'Content-Type' => $mimeType,
                            'Content-Disposition' => 'inline; filename="' . $filename . '"',
                            'Cache-Control' => 'private, no-store',
                            'X-Content-Type-Options' => 'nosniff',
                        ]);
                    }
                }
            }
        }

        // Fallback untuk environment container ephemeral (mis. Vercel): sajikan dari database.
        if (! empty($pembayaran->bukti_data)) {
            $binary = base64_decode((string) $pembayaran->bukti_data, true);

            if ($binary !== false) {
                $mimeType = $pembayaran->bukti_mime ?: 'application/octet-stream';
                $filename = basename((string) ($pembayaran->bukti_nama ?: $normalizedPath ?: ('bukti-' . $pembayaran->id)));

                return response($binary, 200, [
                    'Content-Type' => $mimeType,
                    'Content-Disposition' => 'inline; filename="' . $filename . '"',
                    'Cache-Control' => 'private, no-store',
                    'X-Content-Type-Options' => 'nosniff',
                ]);
            }
        }

        abort(404, 'File bukti pembayaran tidak ditemukan di server.');
    }
}

