<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\PetugasActivity;
use App\Models\User;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class BookingController extends Controller
{
    public function __construct(
        protected MidtransService $midtransService
    ) {}

    /**
     * Menampilkan daftar booking untuk Petugas.
     */
    public function index(Request $request): View
    {
        $petugas = $request->user();

        $inisial = collect(
            preg_split('/\s+/', trim($petugas->name ?: 'PT'))
        )
            ->filter()
            ->take(2)
            ->map(fn (string $word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('') ?: 'PT';

        $petugasInfo = [
            'nama' => $petugas->name ?? 'Petugas Kos',
            'inisial' => $inisial,
        ];

        $query = Booking::query()
            ->with([
                'user:id,name,email,phone',

                // Menggunakan nama kolom sesuai tabel kamars.
                'kamar:id,nomor_kamar,tipe,harga,kapasitas,jumlah_penghuni,status',

                'pembayarans' => function ($q) {
                    $q->where('jenis_pembayaran', 'dp_booking')
                        ->latest('id');
                },
            ]);

        // Pencarian booking, nama penghuni, email, dan nomor kamar.
        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());

            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('kamar', function ($roomQuery) use ($search) {
                        $roomQuery->where('nomor_kamar', 'like', "%{$search}%");
                    });
            });
        }

        // Status yang diperbolehkan untuk filter.
        $allowedStatuses = [
            'menunggu',
            'disetujui',
            'ditolak',
            'dibatalkan',
            'selesai',
        ];

        if (in_array($request->status, $allowedStatuses, true)) {
            $query->where('status', $request->status);
        }

        $bookings = $query
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        // Statistik booking.
        $stats = [
            'total' => Booking::count(),
            'menunggu' => Booking::where('status', 'menunggu')->count(),
            'disetujui' => Booking::where('status', 'disetujui')->count(),
            'ditolak' => Booking::where('status', 'ditolak')->count(),
        ];

        return view('petugas.booking', compact(
            'petugasInfo',
            'bookings',
            'stats'
        ));
    }

    /**
     * Menampilkan detail booking dalam format JSON.
     */
    public function show(Booking $booking): JsonResponse
    {
        $booking->load([
            'user:id,name,email,phone',

            // Kolom tipe pada database bernama tipe, bukan tipe_kamar.
            'kamar:id,nomor_kamar,tipe,harga',

            'pembayarans' => function ($query) {
                $query->where('jenis_pembayaran', 'dp_booking')
                    ->latest('id');
            },
        ]);

        $dp = $booking->pembayarans->first();

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $booking->id,
                'status' => $booking->status,

                'tanggal_booking' => $booking->tanggal_booking?->format('Y-m-d'),
                'tanggal_masuk' => $booking->tanggal_masuk?->format('Y-m-d'),
                'tanggal_keluar' => $booking->tanggal_keluar?->format('Y-m-d'),

                'nama_penghuni' => $booking->user?->name ?? '-',
                'email' => $booking->user?->email ?? '-',
                'telepon' => $booking->user?->phone ?? '-',

                'nomor_kamar' => $booking->kamar?->nomor_kamar ?? '-',
                'tipe_kamar' => $booking->kamar?->tipe ?? '-',
                'harga_kamar' => $booking->kamar?->harga,

                'nominal_dp' => (int) ($booking->nominal_dp ?? 0),
                'dp_status' => $dp?->status ?? 'belum_dibayar',
                'dp_metode' => $dp?->metode_pembayaran ?? '-',
                'dp_tanggal' => $dp?->tanggal_pembayaran?->format('Y-m-d'),

                'catatan' => $booking->catatan ?? '',
                'alasan_penolakan' => $booking->alasan_penolakan ?? '',
            ],
        ]);
    }

    /**
     * Menyetujui booking.
     * DP harus sudah diverifikasi oleh Owner.
     */
    public function approve(Request $request, Booking $booking)
    {
        if ($this->midtransService->isConfigured()) {
            $pendingDp = Pembayaran::query()
                ->where('booking_id', $booking->id)
                ->where('jenis_pembayaran', 'dp_booking')
                ->where('metode_pembayaran', 'midtrans')
                ->where('status', 'menunggu_verifikasi')
                ->whereNotNull('referensi_gateway')
                ->get();

            foreach ($pendingDp as $dp) {
                try {
                    $this->midtransService->syncStatusByOrderId($dp->referensi_gateway);
                } catch (\Throwable) {
                    // Abaikan jika gagal koneksi
                }
            }
        }

        $result = DB::transaction(function () use ($booking) {
            $data = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($data->status !== 'menunggu') {
                return [
                    'success' => false,
                    'message' => 'Booking ini sudah diproses sebelumnya.',
                ];
            }

            // Memastikan DP telah diverifikasi Owner.
            $dpTerverifikasi = Pembayaran::where('booking_id', $data->id)
                ->where('jenis_pembayaran', 'dp_booking')
                ->where('status', 'disetujui')
                ->exists();

            if (! $dpTerverifikasi) {
                return [
                    'success' => false,
                    'message' => 'Booking belum dapat disetujui karena pembayaran DP belum diverifikasi Owner.',
                ];
            }

            $user = User::whereKey($data->user_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Memeriksa booking aktif milik penghuni.
            $bookingLain = Booking::where('user_id', $user->id)
                ->where('id', '!=', $data->id)
                ->whereIn('status', ['menunggu', 'disetujui'])
                ->whereDoesntHave('contract')
                ->exists();

            if ($bookingLain) {
                return [
                    'success' => false,
                    'message' => 'Penghuni memiliki booking aktif lainnya.',
                ];
            }

            $kamar = Kamar::whereKey($data->kamar_id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($kamar->status, ['tersedia', 'booked_dp'], true)) {
                return [
                    'success' => false,
                    'message' => 'Kamar sedang terisi atau sedang dalam perbaikan.',
                ];
            }

            // Booking berstatus menunggu tidak dihitung sebagai penghuni/capacity.
            if ((int) $kamar->jumlah_penghuni >= (int) $kamar->kapasitas) {
                return [
                    'success' => false,
                    'message' => 'Kapasitas kamar tidak mencukupi untuk menyetujui booking ini.',
                ];
            }

            $data->update([
                'status' => 'disetujui',
                'alasan_penolakan' => null,
            ]);

            // Kamar ditahan setelah booking disetujui, tetapi jumlah penghuni
            // baru bertambah saat check-in benar-benar dikonfirmasi.
            $kamar->update(['status' => 'booked_dp']);

            // Jumlah penghuni tidak bertambah saat booking disetujui.
            // Penambahan dilakukan saat proses check-in oleh pihak berwenang.

            return [
                'success' => true,
                'message' => 'Booking berhasil disetujui. Check-in dapat diproses saat penghuni masuk.',
                'booking_id' => $data->id,
                'nama_penghuni' => $user->name,
            ];
        }, 3);

        if ($result['success']) {
            $this->catatAktivitas(
                $request,
                'Booking berhasil disetujui',
                'Booking #' . $result['booking_id']
                    . ' atas nama ' . $result['nama_penghuni']
                    . ' berhasil disetujui oleh Petugas.'
            );
        }

        return redirect()
            ->route('petugas.booking.index')
            ->with(
                $result['success'] ? 'success' : 'error',
                $result['message']
            );
    }

    /**
     * Menolak booking yang DP-nya belum disetujui.
     */
    public function reject(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'alasan_penolakan' => [
                'required',
                'string',
                'min:5',
                'max:1000',
            ],
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan wajib diisi.',
            'alasan_penolakan.min' => 'Alasan penolakan minimal 5 karakter.',
            'alasan_penolakan.max' => 'Alasan penolakan maksimal 1000 karakter.',
        ]);

        $result = DB::transaction(function () use ($booking, $validated, $request) {
            $data = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($data->status !== 'menunggu') {
                return [
                    'success' => false,
                    'message' => 'Booking ini sudah diproses sebelumnya.',
                ];
            }

            // Booking dengan DP yang sudah disetujui tidak boleh ditolak.
            $dpDisetujui = Pembayaran::where('booking_id', $data->id)
                ->where('jenis_pembayaran', 'dp_booking')
                ->where('status', 'disetujui')
                ->exists();

            if ($dpDisetujui) {
                return [
                    'success' => false,
                    'message' => 'DP sudah diverifikasi Owner. Gunakan proses pembatalan agar riwayat pembayaran tetap tercatat.',
                ];
            }

            $data->update([
                'status' => 'ditolak',
                'alasan_penolakan' => trim($validated['alasan_penolakan']),
            ]);

            // DP yang masih menunggu verifikasi ikut ditolak.
            // Petugas tidak melakukan verifikasi atau perubahan nominal DP.
            Pembayaran::where('booking_id', $data->id)
                ->where('jenis_pembayaran', 'dp_booking')
                ->where('status', 'menunggu_verifikasi')
                ->update([
                    'status' => 'ditolak',
                    'diverifikasi_oleh' => $request->user()->id,
                    'tanggal_verifikasi' => now(),
                    'catatan' => 'Pembayaran DP ditolak karena booking ditolak.',
                ]);

            $kamar = Kamar::find($data->kamar_id);

            if ($kamar) {
                $kamar->perbaruiStatusOtomatis();
            }

            return [
                'success' => true,
                'message' => 'Booking berhasil ditolak.',
                'booking_id' => $data->id,
                'nama_penghuni' => $data->user?->name ?? 'Penghuni',
                'alasan' => trim($validated['alasan_penolakan']),
            ];
        }, 3);

        if ($result['success']) {
            $this->catatAktivitas(
                $request,
                'Booking ditolak',
                'Booking #' . $result['booking_id']
                    . ' atas nama ' . $result['nama_penghuni']
                    . ' ditolak oleh Petugas. Alasan: '
                    . $result['alasan']
            );
        }

        return redirect()
            ->route('petugas.booking.index')
            ->with(
                $result['success'] ? 'success' : 'error',
                $result['message']
            );
    }

    /**
     * Menyimpan aktivitas Petugas ke database.
     */
    private function catatAktivitas(
        Request $request,
        string $title,
        string $description
    ): void {
        try {
            $petugas = $request->user();

            if (! $petugas) {
                return;
            }

            PetugasActivity::create([
                'user_id' => $petugas->id,
                'title' => $title,
                'description' => $description,
                'category' => 'Booking',
                'actor' => $petugas->name ?? 'Petugas Kos',
            ]);
        } catch (Throwable $e) {
            Log::error('Gagal mencatat aktivitas booking Petugas.', [
                'user_id' => $request->user()?->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
