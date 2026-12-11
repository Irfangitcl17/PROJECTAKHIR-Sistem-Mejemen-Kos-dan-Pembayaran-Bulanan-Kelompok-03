<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\TenantProfile;
use App\Models\User;
use App\Services\KosBusinessService;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function __construct(
        protected KosBusinessService $kosService,
        protected MidtransService $midtransService
    ) {}

    /**
     * Menampilkan daftar booking.
     */
    public function index(Request $request)
    {
        if ($this->midtransService->isConfigured()) {
            $pendingDp = Pembayaran::query()
                ->where('jenis_pembayaran', 'dp_booking')
                ->where('metode_pembayaran', 'midtrans')
                ->where('status', 'menunggu_verifikasi')
                ->whereNotNull('referensi_gateway')
                ->latest('id')
                ->take(5)
                ->get();

            foreach ($pendingDp as $dp) {
                try {
                    $this->midtransService->syncStatusByOrderId($dp->referensi_gateway);
                } catch (\Throwable) {
                    // Abaikan jika gagal koneksi
                }
            }
        }
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => [
                'nullable',
                Rule::in([
                    'menunggu',
                    'disetujui',
                    'ditolak',
                    'dibatalkan',
                    'selesai',
                ]),
            ],
        ]);

        // ==========================================
        // QUERY TABEL BOOKING
        // ==========================================

        $query = Booking::with(['user', 'kamar', 'pembayarans'])
            ->latest('created_at');

        if ($request->filled('search')) {
            $keyword = trim($request->input('search'));

            $query->where(function ($q) use ($keyword) {
                $q->whereHas('user', function ($userQuery) use ($keyword) {
                    $userQuery->where('name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%");
                })->orWhereHas('kamar', function ($kamarQuery) use ($keyword) {
                    $kamarQuery->where(
                        'nomor_kamar',
                        'like',
                        "%{$keyword}%"
                    );
                });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // ==========================================
        // STATISTIK BOOKING LANGSUNG DARI DATABASE
        // ==========================================

        // Query ini tidak menggunakan filter pencarian,
        // pagination, maupun filter status tabel.
        $statistikBooking = DB::table('bookings')
            ->selectRaw('COUNT(*) AS total_booking')

            ->selectRaw("
                COUNT(
                    CASE
                        WHEN LOWER(TRIM(COALESCE(status, ''))) = 'menunggu'
                        THEN 1
                    END
                ) AS waiting_booking
            ")

            ->selectRaw("
                COUNT(
                    CASE
                        WHEN LOWER(TRIM(COALESCE(status, ''))) = 'disetujui'
                        THEN 1
                    END
                ) AS approved_booking
            ")

            ->selectRaw("
                COUNT(
                    CASE
                        WHEN LOWER(TRIM(COALESCE(status, ''))) = 'ditolak'
                        THEN 1
                    END
                ) AS rejected_booking
            ")

            ->selectRaw("
                COUNT(
                    CASE
                        WHEN LOWER(TRIM(COALESCE(status, ''))) = 'dibatalkan'
                        THEN 1
                    END
                ) AS cancelled_booking
            ")

            ->selectRaw("
                COUNT(
                    CASE
                        WHEN LOWER(TRIM(COALESCE(status, ''))) = 'selesai'
                        THEN 1
                    END
                ) AS completed_booking
            ")

            ->first();

        // Konversi hasil database menjadi integer.
        $totalBooking = (int) ($statistikBooking->total_booking ?? 0);

        $waitingBooking = (int) ($statistikBooking->waiting_booking ?? 0);

        $approvedBooking = (int) ($statistikBooking->approved_booking ?? 0);

        $rejectedBooking = (int) ($statistikBooking->rejected_booking ?? 0);

        $cancelledBooking = (int) ($statistikBooking->cancelled_booking ?? 0);

        $completedBooking = (int) ($statistikBooking->completed_booking ?? 0);

        // ==========================================
        // DATA KAMAR DAN PENGHUNI
        // ==========================================

        $kamars = Kamar::orderBy('nomor_kamar')->get();

        $penghunis = User::whereIn('role', ['user', 'penghuni'])
            ->orderBy('name')
            ->get();

        // ==========================================
        // DATA TABEL BOOKING
        // ==========================================

        $bookings = $query->paginate(10)->withQueryString();

        return view('admin.booking.index', compact(
            'bookings',
            'kamars',
            'penghunis',
            'totalBooking',
            'waitingBooking',
            'approvedBooking',
            'rejectedBooking',
            'cancelledBooking',
            'completedBooking'
        ));
    }

    /**
     * Menampilkan detail booking dalam bentuk JSON.
     */
    public function show(Booking $booking)
    {
        $booking->load(['user', 'kamar']);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $booking->id,
                'user_id' => $booking->user_id,
                'kamar_id' => $booking->kamar_id,
                'nama_penghuni' => $booking->user?->name,
                'email' => $booking->user?->email,
                'telepon' => $booking->user?->phone,
                'nomor_kamar' => $booking->kamar?->nomor_kamar,
                'tipe_kamar' => $booking->kamar?->tipe,
                'harga_kamar' => $booking->kamar?->harga,
                'tanggal_booking' => $booking->tanggal_booking?->format('Y-m-d'),
                'tanggal_masuk' => $booking->tanggal_masuk?->format('Y-m-d'),
                'tanggal_keluar' => $booking->tanggal_keluar?->format('Y-m-d'),
                'status' => $booking->status,
                'catatan' => $booking->catatan,
                'alasan_penolakan' => $booking->alasan_penolakan,
                'created_at' => $booking->created_at?->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    /**
     * Menambahkan booking baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->whereIn('role', ['user', 'penghuni']),
            ],
            'kamar_id' => [
                'required',
                'integer',
                'exists:kamars,id',
            ],
            'tanggal_booking' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'tanggal_masuk' => [
                'required',
                'date',
                'after_or_equal:tanggal_booking',
            ],
            'catatan' => [
                'nullable',
                'string',
                'max:500',
            ],
        ], [
            'user_id.required' => 'Penghuni wajib dipilih.',
            'user_id.exists' => 'Akun penghuni tidak valid.',
            'kamar_id.required' => 'Kamar wajib dipilih.',
            'kamar_id.exists' => 'Kamar yang dipilih tidak ditemukan.',
            'tanggal_booking.required' => 'Tanggal booking wajib diisi.',
            'tanggal_booking.before_or_equal' => 'Tanggal booking tidak boleh di masa depan.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
            'tanggal_masuk.after_or_equal' => 'Tanggal masuk tidak boleh sebelum tanggal booking.',
            'catatan.max' => 'Catatan maksimal 500 karakter.',
        ]);

        $result = DB::transaction(function () use ($validated) {
            $user = User::whereIn('role', ['user', 'penghuni'])
                ->whereKey($validated['user_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Satu penghuni hanya boleh memiliki satu booking aktif.
            $bookingAktif = Booking::where('user_id', $user->id)
                ->whereIn('status', ['menunggu', 'disetujui'])
                ->exists();

            if ($bookingAktif) {
                return [
                    'success' => false,
                    'message' => 'Penghuni tersebut masih memiliki booking aktif.',
                ];
            }

            $kamar = Kamar::whereKey($validated['kamar_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($kamar->status === 'maintenance') {
                return [
                    'success' => false,
                    'message' => 'Kamar sedang dalam perbaikan dan tidak dapat dipesan.',
                ];
            }

            if ($kamar->jumlah_penghuni >= $kamar->kapasitas) {
                return [
                    'success' => false,
                    'message' => 'Kapasitas kamar sudah penuh.',
                ];
            }

            // Booking menunggu juga diperhitungkan
            // agar kapasitas kamar tidak berlebih.
            $bookingMenunggu = Booking::where('kamar_id', $kamar->id)
                ->where('status', 'menunggu')
                ->count();

            $sisaKapasitas = $kamar->kapasitas
                - $kamar->jumlah_penghuni
                - $bookingMenunggu;

            if ($sisaKapasitas <= 0) {
                return [
                    'success' => false,
                    'message' => 'Sisa kapasitas kamar sudah dialokasikan untuk booking lain.',
                ];
            }

            Booking::create([
                'user_id' => $user->id,
                'kamar_id' => $kamar->id,
                'tanggal_booking' => $validated['tanggal_booking'],
                'tanggal_masuk' => $validated['tanggal_masuk'],
                'status' => 'menunggu',
                'catatan' => $validated['catatan'] ?? null,
            ]);

            return [
                'success' => true,
                'message' => 'Booking berhasil ditambahkan.',
            ];
        }, 3);

        return redirect()
            ->route('admin.booking.index')
            ->with(
                $result['success'] ? 'success' : 'error',
                $result['message']
            );
    }

    /**
     * Menyetujui booking.
     */
    public function approve(Booking $booking)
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

            $dpTerverifikasi = Pembayaran::where('booking_id', $data->id)
                ->where('jenis_pembayaran', 'dp_booking')
                ->where('status', 'disetujui')
                ->exists();

            if (! $dpTerverifikasi) {
                return [
                    'success' => false,
                    'message' => 'Booking belum dapat disetujui karena pembayaran DP belum lunas di Midtrans.',
                ];
            }

            $user = User::whereKey($data->user_id)
                ->lockForUpdate()
                ->firstOrFail();

            $bookingLain = Booking::where('user_id', $user->id)
                ->where('id', '!=', $data->id)
                ->where('status', 'disetujui')
                ->where(function ($query) {
                    $query->whereNull('tanggal_keluar')
                        ->orWhereDate('tanggal_keluar', '>=', today());
                })
                ->exists();

            if ($bookingLain) {
                return [
                    'success' => false,
                    'message' => 'Penghuni sudah memiliki booking aktif yang disetujui.',
                ];
            }

            $kamar = Kamar::whereKey($data->kamar_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($kamar->status === 'maintenance') {
                return [
                    'success' => false,
                    'message' => 'Booking tidak dapat disetujui karena kamar sedang maintenance.',
                ];
            }

            if ($kamar->jumlah_penghuni >= $kamar->kapasitas) {
                return [
                    'success' => false,
                    'message' => 'Booking tidak dapat disetujui karena kapasitas kamar sudah penuh.',
                ];
            }

            $data->update([
                'status' => 'disetujui',
                'alasan_penolakan' => null,
            ]);

            TenantProfile::updateOrCreate(
                ['user_id' => $user->id],
                ['status_penghuni' => 'aktif']
            );

            $jumlahPenghuniBaru = $kamar->jumlah_penghuni + 1;

            $kamar->update([
                'jumlah_penghuni' => $jumlahPenghuniBaru,
                'status' => $jumlahPenghuniBaru >= $kamar->kapasitas
                    ? 'terisi'
                    : 'tersedia',
            ]);

            $contract = $this->kosService->ensureActiveContractForBooking($data);

            $tagihanAda = Tagihan::query()
                ->where('booking_id', $data->id)
                ->lockForUpdate()
                ->first();

            if ($tagihanAda) {
                if ($contract && ! $tagihanAda->contract_id) {
                    $tagihanAda->update(['contract_id' => $contract->id]);
                }
                $this->kosService->hitungUlangSaldoTagihan($tagihanAda);
            } else {
                $periode = ($data->tanggal_masuk ?? today())->format('Y-m');
                $siklus = $data->siklus_tagihan ?: 'bulanan';
                $totalSewa = $siklus === 'per_6_bulan' ? $kamar->harga * 6 : $kamar->harga;

                $tagihanBaru = Tagihan::create([
                    'booking_id' => $data->id,
                    'contract_id' => $contract?->id,
                    'periode' => $periode,
                    'jumlah' => $totalSewa,
                    'denda' => 0,
                    'tanggal_terbit' => today(),
                    'tanggal_jatuh_tempo' => ($data->tanggal_masuk ?? today())->toDateString(),
                    'status' => 'belum_dibayar',
                    'keterangan' => 'Tagihan awal setelah booking disetujui.',
                ]);

                $this->kosService->hitungUlangSaldoTagihan($tagihanBaru);
            }

            return [
                'success' => true,
                'message' => 'Booking berhasil disetujui. Sisa tagihan setelah DP tetap menjadi kewajiban penghuni melalui Midtrans.',
            ];
        }, 3);

        return redirect()
            ->route('admin.booking.index')
            ->with(
                $result['success'] ? 'success' : 'error',
                $result['message']
            );
    }

    /**
     * Menolak booking.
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

        $result = DB::transaction(function () use ($booking, $validated) {
            $data = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($data->status !== 'menunggu') {
                return false;
            }

            $data->update([
                'status' => 'ditolak',
                'alasan_penolakan' => trim($validated['alasan_penolakan']),
            ]);

            return true;
        }, 3);

        return redirect()
            ->route('admin.booking.index')
            ->with(
                $result ? 'success' : 'error',
                $result
                    ? 'Booking berhasil ditolak.'
                    : 'Booking ini sudah diproses sebelumnya.'
            );
    }

    /**
     * Menghapus booking yang belum memiliki tagihan.
     */
    public function destroy(Booking $booking)
    {
        $result = DB::transaction(function () use ($booking) {
            $data = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($data->status, [
                'menunggu',
                'ditolak',
                'dibatalkan',
            ], true)) {
                return [
                    'success' => false,
                    'message' => 'Booking yang sudah disetujui atau selesai tidak dapat dihapus melalui menu ini.',
                ];
            }

            $hasInvoice = Tagihan::where('booking_id', $data->id)
                ->exists();

            if ($hasInvoice) {
                return [
                    'success' => false,
                    'message' => 'Booking tidak dapat dihapus karena sudah memiliki tagihan.',
                ];
            }

            $data->delete();

            return [
                'success' => true,
                'message' => 'Data booking berhasil dihapus.',
            ];
        }, 3);

        return redirect()
            ->route('admin.booking.index')
            ->with(
                $result['success'] ? 'success' : 'error',
                $result['message']
            );
    }
}
