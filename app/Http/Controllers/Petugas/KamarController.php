<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\DapurLog;
use App\Models\Expense;
use App\Models\Kamar;
use App\Models\PetugasTask;
use App\Services\BookingDpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KamarController extends Controller
{
    public function __construct(
        protected BookingDpService $bookingDpService
    ) {}

    public function index(): View
    {
        $kamars = Kamar::query()
            ->with([
                'bookings' => function ($q) {
                    $q->whereIn('status', ['disetujui', 'menunggu'])->with('user')->latest('id');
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

        $dapurTerbaru = Schema::hasTable('dapur_logs')
            ? DapurLog::with('petugas')->latest()->first()
            : null;
        $riwayatDapur = Schema::hasTable('dapur_logs')
            ? DapurLog::with('petugas')->latest()->take(10)->get()
            : collect();

        $tugasKebersihan = Schema::hasTable('petugas_tasks')
            ? PetugasTask::with(['kamar', 'petugas'])
                ->where('peran_tugas', 'pembersih')
                ->latest()
                ->take(10)
                ->get()
            : collect();

        return view('petugas.kamar', [
            'kamars' => $kamars,
            'totalKamar' => $totalKamar,
            'totalTerisi' => $totalTerisi,
            'totalKosong' => $totalKosong,
            'totalMaintenance' => $totalMaintenance,
            'totalBooked' => $totalBooked,
            'dapurTerbaru' => $dapurTerbaru,
            'riwayatDapur' => $riwayatDapur,
            'tugasKebersihan' => $tugasKebersihan,
        ]);
    }

    public function updateKondisi(Request $request, Kamar $kamar): JsonResponse
    {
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

            if (! in_array($dataKamar->status, ['tersedia', 'maintenance'], true)) {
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

    public function updateStatus(Request $request, Kamar $kamar): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:tersedia,terisi,maintenance'],
            'catatan_kebersihan' => ['nullable', 'string', 'max:500'],
        ]);

        if ($kamar->status === 'booked_dp' && $validated['status'] !== 'maintenance') {
            return back()->with('error', 'Kamar sedang berstatus Booked (DP). Gunakan tombol Check-In Pelunasan atau Maintenance.');
        }

        DB::transaction(function () use ($request, $kamar, $validated): void {
            if ($validated['status'] === 'tersedia') {
                $kamar->status = $kamar->jumlah_penghuni >= $kamar->kapasitas ? 'terisi' : 'tersedia';
            } else {
                $kamar->status = $validated['status'];
            }
            $kamar->save();

            if (! empty($validated['catatan_kebersihan'])) {
                PetugasTask::create([
                    'petugas_id' => $request->user()->id,
                    'kamar_id' => $kamar->id,
                    'peran_tugas' => 'pembersih',
                    'judul' => 'Pemeriksaan & Kebersihan Kamar ' . $kamar->nomor_kamar,
                    'deskripsi' => trim($validated['catatan_kebersihan']),
                    'status' => 'selesai',
                    'tanggal_tugas' => today()->toDateString(),
                    'catatan_hasil' => 'Status kamar diperbarui ke: ' . $kamar->status,
                ]);
            }
        });

        return back()->with('success', 'Kondisi Kamar ' . $kamar->nomor_kamar . ' berhasil diperbarui.');
    }

    public function pelunasanCheckIn(Request $request, Kamar $kamar): RedirectResponse
    {
        $validated = $request->validate([
            'metode_pembayaran' => ['required', 'in:transfer,tunai,qris'],
            'tanggal_checkin' => ['nullable', 'date'],
        ]);

        $hasil = $this->bookingDpService->pelunasanDanCheckIn($kamar, $validated, $request->user());

        return back()->with($hasil['ok'] ? 'success' : 'error', $hasil['message']);
    }

    public function storeDapurLog(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'area' => ['required', 'string', 'max:100'],
            'status_gas' => ['required', 'in:tersedia,menipis,habis'],
            'status_kompor' => ['required', 'in:baik,perlu_dibersihkan,perlu_perbaikan'],
            'status_kebersihan' => ['required', 'in:bersih,cukup,perlu_dibersihkan'],
            'stok_galon' => ['nullable', 'integer', 'min:0', 'max:50'],
            'biaya_isi_gas' => ['nullable', 'integer', 'min:0'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $perluTindakan = $validated['status_gas'] !== 'tersedia'
            || $validated['status_kompor'] !== 'baik'
            || $validated['status_kebersihan'] === 'perlu_dibersihkan';

        DB::transaction(function () use ($request, $validated, $perluTindakan): void {
            DapurLog::create([
                'dicatat_oleh' => $request->user()->id,
                'area' => trim($validated['area']),
                'status_gas' => $validated['status_gas'],
                'status_kompor' => $validated['status_kompor'],
                'status_kebersihan' => $validated['status_kebersihan'],
                'stok_galon' => $validated['stok_galon'] ?? null,
                'catatan' => $validated['catatan'] ?? null,
                'perlu_tindakan' => $perluTindakan,
            ]);

            if (! empty($validated['biaya_isi_gas']) && (int) $validated['biaya_isi_gas'] > 0) {
                Expense::create([
                    'dicatat_oleh' => $request->user()->id,
                    'kategori' => 'Dapur & Gas',
                    'deskripsi' => 'Pengisian/perawatan dapur (' . $validated['area'] . '): ' . ($validated['catatan'] ?? 'Isi ulang gas / perlengkapan dapur'),
                    'nominal' => (int) $validated['biaya_isi_gas'],
                    'tanggal_pengeluaran' => today()->toDateString(),
                ]);
            }
        });

        return back()->with('success', 'Laporan peninjauan Dapur & Gas berhasil diperbarui.');
    }
}
