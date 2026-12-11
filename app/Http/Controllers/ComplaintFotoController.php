<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class ComplaintFotoController extends Controller
{
    public function __invoke(Request $request, Complaint $complaint): Response
    {
        $user = $request->user();
        abort_unless($user, 401);

        $isAdmin = method_exists($user, 'isAdmin') && $user->isAdmin();
        $isOwnerRole = method_exists($user, 'isOwner') && $user->isOwner();
        $isPetugas = method_exists($user, 'isPetugas') && $user->isPetugas();
        $isReporter = (int) $complaint->user_id === (int) $user->id;

        abort_unless(
            $isAdmin || $isOwnerRole || $isPetugas || $isReporter,
            403,
            'Anda tidak memiliki akses untuk melihat foto laporan ini.'
        );

        $rawPath = ltrim(str_replace('\\', '/', (string) $complaint->foto), '/');
        $normalizedPath = preg_replace('#^(storage|public)/#', '', $rawPath) ?: $rawPath;

        if ($normalizedPath !== '' && is_file(public_path($normalizedPath))) {
            $mime = $complaint->foto_mime ?: (mime_content_type(public_path($normalizedPath)) ?: 'image/jpeg');
            $filename = basename($normalizedPath);

            return response()->file(public_path($normalizedPath), [
                'Content-Type' => $mime,
                'Content-Disposition' => 'inline; filename="' . $filename . '"',
                'Cache-Control' => 'private, max-age=3600',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        if ($normalizedPath !== '') {
            $disks = ['public', 'local'];
            if (
                class_exists(\League\Flysystem\AwsS3V3\PortableVisibilityConverter::class)
                && ! empty(config('filesystems.disks.s3.bucket'))
                && ! empty(config('filesystems.disks.s3.key'))
            ) {
                $disks[] = 's3';
            }

            foreach ($disks as $diskName) {
                try {
                    $disk = Storage::disk($diskName);
                    if ($disk->exists($normalizedPath)) {
                        $mime = $complaint->foto_mime ?: ($disk->mimeType($normalizedPath) ?: 'image/jpeg');
                        $filename = basename($normalizedPath);

                        return $disk->response($normalizedPath, $filename, [
                            'Content-Type' => $mime,
                            'Content-Disposition' => 'inline; filename="' . $filename . '"',
                            'Cache-Control' => 'private, max-age=3600',
                            'X-Content-Type-Options' => 'nosniff',
                        ]);
                    }
                } catch (\Throwable) {
                    // Lanjut ke disk/fallback berikutnya
                }
            }
        }

        if (is_string($complaint->foto_data) && trim($complaint->foto_data) !== '') {
            $rawBase64 = preg_replace('#^data:[^;]+;base64,#i', '', trim($complaint->foto_data));
            $binary = base64_decode((string) preg_replace('/\s+/', '', (string) $rawBase64), true);
            if ($binary !== false) {
                $mime = $complaint->foto_mime ?: 'image/jpeg';
                $filename = basename($normalizedPath ?: ('laporan-' . $complaint->id . '.jpg'));

                return response($binary, 200, [
                    'Content-Type' => $mime,
                    'Content-Disposition' => 'inline; filename="' . $filename . '"',
                    'Cache-Control' => 'private, max-age=3600',
                    'X-Content-Type-Options' => 'nosniff',
                ]);
            }
        }

        abort(404, 'Foto laporan kerusakan tidak ditemukan.');
    }
}
