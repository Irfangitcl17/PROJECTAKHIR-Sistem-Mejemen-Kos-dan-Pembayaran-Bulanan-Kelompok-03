<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Models\Booking;
use App\Models\Complaint;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\TenantProfile;
use App\Models\TerminationRequest;
use App\Services\BookingDpService;
use App\Services\MidtransService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class KamarController extends Controller
{
    public function __construct(
        protected MidtransService $midtransService
    ) {}

    /**
     * Menampilkan halaman kamar user (status hunian, DP & tanggal penempatan, keluhan, dan pengajuan berhenti).
     */
    public function index(Request $request): View
    {
        $user = $request->user()->loadMissing('tenantProfile');

        // Auto-sync transaksi DP Midtrans yang masih pending agar status langsung update saat halaman dibuka.
        if ($this->midtransService->isConfigured()) {
            $pendingDp = Pembayaran::query()
                ->where('user_id', $user->id)
                ->where('jenis_pembayaran', 'dp_booking')
                ->where('metode_pembayaran', 'midtrans')
                ->where('status', 'menunggu_verifikasi')
                ->whereNotNull('referensi_gateway')
                ->latest('id')
                ->take(3)
                ->get();

            foreach ($pendingDp as $dp) {
                try {
                    $this->midtransService->syncStatusByOrderId($dp->referensi_gateway);
                } catch (Throwable) {
                    // Abaikan jika gagal koneksi
                }
            }
        }

        $bookingAktif = Booking::query()
            ->with('kamar')
            ->where('user_id', $user->id)
            ->where('status', 'disetujui')
            ->where(function ($query) {
                $query->whereNull('tanggal_keluar')
                    ->orWhereDate('tanggal_keluar', '>=', today());
            })
            ->latest('tanggal_masuk')
            ->first();

        $bookingMenunggu = Booking::query()
            ->with([
                'kamar',
                'tagihans',
                'pembayarans' => function ($query) {
                    $query->where('jenis_pembayaran', 'dp_booking')
                        ->latest();
                },
            ])
            ->where('user_id', $user->id)
            ->where('status', 'menunggu')
            ->latest()
            ->first();

        $kamar = $bookingAktif?->kamar;

        $fasilitasKamar = $kamar?->fasilitas ?? [];
        if (! is_array($fasilitasKamar)) {
            $fasilitasKamar = [];
        }

        $kamarsTersedia = Kamar::query()
            ->where('status', 'tersedia')
            ->whereColumn('jumlah_penghuni', '<', 'kapasitas')
            ->orderBy('tipe')
            ->orderBy('nomor_kamar')
            ->get();

        $bankAccounts = BankAccount::query()
            ->where('is_aktif', true)
            ->orderBy('nama_bank')
            ->orderBy('id')
            ->get()
            ->unique(fn (BankAccount $bank) => strtoupper(trim((string) $bank->nama_bank)) . '|' . trim((string) $bank->nomor_rekening))
            ->values();

        if ($bankAccounts->isEmpty()) {
            $bankAccounts = collect([
                (object) [
                    'id' => null,
                    'nama_bank' => 'BCA',
                    'nomor_rekening' => '1234567890',
                    'atas_nama' => 'KosHaven - Hunian Nyaman',
                ],
                (object) [
                    'id' => null,
                    'nama_bank' => 'BRI',
                    'nomor_rekening' => '0987654321',
                    'atas_nama' => 'KosHaven - Hunian Nyaman',
                ],
            ]);
        }

        if ($bankAccounts->isEmpty()) {
            $bankAccounts = collect([
                (object) [
                    'id' => null,
                    'nama_bank' => 'BCA',
                    'nomor_rekening' => '1234567890',
                    'atas_nama' => 'KosHaven - Hunian Nyaman',
                ],
                (object) [
                    'id' => null,
                    'nama_bank' => 'BRI',
                    'nomor_rekening' => '0987654321',
                    'atas_nama' => 'KosHaven - Hunian Nyaman',
                ],
            ]);
        }

        $keluhanList = Complaint::query()
            ->with(['kamar', 'petugas'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $pengajuanBerhenti = TerminationRequest::query()
            ->with(['kamar', 'peninjau'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('penghuni.kamar', [
            'user' => $user,
            'bookingAktif' => $bookingAktif,
            'bookingMenunggu' => $bookingMenunggu,
            'kamar' => $kamar,
            'fasilitasKamar' => $fasilitasKamar,
            'kamarsTersedia' => $kamarsTersedia,
            'bankAccounts' => $bankAccounts,
            'keluhanList' => $keluhanList,
            'pengajuanBerhenti' => $pengajuanBerhenti,
            'midtransConfig' => [
                'enabled' => $this->midtransService->isConfigured(),
                'client_key' => $this->midtransService->clientKey(),
                'is_production' => $this->midtransService->isProduction(),
                'snap_script_url' => $this->midtransService->snapScriptUrl(),
            ],
        ]);
    }

    /**
     * Mengajukan booking kamar dengan DP (uang muka) otomatis via Midtrans Payment Gateway.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kamar_id' => ['required', 'integer', 'exists:kamars,id'],
            'nama_lengkap' => ['required', 'string', 'min:3', 'max:120'],
            'no_whatsapp' => ['required', 'string', 'min:8', 'max:20', 'regex:/^\+?[0-9\s\-]{8,20}$/'],
            'tanggal_masuk' => ['required', 'date', 'after_or_equal:today'],
            'jam_kedatangan' => ['nullable', 'string', 'max:20'],
            'siklus_tagihan' => ['nullable', 'in:bulanan,per_6_bulan'],
            'nominal_dp' => ['required', 'integer', 'min:1'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'kamar_id.required' => 'Silakan pilih kamar terlebih dahulu.',
            'kamar_id.exists' => 'Kamar yang dipilih tidak ditemukan.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.min' => 'Nama lengkap minimal 3 karakter.',
            'no_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_whatsapp.regex' => 'Format nomor WhatsApp tidak valid.',
            'tanggal_masuk.required' => 'Tanggal penempatan (check-in) wajib diisi.',
            'tanggal_masuk.date' => 'Format tanggal penempatan tidak valid.',
            'tanggal_masuk.after_or_equal' => 'Tanggal penempatan tidak boleh tanggal yang sudah lewat.',
            'siklus_tagihan.in' => 'Siklus tagihan harus Bulanan atau Per 6 Bulan.',
            'nominal_dp.required' => 'Nominal DP wajib diisi.',
            'nominal_dp.integer' => 'Nominal DP harus berupa angka bulat.',
            'catatan.max' => 'Catatan maksimal 500 karakter.',
        ]);

        $user = $request->user();

        $result = DB::transaction(function () use ($user, $validated) {
            $user->newQuery()
                ->whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $sudahMemilikiBooking = Booking::query()
                ->where('user_id', $user->id)
                ->where(function ($query) {
                    $query->where('status', 'menunggu')
                        ->orWhere(function ($activeQuery) {
                            $activeQuery->where('status', 'disetujui')
                                ->where(function ($dateQuery) {
                                    $dateQuery->whereNull('tanggal_keluar')
                                        ->orWhereDate('tanggal_keluar', '>=', today());
                                });
                        });
                })
                ->exists();

            if ($sudahMemilikiBooking) {
                throw ValidationException::withMessages([
                    'kamar_id' => 'Kamu masih memiliki booking yang sedang berjalan atau kamar yang sedang ditempati.',
                ]);
            }

            $kamar = Kamar::query()
                ->whereKey($validated['kamar_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($kamar->status !== 'tersedia' || $kamar->jumlah_penghuni >= $kamar->kapasitas) {
                throw ValidationException::withMessages([
                    'kamar_id' => 'Maaf, kamar tersebut sudah tidak tersedia. Silakan pilih kamar lain.',
                ]);
            }

            $hargaKamar = (int) $kamar->harga;
            if ($hargaKamar <= 0) {
                throw ValidationException::withMessages([
                    'kamar_id' => 'Harga kamar belum valid. Silakan hubungi Owner.',
                ]);
            }

            $siklusTagihan = $validated['siklus_tagihan'] ?? 'bulanan';
            $totalSewaPeriode = $siklusTagihan === 'per_6_bulan' ? $hargaKamar * 6 : $hargaKamar;

            $minimalDp = BookingDpService::hitungMinimalDp($hargaKamar);
            $nominalDp = (int) $validated['nominal_dp'];

            if ($nominalDp < $minimalDp) {
                throw ValidationException::withMessages([
                    'nominal_dp' => 'Nominal DP minimal Rp ' . number_format($minimalDp, 0, ',', '.') . ' (30% dari harga sewa 1 bulan).',
                ]);
            }

            if ($nominalDp > $totalSewaPeriode) {
                throw ValidationException::withMessages([
                    'nominal_dp' => 'Nominal DP tidak boleh melebihi total tagihan periode (Rp ' . number_format($totalSewaPeriode, 0, ',', '.') . ').',
                ]);
            }

            $user->update([
                'name' => trim($validated['nama_lengkap']),
                'phone' => preg_replace('/[^0-9+]/', '', trim($validated['no_whatsapp'])),
            ]);

            TenantProfile::updateOrCreate(
                ['user_id' => $user->id],
                ['status_penghuni' => 'calon']
            );

            $rencanaCheckIn = Carbon::parse($validated['tanggal_masuk']);
            $periode = $rencanaCheckIn->format('Y-m');

            $booking = Booking::create([
                'user_id' => $user->id,
                'kamar_id' => $kamar->id,
                'tanggal_booking' => today()->toDateString(),
                'tanggal_masuk' => $rencanaCheckIn->toDateString(),
                'jam_kedatangan' => $validated['jam_kedatangan'] ?? null,
                'catatan_penempatan' => $validated['catatan'] ?? null,
                'penempatan_dikonfirmasi_at' => now(),
                'nominal_dp' => $nominalDp,
                'tenggat_dp' => now()->addHours(24),
                'kebijakan_dp' => 'DP minimal 30% dibayar otomatis via Midtrans. Sisa pelunasan dibayarkan saat check-in via Midtrans.',
                'siklus_tagihan' => $siklusTagihan,
                'status' => 'menunggu',
                'catatan' => $validated['catatan'] ?? null,
            ]);

            $kamar->update([
                'status' => 'booked_dp',
            ]);

            $labelSiklus = $siklusTagihan === 'per_6_bulan' ? 'Paket 6 Bulan' : 'Bulan Pertama';

            $tagihan = Tagihan::create([
                'booking_id' => $booking->id,
                'periode' => $periode,
                'jumlah' => $totalSewaPeriode,
                'denda' => 0,
                'tanggal_terbit' => today()->toDateString(),
                'tanggal_jatuh_tempo' => $rencanaCheckIn->toDateString(),
                'status' => 'menunggu_verifikasi',
                'keterangan' => 'Tagihan ' . $labelSiklus . ' Kamar ' . $kamar->nomor_kamar . ' (DP Booking)',
            ]);

            $tagihan->forceFill([
                'nomor_invoice' => 'INV-' . $rencanaCheckIn->format('Ym') . '-' . str_pad((string) $tagihan->id, 4, '0', STR_PAD_LEFT),
            ])->save();

            return [
                'booking' => $booking,
                'tagihan' => $tagihan,
                'kamar' => $kamar,
                'nominal_dp' => $nominalDp,
                'sisa' => max(0, $totalSewaPeriode - $nominalDp),
            ];
        }, 3);

        try {
            $snap = $this->midtransService->createSnapForBookingDp(
                $result['booking'],
                $result['tagihan'],
                $user,
                $result['nominal_dp']
            );

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'snap_token' => $snap['snap_token'],
                    'redirect_url' => $snap['redirect_url'],
                    'client_key' => $snap['client_key'],
                    'check_status_url' => route('penghuni.midtrans.status', $snap['pembayaran']),
                ]);
            }

            return redirect()->away($snap['redirect_url']);
        } catch (Throwable $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Booking dibuat, tetapi gagal menghubungkan ke Midtrans: ' . $e->getMessage(),
                ], 422);
            }

            return redirect()
                ->route('penghuni.kamar.index')
                ->with('error', 'Booking dibuat, tetapi gagal menghubungkan ke Midtrans: ' . $e->getMessage());
        }
    }

    /**
     * Mengatur atau memperbarui tanggal penempatan & detail kedatangan setelah DP.
     */
    public function aturPenempatan(Request $request, Booking $booking): RedirectResponse
    {
        $user = $request->user();

        if ((int) $booking->user_id !== (int) $user->id) {
            abort(403, 'Kamu tidak memiliki akses ke booking ini.');
        }

        if ($booking->status !== 'menunggu') {
            return back()->with('error', 'Jadwal penempatan hanya dapat diubah sebelum check-in selesai.');
        }

        $validated = $request->validate([
            'tanggal_masuk' => ['required', 'date', 'after_or_equal:today'],
            'jam_kedatangan' => ['nullable', 'string', 'max:20'],
            'catatan_penempatan' => ['nullable', 'string', 'max:500'],
            'kontak_darurat_nama' => ['nullable', 'string', 'max:100'],
            'kontak_darurat_telepon' => ['nullable', 'string', 'max:20'],
            'pekerjaan' => ['nullable', 'string', 'max:100'],
        ], [
            'tanggal_masuk.required' => 'Tanggal penempatan wajib diisi.',
            'tanggal_masuk.date' => 'Format tanggal penempatan tidak valid.',
            'tanggal_masuk.after_or_equal' => 'Tanggal penempatan tidak boleh tanggal yang sudah lewat.',
        ]);

        DB::transaction(function () use ($booking, $user, $validated): void {
            $booking->update([
                'tanggal_masuk' => Carbon::parse($validated['tanggal_masuk'])->toDateString(),
                'jam_kedatangan' => $validated['jam_kedatangan'] ?? null,
                'catatan_penempatan' => $validated['catatan_penempatan'] ?? null,
                'penempatan_dikonfirmasi_at' => now(),
            ]);

            $profileFields = array_filter([
                'kontak_darurat_nama' => $validated['kontak_darurat_nama'] ?? null,
                'kontak_darurat_telepon' => $validated['kontak_darurat_telepon'] ?? null,
                'pekerjaan' => $validated['pekerjaan'] ?? null,
            ], fn ($v) => $v !== null && trim((string) $v) !== '');

            if (! empty($profileFields)) {
                TenantProfile::updateOrCreate(
                    ['user_id' => $user->id],
                    $profileFields
                );
            }

            Tagihan::query()
                ->where('booking_id', $booking->id)
                ->where('status', '!=', 'lunas')
                ->update([
                    'tanggal_jatuh_tempo' => Carbon::parse($validated['tanggal_masuk'])->toDateString(),
                ]);
        });

        return redirect()
            ->route('penghuni.kamar.index')
            ->with('success', 'Tanggal penempatan & detail kedatangan berhasil diperbarui.');
    }

    /**
     * Pembayaran DP tambahan / DP booking untuk booking yang masih menunggu.
     */
    public function bayarDp(Request $request, Booking $booking): RedirectResponse
    {
        $user = $request->user();

        if ((int) $booking->user_id !== (int) $user->id) {
            abort(403, 'Kamu tidak memiliki akses untuk membayar DP booking ini.');
        }

        if ($booking->status !== 'menunggu') {
            return back()->with('error', 'Booking ini sudah diproses atau dibatalkan.');
        }

        $validated = $request->validate([
            'metode_pembayaran' => ['required', 'in:transfer,tunai,qris'],
            'nominal_dp' => ['required', 'integer', 'min:1'],
            'tanggal_pembayaran' => ['required', 'date', 'before_or_equal:today'],
            'bukti_pembayaran' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:2048'],
        ]);

        $buktiPath = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $buktiPath = $request->file('bukti_pembayaran')->store('bukti-pembayaran/' . now()->format('Y-m'), 'public');
        }

        DB::transaction(function () use ($booking, $user, $validated, $buktiPath): void {
            $tagihan = Tagihan::where('booking_id', $booking->id)->latest('id')->first();

            Pembayaran::create([
                'tagihan_id' => $tagihan?->id,
                'booking_id' => $booking->id,
                'jenis_pembayaran' => 'dp_booking',
                'user_id' => $user->id,
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'jumlah_bayar' => (int) $validated['nominal_dp'],
                'tanggal_pembayaran' => $validated['tanggal_pembayaran'],
                'bukti_pembayaran' => $buktiPath,
                'status' => 'menunggu_verifikasi',
                'catatan' => 'Pembayaran DP Booking',
            ]);
        });

        return redirect()
            ->route('penghuni.kamar.index')
            ->with('success', 'Bukti pembayaran DP berhasil dikirim dan menunggu verifikasi.');
    }

    /**
     * Mengajukan keluhan kamar / fasilitas dengan bukti foto wajib disimpan ke storage.
     */
    public function storeKeluhan(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'kamar_id' => ['nullable', 'integer', 'exists:kamars,id'],
            'kategori' => ['required', 'string', 'in:kamar,kamar_mandi,dapur_gas,listrik_air,kebersihan,keamanan,lainnya'],
            'judul' => ['required', 'string', 'min:4', 'max:150'],
            'deskripsi' => ['required', 'string', 'min:10', 'max:1000'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [
            'kategori.required' => 'Kategori keluhan wajib dipilih.',
            'judul.required' => 'Judul keluhan wajib diisi.',
            'judul.min' => 'Judul keluhan minimal 4 karakter.',
            'deskripsi.required' => 'Deskripsi keluhan wajib diisi.',
            'deskripsi.min' => 'Deskripsi keluhan minimal 10 karakter.',
            'foto.required' => 'Bukti gambar/foto keluhan wajib dilampirkan.',
            'foto.image' => 'File bukti keluhan harus berupa gambar.',
            'foto.mimes' => 'Format foto keluhan harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto keluhan maksimal 3 MB.',
        ]);

        $bookingAktif = Booking::query()
            ->where('user_id', $user->id)
            ->where('status', 'disetujui')
            ->latest('id')
            ->first();

        $kamarId = $validated['kamar_id'] ?? $bookingAktif?->kamar_id;

        // Pastikan user tidak mengirim keluhan atas kamar milik penghuni lain.
        if ($kamarId !== null && $bookingAktif && (int) $kamarId !== (int) $bookingAktif->kamar_id) {
            abort(403, 'Kamu hanya dapat mengajukan keluhan untuk kamar yang kamu tempati.');
        }

        if ($kamarId !== null && ! $bookingAktif && $validated['kategori'] === 'kamar') {
            return back()->with('error', 'Kamu belum menempati kamar aktif.');
        }

        $file = $request->file('foto');
        $folder = 'keluhan/' . now()->format('Y-m');
        $rawBytes = $file->get();
        $fotoData = $rawBytes !== false ? base64_encode($rawBytes) : null;
        $fotoMime = $file->getMimeType() ?: 'image/jpeg';

        $diskName = (
            class_exists(\League\Flysystem\AwsS3V3\PortableVisibilityConverter::class)
            && ! empty(config('filesystems.disks.s3.bucket'))
            && ! empty(config('filesystems.disks.s3.key'))
        ) ? 's3' : 'public';

        try {
            $fotoPath = $file->store($folder, $diskName) ?: ($folder . '/' . uniqid('keluhan-') . '.' . $file->extension());
        } catch (Throwable) {
            $fotoPath = $folder . '/' . uniqid('keluhan-') . '.' . $file->extension();
        }

        Complaint::create([
            'user_id' => $user->id,
            'kamar_id' => $kamarId,
            'kategori' => $validated['kategori'],
            'judul' => trim($validated['judul']),
            'deskripsi' => trim($validated['deskripsi']),
            'foto' => $fotoPath,
            'foto_data' => $fotoData,
            'foto_mime' => $fotoMime,
            'status' => 'baru',
        ]);

        return redirect()
            ->route('penghuni.kamar.index')
            ->with('success', 'Keluhan beserta bukti foto berhasil dikirim ke Petugas untuk ditindaklanjuti.');
    }

    /**
     * Mengajukan pemberhentian ngekos oleh User yang sedang aktif menempati kamar.
     */
    public function ajukanPemberhentian(Request $request): RedirectResponse
    {
        $user = $request->user();

        $bookingAktif = Booking::query()
            ->with('kamar')
            ->where('user_id', $user->id)
            ->where('status', 'disetujui')
            ->latest('id')
            ->first();

        if (! $bookingAktif) {
            return back()->with('error', 'Kamu tidak memiliki kamar aktif untuk mengajukan pemberhentian ngekos.');
        }

        $sudahAda = TerminationRequest::query()
            ->where('user_id', $user->id)
            ->where('booking_id', $bookingAktif->id)
            ->where('status', 'menunggu')
            ->exists();

        if ($sudahAda) {
            return back()->with('error', 'Kamu sudah memiliki pengajuan pemberhentian ngekos yang sedang menunggu peninjauan.');
        }

        $validated = $request->validate([
            'tanggal_keluar_rencana' => ['required', 'date', 'after_or_equal:today'],
            'alasan' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'tanggal_keluar_rencana.required' => 'Rencana tanggal berhenti ngekos wajib diisi.',
            'tanggal_keluar_rencana.after_or_equal' => 'Tanggal keluar tidak boleh tanggal yang sudah lewat.',
            'alasan.required' => 'Alasan berhenti ngekos wajib diisi.',
            'alasan.min' => 'Alasan berhenti ngekos minimal 5 karakter.',
        ]);

        TerminationRequest::create([
            'user_id' => $user->id,
            'booking_id' => $bookingAktif->id,
            'kamar_id' => $bookingAktif->kamar_id,
            'tanggal_keluar_rencana' => $validated['tanggal_keluar_rencana'],
            'alasan' => trim($validated['alasan']),
            'status' => 'menunggu',
        ]);

        return redirect()
            ->route('penghuni.kamar.index')
            ->with('success', 'Pengajuan pemberhentian ngekos berhasil dikirim dan akan ditinjau oleh Petugas/Owner.');
    }

    /**
     * Membatalkan pengajuan pemberhentian ngekos yang masih berstatus menunggu.
     */
    public function batalkanPemberhentian(Request $request, TerminationRequest $terminationRequest): RedirectResponse
    {
        if ((int) $terminationRequest->user_id !== (int) $request->user()->id) {
            abort(403, 'Kamu tidak memiliki akses ke pengajuan ini.');
        }

        if ($terminationRequest->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan ini tidak dapat dibatalkan karena sudah diproses.');
        }

        $terminationRequest->update(['status' => 'dibatalkan']);

        return redirect()
            ->route('penghuni.kamar.index')
            ->with('success', 'Pengajuan pemberhentian ngekos berhasil dibatalkan.');
    }

    /**
     * Membatalkan booking milik user yang sedang login.
     */
    public function batalkan(
        Request $request,
        Booking $booking
    ): RedirectResponse {
        $userId = (int) $request->user()->id;

        $hasil = DB::transaction(function () use ($booking, $userId) {
            $pembayarans = Pembayaran::query()
                ->where('booking_id', $booking->id)
                ->where('jenis_pembayaran', 'dp_booking')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $dataBooking = Booking::query()
                ->whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $dataBooking->user_id !== $userId) {
                return [
                    'ok' => false,
                    'message' => 'Kamu tidak memiliki akses untuk membatalkan booking ini.',
                ];
            }

            if ($dataBooking->status !== 'menunggu') {
                return [
                    'ok' => false,
                    'message' => 'Booking ini tidak dapat dibatalkan karena statusnya sudah berubah.',
                ];
            }

            /*
             * Mengunci seluruh pembayaran DP setelah
             * kepemilikan booking terkonfirmasi.
             */
            $pembayarans = Pembayaran::query()
                ->where('booking_id', $dataBooking->id)
                ->where('jenis_pembayaran', 'dp_booking')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $dpHangus = (int) $pembayarans
                ->where('status', 'disetujui')
                ->sum('jumlah_bayar');

            $pembayaranMenunggu = $pembayarans
                ->where('status', 'menunggu_verifikasi');

            $dpRefund = $dpHangus > 0
                ? 0
                : (int) $pembayaranMenunggu->sum('jumlah_bayar');

            if ($dpRefund > 0) {
                $refundSebelumnya = Pembayaran::query()
                    ->where('booking_id', $dataBooking->id)
                    ->where('jenis_pembayaran', 'refund')
                    ->exists();

                if ($refundSebelumnya) {
                    return [
                        'ok' => false,
                        'message' => 'Catatan refund untuk booking ini sudah pernah dibuat. Silakan hubungi Owner/Petugas.',
                    ];
                }
            }

            foreach ($pembayaranMenunggu as $pembayaran) {
                $pembayaran->update([
                    'status' => 'ditolak',
                    'tanggal_verifikasi' => now(),
                    'catatan' => 'REFUND_PRA_VERIFIKASI: Pembayaran DP otomatis ditolak karena penghuni membatalkan booking sebelum DP diverifikasi. Nilai pembayaran ini menjadi dasar pencatatan refund.',
                ]);
            }

            $dataBooking->update([
                'status' => 'dibatalkan',
                'dp_hangus' => $dpHangus,
                'dibatalkan_at' => now(),
            ]);

            $refund = null;

            if ($dpRefund > 0) {
                $pembayaranDpPertama = $pembayaranMenunggu->sortBy('id')->first();

                $refund = Pembayaran::create([
                    'tagihan_id' => null,
                    'booking_id' => $dataBooking->id,
                    'jenis_pembayaran' => 'refund',
                    'user_id' => $dataBooking->user_id,
                    'metode_pembayaran' => $pembayaranDpPertama?->metode_pembayaran ?? 'transfer',
                    'jumlah_bayar' => $dpRefund,
                    'tanggal_pembayaran' => today()->toDateString(),
                    'status' => 'menunggu_verifikasi',
                    'diverifikasi_oleh' => null,
                    'tanggal_verifikasi' => null,
                    'catatan' => 'Refund DP 100% karena penghuni membatalkan booking sebelum DP diverifikasi. Menunggu pengembalian uang dan konfirmasi Owner/Petugas.',
                ]);
            }

            Tagihan::query()
                ->where('booking_id', $dataBooking->id)
                ->whereNotIn('status', ['lunas'])
                ->update([
                    'status' => 'dibatalkan',
                ]);
            $kamar = Kamar::query()
                ->whereKey($dataBooking->kamar_id)
                ->lockForUpdate()
                ->first();

            if ($kamar) {
                $kamar->perbaruiStatusOtomatis();
            }

            return [
                'ok' => true,
                'dp_hangus' => $dpHangus,
                'dp_refund' => $dpRefund,
                'refund_id' => $refund?->id,
            ];
        }, 3);

        if (! $hasil['ok']) {
            return back()->with('error', $hasil['message']);
        }

        if ($hasil['dp_hangus'] > 0) {
            $pesan = 'Booking berhasil dibatalkan. DP sebesar Rp '
                . number_format($hasil['dp_hangus'], 0, ',', '.')
                . ' tercatat hangus karena sebelumnya sudah diverifikasi.';
        } elseif ($hasil['dp_refund'] > 0) {
            $pesan = 'Booking berhasil dibatalkan. Refund DP sebesar Rp '
                . number_format($hasil['dp_refund'], 0, ',', '.')
                . ' sudah dicatat dan menunggu pengembalian uang.';
        } else {
            $pesan = 'Booking berhasil dibatalkan. Tidak ada pembayaran DP yang perlu dikembalikan.';
        }

        return redirect()
            ->route('penghuni.kamar.index')
            ->with('success', $pesan);
    }
}
