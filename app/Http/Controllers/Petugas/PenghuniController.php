<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Booking;
<<<<<<< HEAD
use App\Models\Contract;
use App\Models\Kamar;
use App\Models\OccupancyReview;
use App\Models\TenantProfile;
use App\Models\TerminationRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PenghuniController extends Controller
{
    public function index(): View
    {
        $bookingsAktif = Booking::with(['user.tenantProfile', 'kamar'])
            ->whereIn('status', ['disetujui', 'menunggu'])
            ->orderByRaw("CASE WHEN status = 'menunggu' THEN 0 ELSE 1 END")
            ->orderBy('tanggal_masuk')
            ->get();

        $penghuniList = User::with(['tenantProfile', 'bookings' => function ($q) {
            $q->with('kamar')->latest('id');
        }])
            ->whereIn('role', ['user', 'penghuni'])
            ->orderBy('name')
            ->get();

        $peninjauanList = OccupancyReview::with(['user', 'kamar', 'petugas'])
            ->latest()
            ->get();

        $pengajuanBerhenti = TerminationRequest::with(['user', 'kamar', 'booking', 'peninjau'])
            ->latest()
            ->get();

        return view('petugas.penghuni', [
            'bookingsAktif' => $bookingsAktif,
            'penghuniList' => $penghuniList,
            'peninjauanList' => $peninjauanList,
            'pengajuanBerhenti' => $pengajuanBerhenti,
        ]);
    }

    /**
     * Membuat laporan peninjauan penghuni tidak menempati kamar (#17).
     */
    public function storePeninjauan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'booking_id' => ['required', 'integer', 'exists:bookings,id'],
            'jenis_temuan' => ['required', 'in:belum_checkin_lewat_jadwal,tidak_menempati_kamar,kosong_tanpa_kabar,lainnya'],
            'status_tinjauan' => ['required', 'in:perlu_tinjauan,sedang_ditinjau,selesai'],
            'hasil_tinjauan' => ['required', 'string', 'min:5', 'max:1000'],
            'tindakan' => ['nullable', 'string', 'max:500'],
        ], [
            'booking_id.required' => 'Data penghuni/kamar wajib dipilih.',
            'hasil_tinjauan.required' => 'Catatan hasil peninjauan wajib diisi.',
        ]);

        $booking = Booking::findOrFail($validated['booking_id']);

        OccupancyReview::create([
            'booking_id' => $booking->id,
            'user_id' => $booking->user_id,
            'kamar_id' => $booking->kamar_id,
            'petugas_id' => $request->user()->id,
            'jenis_temuan' => $validated['jenis_temuan'],
            'status_tinjauan' => $validated['status_tinjauan'],
            'hasil_tinjauan' => trim($validated['hasil_tinjauan']),
            'tindakan' => $validated['tindakan'] ? trim($validated['tindakan']) : null,
            'tanggal_tinjauan' => today()->toDateString(),
        ]);

        return back()->with('success', 'Laporan peninjauan hunian berhasil dicatat oleh Petugas.');
    }

    /**
     * Memperbarui status peninjauan hunian.
     */
    public function updatePeninjauan(Request $request, OccupancyReview $occupancyReview): RedirectResponse
    {
        $validated = $request->validate([
            'status_tinjauan' => ['required', 'in:perlu_tinjauan,sedang_ditinjau,selesai'],
            'hasil_tinjauan' => ['required', 'string', 'min:5', 'max:1000'],
            'tindakan' => ['nullable', 'string', 'max:500'],
        ]);

        $occupancyReview->update([
            'petugas_id' => $request->user()->id,
            'status_tinjauan' => $validated['status_tinjauan'],
            'hasil_tinjauan' => trim($validated['hasil_tinjauan']),
            'tindakan' => $validated['tindakan'] ? trim($validated['tindakan']) : $occupancyReview->tindakan,
        ]);

        return back()->with('success', 'Status peninjauan hunian berhasil diperbarui.');
    }

    /**
     * Meninjau dan menyetujui/menolak pengajuan pemberhentian ngekos dari User (#1).
     */
    public function reviewPemberhentian(Request $request, TerminationRequest $terminationRequest): RedirectResponse
    {
        $validated = $request->validate([
            'keputusan' => ['required', 'in:disetujui,ditolak'],
            'catatan_petugas' => ['nullable', 'string', 'max:500'],
        ]);

        if ($terminationRequest->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan pemberhentian ini sudah diproses sebelumnya.');
        }

        if ($validated['keputusan'] === 'ditolak') {
            $terminationRequest->update([
                'status' => 'ditolak',
                'ditinjau_oleh' => $request->user()->id,
                'catatan_petugas' => $validated['catatan_petugas'] ?? 'Pengajuan ditolak oleh Petugas.',
                'reviewed_at' => now(),
            ]);

            return back()->with('success', 'Pengajuan pemberhentian ngekos telah ditolak.');
        }

        $hasil = DB::transaction(function () use ($request, $terminationRequest, $validated) {
            $booking = Booking::whereKey($terminationRequest->booking_id)->lockForUpdate()->first();
            if (! $booking || $booking->status !== 'disetujui') {
                return ['ok' => false, 'message' => 'Booking terkait sudah tidak aktif.'];
            }

            $adaTunggakan = $booking->tagihans()
                ->whereIn('status', ['belum_dibayar', 'menunggu_verifikasi', 'dibayar_sebagian', 'terlambat'])
                ->exists();

            if ($adaTunggakan) {
                return ['ok' => false, 'message' => 'Pemberhentian tidak dapat disetujui karena user masih memiliki tagihan belum lunas / menunggu verifikasi.'];
            }

            $tanggalKeluar = $terminationRequest->tanggal_keluar_rencana->toDateString();

            $booking->update([
                'status' => 'selesai',
                'tanggal_keluar' => $tanggalKeluar,
                'alasan_keluar' => $terminationRequest->alasan,
            ]);

            Contract::where('booking_id', $booking->id)
                ->where('status', 'aktif')
                ->update([
                    'status' => 'selesai',
                    'tanggal_akhir' => $tanggalKeluar,
                ]);

            TenantProfile::where('user_id', $booking->user_id)
                ->update(['status_penghuni' => 'keluar']);

            $kamar = Kamar::whereKey($booking->kamar_id)->lockForUpdate()->first();
            if ($kamar) {
                $jumlahAktif = Booking::where('kamar_id', $kamar->id)
                    ->where('status', 'disetujui')
                    ->count();
                $kamar->jumlah_penghuni = $jumlahAktif;
                $kamar->status = $kamar->status === 'maintenance'
                    ? 'maintenance'
                    : ($jumlahAktif >= $kamar->kapasitas ? 'terisi' : 'tersedia');
                $kamar->save();
            }

            $terminationRequest->update([
                'status' => 'disetujui',
                'ditinjau_oleh' => $request->user()->id,
                'catatan_petugas' => $validated['catatan_petugas'] ?? 'Disetujui dan proses check-out selesai.',
                'reviewed_at' => now(),
            ]);

            return ['ok' => true, 'message' => 'Pengajuan pemberhentian disetujui dan kamar berhasil dilepas.'];
        }, 3);

        return back()->with($hasil['ok'] ? 'success' : 'error', $hasil['message']);
    }
}
=======
use App\Models\Kamar;
use App\Models\TenantProfile;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PenghuniController extends Controller
{
    /**
     * Menampilkan data penghuni, statistik, pencarian, dan filter.
     */
    public function index(Request $request)
    {
        $latestBooking = DB::table('bookings')
            ->select('user_id', DB::raw('MAX(id) as latest_booking_id'))
            ->groupBy('user_id');

        $query = DB::table('users as u')
            ->leftJoinSub($latestBooking, 'lb', function ($join) {
                $join->on('lb.user_id', '=', 'u.id');
            })
            ->leftJoin('bookings as b', 'b.id', '=', 'lb.latest_booking_id')
            ->leftJoin('kamars as k', 'k.id', '=', 'b.kamar_id')
            ->leftJoin('tenant_profiles as tp', 'tp.user_id', '=', 'u.id')
            ->where('u.role', 'user')
            ->select([
                'u.id',
                'u.name',
                'u.email',
                'u.phone',
                'b.id as booking_id',
                'b.tanggal_masuk',
                'b.tanggal_keluar',
                'b.status as booking_status',
                'k.id as kamar_id',
                'k.nomor_kamar',
                'k.tipe as tipe_kamar',
                'tp.status_penghuni',
            ])
            ->orderBy('u.name');

        // Ambil seluruh data untuk menghitung statistik.
        $allResidents = (clone $query)->get()->map(
            fn ($item) => $this->formatResident($item)
        );

        $totalPenghuni = $allResidents->count();

        $penghuniAktif = $allResidents
            ->where('status', 'aktif')
            ->count();

        $akanBerakhir = $allResidents
            ->where('status', 'akan_berakhir')
            ->count();

        $penghuniNonaktif = $allResidents
            ->where('status', 'nonaktif')
            ->count();

        // Pencarian nama, nomor kamar, dan nomor telepon.
        $search = trim((string) $request->query('search', ''));

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('u.name', 'like', "%{$search}%")
                    ->orWhere('u.phone', 'like', "%{$search}%")
                    ->orWhere('k.nomor_kamar', 'like', "%{$search}%");
            });
        }

        $filterStatus = $request->query('status');

        $penghuni = $query->get()
            ->map(fn ($item) => $this->formatResident($item));

        if (in_array($filterStatus, [
            'aktif',
            'akan_berakhir',
            'nonaktif',
        ], true)) {
            $penghuni = $penghuni
                ->where('status', $filterStatus)
                ->values();
        }

        $kamars = Kamar::query()
            ->orderBy('nomor_kamar')
            ->get();

        return view('petugas.penghuni', compact(
            'penghuni',
            'kamars',
            'totalPenghuni',
            'penghuniAktif',
            'akanBerakhir',
            'penghuniNonaktif',
            'search',
            'filterStatus'
        ));
    }

    /**
     * Menambahkan akun penghuni dan booking.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:255',
                'regex:/^[\pL\pM\s\'.-]+$/u',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'phone' => [
                'required',
                'string',
                'regex:/^(08|628|\+628)[0-9]{8,13}$/',
                'max:20',
                'unique:users,phone',
            ],
            'room_id' => [
                'required',
                'integer',
                'exists:kamars,id',
            ],
            'join_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'duration' => [
                'required',
                'integer',
                Rule::in([1, 3, 6]),
            ],
            'status' => [
                'required',
                Rule::in(['aktif', 'nonaktif']),
            ],
        ], [
            'name.required' => 'Nama penghuni wajib diisi.',
            'name.min' => 'Nama minimal 3 karakter.',
            'name.regex' => 'Nama hanya boleh berisi huruf dan tanda baca yang wajar.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex' => 'Gunakan nomor Indonesia yang valid, misalnya 081234567890.',
            'phone.unique' => 'Nomor telepon sudah digunakan.',
            'room_id.required' => 'Silakan pilih kamar.',
            'room_id.exists' => 'Kamar yang dipilih tidak ditemukan.',
            'join_date.required' => 'Tanggal masuk wajib diisi.',
            'join_date.before_or_equal' => 'Tanggal masuk tidak boleh di masa depan.',
            'duration.required' => 'Durasi sewa wajib dipilih.',
            'duration.in' => 'Durasi sewa harus 1, 3, atau 6 bulan.',
            'status.required' => 'Status penghuni wajib dipilih.',
        ]);

        $temporaryPassword = Str::random(12);

        DB::transaction(function () use (
            $data,
            $temporaryPassword
        ) {
            $kamar = Kamar::query()
                ->whereKey($data['room_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureRoomAvailable($kamar);

            $tanggalMasuk = Carbon::parse($data['join_date']);
            $tanggalKeluar = $tanggalMasuk->copy()
                ->addMonths((int) $data['duration']);

            $aktif = $data['status'] === 'aktif';

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => Hash::make($temporaryPassword),
                'role' => 'user',
            ]);

            TenantProfile::create([
                'user_id' => $user->id,
                'status_penghuni' => $aktif ? 'aktif' : 'keluar',
            ]);

            $booking = Booking::create([
                'user_id' => $user->id,
                'kamar_id' => $kamar->id,
                'tanggal_booking' => now()->toDateString(),
                'tanggal_masuk' => $tanggalMasuk->toDateString(),
                'tanggal_keluar' => $aktif
                    ? $tanggalKeluar->toDateString()
                    : $tanggalMasuk->toDateString(),
                'status' => $aktif ? 'disetujui' : 'selesai',
                'catatan' => 'Data penghuni ditambahkan oleh petugas.',
            ]);

            $this->syncRoom($kamar->id);
        });

        return redirect()
            ->route('petugas.penghuni.index')
            ->with('success', 'Data penghuni berhasil ditambahkan.')
            ->with('temporary_email', $data['email'])
            ->with('temporary_password', $temporaryPassword);
    }

    /**
     * Memperbarui akun dan booking terbaru penghuni.
     */
    public function update(Request $request, $id)
    {
        $user = User::query()
            ->where('role', 'user')
            ->findOrFail($id);

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:255',
                'regex:/^[\pL\pM\s\'.-]+$/u',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => [
                'required',
                'string',
                'regex:/^(08|628|\+628)[0-9]{8,13}$/',
                'max:20',
                Rule::unique('users', 'phone')->ignore($user->id),
            ],
            'room_id' => [
                'required',
                'integer',
                'exists:kamars,id',
            ],
            'join_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'duration' => [
                'required',
                'integer',
                Rule::in([1, 3, 6]),
            ],
            'status' => [
                'required',
                Rule::in(['aktif', 'nonaktif']),
            ],
        ], [
            'name.required' => 'Nama penghuni wajib diisi.',
            'name.min' => 'Nama minimal 3 karakter.',
            'name.regex' => 'Nama hanya boleh berisi huruf dan tanda baca yang wajar.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan penghuni lain.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex' => 'Format nomor telepon Indonesia tidak valid.',
            'phone.unique' => 'Nomor telepon sudah digunakan.',
            'room_id.required' => 'Silakan pilih kamar.',
            'room_id.exists' => 'Kamar tidak ditemukan.',
            'join_date.required' => 'Tanggal masuk wajib diisi.',
            'join_date.before_or_equal' => 'Tanggal masuk tidak boleh di masa depan.',
            'duration.required' => 'Durasi sewa wajib dipilih.',
            'duration.in' => 'Durasi sewa harus 1, 3, atau 6 bulan.',
            'status.required' => 'Status penghuni wajib dipilih.',
        ]);

        DB::transaction(function () use ($user, $data) {
            $bookingLama = Booking::query()
                ->where('user_id', $user->id)
                ->latest('id')
                ->lockForUpdate()
                ->first();

            $kamarBaru = Kamar::query()
                ->whereKey($data['room_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $aktif = $data['status'] === 'aktif';

            if (
                !$bookingLama ||
                (int) $bookingLama->kamar_id !== (int) $kamarBaru->id ||
                $bookingLama->status !== 'disetujui'
            ) {
                $this->ensureRoomAvailable(
                    $kamarBaru,
                    $bookingLama?->id
                );
            }

            $tanggalMasuk = Carbon::parse($data['join_date']);
            $tanggalKeluar = $tanggalMasuk->copy()
                ->addMonths((int) $data['duration']);

            $user->update([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
            ]);

            if (!$user->tenantProfile) {
                TenantProfile::create([
                    'user_id' => $user->id,
                    'status_penghuni' => $aktif ? 'aktif' : 'keluar',
                ]);
            } else {
                $user->tenantProfile->update([
                    'status_penghuni' => $aktif ? 'aktif' : 'keluar',
                ]);
            }

            if ($bookingLama) {
                $bookingLama->update([
                    'kamar_id' => $kamarBaru->id,
                    'tanggal_masuk' => $tanggalMasuk->toDateString(),
                    'tanggal_keluar' => $aktif
                        ? $tanggalKeluar->toDateString()
                        : $tanggalMasuk->toDateString(),
                    'status' => $aktif ? 'disetujui' : 'selesai',
                ]);
            } else {
                Booking::create([
                    'user_id' => $user->id,
                    'kamar_id' => $kamarBaru->id,
                    'tanggal_booking' => now()->toDateString(),
                    'tanggal_masuk' => $tanggalMasuk->toDateString(),
                    'tanggal_keluar' => $aktif
                        ? $tanggalKeluar->toDateString()
                        : $tanggalMasuk->toDateString(),
                    'status' => $aktif ? 'disetujui' : 'selesai',
                    'catatan' => 'Data penghuni diperbarui oleh petugas.',
                ]);
            }

            if ($bookingLama) {
                $this->syncRoom($bookingLama->kamar_id);
            }

            $this->syncRoom($kamarBaru->id);
        });

        return redirect()
            ->route('petugas.penghuni.index')
            ->with('success', 'Data penghuni berhasil diperbarui.');
    }

    /**
     * Menghapus akun hanya jika tidak memiliki riwayat booking.
     */
    public function destroy($id)
    {
        $user = User::query()
            ->where('role', 'user')
            ->findOrFail($id);

        if ($user->bookings()->exists()) {
            return redirect()
                ->route('petugas.penghuni.index')
                ->with(
                    'error',
                    'Akun tidak dapat dihapus karena memiliki riwayat booking. Riwayat penghuni harus tetap tersimpan.'
                );
        }

        DB::transaction(function () use ($user) {
            $user->tenantProfile()?->delete();
            $user->delete();
        });

        return redirect()
            ->route('petugas.penghuni.index')
            ->with('success', 'Data penghuni berhasil dihapus.');
    }

    /**
     * Menentukan status untuk tampilan tabel.
     */
    private function formatResident($item): object
    {
        $aktif = $item->booking_status === 'disetujui';

        $tanggalKeluar = $item->tanggal_keluar
            ? Carbon::parse($item->tanggal_keluar)
            : null;

        $akanBerakhir = $aktif
            && $tanggalKeluar
            && $tanggalKeluar->betweenIncluded(
                now()->startOfDay(),
                now()->addDays(30)->endOfDay()
            );

        $status = !$aktif
            ? 'nonaktif'
            : ($akanBerakhir ? 'akan_berakhir' : 'aktif');

        $statusLabel = match ($status) {
            'akan_berakhir' => 'Akan Berakhir',
            'nonaktif' => 'Tidak Aktif',
            default => 'Aktif',
        };

        $durasi = null;

        if ($item->tanggal_masuk && $tanggalKeluar) {
            $durasi = Carbon::parse($item->tanggal_masuk)
                ->diffInMonths($tanggalKeluar);
        }

        return (object) [
            'id' => $item->id,
            'name' => $item->name,
            'email' => $item->email,
            'phone' => $item->phone,
            'booking_id' => $item->booking_id,
            'kamar_id' => $item->kamar_id,
            'nomor_kamar' => $item->nomor_kamar ?? '-',
            'tipe_kamar' => $item->tipe_kamar ?? '-',
            'tanggal_masuk' => $item->tanggal_masuk,
            'tanggal_keluar' => $item->tanggal_keluar,
            'durasi' => $durasi,
            'status' => $status,
            'status_label' => $statusLabel,
        ];
    }

    /**
     * Memastikan kamar dapat menerima penghuni.
     */
    private function ensureRoomAvailable(
        Kamar $kamar,
        ?int $excludeBookingId = null
    ): void {
        if ($kamar->status === 'maintenance') {
            throw ValidationException::withMessages([
                'room_id' => 'Kamar sedang dalam perbaikan dan tidak dapat dipilih.',
            ]);
        }

        $jumlahTerisi = Booking::query()
            ->where('kamar_id', $kamar->id)
            ->where('status', 'disetujui')
            ->when(
                $excludeBookingId,
                fn ($query) => $query->where('id', '!=', $excludeBookingId)
            )
            ->count();

        if ($jumlahTerisi >= $kamar->kapasitas) {
            throw ValidationException::withMessages([
                'room_id' => 'Kapasitas kamar sudah penuh. Silakan pilih kamar lain.',
            ]);
        }
    }

    /**
     * Menyamakan jumlah penghuni dan status kamar.
     */
    private function syncRoom(int $kamarId): void
    {
        $kamar = Kamar::query()->find($kamarId);

        if (!$kamar) {
            return;
        }

        $jumlahAktif = Booking::query()
            ->where('kamar_id', $kamarId)
            ->where('status', 'disetujui')
            ->count();

        $kamar->update([
            'jumlah_penghuni' => $jumlahAktif,
            'status' => $kamar->status === 'maintenance'
                ? 'maintenance'
                : (
                    $jumlahAktif >= $kamar->kapasitas
                        ? 'terisi'
                        : 'tersedia'
                ),
        ]);
    }
}
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
