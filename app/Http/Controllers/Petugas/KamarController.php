<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class KamarController extends Controller
{
    public function index(): View
    {
        $kamars = Kamar::query()
            ->with([
                'bookings' => function ($query) {
                    $query->with('user')
                        ->whereIn('status', ['menunggu', 'disetujui'])
                        ->latest('id');
                },
                'contracts.user',
                'facilities',
            ])
            ->orderBy('lantai')
            ->orderBy('nomor_kamar')
            ->get();

        $totalKamar = $kamars->count();

        $totalTerisi = $kamars->where('status', 'terisi')->count();

        $totalKosong = $kamars->where('status', 'tersedia')->count();

        $totalMaintenance = $kamars->where('status', 'maintenance')->count();

        $totalBooked = $kamars->where('status', 'booked_dp')->count();

        return view('petugas.kamar', compact(
            'kamars',
            'totalKamar',
            'totalTerisi',
            'totalKosong',
            'totalMaintenance',
            'totalBooked'
        ));
    }

    public function updateKondisi(
        Request $request,
        Kamar $kamar
    ): JsonResponse {
        $validated = $request->validate([
            'status' => 'required|in:tersedia,maintenance',
            'catatan' => 'nullable|string|max:250',
        ], [
            'status.required' => 'Kondisi kamar wajib dipilih.',
            'status.in' => 'Kondisi kamar tidak valid.',
            'catatan.max' => 'Catatan maksimal 250 karakter.',
        ]);

        DB::transaction(function () use ($kamar, $validated) {
            $dataKamar = Kamar::query()
                ->whereKey($kamar->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array(
                $dataKamar->status,
                ['tersedia', 'maintenance'],
                true
            )) {
                throw ValidationException::withMessages([
                    'status' => 'Kamar sedang digunakan atau memiliki booking aktif.',
                ]);
            }

            if ($validated['status'] === 'maintenance') {
                if ($dataKamar->jumlah_penghuni > 0) {
                    throw ValidationException::withMessages([
                        'status' => 'Kamar masih memiliki penghuni.',
                    ]);
                }

                $bookingAktif = $dataKamar->bookings()
                    ->whereIn('status', ['menunggu', 'disetujui'])
                    ->whereDoesntHave('contract')
                    ->exists();

                if ($bookingAktif) {
                    throw ValidationException::withMessages([
                        'status' => 'Kamar memiliki booking aktif.',
                    ]);
                }
            }

            if ($validated['status'] === 'tersedia') {
                $bookingAktif = $dataKamar->bookings()
                    ->whereIn('status', ['menunggu', 'disetujui'])
                    ->whereDoesntHave('contract')
                    ->exists();

                if ($bookingAktif) {
                    throw ValidationException::withMessages([
                        'status' => 'Kamar memiliki booking aktif.',
                    ]);
                }

                if ($dataKamar->jumlah_penghuni >= $dataKamar->kapasitas) {
                    throw ValidationException::withMessages([
                        'status' => 'Kapasitas kamar sudah penuh.',
                    ]);
                }
            }

            $dataKamar->update([
                'status' => $validated['status'],
            ]);
        }, 3);

        return response()->json([
            'success' => true,
            'message' => $validated['status'] === 'maintenance'
                ? 'Kamar berhasil ditandai sebagai Perbaikan.'
                : 'Kamar berhasil dikembalikan menjadi Kosong.',
        ]);
    }
}
