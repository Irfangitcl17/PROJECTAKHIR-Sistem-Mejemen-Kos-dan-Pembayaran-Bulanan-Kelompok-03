<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Models\Booking;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\TenantProfile;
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
     * Menampilkan halaman kamar penghuni.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        /*
         * Booking aktif.
         *
         * Jangan menggunakan whereHas('kamar') di sini.
         * Booking tetap perlu ditampilkan meskipun relasi kamar
         * bermasalah agar penghuni mengetahui kondisi booking-nya.
         */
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

        /*
         * Booking menunggu.
         *
         * Relasi kamar diambil secara eager loading agar Blade
         * tidak perlu menjalankan query berulang kali.
         */
        $bookingMenunggu = Booking::query()
            ->select([
                'id',
                'user_id',
                'kamar_id',
                'tanggal_booking',
                'tanggal_masuk',
                'tanggal_keluar',
                'nominal_dp',
                'tenggat_dp',
                'kebijakan_dp',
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
                        'status',
                    ]);
                },
                'tagihans:id,booking_id,nomor_invoice,periode,jumlah,denda,status,tanggal_jatuh_tempo',
                'pembayarans' => function ($query): void {
                    $query->select([
                        'id',
                        'tagihan_id',
                        'booking_id',
                        'jenis_pembayaran',
                        'metode_pembayaran',
                        'jumlah_bayar',
                        'tanggal_pembayaran',
                        'status',
                    ])
                        ->where('jenis_pembayaran', 'dp_booking')
                        ->latest('id');
                },
            ])
            ->latest('created_at')
            ->first();

        /*
         * Data kamar aktif.
         */
        $kamar = $bookingAktif?->kamar;

        $fasilitasKamar = $kamar?->fasilitas ?? [];

        if (!is_array($fasilitasKamar)) {
            $fasilitasKamar = [];
        }

        /*
         * Mengambil kamar yang masih tersedia.
         */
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

        /*
         * Mengambil rekening bank yang aktif.
         */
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

        return view('penghuni.kamar', [
            'user' => $user,
            'bookingAktif' => $bookingAktif,
            'bookingMenunggu' => $bookingMenunggu,
            'kamar' => $kamar,
            'fasilitasKamar' => $fasilitasKamar,
            'kamarsTersedia' => $kamarsTersedia,
            'bankAccounts' => $bankAccounts,
        ]);
    }

    /**
     * Mengajukan booking kamar dengan DP.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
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
        ], [
            'kamar_id.required' => 'Silakan pilih kamar terlebih dahulu.',
            'kamar_id.exists' => 'Kamar yang dipilih tidak ditemukan.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.min' => 'Nama lengkap minimal 3 karakter.',
            'no_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_whatsapp.regex' => 'Format nomor WhatsApp tidak valid.',
            'tanggal_masuk.required' => 'Rencana tanggal check-in wajib diisi.',
            'tanggal_masuk.date' => 'Format tanggal check-in tidak valid.',
            'tanggal_masuk.after_or_equal' => 'Rencana tanggal check-in tidak boleh tanggal yang sudah lewat.',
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

        $user = $request->user();

        $buktiPath = null;
        $buktiData = null;
        $buktiMime = null;
        $buktiNama = null;

        /*
         * Menyiapkan file bukti pembayaran.
         */
        if ($request->hasFile('bukti_pembayaran')) {
            $buktiFile = $request->file('bukti_pembayaran');
            $folder = 'bukti-pembayaran/' . now()->format('Y-m');

            $rawBytes = $buktiFile->get();

            $buktiData = $rawBytes !== false
                ? base64_encode($rawBytes)
                : null;

            $buktiMime = $buktiFile->getMimeType()
                ?: 'application/octet-stream';

            $buktiNama = $buktiFile->getClientOriginalName()
                ?: ('bukti-dp-' . uniqid() . '.' . $buktiFile->extension());

            try {
                $buktiPath = $buktiFile->store($folder, 'public');
            } catch (Throwable) {
                $buktiPath = $folder . '/' . $buktiNama;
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

                /*
                 * Mengunci kamar yang dipilih.
                 */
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
                        'kamar_id' => 'Harga kamar belum valid. Silakan hubungi admin.',
                    ]);
                }

                /*
                 * Memeriksa nominal DP.
                 */
                $minimalDp = BookingDpService::hitungMinimalDp($hargaKamar);
                $nominalDp = (int) $validated['nominal_dp'];

                if ($nominalDp < $minimalDp) {
                    throw ValidationException::withMessages([
                        'nominal_dp' => 'Nominal DP minimal Rp '
                            . number_format($minimalDp, 0, ',', '.')
                            . ' (30% dari harga kamar).',
                    ]);
                }

                if ($nominalDp > $hargaKamar) {
                    throw ValidationException::withMessages([
                        'nominal_dp' => 'Nominal DP tidak boleh melebihi harga sewa kamar (Rp '
                            . number_format($hargaKamar, 0, ',', '.')
                            . ').',
                    ]);
                }

                /*
                 * Memperbarui identitas penghuni.
                 */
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
                    'nominal_dp' => $nominalDp,
                    'tenggat_dp' => null,
                    'kebijakan_dp' => 'DP minimal 30% dari harga sewa kamar atau minimal Rp 300.000. Sisa pelunasan dibayarkan saat check-in.',
                    'status' => 'menunggu',
                    'catatan' => $validated['catatan'] ?? null,
                ]);

                /*
                 * Mengubah status kamar.
                 */
                $kamar->update([
                    'status' => 'booked_dp',
                ]);

                /*
                 * Membuat tagihan pertama.
                 */
                $tagihan = Tagihan::create([
                    'booking_id' => $booking->id,
                    'periode' => $periode,
                    'jumlah' => $hargaKamar,
                    'denda' => 0,
                    'tanggal_terbit' => $tanggalBayarDp->toDateString(),
                    'tanggal_jatuh_tempo' => $rencanaCheckIn->toDateString(),
                    'status' => 'menunggu_verifikasi',
                    'keterangan' => 'Tagihan bulan pertama Kamar '
                        . $kamar->nomor_kamar
                        . ' (DP Booking)',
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
                    'sisa' => max(0, $hargaKamar - $nominalDp),
                    'pembayaran' => $pembayaran,
                ];
            }, 3);
        } catch (Throwable $e) {
            /*
             * Menghapus file jika transaksi gagal.
             */
            if ($buktiPath) {
                Storage::disk('public')->delete($buktiPath);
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
                . ' berhasil dikirim. Pembayaran sedang menunggu verifikasi petugas/admin. '
                . 'Estimasi sisa pelunasan saat check-in: Rp '
                . number_format($result['sisa'], 0, ',', '.')
                . '.'
            );
    }

    /**
     * Membatalkan booking milik penghuni yang sedang login.
     */
    public function batalkan(
        Request $request,
        Booking $booking
    ): RedirectResponse {
        $userId = (int) $request->user()->id;

        $hasil = DB::transaction(function () use ($booking, $userId) {
            /*
             * Mengunci seluruh pembayaran DP.
             */
            $pembayarans = Pembayaran::query()
                ->where('booking_id', $booking->id)
                ->where('jenis_pembayaran', 'dp_booking')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            /*
             * Mengunci booking.
             */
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
                    'catatan' => 'Pembayaran otomatis ditolak karena penghuni membatalkan booking.',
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
