<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\PetugasActivity;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AktivitasController extends Controller
{
    public function index(Request $request): View
    {
        $activities = PetugasActivity::query()
            ->latest()
            ->get()
            ->map(function (PetugasActivity $activity): array {
                return [
                    'id' => 'ACT-' . str_pad(
                        (string) $activity->id,
                        5,
                        '0',
                        STR_PAD_LEFT
                    ),
                    'title' => $activity->title,
                    'description' => $activity->description ?? '',
                    'category' => $activity->category,
                    'actor' => $activity->actor,
                    'date' => $activity->created_at?->toIso8601String(),
                ];
            })
            ->values();

        return view('petugas.aktivitas', [
            'activities' => $activities,
        ]);
    }
}