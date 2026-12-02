<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class PembayaranBuktiController extends Controller
{
    /**
     * Mendukung route yang menggunakan PembayaranBuktiController::class.
     */
    public function __invoke(
        Request $request,
        Pembayaran $pembayaran
    ): Response {
        return $this->show($request, $pembayaran);
    }

    /**
     * Menampilkan bukti pembayaran dengan pemeriksaan hak akses.
     */
    public function show(
        Request $request,
        Pembayaran $pembayaran
    ): Response {
        $user = $request->user();

        abort_unless($user, 401);

        $pembayaran->loadMissing([
            'booking:id,user_id',
            'tagihan:id,booking_id',
            'tagihan.booking:id,user_id',
        ]);

        // Pemeriksaan role pengguna.
        $role = (string) ($user->role ?? '');

        $isAdmin = $role === 'admin'
            || (method_exists($user, 'isAdmin') && $user->isAdmin());

        $isOwnerRole = $role === 'owner'
            || (method_exists($user, 'isOwner') && $user->isOwner());

        $isPetugas = $role === 'petugas'
            || (method_exists($user, 'isPetugas') && $user->isPetugas());

        $isUser = $role === 'user'
            || (method_exists($user, 'isUser') && $user->isUser());

        // Pemeriksaan kepemilikan pembayaran melalui tiga relasi.
        $pemilikPembayaranId = (int) $pembayaran->user_id;
        $pemilikBookingId = (int) ($pembayaran->booking?->user_id);
        $pemilikTagihanId = (int) (
            $pembayaran->tagihan?->booking?->user_id
        );

        $isUserPemilikPembayaran = $isUser && (
            $pemilikPembayaranId === (int) $user->id
            || $pemilikBookingId === (int) $user->id
            || $pemilikTagihanId === (int) $user->id
        );

        abort_unless(
            $isAdmin
            || $isOwnerRole
            || $isPetugas
            || $isUserPemilikPembayaran,
            403,
            'Kamu tidak memiliki akses ke bukti pembayaran ini.'
        );

        /*
        |--------------------------------------------------------------------------
        | 1. Normalisasi dan validasi lokasi file
        |--------------------------------------------------------------------------
        */

        $rawPath = str_replace(
            '\\',
            '/',
            trim((string) $pembayaran->bukti_pembayaran)
        );

        $normalizedPath = ltrim($rawPath, '/');

        $normalizedPath = preg_replace(
            '#^(storage|public)/#',
            '',
            $normalizedPath
        ) ?: $normalizedPath;

        abort_if(
            $normalizedPath !== '' && (
                str_starts_with($rawPath, '/')
                || preg_match('/^[a-zA-Z]:/', $rawPath)
                || in_array('..', explode('/', $normalizedPath), true)
                || str_contains($normalizedPath, "\0")
            ),
            404,
            'Lokasi bukti pembayaran tidak valid.'
        );

        /*
        |--------------------------------------------------------------------------
        | 2. Tentukan MIME type dan format file
        |--------------------------------------------------------------------------
        */

        $mimeType = $this->resolveMimeType(
            $normalizedPath,
            $pembayaran->bukti_mime
        );

        /*
        |--------------------------------------------------------------------------
        | 3. Coba ambil file dari Storage
        |--------------------------------------------------------------------------
        */

        if ($normalizedPath !== '') {
            $candidates = array_values(array_unique([
                $normalizedPath,
                $rawPath,
            ]));

            // Storage lokal diprioritaskan, lalu public jika diperlukan.
            foreach (['local', 'public'] as $diskName) {
                $disk = Storage::disk($diskName);

                foreach ($candidates as $candidate) {
                    if (
                        $candidate === ''
                        || str_contains($candidate, "\0")
                        || in_array('..', explode('/', $candidate), true)
                    ) {
                        continue;
                    }

                    if ($disk->exists($candidate)) {
                        $filename = basename($candidate);

                        return $disk->response(
                            $candidate,
                            $filename,
                            [
                                'Content-Type' => $mimeType,
                                'Content-Disposition' =>
                                    'inline; filename="' . $filename . '"',
                                'X-Content-Type-Options' => 'nosniff',
                                'Cache-Control' =>
                                    'private, no-store, no-cache, must-revalidate',
                                'Pragma' => 'no-cache',
                            ]
                        );
                    }
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 4. Fallback Base64 dari database
        |--------------------------------------------------------------------------
        |
        | Digunakan ketika file tidak tersedia di filesystem,
        | termasuk pada deployment dengan container ephemeral.
        */

        $buktiData = $pembayaran->bukti_data;

        if (is_string($buktiData) && $buktiData !== '') {
            $base64Payload = $buktiData;
            $dataMimeType = null;

            if (preg_match(
                '/^data:(image\/(?:jpeg|png|webp|gif)|application\/pdf);base64,(.+)$/s',
                $buktiData,
                $matches
            )) {
                $dataMimeType = $matches[1];
                $base64Payload = $matches[2];
            }

            $mimeTypeBase64 = $dataMimeType
                ?: $this->resolveMimeType(
                    $normalizedPath,
                    $pembayaran->bukti_mime
                );

            $decoded = base64_decode($base64Payload, true);

            if ($decoded !== false) {
                $filename = basename(
                    (string) (
                        $pembayaran->bukti_nama
                        ?: $normalizedPath
                        ?: ('bukti-' . $pembayaran->id)
                    )
                );

                return response($decoded, 200, [
                    'Content-Type' => $mimeTypeBase64,
                    'Content-Disposition' =>
                        'inline; filename="' . $filename . '"',
                    'X-Content-Type-Options' => 'nosniff',
                    'Cache-Control' =>
                        'private, no-store, no-cache, must-revalidate',
                    'Pragma' => 'no-cache',
                ]);
            }
        }

        abort(
            404,
            'File bukti pembayaran tidak ditemukan di server.'
        );
    }

    /**
     * Menentukan MIME type berdasarkan ekstensi atau fallback.
     */
    private function resolveMimeType(
        string $path,
        ?string $fallbackMime
    ): string {
        $allowedMimeTypes = [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/gif',
            'application/pdf',
        ];

        if (
            is_string($fallbackMime)
            && in_array($fallbackMime, $allowedMimeTypes, true)
        ) {
            return $fallbackMime;
        }

        $mimeType = match (
            strtolower(pathinfo($path, PATHINFO_EXTENSION))
        ) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            'pdf' => 'application/pdf',
            default => null,
        };

        abort_unless(
            $mimeType !== null,
            415,
            'Format bukti pembayaran tidak didukung.'
        );

        return $mimeType;
    }
}
