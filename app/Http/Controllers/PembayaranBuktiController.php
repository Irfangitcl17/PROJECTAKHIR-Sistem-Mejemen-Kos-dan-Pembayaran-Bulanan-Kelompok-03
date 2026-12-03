<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PembayaranBuktiController extends Controller
{
    /**
     * Menampilkan bukti pembayaran dengan pemeriksaan hak akses.
     */
    public function show(
        Request $request,
        Pembayaran $pembayaran
    ) {
        $user = $request->user();
        $pembayaran->loadMissing(['tagihan.booking', 'booking']);

<<<<<<< HEAD
        $isPemilik = (int) $pembayaran->user_id === (int) $user->id
            || (int) ($pembayaran->tagihan?->booking?->user_id) === (int) $user->id
            || (int) ($pembayaran->booking?->user_id) === (int) $user->id;

        $bolehMelihat = $isPemilik || $user->isOwner() || $user->isPetugas();
=======
        abort_unless($user, 401);

        // Owner dan Petugas dapat melihat bukti pembayaran.
        $isOwner = $user->isOwner();
        $isPetugas = $user->isPetugas();
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e

        // Muat relasi untuk memeriksa kepemilikan pembayaran.
        $pembayaran->loadMissing([
            'booking:id,user_id',
            'tagihan:id,booking_id',
            'tagihan.booking:id,user_id',
        ]);

        // Periksa kepemilikan melalui tiga hubungan.
        $pemilikPembayaranId = (int) $pembayaran->user_id;
        $pemilikBookingId = (int) ($pembayaran->booking?->user_id);
        $pemilikTagihanId = (int) (
            $pembayaran->tagihan?->booking?->user_id
        );

        $isUserPemilikPembayaran = $user->isUser()
            && (
                $pemilikPembayaranId === (int) $user->id
                || $pemilikBookingId === (int) $user->id
                || $pemilikTagihanId === (int) $user->id
            );

        abort_unless(
            $isOwner || $isPetugas || $isUserPemilikPembayaran,
            403,
            'Kamu tidak memiliki akses ke bukti pembayaran ini.'
        );

        /*
        |--------------------------------------------------------------------------
        | 1. Ambil bukti dari database (Base64)
        |--------------------------------------------------------------------------
        */

        $buktiData = $pembayaran->bukti_data;

        if (is_string($buktiData) && trim($buktiData) !== '') {
            $mimeType = $pembayaran->bukti_mime;

            // Batasi MIME ke format yang diperbolehkan.
            $mimeDiizinkan = [
                'image/jpeg',
                'image/png',
                'image/webp',
                'image/gif',
                'application/pdf',
            ];

            if (str_starts_with($buktiData, 'data:')) {
                // Mendukung format Data URI lama.
                if (preg_match(
                    '/^data:(image\/(?:jpeg|png|webp|gif)|application\/pdf);base64,(.+)$/s',
                    $buktiData,
                    $matches
                )) {
                    $mimeType = $matches[1];
                    $buktiData = $matches[2];
                } else {
                    $buktiData = null;
                }
            }

            if (
                is_string($buktiData)
                && in_array($mimeType, $mimeDiizinkan, true)
            ) {
                $decoded = base64_decode($buktiData, true);

                if ($decoded !== false) {
                    return response($decoded, 200, [
                        'Content-Type' => $mimeType,
                        'Content-Disposition' => 'inline',
                        'X-Content-Type-Options' => 'nosniff',
                        'Cache-Control' => 'private, no-store, no-cache, must-revalidate',
                        'Pragma' => 'no-cache',
                    ]);
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 2. Periksa lokasi file
        |--------------------------------------------------------------------------
        */

        $path = $pembayaran->bukti_pembayaran;

        abort_unless(
            is_string($path) && trim($path) !== '',
            404,
            'Bukti pembayaran tidak ditemukan.'
        );

        $path = str_replace('\\', '/', trim($path));

        // Tolak path absolut dan path traversal.
        abort_if(
            str_starts_with($path, '/')
            || preg_match('/^[a-zA-Z]:/', $path)
            || in_array('..', explode('/', $path), true)
            || str_contains($path, "\0"),
            404,
            'Lokasi bukti pembayaran tidak valid.'
        );

        // Hanya izinkan format file yang didukung.
        $mimeType = match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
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

        /*
        |--------------------------------------------------------------------------
        | 3. Ambil file dari penyimpanan privat
        |--------------------------------------------------------------------------
        */

        $privateDisk = Storage::disk('local');

        abort_unless(
            $privateDisk->exists($path),
            404,
            'File bukti pembayaran tidak ditemukan.'
        );

        return $this->kirimFile(
            $privateDisk->path($path),
            $mimeType
        );
    }

    /**
     * Mengirim file dengan header keamanan.
     */
    private function kirimFile(
        string $filePath,
        string $mimeType
    ): BinaryFileResponse {
        abort_unless(is_file($filePath), 404);

        return response()->file($filePath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, no-cache, must-revalidate',
            'Pragma' => 'no-cache',
        ]);
    }
}
