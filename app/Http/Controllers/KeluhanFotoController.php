<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KeluhanFotoController extends Controller
{
    public function show(Request $request, Complaint $complaint)
    {
        $user = $request->user();

        $bolehMelihat = (int) $complaint->user_id === (int) $user->id
            || $user->isOwner()
            || $user->isPetugas();

        abort_unless($bolehMelihat, 403, 'Kamu tidak memiliki akses ke foto keluhan ini.');

        $path = $complaint->foto;
        abort_if(empty($path), 404);

        $disk = Storage::disk('public');
        abort_unless($disk->exists($path), 404);

        return response()->file($disk->path($path), [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
