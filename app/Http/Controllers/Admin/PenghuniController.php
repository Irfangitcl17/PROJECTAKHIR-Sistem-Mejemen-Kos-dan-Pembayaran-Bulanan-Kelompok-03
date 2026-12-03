<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Contract;
use App\Models\Kamar;
use App\Models\TenantProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PenghuniController extends Controller
{
    /**
     * Menampilkan data penghuni dan statistik.
     */
    public function index()
    {
<<<<<<< HEAD
        $users = DB::table('users')
            ->whereIn('role', ['user', 'penghuni'])
            ->orderBy('name')
=======
        // Mengambil user yang sedang login.
        $user = auth()->user();

        // Mengambil booking terbaru setiap penghuni.
        $bookingTerbaru = DB::table('bookings')
            ->select(
                'user_id',
                DB::raw('MAX(id) as latest_booking_id')
            )
            ->groupBy('user_id');

        // Mengambil data akun dan booking terbaru.
        $users = DB::table('users as u')
            ->leftJoinSub(
                $bookingTerbaru,
                'latest_bookings',
                function ($join) {
                    $join->on(
                        'latest_bookings.user_id',
                        '=',
                        'u.id'
                    );
                }
            )
            ->leftJoin(
                'bookings as b',
                'b.id',
                '=',
                'latest_bookings.latest_booking_id'
            )
            ->leftJoin(
                'kamars as k',
                'k.id',
                '=',
                'b.kamar_id'
            )
            ->where('u.role', 'user')
            ->orderBy('u.name')
            ->select([
                'u.id',
                'u.name',
                'u.email',
                'u.phone',
                'b.id as booking_id',
                'b.tanggal_masuk',
                'b.tanggal_keluar',
                'b.alasan_keluar',
                'b.status as booking_status',
                'k.nomor_kamar',
                'k.tipe as tipe_kamar',
            ])
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
            ->get();

        // Menyesuaikan format data dengan kebutuhan Blade.
        $penghuni = $users->map(function ($item) {
            $statusAktif = $item->booking_status === 'disetujui';

            return (object) [
                'id' => $item->id,
                'name' => $item->name,
                'email' => $item->email,
                'phone' => $item->phone,
                'nomor_kamar' => $item->nomor_kamar ?? '-',
                'tipe_kamar' => $item->tipe_kamar ?? '-',
                'tanggal_masuk' => $item->tanggal_masuk,
                'tanggal_keluar' => $item->tanggal_keluar,
                'alasan_keluar' => $item->alasan_keluar,
                'booking_id' => $item->booking_id,
                'booking_status' => $item->booking_status,
                'status' => $statusAktif ? 'aktif' : 'nonaktif',
                'status_label' => $statusAktif
                    ? 'Aktif'
                    : (
                        $item->booking_status === 'selesai'
                            ? 'Selesai / Keluar'
                            : (
                                $item->booking_id
                                    ? 'Nonaktif'
                                    : 'Belum memiliki booking'
                            )
                    ),
            ];
        });

        // Statistik penghuni.
        $totalPenghuni = $penghuni->count();

        $penghuniAktif = $penghuni
            ->where('status', 'aktif')
            ->count();

        $penghuniNonaktif = $penghuni
            ->where('status', 'nonaktif')
            ->count();

        // Statistik kamar terisi.
        $kamarTerisi = DB::table('kamars')
            ->where('status', 'terisi')
            ->count();

        // Daftar kamar untuk pilihan pada modal.
        $kamars = DB::table('kamars')
            ->orderBy('nomor_kamar')
            ->get();

        // Kirim seluruh variabel yang dibutuhkan Blade.
        return view('admin.penghuni.index', compact(
            'user',
            'penghuni',
            'totalPenghuni',
            'penghuniAktif',
            'penghuniNonaktif',
            'kamarTerisi',
            'kamars'
        ));
    }

    /**
     * Menambahkan akun penghuni beserta booking-nya.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email'
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'room' => ['required', 'string', 'max:20'],
            'joinDate' => ['required', 'date'],
            'status' => [
                'required',
                Rule::in(['aktif', 'nonaktif'])
            ],
        ], [
            'name.required' => 'Nama penghuni wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'room.required' => 'Kamar wajib dipilih.',
            'joinDate.required' => 'Tanggal masuk wajib diisi.',
            'status.required' => 'Status penghuni wajib dipilih.',
        ]);

        $nomorKamar = strtoupper(
            str_replace(['-', ' '], '', $data['room'])
        );

        $kamar = DB::table('kamars')
            ->where('nomor_kamar', $nomorKamar)
            ->first();

        if (!$kamar) {
            throw ValidationException::withMessages([
                'room' => 'Kamar yang dipilih tidak ditemukan.',
            ]);
        }

        if ($kamar->status === 'maintenance') {
            throw ValidationException::withMessages([
                'room' => 'Kamar sedang dalam perbaikan dan tidak dapat dipilih.',
            ]);
        }

        $bookingStatus = $data['status'] === 'aktif'
            ? 'disetujui'
            : 'selesai';

        if ($bookingStatus === 'disetujui') {
            $jumlahTerisi = DB::table('bookings')
                ->where('kamar_id', $kamar->id)
                ->where('status', 'disetujui')
                ->count();

            if ($jumlahTerisi >= $kamar->kapasitas) {
                throw ValidationException::withMessages([
                    'room' => 'Kapasitas kamar sudah penuh. Silakan pilih kamar lain.',
                ]);
            }
        }

        $passwordSementara = Str::random(12);

        DB::transaction(function () use (
            $data,
            $kamar,
            $bookingStatus,
            $passwordSementara
        ) {
            $userId = DB::table('users')->insertGetId([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => Hash::make($passwordSementara),
                'role' => 'user',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('bookings')->insert([
                'user_id' => $userId,
                'kamar_id' => $kamar->id,
                'tanggal_booking' => now()->toDateString(),
                'tanggal_masuk' => $data['joinDate'],
                'tanggal_keluar' => $bookingStatus === 'selesai'
                    ? now()->toDateString()
                    : null,
                'status' => $bookingStatus,
                'catatan' => 'Data penghuni ditambahkan oleh admin.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.penghuni.index')
            ->with('success', 'Data penghuni berhasil ditambahkan.')
            ->with('temporary_password', $passwordSementara)
            ->with('temporary_email', $data['email']);
    }

    /**
     * Memperbarui data penghuni dan booking terbarunya.
     */
    public function update(Request $request, $id)
    {
        $user = DB::table('users')
            ->where('id', $id)
<<<<<<< HEAD
            ->whereIn('role', ['user', 'penghuni'])
=======
            ->where('role', 'user')
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
            ->first();

        if (!$user) {
            abort(404, 'Data penghuni tidak ditemukan.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'room' => ['required', 'string', 'max:20'],
            'joinDate' => ['required', 'date'],
            'status' => [
                'required',
                Rule::in(['aktif', 'nonaktif'])
            ],
        ], [
            'name.required' => 'Nama penghuni wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan penghuni lain.',
            'room.required' => 'Kamar wajib dipilih.',
            'joinDate.required' => 'Tanggal masuk wajib diisi.',
            'status.required' => 'Status penghuni wajib dipilih.',
        ]);

        $nomorKamar = strtoupper(
            str_replace(['-', ' '], '', $data['room'])
        );

        $kamar = DB::table('kamars')
            ->where('nomor_kamar', $nomorKamar)
            ->first();

        if (!$kamar) {
            throw ValidationException::withMessages([
                'room' => 'Kamar yang dipilih tidak ditemukan.',
            ]);
        }

        if ($kamar->status === 'maintenance') {
            throw ValidationException::withMessages([
                'room' => 'Kamar sedang dalam perbaikan dan tidak dapat dipilih.',
            ]);
        }

        $bookingLama = DB::table('bookings')
            ->where('user_id', $id)
            ->orderByDesc('id')
            ->first();

        $bookingStatus = $data['status'] === 'aktif'
            ? 'disetujui'
            : 'selesai';

        if ($bookingStatus === 'disetujui') {
            $jumlahTerisi = DB::table('bookings')
                ->where('kamar_id', $kamar->id)
                ->where('status', 'disetujui')
                ->when(
                    $bookingLama,
                    fn ($query) => $query->where(
                        'id',
                        '!=',
                        $bookingLama->id
                    )
                )
                ->count();

            if ($jumlahTerisi >= $kamar->kapasitas) {
                throw ValidationException::withMessages([
                    'room' => 'Kapasitas kamar sudah penuh. Silakan pilih kamar lain.',
                ]);
            }
        }

        DB::transaction(function () use (
            $id,
            $data,
            $kamar,
            $bookingLama,
            $bookingStatus
        ) {
            DB::table('users')
                ->where('id', $id)
                ->update([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'] ?? null,
                    'updated_at' => now(),
                ]);

            $bookingData = [
                'user_id' => $id,
                'kamar_id' => $kamar->id,
                'tanggal_masuk' => $data['joinDate'],
                'tanggal_keluar' => $bookingStatus === 'selesai'
                    ? now()->toDateString()
                    : null,
                'status' => $bookingStatus,
                'updated_at' => now(),
            ];

            if ($bookingLama) {
                DB::table('bookings')
                    ->where('id', $bookingLama->id)
                    ->update($bookingData);
            } else {
                $bookingData['tanggal_booking'] = now()->toDateString();
                $bookingData['catatan'] = 'Data penghuni ditambahkan oleh admin.';
                $bookingData['created_at'] = now();

                DB::table('bookings')->insert($bookingData);
            }
        });

        return redirect()
            ->route('admin.penghuni.index')
            ->with('success', 'Data penghuni berhasil diperbarui.');
    }

    /**
     * Memproses keluar kos (check-out / berhenti sewa).
     */
    public function checkout(Request $request, $id)
    {
        $user = DB::table('users')
            ->where('id', $id)
<<<<<<< HEAD
            ->whereIn('role', ['user', 'penghuni'])
=======
            ->where('role', 'user')
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
            ->first();

        if (!$user) {
            abort(404, 'Data penghuni tidak ditemukan.');
        }

        $validated = $request->validate([
            'tanggal_keluar' => ['required', 'date'],
            'alasan_keluar' => ['nullable', 'string', 'max:500'],
        ], [
            'tanggal_keluar.required' => 'Tanggal keluar wajib diisi.',
            'tanggal_keluar.date' => 'Format tanggal keluar tidak valid.',
            'alasan_keluar.max' => 'Alasan keluar maksimal 500 karakter.',
        ]);

        $hasil = DB::transaction(function () use (
            $id,
            $validated
        ) {
            $booking = Booking::query()
                ->where('user_id', $id)
                ->where('status', 'disetujui')
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (!$booking) {
                return [
                    'ok' => false,
                    'message' => 'Penghuni ini tidak memiliki kontrak hunian aktif untuk di-check-out.',
                ];
            }

            $adaTagihanBelumLunas = $booking->tagihans()
                ->whereIn('status', [
                    'belum_dibayar',
                    'menunggu_verifikasi',
                    'dibayar_sebagian',
                    'terlambat',
                ])
                ->exists();

            if ($adaTagihanBelumLunas) {
                return [
                    'ok' => false,
                    'message' => 'Check-out ditolak. Penghuni masih memiliki tagihan yang belum lunas atau sedang menunggu verifikasi.',
                ];
            }

            $alasan = isset($validated['alasan_keluar'])
                && trim((string) $validated['alasan_keluar']) !== ''
                    ? trim((string) $validated['alasan_keluar'])
                    : null;

            $booking->update([
                'status' => 'selesai',
                'tanggal_keluar' => $validated['tanggal_keluar'],
                'alasan_keluar' => $alasan,
            ]);

            Contract::query()
                ->where('booking_id', $booking->id)
                ->where('status', 'aktif')
                ->update([
                    'status' => 'selesai',
                    'tanggal_akhir' => $validated['tanggal_keluar'],
                ]);

            TenantProfile::query()
                ->where('user_id', $id)
                ->update([
                    'status_penghuni' => 'keluar',
                ]);

            $kamar = Kamar::query()
                ->whereKey($booking->kamar_id)
                ->lockForUpdate()
                ->first();

            if ($kamar) {
                $penghuniAktifDiKamar = Booking::query()
                    ->where('kamar_id', $kamar->id)
                    ->where('status', 'disetujui')
                    ->count();

                $kamar->update([
                    'jumlah_penghuni' => $penghuniAktifDiKamar,
                    'status' => $kamar->status === 'maintenance'
                        ? 'maintenance'
                        : (
                            $penghuniAktifDiKamar >= $kamar->kapasitas
                                ? 'terisi'
                                : 'tersedia'
                        ),
                ]);
            }

            return [
                'ok' => true,
                'message' => 'Check-out berhasil diproses. Status hunian telah selesai dan kamar kembali tersedia.',
            ];
        }, 3);

        return redirect()
            ->route('admin.penghuni.index')
            ->with(
                $hasil['ok'] ? 'success' : 'error',
                $hasil['message']
            );
    }

    /**
     * Menghapus akun hanya jika belum memiliki riwayat booking.
     */
    public function destroy($id)
    {
        $user = DB::table('users')
            ->where('id', $id)
<<<<<<< HEAD
            ->whereIn('role', ['user', 'penghuni'])
=======
            ->where('role', 'user')
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
            ->first();

        if (!$user) {
            abort(404, 'Data penghuni tidak ditemukan.');
        }

        $memilikiBooking = DB::table('bookings')
            ->where('user_id', $id)
            ->exists();

        if ($memilikiBooking) {
            return redirect()
                ->route('admin.penghuni.index')
                ->with(
                    'error',
                    'Akun tidak dapat dihapus karena memiliki riwayat booking. Riwayat penghuni harus tetap tersimpan.'
                );
        }

        DB::table('users')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('admin.penghuni.index')
            ->with('success', 'Akun penghuni berhasil dihapus.');
    }
}
