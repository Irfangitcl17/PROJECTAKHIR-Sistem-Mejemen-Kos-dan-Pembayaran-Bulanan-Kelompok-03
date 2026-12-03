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
    /**
     * Menampilkan halaman kamar user (status hunian, DP & tanggal penempatan, keluhan, dan pengajuan berhenti).
     */
    public function index(Request $request): View
    {
        $user = $request->user()->loadMissing('tenantProfile');

        $bookingAktif = Booking::query()
            ->select([
                'id',
                'user_id',
                'kamar_id',
                'tanggal_masuk',
                'tanggal_keluar',
                'status',
            ])
            ->where('user_id', $user->id)
            ->where('status', 'disetujui')
            ->where(function ($query) {
                $query->whereNull('tanggal_keluar')
                    ->orWhereDate('tanggal_keluar', '>=', today());
            })
            ->with([
                'kamar' => function ($query): void {
                    $query->select([
                        'id',
                        'nomor_kamar',
                        'lantai',
                        'tipe',
                        'harga',
                        'kapasitas',
                        'jumlah_penghuni',
                        'jenis_kamar_mandi',
                        'foto',
                        'deskripsi',
                        'fasilitas',
                    ]);
                },
            ])
            ->latest('tanggal_masuk')
            ->first();

        $bookingMenunggu = Booking::query()
            ->select([
                'id',
                'user_id',
                'kamar_id',
                'tanggal_booking',
                'tanggal_masuk',
                'tanggal_keluar',
                'status',
            ])
            ->where('user_id', $user->id)
            ->where('status', 'menunggu')
            ->with([
                'kamar' => function ($query): void {
                    $query->select([
                        'id',
                        'nomor_kamar',
                        'lantai',
                        'tipe',
                        'harga',
                        'kapasitas',
                        'jumlah_penghuni',
                        'jenis_kamar_mandi',
                        'foto',
                        'deskripsi',
                        'fasilitas',
                    ]);
                },
            ])
            ->latest('created_at')
            ->first();

        $kamar = $bookingAktif?->kamar;

        $fasilitasKamar = $kamar?->fasilitas ?? [];
<<<<<<< HEAD
        if (! is_array($fasilitasKamar)) {
=======

        if (!is_array($fasilitasKamar)) {
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
            $fasilitasKamar = [];
        }

        $kamarsTersedia = Kamar::query()
            ->select([
                'id',
                'nomor_kamar',
                'lantai',
                'tipe',
                'harga',
                'kapasitas',
                'jumlah_penghuni',
                'jenis_kamar_mandi',
                'foto',
                'deskripsi',
                'fasilitas',
                'status',
            ])
            ->where('status', 'tersedia')
            ->whereColumn('jumlah_penghuni', '<', 'kapasitas')
            ->orderBy('tipe')
            ->orderBy('nomor_kamar')
            ->get();

        $bankAccounts = BankAccount::query()
            ->select([
                'id',
                'nama_bank',
                'nomor_rekening',
                'atas_nama',
            ])
            ->where('is_aktif', true)
            ->orderBy('nama_bank')
            ->get();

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
        ]);
    }

    /**
<<<<<<< HEAD
     * Mengajukan booking kamar dengan DP (uang muka), siklus tagihan (bulanan / 6 bulan), dan tanggal penempatan.
=======
     * Mengajukan booking kamar dengan DP.
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
<<<<<<< HEAD
            'kamar_id' => ['required', 'integer', 'exists:kamars,id'],
            'nama_lengkap' => ['required', 'string', 'min:3', 'max:120'],
            'no_whatsapp' => ['required', 'string', 'min:8', 'max:20', 'regex:/^\+?[0-9\s\-]{8,20}$/'],
            'tanggal_masuk' => ['required', 'date', 'after_or_equal:today'],
            'jam_kedatangan' => ['nullable', 'string', 'max:20'],
            'siklus_tagihan' => ['nullable', 'in:bulanan,per_6_bulan'],
            'metode_pembayaran' => ['required', 'in:transfer,tunai,qris'],
            'nominal_dp' => ['required', 'integer', 'min:1'],
            'tanggal_bayar_dp' => ['required', 'date', 'before_or_equal:today'],
            'bukti_pembayaran' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:2048'],
            'catatan' => ['nullable', 'string', 'max:500'],
=======
            'kamar_id' => [
                'required',
                'integer',
                'exists:kamars,id',
            ],
            'nama_lengkap' => [
                'required',
                'string',
                'min:3',
                'max:120',
            ],
            'no_whatsapp' => [
                'required',
                'string',
                'min:8',
                'max:20',
                'regex:/^\+?[0-9\s\-]{8,20}$/',
            ],
            'tanggal_masuk' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'durasi_sewa_bulan' => ['required', 'integer', 'in:1,3,6'],
            'skema_pembayaran' => ['required', 'in:bulanan,lunas,cicilan'],
            'metode_pembayaran' => [
                'required',
                'in:transfer,tunai,qris',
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
            'bukti_pembayaran' => [
                'required_if:metode_pembayaran,transfer,qris',
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:2048',
            ],
            'catatan' => [
                'nullable',
                'string',
                'max:500',
            ],
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
        ], [
            'kamar_id.required' => 'Silakan pilih kamar terlebih dahulu.',
            'kamar_id.exists' => 'Kamar yang dipilih tidak ditemukan.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.min' => 'Nama lengkap minimal 3 karakter.',
            'no_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_whatsapp.regex' => 'Format nomor WhatsApp tidak valid.',
<<<<<<< HEAD
            'tanggal_masuk.required' => 'Tanggal penempatan (check-in) wajib diisi.',
            'tanggal_masuk.date' => 'Format tanggal penempatan tidak valid.',
            'tanggal_masuk.after_or_equal' => 'Tanggal penempatan tidak boleh tanggal yang sudah lewat.',
            'siklus_tagihan.in' => 'Siklus tagihan harus Bulanan atau Per 6 Bulan.',
=======
            'bukti_pembayaran.required_if' => 'Bukti pembayaran wajib diunggah untuk metode Transfer Bank atau QRIS.',
            'bukti_pembayaran.file' => 'Bukti pembayaran harus berupa file yang valid.',
            'tanggal_masuk.required' => 'Rencana tanggal check-in wajib diisi.',
            'tanggal_masuk.date' => 'Format tanggal check-in tidak valid.',
            'tanggal_masuk.after_or_equal' => 'Rencana tanggal check-in tidak boleh tanggal yang sudah lewat.',
            'durasi_sewa_bulan.required' => 'Durasi kontrak wajib dipilih.',
            'durasi_sewa_bulan.in' => 'Durasi kontrak hanya tersedia 1, 3, atau 6 bulan.',
            'skema_pembayaran.required' => 'Skema pembayaran wajib dipilih.',
            'skema_pembayaran.in' => 'Skema pembayaran tidak valid.',
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
            'metode_pembayaran.required' => 'Metode pembayaran DP wajib dipilih.',
            'metode_pembayaran.in' => 'Metode pembayaran harus Transfer Bank, QRIS, atau Tunai.',
            'nominal_dp.required' => 'Nominal DP wajib diisi.',
            'nominal_dp.integer' => 'Nominal DP harus berupa angka bulat.',
            'tanggal_bayar_dp.required' => 'Tanggal bayar DP wajib diisi.',
            'tanggal_bayar_dp.before_or_equal' => 'Tanggal bayar DP tidak boleh melebihi hari ini.',
            'bukti_pembayaran.mimes' => 'Format bukti pembayaran harus JPG, PNG, WEBP, atau PDF.',
            'bukti_pembayaran.max' => 'Ukuran file bukti maksimal 2 MB.',
            'catatan.max' => 'Catatan maksimal 500 karakter.',
        ]);

        if ((int) $validated['durasi_sewa_bulan'] === 1 && $validated['skema_pembayaran'] !== 'bulanan') {
            throw ValidationException::withMessages([
                'skema_pembayaran' => 'Kontrak 1 bulan menggunakan skema pembayaran bulanan. Skema lunas di muka dan cicilan tersedia untuk kontrak 3 atau 6 bulan.',
            ]);
        }

        $user = $request->user();

        $buktiPath = null;
        $buktiData = null;
        $buktiMime = null;
        $buktiNama = null;

        /*
         * Menyiapkan file bukti pembayaran.
         * Bukti disimpan pada disk local yang bersifat privat.
         */
        if ($request->hasFile('bukti_pembayaran')) {
            $buktiFile = $request->file('bukti_pembayaran');
            $folder = 'bukti-pembayaran/' . now()->format('Y-m');

            $rawBytes = $buktiFile->get();

            if ($rawBytes === false) {
                throw ValidationException::withMessages([
                    'bukti_pembayaran' => 'File bukti pembayaran gagal dibaca. Silakan unggah ulang.',
                ]);
            }

            $buktiData = base64_encode($rawBytes);

            $buktiMime = $buktiFile->getMimeType()
                ?: 'application/octet-stream';

            $buktiNama = $buktiFile->getClientOriginalName()
                ?: ('bukti-dp-' . uniqid() . '.' . $buktiFile->extension());

            $buktiPath = $buktiFile->store($folder, 'local');

            if (!is_string($buktiPath) || $buktiPath === '') {
                throw ValidationException::withMessages([
                    'bukti_pembayaran' => 'Bukti pembayaran gagal disimpan. Silakan coba kembali.',
                ]);
            }
        }

        try {
            $result = DB::transaction(function () use (
                $user,
                $validated,
                $buktiPath,
                $buktiData,
                $buktiMime,
                $buktiNama
            ) {
                /*
                 * Mengunci data user untuk mencegah pengajuan
                 * booking ganda secara bersamaan.
                 */
                $user->newQuery()
                    ->whereKey($user->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                /*
                 * Memeriksa booking yang masih berjalan.
                 */
                $sudahMemilikiBooking = Booking::query()
                    ->where('user_id', $user->id)
                    ->where(function ($query) {
                        $query->where('status', 'menunggu')
                            ->orWhere(function ($activeQuery) {
                                $activeQuery->where('status', 'disetujui')
                                    ->where(function ($dateQuery) {
                                        $dateQuery->whereNull('tanggal_keluar')
                                            ->orWhereDate(
                                                'tanggal_keluar',
                                                '>=',
                                                today()
                                            );
                                    });
                            });
                    })
                    ->exists();

                if ($sudahMemilikiBooking) {
                    throw ValidationException::withMessages([
                        'kamar_id' => 'Kamu masih memiliki booking yang sedang berjalan atau kamar yang sedang ditempati.',
                    ]);
                }

<<<<<<< HEAD
=======
                /*
                 * Mengunci kamar yang dipilih.
                 */
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
                $kamar = Kamar::query()
                    ->whereKey($validated['kamar_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $kamar->status !== 'tersedia'
                    || $kamar->jumlah_penghuni >= $kamar->kapasitas
                ) {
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

<<<<<<< HEAD
                $siklusTagihan = $validated['siklus_tagihan'] ?? 'bulanan';
                $totalSewaPeriode = $siklusTagihan === 'per_6_bulan' ? $hargaKamar * 6 : $hargaKamar;

=======
                /*
                 * Memeriksa nominal DP.
                 */
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
                $minimalDp = BookingDpService::hitungMinimalDp($hargaKamar);
                $nominalDp = (int) $validated['nominal_dp'];

                if ($nominalDp !== $minimalDp) {
                    throw ValidationException::withMessages([
<<<<<<< HEAD
                        'nominal_dp' => 'Nominal DP minimal Rp ' . number_format($minimalDp, 0, ',', '.') . ' (30% dari harga sewa 1 bulan).',
=======
                        'nominal_dp' => 'Nominal DP harus tepat Rp '
                            . number_format($minimalDp, 0, ',', '.')
                            . ' (tepat 30% dari harga sewa kamar).',
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
                    ]);
                }

                if ($nominalDp > $totalSewaPeriode) {
                    throw ValidationException::withMessages([
<<<<<<< HEAD
                        'nominal_dp' => 'Nominal DP tidak boleh melebihi total tagihan periode (Rp ' . number_format($totalSewaPeriode, 0, ',', '.') . ').',
                    ]);
                }

=======
                        'nominal_dp' => 'Nominal DP tidak boleh melebihi harga sewa kamar (Rp '
                            . number_format($hargaKamar, 0, ',', '.')
                            . ').',
                    ]);
                }

                /*
                 * Memperbarui identitas penghuni.
                 */
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
                $user->update([
                    'name' => trim($validated['nama_lengkap']),
                    'phone' => preg_replace(
                        '/[^0-9+]/',
                        '',
                        trim($validated['no_whatsapp'])
                    ),
                ]);

                TenantProfile::updateOrCreate(
                    ['user_id' => $user->id],
                    ['status_penghuni' => 'calon']
                );

                $rencanaCheckIn = Carbon::parse(
                    $validated['tanggal_masuk']
                );

                $tanggalBayarDp = Carbon::parse(
                    $validated['tanggal_bayar_dp']
                );

                $periode = $rencanaCheckIn->format('Y-m');

                /*
                 * Membuat booking.
                 */
                $booking = Booking::create([
                    'user_id' => $user->id,
                    'kamar_id' => $kamar->id,
                    'tanggal_booking' => today()->toDateString(),
                    'tanggal_masuk' => $rencanaCheckIn->toDateString(),
<<<<<<< HEAD
                    'jam_kedatangan' => $validated['jam_kedatangan'] ?? null,
                    'catatan_penempatan' => $validated['catatan'] ?? null,
                    'penempatan_dikonfirmasi_at' => now(),
                    'nominal_dp' => $nominalDp,
                    'tenggat_dp' => null,
                    'kebijakan_dp' => 'DP minimal 30% dari harga sewa kamar atau minimal Rp 300.000. Sisa pelunasan dibayarkan saat check-in.',
                    'siklus_tagihan' => $siklusTagihan,
=======
                    'durasi_sewa_bulan' => (int) $validated['durasi_sewa_bulan'],
                    'skema_pembayaran' => $validated['skema_pembayaran'],
                    'nominal_dp' => $nominalDp,
                    'tenggat_dp' => null,
                    'kebijakan_dp' => 'DP tepat 30% dari harga sewa kamar. Sisa tagihan bulan pertama dibayarkan sesuai skema pembayaran.',
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
                    'status' => 'menunggu',
                    'catatan' => $validated['catatan'] ?? null,
                ]);

<<<<<<< HEAD
                $kamar->update([
                    'status' => 'booked_dp',
                ]);

                $statusTagihan = $nominalDp >= $totalSewaPeriode ? 'lunas' : 'dibayar_sebagian';
                $labelSiklus = $siklusTagihan === 'per_6_bulan' ? 'Paket 6 Bulan' : 'Bulan Pertama';
=======
                /*
                 * Status kamar tetap tersedia selama DP belum
                 * diverifikasi Owner. Reservasi dilakukan pada
                 * tahap persetujuan, bukan saat pengajuan.
                 */
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e

                /*
                 * Membuat tagihan pertama.
                 */
                $tagihan = Tagihan::create([
                    'booking_id' => $booking->id,
                    'periode' => $periode,
                    'jumlah' => $totalSewaPeriode,
                    'denda' => 0,
                    'tanggal_terbit' => $tanggalBayarDp->toDateString(),
                    'tanggal_jatuh_tempo' => $rencanaCheckIn->toDateString(),
<<<<<<< HEAD
                    'status' => $statusTagihan,
                    'keterangan' => 'Tagihan ' . $labelSiklus . ' Kamar ' . $kamar->nomor_kamar . ' (DP Booking)',
=======
                    'status' => 'menunggu_verifikasi',
                    'keterangan' => 'Tagihan bulan pertama Kamar '
                        . $kamar->nomor_kamar
                        . ' (DP Booking)',
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
                ]);

                $tagihan->forceFill([
                    'nomor_invoice' => 'INV-'
                        . $rencanaCheckIn->format('Ym')
                        . '-'
                        . str_pad(
                            (string) $tagihan->id,
                            4,
                            '0',
                            STR_PAD_LEFT
                        ),
                ])->save();

                /*
                 * Mencatat pembayaran DP.
                 */
                $pembayaran = Pembayaran::create([
                    'tagihan_id' => $tagihan->id,
                    'booking_id' => $booking->id,
                    'jenis_pembayaran' => 'dp_booking',
                    'user_id' => $user->id,
                    'metode_pembayaran' => $validated['metode_pembayaran'],
                    'jumlah_bayar' => $nominalDp,
                    'tanggal_pembayaran' => $tanggalBayarDp->toDateString(),
                    'bukti_pembayaran' => $buktiPath,
                    'bukti_data' => $buktiData,
                    'bukti_mime' => $buktiMime,
                    'bukti_nama' => $buktiNama,
                    'status' => 'menunggu_verifikasi',
                    'tanggal_verifikasi' => null,
                    'diverifikasi_oleh' => null,
                    'catatan' => 'Pembayaran DP Booking Kamar '
                        . $kamar->nomor_kamar,
                ]);

                return [
                    'booking' => $booking,
                    'kamar' => $kamar,
<<<<<<< HEAD
                    'sisa' => max(0, $totalSewaPeriode - $nominalDp),
=======
                    'sisa' => max(0, $hargaKamar - $nominalDp),
                    'pembayaran' => $pembayaran,
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
                ];
            }, 3);
        } catch (Throwable $e) {
            /*
             * Menghapus file privat jika transaksi gagal.
             */
            if ($buktiPath) {
                Storage::disk('local')->delete($buktiPath);
            }

            throw $e;
        }

        return redirect()
            ->route('penghuni.kamar.index')
            ->with(
                'success',
                'Pengajuan booking Kamar '
                . $result['kamar']->nomor_kamar
                . ' dengan DP Rp '
                . number_format(
                    $result['booking']->nominal_dp,
                    0,
                    ',',
                    '.'
                )
                . ' berhasil dikirim. Pembayaran sedang menunggu verifikasi Owner. '
                . 'Estimasi sisa pelunasan saat check-in: Rp '
                . number_format($result['sisa'], 0, ',', '.')
                . '.'
            );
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

        $fotoPath = $request->file('foto')->store('keluhan/' . now()->format('Y-m'), 'public');

        Complaint::create([
            'user_id' => $user->id,
            'kamar_id' => $kamarId,
            'kategori' => $validated['kategori'],
            'judul' => trim($validated['judul']),
            'deskripsi' => trim($validated['deskripsi']),
            'foto' => $fotoPath,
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
            /*
             * Mengunci booking terlebih dahulu.
             */
            $dataBooking = Booking::query()
                ->whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            /*
             * Memastikan booking milik user yang login
             * sebelum mengakses pembayaran terkait.
             */
            abort_unless(
                (int) $dataBooking->user_id === $userId,
                403,
                'Kamu tidak memiliki akses untuk membatalkan booking ini.'
            );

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

            /*
             * Menghitung DP yang sudah disetujui.
             */
            $dpHangus = (int) $pembayarans
                ->where('status', 'disetujui')
                ->sum('jumlah_bayar');

            /*
             * Menolak pembayaran yang belum diverifikasi.
             */
            foreach (
                $pembayarans->where('status', 'menunggu_verifikasi')
                as $pembayaran
            ) {
                $pembayaran->update([
                    'status' => 'ditolak',
                    'tanggal_verifikasi' => now(),
                    'catatan' => 'Pembayaran otomatis ditolak karena user membatalkan booking.',
                ]);
            }

            /*
             * Membatalkan booking.
             */
            $dataBooking->update([
                'status' => 'dibatalkan',
                'dp_hangus' => $dpHangus,
                'dibatalkan_at' => now(),
            ]);

            /*
             * Membatalkan tagihan booking yang belum lunas.
             * Riwayat dan catatan pembayaran tetap dipertahankan.
             */
            Tagihan::query()
                ->where('booking_id', $dataBooking->id)
                ->whereNotIn('status', ['lunas'])
                ->update([
                    'status' => 'dibatalkan',
                ]);

            /*
             * Memperbarui status kamar jika kamar masih tersedia
             * pada database.
             */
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
            ];
        }, 3);

        if (!$hasil['ok']) {
            return back()->with('error', $hasil['message']);
        }

        $pesan = $hasil['dp_hangus'] > 0
            ? 'Booking dibatalkan. DP sebesar Rp '
                . number_format(
                    $hasil['dp_hangus'],
                    0,
                    ',',
                    '.'
                )
                . ' tercatat hangus sesuai kebijakan.'
            : 'Booking berhasil dibatalkan. Tidak ada DP yang hangus.';

        return redirect()
            ->route('penghuni.kamar.index')
            ->with('success', $pesan);
    }
}
