<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Throwable;

class ComplaintController extends Controller
{
    /**
     * Mengambil riwayat laporan kondisi kamar milik penghuni.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'kamar_id' => ['required', 'integer', 'exists:kamars,id'],
        ]);

        $this->pastikanKamarMilikPenghuni(
            (int) $validated['kamar_id']
        );

        $laporan = Complaint::where('user_id', Auth::id())
            ->where('kamar_id', $validated['kamar_id'])
            ->latest()
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'tanggal' => $item->tanggal_laporan
                        ? $item->tanggal_laporan->format('Y-m-d')
                        : $item->created_at->format('Y-m-d'),
                    'kategori' => $item->kategori,
                    'judul' => $item->judul,
                    'deskripsi' => $item->deskripsi,
                    'foto_url' => $item->foto_url,
                    'status' => $item->status,
                    'catatan_petugas' => $item->catatan_petugas,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $laporan,
        ]);
    }

    /**
     * Menyimpan laporan kondisi kamar.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kamar_id' => [
                'required',
                'integer',
                'exists:kamars,id',
            ],
            'kategori' => [
                'required',
                'string',
                'max:100',
            ],
            'tanggal_laporan' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'deskripsi' => [
                'required',
                'string',
                'min:10',
                'max:500',
            ],
            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'kamar_id.required' => 'Data kamar tidak ditemukan.',
            'kategori.required' => 'Kategori laporan wajib dipilih.',
            'tanggal_laporan.required' => 'Tanggal laporan wajib diisi.',
            'tanggal_laporan.before_or_equal' => 'Tanggal laporan tidak boleh melebihi hari ini.',
            'deskripsi.required' => 'Deskripsi laporan wajib diisi.',
            'deskripsi.min' => 'Deskripsi minimal 10 karakter.',
            'deskripsi.max' => 'Deskripsi maksimal 500 karakter.',
            'foto.image' => 'File yang diunggah harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $this->pastikanKamarMilikPenghuni(
            (int) $validated['kamar_id']
        );

        $fotoPath = null;
        $fotoData = null;
        $fotoMime = null;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $folder = 'laporan-kerusakan/' . now()->format('Y-m');
            $rawBytes = $file->get();
            $fotoData = $rawBytes !== false ? base64_encode($rawBytes) : null;
            $fotoMime = $file->getMimeType() ?: 'image/jpeg';

            $diskName = (
                class_exists(\League\Flysystem\AwsS3V3\PortableVisibilityConverter::class)
                && ! empty(config('filesystems.disks.s3.bucket'))
                && ! empty(config('filesystems.disks.s3.key'))
            ) ? 's3' : 'public';

            try {
                $fotoPath = $file->store($folder, $diskName) ?: ($folder . '/' . uniqid('foto-') . '.' . $file->extension());
            } catch (Throwable) {
                $fotoPath = $folder . '/' . uniqid('foto-') . '.' . $file->extension();
            }
        }

        Complaint::create([
            'user_id' => Auth::id(),
            'kamar_id' => $validated['kamar_id'],
            'kategori' => $validated['kategori'],
            'judul' => 'Laporan ' . $validated['kategori'],
            'deskripsi' => $validated['deskripsi'],
            'foto' => $fotoPath,
            'foto_data' => $fotoData,
            'foto_mime' => $fotoMime,
            'status' => 'baru',
            'tanggal_laporan' => $validated['tanggal_laporan'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Laporan kondisi kamar berhasil dikirim.',
        ], 201);
    }

    /**
     * Memastikan kamar benar-benar terdaftar pada booking penghuni.
     */
    private function pastikanKamarMilikPenghuni(int $kamarId): void
    {
        $bookingAktif = Booking::where('user_id', Auth::id())
            ->where('kamar_id', $kamarId)
            ->where('status', 'disetujui')
            ->exists();

        abort_unless(
            $bookingAktif,
            403,
            'Kamu tidak memiliki akses untuk melaporkan kamar ini.'
        );
    }
}
