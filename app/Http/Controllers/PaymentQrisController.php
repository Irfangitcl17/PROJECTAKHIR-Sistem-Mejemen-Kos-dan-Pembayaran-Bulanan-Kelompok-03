<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class PaymentQrisController extends Controller
{
    private const QRIS_ASSET_PATH = 'qris-koshaven.svg';

    public function __invoke(): Response
    {
        if (! Storage::disk('local')->exists(self::QRIS_ASSET_PATH)) {
            abort(404, 'Aset QRIS tidak ditemukan.');
        }

        $content = Storage::disk('local')->get(self::QRIS_ASSET_PATH);

        return response($content, 200, [
            'Content-Type' => 'image/svg+xml; charset=UTF-8',
            'Cache-Control' => 'private, no-store, no-cache, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
