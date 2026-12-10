<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Facility;
use App\Models\Kamar;
use App\Services\BookingDpService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class KamarController extends Controller
{
    public function __construct(
        protected BookingDpService $bookingDpService
    ) {}

    /**
     * Menampilkan halaman Data Kamar.
     */
    public function index()
    {
        return view('admin.kamar.index');
    }

    /**
     * Mengambil seluruh data kamar untuk AJAX.
     */
    public function data(Request $request)
    {
        $query = Kamar::with('facilities')
            ->orderBy('lantai', 'asc')
            ->orderBy('nomor_kamar', 'asc');

        if ($request->filled('lantai')) {
            $query->where('lantai', (int) $request->input('lantai'));
        }

        if ($request->filled('tipe')) {
            $query->where('tipe', strtolower($request->input('tipe')));
        }

        $kamars = $query->get()->map(function ($kamar) {
            return $this->formatKamar($kamar);
        });

        return response()->json([
            'success' => true,
            'data' => $kamars,
        ]);
    }

    /**
     * Menambahkan kamar baru.
     */
    public function store(Request $request)
    {
        $validated = $this->validateKamar($request);

        $kapasitas = $this->getKapasitas($validated['tipe']);

        $status = $this->getStatus(
            $validated['status'] ?? 'tersedia',
            (int) $validated['jumlah_penghuni'],
            $kapasitas
        );

        $fotoPath = null;

        try {
            if ($request->hasFile('foto')) {
                $fotoPath = $this->fotoDisk() === 's3'
                    ? $request->file('foto')->store('kamar', 's3')
                    : $this->simpanFotoKamar($request->file('foto'), $validated['nomor_kamar']);

                if (!$fotoPath) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Foto kamar gagal disimpan.',
                    ], 500);
                }
            } else {
                $angkaNomor = (int) preg_replace('/\D/', '', (string) $validated['nomor_kamar']);
                $fotoPath = Kamar::defaultFotoForTipe($validated['tipe'], max(0, $angkaNomor - 1));
            }

            $kamar = DB::transaction(function () use (
                $validated,
                $kapasitas,
                $status,
                $fotoPath
            ) {
                $kamar = Kamar::create([
                    'nomor_kamar' => strtoupper($validated['nomor_kamar']),
                    'lantai' => (int) (
                        $validated['lantai']
                        ?? $this->deteksiLantaiDariNomor($validated['nomor_kamar'])
                    ),
                    'tipe' => $validated['tipe'],
                    'harga' => $validated['harga'],
                    'kapasitas' => $kapasitas,
                    'jumlah_penghuni' => $validated['jumlah_penghuni'],
                    'jenis_kamar_mandi' => $validated['jenis_kamar_mandi'],
                    'status' => $status,
                    'fasilitas' => $validated['fasilitas'] ?? [],
                    'deskripsi' => $validated['deskripsi'] ?? null,
                    'foto' => $fotoPath,
                ]);

                $this->sinkronkanFasilitasPivot(
                    $kamar,
                    $validated['fasilitas'] ?? []
                );

                return $kamar;
            });

            return response()->json([
                'success' => true,
                'message' => 'Kamar berhasil ditambahkan.',
                'data' => $this->formatKamar($kamar->fresh('facilities')),
            ], 201);

        } catch (Throwable $e) {
            // Bersihkan foto jika penyimpanan database gagal (jangan hapus foto bawaan).
            if ($fotoPath) {
                $this->hapusFotoKamar($fotoPath);
            }

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Kamar gagal disimpan. Silakan coba kembali.',
            ], 500);
        }
    }

    /**
     * Memperbarui data kamar.
     */
    public function update(Request $request, Kamar $kamar)
    {
        $validated = $this->validateKamar($request, $kamar->id);

        $kapasitas = $this->getKapasitas($validated['tipe']);

        $status = $this->getStatus(
            $validated['status'] ?? 'tersedia',
            (int) $validated['jumlah_penghuni'],
            $kapasitas
        );

        $fotoLama = $kamar->foto;
        $fotoBaru = null;

        try {
            if ($request->hasFile('foto')) {
                $fotoBaru = $this->fotoDisk() === 's3'
                    ? $request->file('foto')->store('kamar', 's3')
                    : $this->simpanFotoKamar($request->file('foto'), $validated['nomor_kamar']);

                if (!$fotoBaru) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Foto kamar baru gagal disimpan.',
                    ], 500);
                }
            }

            $kamar = DB::transaction(function () use (
                $kamar,
                $validated,
                $kapasitas,
                $status,
                $fotoBaru,
                $fotoLama
            ) {
                $kamar->update([
                    'nomor_kamar' => strtoupper($validated['nomor_kamar']),
                    'lantai' => (int) (
                        $validated['lantai']
                        ?? $kamar->lantai
                        ?? $this->deteksiLantaiDariNomor($validated['nomor_kamar'])
                    ),
                    'tipe' => $validated['tipe'],
                    'harga' => $validated['harga'],
                    'kapasitas' => $kapasitas,
                    'jumlah_penghuni' => $validated['jumlah_penghuni'],
                    'jenis_kamar_mandi' => $validated['jenis_kamar_mandi'],
                    'status' => $status,
                    'fasilitas' => $validated['fasilitas'] ?? [],
                    'deskripsi' => $validated['deskripsi'] ?? null,

                    // Jika tidak ada foto baru, pertahankan foto lama.
                    'foto' => $fotoBaru ?? $fotoLama,
                ]);

                $this->sinkronkanFasilitasPivot(
                    $kamar,
                    $validated['fasilitas'] ?? []
                );

                return $kamar;
            });

            // Hapus foto lama hanya setelah database berhasil diperbarui.
            if (
                $fotoBaru
                && $fotoLama
                && $fotoLama !== $fotoBaru
            ) {
                $this->hapusFotoKamar($fotoLama);
            }

            return response()->json([
                'success' => true,
                'message' => 'Data kamar berhasil diperbarui.',
                'data' => $this->formatKamar($kamar->fresh('facilities')),
            ]);

        } catch (Throwable $e) {
            // Jika database gagal, bersihkan foto baru dari Supabase.
            if ($fotoBaru) {
                $this->hapusFotoKamar($fotoBaru);
            }

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Data kamar gagal diperbarui. Silakan coba kembali.',
            ], 500);
        }
    }

    /**
     * Menghapus kamar.
     */
    public function destroy(Kamar $kamar)
    {
        $fotoLama = $kamar->foto;
        $nomorKamar = $kamar->nomor_kamar;

        try {
            DB::transaction(function () use ($kamar) {
                $kamar->facilities()->detach();
                $kamar->delete();
            });

            // Hapus file hanya jika data kamar berhasil dihapus (khusus file upload, bukan aset bawaan).
            if ($fotoLama) {
                $this->hapusFotoKamar($fotoLama);
            }

            return response()->json([
                'success' => true,
                'message' => "Kamar {$nomorKamar} berhasil dihapus.",
            ]);

        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Kamar tidak dapat dihapus karena sudah digunakan dalam data booking atau transaksi.',
            ], 422);

        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Kamar gagal dihapus. Silakan coba kembali.',
            ], 500);
        }
    }

    /**
     * Membuat URL publik foto kamar dari Supabase.
     */
    /**
     * Menentukan disk penyimpanan foto kamar (s3 jika package & kredensial siap, fallback ke public).
     */
    private function fotoDisk(): string
    {
        $s3Ready = class_exists(\League\Flysystem\AwsS3V3\PortableVisibilityConverter::class)
            && !empty(config('filesystems.disks.s3.bucket'))
            && !empty(config('filesystems.disks.s3.key'));

        return $s3Ready ? 's3' : 'public';
    }

    private function fotoKamarUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $baseUrl = rtrim(
            (string) config('filesystems.disks.s3.url'),
            '/'
        );

        if ($baseUrl !== '') {
            return $baseUrl . '/' . ltrim($path, '/');
        }

        if ($this->fotoDisk() === 's3') {
            return Storage::disk('s3')->url($path);
        }

        return asset('storage/' . ltrim($path, '/'));
    }

    /**
     * Validasi data kamar.
     */
    private function validateKamar(
        Request $request,
        ?int $kamarId = null
    ): array {
        $tipe = strtolower($request->input('tipe', ''));

        $prefix = match ($tipe) {
            'single' => 'A',
            'double' => 'B',
            default => null,
        };

        $expectedPrice = match ($tipe) {
            'single' => 1500000,
            'double' => 2000000,
            default => null,
        };

        $rules = [
            'nomor_kamar' => [
                'required',
                'string',
                'max:20',
                'regex:/^[AB][0-9]{2,}$/i',
                Rule::unique('kamars', 'nomor_kamar')->ignore($kamarId),
            ],

            'lantai' => [
                'nullable',
                'integer',
                'min:1',
                'max:10',
            ],

            'tipe' => [
                'required',
                Rule::in(['single', 'double']),
            ],

            'harga' => [
                'required',
                'integer',
                'min:1',
                Rule::in($expectedPrice ? [$expectedPrice] : []),
            ],

            'jumlah_penghuni' => [
                'required',
                'integer',
                'min:0',
                'max:' . ($tipe === 'double' ? 2 : 1),
            ],

            'jenis_kamar_mandi' => [
                'required',
                Rule::in(['dalam_kamar', 'bersama']),
            ],

            'status' => [
                'required',
                Rule::in(['tersedia', 'terisi', 'maintenance']),
            ],

            'fasilitas' => [
                'nullable',
                'array',
            ],

            'fasilitas.*' => [
                'string',
                Rule::in([
                    'AC',
                    'Wi-Fi',
                    'CCTV',
                    'Laundry',
                    'Lemari',
                    'Meja',
                ]),
            ],

            'deskripsi' => [
                'nullable',
                'string',
                'max:500',
            ],

            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ];

        $messages = [
            'nomor_kamar.required' => 'Nomor kamar wajib diisi.',
            'nomor_kamar.unique' => 'Nomor kamar sudah digunakan.',
            'nomor_kamar.regex' => 'Nomor kamar harus diawali huruf A atau B dan diikuti angka.',
            'nomor_kamar.max' => 'Nomor kamar maksimal 20 karakter.',

            'lantai.integer' => 'Lantai harus berupa angka.',
            'lantai.min' => 'Lantai minimal 1.',
            'lantai.max' => 'Lantai maksimal 10.',

            'tipe.required' => 'Tipe kamar wajib dipilih.',
            'tipe.in' => 'Tipe kamar tidak valid.',

            'harga.required' => 'Harga kamar wajib diisi.',
            'harga.in' => 'Harga kamar tidak sesuai dengan tipe kamar.',

            'jumlah_penghuni.required' => 'Jumlah penghuni wajib diisi.',
            'jumlah_penghuni.integer' => 'Jumlah penghuni harus berupa angka.',
            'jumlah_penghuni.min' => 'Jumlah penghuni tidak boleh kurang dari 0.',
            'jumlah_penghuni.max' => 'Jumlah penghuni melebihi kapasitas kamar.',

            'jenis_kamar_mandi.required' => 'Jenis kamar mandi wajib dipilih.',
            'jenis_kamar_mandi.in' => 'Jenis kamar mandi tidak valid.',

            'status.required' => 'Status kamar wajib dipilih.',
            'status.in' => 'Status kamar tidak valid.',

            'fasilitas.array' => 'Format fasilitas tidak valid.',
            'fasilitas.*.in' => 'Terdapat fasilitas yang tidak tersedia.',

            'deskripsi.max' => 'Deskripsi maksimal 500 karakter.',

            'foto.image' => 'File foto kamar harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WebP.',
            'foto.max' => 'Ukuran foto kamar maksimal 2MB.',
        ];

        $validated = $request->validate($rules, $messages);

        if (
            $prefix
            && !str_starts_with(
                strtoupper($validated['nomor_kamar']),
                $prefix
            )
        ) {
            abort(response()->json([
                'success' => false,
                'message' => "Nomor kamar {$tipe} harus diawali huruf {$prefix}.",
                'errors' => [
                    'nomor_kamar' => [
                        "Nomor kamar {$tipe} harus diawali huruf {$prefix}.",
                    ],
                ],
            ], 422));
        }

        return $validated;
    }

    /**
     * Sinkronkan fasilitas ke tabel pivot facility_kamar.
     */
    private function sinkronkanFasilitasPivot(
        Kamar $kamar,
        array $namaFasilitas
    ): void {
        if (empty($namaFasilitas)) {
            $kamar->facilities()->sync([]);
            return;
        }

        $ids = [];

        foreach ($namaFasilitas as $nama) {
            $facility = Facility::firstOrCreate(
                ['nama' => $nama],
                ['kategori' => 'kamar']
            );

            $ids[] = $facility->id;
        }

        $kamar->facilities()->sync($ids);
    }

    /**
     * Deteksi otomatis lantai dari nomor kamar.
     */
    private function deteksiLantaiDariNomor(
        string $nomorKamar
    ): int {
        $angka = preg_replace('/[^0-9]/', '', $nomorKamar);

        if (strlen($angka) >= 3 && (int) $angka[0] >= 2) {
            return (int) $angka[0];
        }

        return 1;
    }

    /**
     * Menentukan kapasitas berdasarkan tipe kamar.
     */
    private function getKapasitas(string $tipe): int
    {
        return match ($tipe) {
            'single' => 1,
            'double' => 2,
            default => 1,
        };
    }

    /**
     * Menentukan status kamar.
     */
    private function getStatus(
        string $status,
        int $jumlahPenghuni,
        int $kapasitas
    ): string {
        if ($status === 'maintenance') {
            return 'maintenance';
        }

        return $jumlahPenghuni >= $kapasitas
            ? 'terisi'
            : 'tersedia';
    }

    /**
     * Mengubah data database menjadi format untuk JavaScript.
     */
    private function formatKamar(Kamar $kamar): array
    {
        $fasilitas = $kamar->fasilitas;

        if (is_string($fasilitas)) {
            $fasilitas = json_decode($fasilitas, true);
        }

        if (!is_array($fasilitas)) {
            $fasilitas = [];
        }

        $lantai = (int) ($kamar->lantai ?? 1);

        return [
            'id' => $kamar->id,
            'number' => $kamar->nomor_kamar,
            'floor' => $lantai,
            'floor_label' => "Lantai {$lantai}",

            'type' => $kamar->tipe === 'single'
                ? 'Single'
                : 'Double',

            'capacity' => (int) $kamar->kapasitas,
            'occupants' => (int) $kamar->jumlah_penghuni,
            'price' => (int) $kamar->harga,

            'bathroom' => $kamar->jenis_kamar_mandi === 'dalam_kamar'
                ? 'Dalam Kamar'
                : 'Bersama',

            'status' => match ($kamar->status) {
                'tersedia' => 'Kosong',
                'booked_dp' => 'Booked (DP)',
                'terisi' => 'Terisi',
                'maintenance' => 'Perbaikan',
                default => 'Kosong',
            },

            'raw_status' => $kamar->status,
            'min_dp' => BookingDpService::hitungMinimalDp((int) $kamar->harga),
            'active_dp_booking' => $this->formatActiveDpBooking($kamar),

            'facilities' => array_values($fasilitas),
            'description' => $kamar->deskripsi ?? '',

            'photo_url' => $kamar->foto_url,
        ];
    }

    /**
     * Menyimpan foto kamar ke public/images/kamar agar otomatis tampil & ikut ter-deploy.
     */
    private function simpanFotoKamar($file, string $nomorKamar): ?string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = 'kamar-' . Str::slug($nomorKamar) . '-' . now()->format('YmdHis') . '-' . Str::lower(Str::random(5)) . '.' . $ext;
        $targetDir = public_path('images/kamar');

        try {
            if (! is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            $file->move($targetDir, $filename);

            return 'images/kamar/' . $filename;
        } catch (Throwable) {
            return $file->store('kamar', 'public') ?: null;
        }
    }

    /**
     * Menghapus file foto upload kamar (tidak menghapus foto aset bawaan di public/image).
     */
    private function hapusFotoKamar(string $fotoPath): void
    {
        $clean = ltrim(str_replace('\\', '/', $fotoPath), '/');

        if (str_starts_with($clean, 'images/kamar/')) {
            $fullPath = public_path($clean);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
            return;
        }

        if (str_starts_with($clean, 'image/') || str_starts_with($clean, 'images/')) {
            return;
        }

        Storage::disk('public')->delete($clean);
    }

    /**
     * Mengambil ringkasan booking DP aktif jika kamar berstatus booked_dp.
     */
    private function formatActiveDpBooking(Kamar $kamar): ?array
    {
        if ($kamar->status !== 'booked_dp') {
            return null;
        }

        $booking = Booking::query()
            ->with(['user', 'tagihans.pembayarans'])
            ->where('kamar_id', $kamar->id)
            ->where('status', 'disetujui')
            ->latest('id')
            ->first();

        if (!$booking) {
            return null;
        }

        $tagihan = $booking->tagihans->sortByDesc('id')->first();

        $jumlahDasarTagihan = $tagihan
            ? (int) $tagihan->jumlah
            : (int) $kamar->harga;

        /*
         * Untuk skema lunas, ringkasan harus menampilkan seluruh
         * nilai sewa kontrak 3 atau 6 bulan, bukan hanya satu bulan.
         */
        if (($booking->skema_pembayaran ?? 'bulanan') === 'lunas') {
            $durasiKontrak = max(1, (int) ($booking->durasi_sewa_bulan ?? 1));
            $jumlahDasarTagihan = (int) $kamar->harga * $durasiKontrak;
        }

        $totalTagihan = $jumlahDasarTagihan
            + (int) ($tagihan?->denda ?? 0);

        $terbayar = $tagihan
            ? (int) $tagihan->pembayarans
                ->where('status', 'disetujui')
                ->sum('jumlah_bayar')
            : (int) ($booking->nominal_dp ?? 0);
        $sisa = max(0, $totalTagihan - $terbayar);

        return [
            'booking_id' => $booking->id,
            'nama_penghuni' => $booking->user?->name ?? '-',
            'no_whatsapp' => $booking->user?->phone ?? '-',
            'rencana_checkin' => $booking->tanggal_masuk?->toDateString() ?? '-',
            'nominal_dp' => (int) ($booking->nominal_dp ?? $terbayar),
            'total_tagihan' => $totalTagihan,
            'sisa_pelunasan' => $sisa,
            'nomor_invoice' => $tagihan?->nomor_invoice ?? '-',
        ];
    }

    /**
     * Memproses booking kamar dengan DP (uang muka).
     */
    public function bookingDp(Request $request, Kamar $kamar)
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'min:3', 'max:120'],
            'no_whatsapp' => ['required', 'string', 'min:8', 'max:20', 'regex:/^\+?[0-9\s\-]{8,20}$/'],
            'rencana_checkin' => ['required', 'date', 'after_or_equal:today'],
            'siklus_tagihan' => ['nullable', 'in:bulanan,per_6_bulan'],
            'metode_pembayaran' => ['required', 'in:transfer,tunai,qris'],
            'nominal_dp' => ['required', 'integer', 'min:1'],
            'durasi_sewa_bulan' => ['nullable', 'integer', 'in:1,3,6'],
            'skema_pembayaran' => ['nullable', 'in:bulanan,lunas,cicilan'],
            'tanggal_bayar_dp' => ['required', 'date', 'before_or_equal:today'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap calon penghuni wajib diisi.',
            'nama_lengkap.min' => 'Nama lengkap minimal 3 karakter.',
            'no_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_whatsapp.regex' => 'Format nomor WhatsApp tidak valid.',
            'rencana_checkin.required' => 'Rencana tanggal check-in wajib diisi.',
            'rencana_checkin.after_or_equal' => 'Rencana tanggal check-in tidak boleh tanggal yang sudah lewat.',
            'metode_pembayaran.required' => 'Metode pembayaran DP wajib dipilih.',
            'metode_pembayaran.in' => 'Metode pembayaran harus Transfer Bank, QRIS, atau Tunai.',
            'nominal_dp.required' => 'Nominal DP wajib diisi.',
            'nominal_dp.integer' => 'Nominal DP harus berupa angka bulat.',
            'tanggal_bayar_dp.required' => 'Tanggal bayar DP wajib diisi.',
            'tanggal_bayar_dp.before_or_equal' => 'Tanggal bayar DP tidak boleh melebihi hari ini.',
        ]);

        $hasil = $this->bookingDpService->buatBookingDenganDp(
            $kamar,
            $validated,
            $request->user()
        );

        if (!$hasil['ok']) {
            $payload = [
                'success' => false,
                'message' => $hasil['message'],
            ];

            if (!empty($hasil['field'])) {
                $payload['errors'] = [
                    $hasil['field'] => [$hasil['message']],
                ];
            }

            return response()->json($payload, $hasil['status']);
        }

        return response()->json([
            'success' => true,
            'message' => $hasil['message'],
            'data' => $this->formatKamar($hasil['kamar']),
        ], 201);
    }

    /**
     * Memproses pelunasan sisa tagihan DP & check-in kamar menjadi Terisi.
     */
    public function pelunasanCheckIn(Request $request, Kamar $kamar)
    {
        $validated = $request->validate([
            'metode_pembayaran' => ['required', 'in:transfer,tunai,qris'],
            'tanggal_pembayaran' => ['nullable', 'date', 'before_or_equal:today'],
        ], [
            'metode_pembayaran.required' => 'Metode pelunasan wajib dipilih.',
            'metode_pembayaran.in' => 'Metode pelunasan harus Transfer Bank, QRIS, atau Tunai.',
        ]);

        $hasil = $this->bookingDpService->pelunasanDanCheckIn(
            $kamar,
            $validated,
            $request->user()
        );

        if (!$hasil['ok']) {
            return response()->json([
                'success' => false,
                'message' => $hasil['message'],
            ], $hasil['status']);
        }

        return response()->json([
            'success' => true,
            'message' => $hasil['message'],
            'data' => $this->formatKamar($hasil['kamar']),
        ]);
    }

    /**
     * Membatalkan booking DP dan mengembalikan kamar ke status Tersedia.
     *
     * Jika pembatalan dilakukan Admin:
     * - DP yang sudah disetujui wajib dikembalikan 100%.
     * - DP hangus bernilai Rp0.
     * - Pembayaran DP asli tetap disimpan.
     * - Refund dicatat sebagai transaksi terpisah.
     */
    public function batalBookingDp(Request $request, Kamar $kamar)
    {
        $validated = $request->validate([
            'alasan' => ['nullable', 'string', 'max:500'],
        ]);

        $hasil = $this->bookingDpService->batalkanBookingDp(
            $kamar,
            $validated['alasan'] ?? null,
            $request->user()
        );

        if (!$hasil['ok']) {
            return response()->json([
                'success' => false,
                'message' => $hasil['message'],
            ], $hasil['status']);
        }

        $refund = $hasil['refund'] ?? null;

        return response()->json([
            'success' => true,
            'message' => $hasil['message'],

            'data' => $this->formatKamar($hasil['kamar']),

            'refund' => $refund ? [
                'id' => $refund->id,
                'booking_id' => $refund->booking_id,
                'jenis_pembayaran' => $refund->jenis_pembayaran,
                'jumlah_bayar' => (int) $refund->jumlah_bayar,
                'metode_pembayaran' => $refund->metode_pembayaran,
                'status' => $refund->status,
                'tanggal_pembayaran' => $refund->tanggal_pembayaran?->toDateString(),
            ] : null,

            'dp_hangus' => (int) ($hasil['dp_hangus'] ?? 0),
        ]);
    }
}
