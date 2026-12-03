<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Booking;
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
