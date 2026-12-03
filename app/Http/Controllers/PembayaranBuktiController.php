<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PembayaranBuktiController extends Controller
{
    public function show(Request $request, Pembayaran $pembayaran)
    {
        $user = $request->user();
        $pembayaran->loadMissing(['tagihan.booking', 'booking']);

        $isPemilik = (int) $pembayaran->user_id === (int) $user->id
            || (int) ($pembayaran->tagihan?->booking?->user_id) === (int) $user->id
            || (int) ($pembayaran->booking?->user_id) === (int) $user->id;

        $bolehMelihat = $isPemilik || $user->isOwner() || $user->isPetugas();

        abort_unless($bolehMelihat, 403);

        // Bukti tersimpan dalam database (base64).
        if (!empty($pembayaran->bukti_data)) {
            $data = base64_decode(
                $pembayaran->bukti_data,
                true
            );

            abort_if($data === false, 404);

            return response($data, 200, [
                'Content-Type' => $pembayaran->bukti_mime
                    ?: 'application/octet-stream',
                'Content-Disposition' => 'inline; filename="' .
                    addslashes($pembayaran->bukti_nama ?: 'bukti-pembayaran') . '"',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        // Bukti tersimpan di public storage.
        $path = $pembayaran->bukti_pembayaran;

        abort_if(empty($path), 404);

        $disk = Storage::disk('public');

        abort_unless($disk->exists($path), 404);

        return response()->file($disk->path($path), [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
