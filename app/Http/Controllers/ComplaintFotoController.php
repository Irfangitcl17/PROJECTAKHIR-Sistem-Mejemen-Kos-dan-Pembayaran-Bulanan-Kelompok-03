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

        if ($normalizedPath !== '') {
            foreach (['public', 'local'] as $diskName) {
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
            }
        }

        if (is_string($complaint->foto_data) && $complaint->foto_data !== '') {
            $binary = base64_decode($complaint->foto_data, true);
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
