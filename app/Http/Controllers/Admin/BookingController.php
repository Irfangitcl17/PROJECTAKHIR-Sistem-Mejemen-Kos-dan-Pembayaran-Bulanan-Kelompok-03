<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Kamar;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use App\Models\Setting;
use App\Models\TenantProfile;
use App\Models\User;
use App\Services\BookingDpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    /**
     * Menampilkan daftar booking.
     */
    public function index(Request $request)
    {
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

        $query = Booking::query()
            ->select([
                'id',
                'user_id',
                'kamar_id',
                'tanggal_booking',
                'tanggal_masuk',
                'tanggal_keluar',
                'nominal_dp',
                'status',
                'catatan',
                'alasan_penolakan',
                'created_at',
            ])
            ->with([
                'user',
                'kamar',
                'pembayarans:id,booking_id,jenis_pembayaran,jumlah_bayar,status,metode_pembayaran,tanggal_pembayaran',
            ])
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

        $statistikBooking = DB::table('bookings')
            ->selectRaw('COUNT(*) AS total_booking')
            ->selectRaw("
                COUNT(CASE WHEN status = 'menunggu' THEN 1 END)
                AS waiting_booking
            ")
            ->selectRaw("
                COUNT(CASE WHEN status = 'disetujui' THEN 1 END)
                AS approved_booking
            ")
            ->selectRaw("
                COUNT(CASE WHEN status = 'ditolak' THEN 1 END)
                AS rejected_booking
            ")
            ->selectRaw("
                COUNT(CASE WHEN status = 'dibatalkan' THEN 1 END)
                AS cancelled_booking
            ")
            ->selectRaw("
                COUNT(CASE WHEN status = 'selesai' THEN 1 END)
                AS completed_booking
            ")
            ->first();

        $totalBooking = (int) ($statistikBooking->total_booking ?? 0);
        $waitingBooking = (int) ($statistikBooking->waiting_booking ?? 0);
        $approvedBooking = (int) ($statistikBooking->approved_booking ?? 0);
        $rejectedBooking = (int) ($statistikBooking->rejected_booking ?? 0);
        $cancelledBooking = (int) ($statistikBooking->cancelled_booking ?? 0);
        $completedBooking = (int) ($statistikBooking->completed_booking ?? 0);

        $kamars = Kamar::query()
            ->select([
                'id',
                'nomor_kamar',
                'tipe',
                'harga',
                'status',
                'jumlah_penghuni',
                'kapasitas',
            ])
            ->orderBy('nomor_kamar')
            ->get();

        $penghunis = User::query()
            ->select(['id', 'name', 'email', 'phone'])
            ->where('role', 'penghuni')
            ->orderBy('name')
            ->get();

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
     * Menampilkan detail booking.
     */
    public function show(Booking $booking)
    {
        $booking->load([
            'user:id,name,email,phone',
            'kamar:id,nomor_kamar,tipe,harga',
            'pembayarans',
        ]);

        $dp = $booking->pembayarans
            ->where('jenis_pembayaran', 'dp_booking')
            ->sortByDesc('created_at')
            ->first();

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
                'nominal_dp' => $booking->nominal_dp,
                'dp_status' => $dp?->status,
                'dp_metode' => $dp?->metode_pembayaran,
                'dp_tanggal' => $dp?->tanggal_pembayaran?->format('Y-m-d'),
                'status' => $booking->status,
                'catatan' => $booking->catatan,
                'alasan_penolakan' => $booking->alasan_penolakan,
                'created_at' => $booking->created_at?->format('Y-m-d H:i:s'),
            ],
        ]);
    }

    /**
     * Membuat booking sekaligus mencatat DP.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', 'penghuni'),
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
            'nominal_dp' => [
                'required',
                'integer',
                'min:1',
            ],
            'tanggal_bayar_dp' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'metode_pembayaran' => [
                'required',
                Rule::in(['transfer', 'tunai', 'qris']),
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
            'kamar_id.exists' => 'Kamar tidak ditemukan.',
            'tanggal_booking.required' => 'Tanggal booking wajib diisi.',
            'tanggal_booking.before_or_equal' => 'Tanggal booking tidak boleh di masa depan.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
            'tanggal_masuk.after_or_equal' => 'Tanggal masuk tidak boleh sebelum tanggal booking.',
            'nominal_dp.required' => 'Nominal DP wajib diisi.',
            'nominal_dp.integer' => 'Nominal DP harus berupa angka.',
            'nominal_dp.min' => 'Nominal DP harus lebih dari nol.',
            'tanggal_bayar_dp.required' => 'Tanggal pembayaran DP wajib diisi.',
            'tanggal_bayar_dp.before_or_equal' => 'Tanggal pembayaran tidak boleh di masa depan.',
            'metode_pembayaran.required' => 'Metode pembayaran wajib dipilih.',
            'metode_pembayaran.in' => 'Metode pembayaran tidak valid.',
            'catatan.max' => 'Catatan maksimal 500 karakter.',
        ]);

        $result = DB::transaction(function () use ($validated) {
            $user = User::where('role', 'penghuni')
                ->whereKey($validated['user_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $bookingAktif = Booking::where('user_id', $user->id)
                ->whereIn('status', ['menunggu', 'disetujui'])
                ->exists();

            if ($bookingAktif) {
                return [
                    'success' => false,
                    'message' => 'Penghuni masih memiliki booking aktif.',
                ];
            }

            $kamar = Kamar::whereKey($validated['kamar_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($kamar->status === 'maintenance') {
                return [
                    'success' => false,
                    'message' => 'Kamar sedang dalam perbaikan.',
                ];
            }

            if ($kamar->jumlah_penghuni >= $kamar->kapasitas) {
                return [
                    'success' => false,
                    'message' => 'Kapasitas kamar sudah penuh.',
                ];
            }

            $bookingAktifKamar = Booking::where('kamar_id', $kamar->id)
                ->where('status', 'menunggu')
                ->count();

            $sisaKapasitas = $kamar->kapasitas
                - $kamar->jumlah_penghuni
                - $bookingAktifKamar;

            if ($sisaKapasitas <= 0) {
                return [
                    'success' => false,
                    'message' => 'Sisa kapasitas kamar sudah dialokasikan.',
                ];
            }

            $minimalDp = BookingDpService::hitungMinimalDp((int) $kamar->harga);

            if ((int) $validated['nominal_dp'] < $minimalDp) {
                return [
                    'success' => false,
                    'message' => 'Nominal DP minimal Rp'
                        . number_format($minimalDp, 0, ',', '.')
                        . ' (30% dari harga sewa kamar).',
                ];
            }

            if ((int) $validated['nominal_dp'] > (int) $kamar->harga) {
                return [
                    'success' => false,
                    'message' => 'Nominal DP tidak boleh melebihi harga sewa kamar.',
                ];
            }

            $booking = Booking::create([
                'user_id' => $user->id,
                'kamar_id' => $kamar->id,
                'tanggal_booking' => $validated['tanggal_booking'],
                'tanggal_masuk' => $validated['tanggal_masuk'],
                'nominal_dp' => $validated['nominal_dp'],
                'status' => 'menunggu',
                'catatan' => $validated['catatan'] ?? null,
            ]);

            $tagihan = Tagihan::create([
                'booking_id' => $booking->id,
                'periode' => \Carbon\Carbon::parse(
                    $validated['tanggal_masuk']
                )->format('Y-m'),
                'jumlah' => $kamar->harga,
                'denda' => 0,
                'tanggal_terbit' => today(),
                'tanggal_jatuh_tempo' => today()->addDays(7),
                'status' => 'menunggu_verifikasi',
                'keterangan' => 'Tagihan sewa awal booking. DP dicatat secara terpisah.',
            ]);

            Pembayaran::create([
                'tagihan_id' => $tagihan->id,
                'booking_id' => $booking->id,
                'jenis_pembayaran' => 'dp_booking',
                'user_id' => $user->id,
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'jumlah_bayar' => $validated['nominal_dp'],
                'tanggal_pembayaran' => $validated['tanggal_bayar_dp'],
                'status' => 'menunggu_verifikasi',
                'diverifikasi_oleh' => null,
                'tanggal_verifikasi' => null,
                'catatan' => 'DP booking dibuat oleh Owner/Petugas. Menunggu verifikasi.',
            ]);

            // Tandai kamar sebagai booking DP tanpa menambah penghuni.
            if ((int) $kamar->jumlah_penghuni === 0) {
                $kamar->update([
                    'status' => 'booked_dp',
                ]);
            }

            return [
                'success' => true,
                'message' => 'Booking dan pencatatan DP berhasil dibuat. DP menunggu verifikasi.',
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
     * Menyetujui booking hanya setelah DP diverifikasi.
     */
    public function approve(Booking $booking)
    {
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

            if (!$dpTerverifikasi) {
                return [
                    'success' => false,
                    'message' => 'Booking belum dapat disetujui karena pembayaran DP belum diverifikasi.',
                ];
            }

            $user = User::whereKey($data->user_id)
                ->lockForUpdate()
                ->firstOrFail();

            $bookingLain = Booking::where('user_id', $user->id)
                ->where('id', '!=', $data->id)
                ->whereIn('status', ['menunggu', 'disetujui'])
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

            if ($kamar->status === 'maintenance') {
                return [
                    'success' => false,
                    'message' => 'Kamar sedang dalam perbaikan.',
                ];
            }

            if ($kamar->jumlah_penghuni >= $kamar->kapasitas) {
                return [
                    'success' => false,
                    'message' => 'Kapasitas kamar tidak mencukupi untuk menyetujui booking ini.',
                ];
            }

            $data->update([
                'status' => 'disetujui',
                'alasan_penolakan' => null,
            ]);

            // Aktifkan status penghuni dan perbarui okupansi kamar (DP -> Penghuni Aktif).
            TenantProfile::updateOrCreate(
                ['user_id' => $user->id],
                ['status_penghuni' => 'aktif']
            );

            $penghuniAktifDiKamar = Booking::where('kamar_id', $kamar->id)
                ->where('status', 'disetujui')
                ->where(function ($query) {
                    $query->whereNull('tanggal_keluar')
                        ->orWhereDate('tanggal_keluar', '>=', today());
                })
                ->count();

            $kamar->jumlah_penghuni = min((int) $kamar->kapasitas, max(1, $penghuniAktifDiKamar));
            $kamar->save();
            $kamar->perbaruiStatusOtomatis();

            return [
                'success' => true,
                'message' => 'Booking disetujui. Penghuni kini berstatus aktif dan kamar telah diperbarui.',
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
                return [
                    'success' => false,
                    'message' => 'Booking ini sudah diproses sebelumnya.',
                ];
            }

            $dpDisetujui = Pembayaran::where('booking_id', $data->id)
                ->where('jenis_pembayaran', 'dp_booking')
                ->where('status', 'disetujui')
                ->exists();

            if ($dpDisetujui) {
                return [
                    'success' => false,
                    'message' => 'DP sudah diverifikasi. Gunakan proses pembatalan agar riwayat pembayaran tetap tercatat.',
                ];
            }

            $data->update([
                'status' => 'ditolak',
                'alasan_penolakan' => trim($validated['alasan_penolakan']),
            ]);

            Pembayaran::where('booking_id', $data->id)
                ->where('jenis_pembayaran', 'dp_booking')
                ->where('status', 'menunggu_verifikasi')
                ->update([
                    'status' => 'ditolak',
                    'diverifikasi_oleh' => auth()->id(),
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
     * Memproses check-out / berhenti sewa untuk booking yang sedang aktif.
     */
    public function checkout(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'tanggal_keluar' => ['nullable', 'date'],
            'alasan_keluar' => ['nullable', 'string', 'max:500'],
        ], [
            'tanggal_keluar.date' => 'Format tanggal keluar tidak valid.',
            'alasan_keluar.max' => 'Alasan keluar maksimal 500 karakter.',
        ]);

        $tanggalKeluar = $validated['tanggal_keluar'] ?? today()->toDateString();

        $result = DB::transaction(function () use ($booking, $tanggalKeluar, $validated) {
            $data = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($data->status !== 'disetujui') {
                return [
                    'success' => false,
                    'message' => 'Hanya booking berstatus aktif (disetujui) yang dapat di-check-out.',
                ];
            }

            $adaTunggakan = Tagihan::where('booking_id', $data->id)
                ->whereIn('status', [
                    'belum_dibayar',
                    'dibayar_sebagian',
                    'menunggu_verifikasi',
                    'terlambat',
                ])
                ->exists();

            if ($adaTunggakan) {
                return [
                    'success' => false,
                    'message' => 'Check-out ditolak: penghuni masih memiliki tagihan yang belum lunas atau menunggu verifikasi.',
                ];
            }

            $data->update([
                'status' => 'selesai',
                'tanggal_keluar' => $tanggalKeluar,
                'alasan_keluar' => isset($validated['alasan_keluar'])
                    ? trim((string) $validated['alasan_keluar'])
                    : null,
            ]);

            $masihAdaBookingAktifLain = Booking::where('user_id', $data->user_id)
                ->where('id', '!=', $data->id)
                ->where('status', 'disetujui')
                ->where(function ($query) {
                    $query->whereNull('tanggal_keluar')
                        ->orWhereDate('tanggal_keluar', '>=', today());
                })
                ->exists();

            if (! $masihAdaBookingAktifLain) {
                TenantProfile::updateOrCreate(
                    ['user_id' => $data->user_id],
                    ['status_penghuni' => 'keluar']
                );
            }

            $kamar = Kamar::whereKey($data->kamar_id)
                ->lockForUpdate()
                ->first();

            if ($kamar) {
                $penghuniAktifDiKamar = Booking::where('kamar_id', $kamar->id)
                    ->where('status', 'disetujui')
                    ->where(function ($query) {
                        $query->whereNull('tanggal_keluar')
                            ->orWhereDate('tanggal_keluar', '>=', today());
                    })
                    ->count();

                $kamar->jumlah_penghuni = min((int) $kamar->kapasitas, $penghuniAktifDiKamar);
                $kamar->save();
                $kamar->perbaruiStatusOtomatis();
            }

            return [
                'success' => true,
                'message' => 'Check-out berhasil diproses. Status booking selesai dan kamar telah diperbarui.',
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
     * Menghapus booking yang belum memiliki catatan keuangan.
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
                    'message' => 'Booking yang sudah disetujui atau selesai tidak dapat dihapus.',
                ];
            }

            $hasPayment = Pembayaran::where('booking_id', $data->id)
                ->exists();

            $hasInvoice = Tagihan::where('booking_id', $data->id)
                ->exists();

            if ($hasPayment || $hasInvoice) {
                return [
                    'success' => false,
                    'message' => 'Booking tidak dapat dihapus karena sudah memiliki riwayat tagihan atau pembayaran. Gunakan pembatalan agar riwayat keuangan tetap aman.',
                ];
            }

            $kamarId = $data->kamar_id;

            $data->delete();

            $kamar = Kamar::find($kamarId);

            if ($kamar) {
                $kamar->perbaruiStatusOtomatis();
            }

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