<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

class Kamar extends Model
{
    protected $table = 'kamars';

    protected $fillable = [
        'nomor_kamar',
        'lantai',
        'tipe',
        'harga',
        'kapasitas',
        'jumlah_penghuni',
        'deskripsi',
        'fasilitas',
        'jenis_kamar_mandi',
        'foto',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'kapasitas' => 'integer',
            'jumlah_penghuni' => 'integer',
            'fasilitas' => 'array',
            'lantai' => 'integer',
        ];
    }

    /**
     * Format harga kamar.
     */
    public function getHargaFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    /**
     * Memetakan path foto lokal default di public/image atau public/images sesuai tipe kamar.
     */
    public static function defaultFotoForTipe(?string $tipe = 'single', int $index = 0): string
    {
        $isDouble = strtolower((string) $tipe) === 'double';
        $variant = abs($index) % 2 === 1 ? 2 : 1;

        $candidates = $isDouble
            ? [
                "image/kamar double {$variant}.jpeg",
                "images/kamar double {$variant}.jpeg",
                'image/kamar double 1.jpeg',
                'images/kamar double 1.jpeg',
                'image/gambar 2.jpeg',
            ]
            : [
                "image/kamar single {$variant}.jpeg",
                "images/kamar single {$variant}.jpeg",
                'image/kamar single 1.jpeg',
                'images/kamar single 1.jpeg',
                'image/gambar 1.jpeg',
            ];

        foreach ($candidates as $candidate) {
            if (is_file(public_path($candidate))) {
                return $candidate;
            }
        }

        return 'image/gambar 1.jpeg';
    }

    /**
     * Encode setiap segmen path asset agar spasi/karakter khusus aman di URL produksi.
     */
    public static function encodePublicPath(string $relativePath): string
    {
        $normalized = ltrim(str_replace('\\', '/', $relativePath), '/');
        $segments = array_map('rawurlencode', array_filter(explode('/', $normalized), fn ($s) => $s !== ''));

        return implode('/', $segments);
    }

    /**
     * URL foto kamar (mendukung public/image, public/images, Supabase Storage S3, dan fallback lokal).
     */
    public function getFotoUrlAttribute(): string
    {
        $raw = trim((string) ($this->foto ?? ''));

        if ($raw !== '') {
            if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
                return $raw;
            }

            $clean = ltrim(str_replace('\\', '/', $raw), '/');
            if (str_starts_with($clean, 'public/')) {
                $clean = substr($clean, 7);
            }

            // 1. Jika path berada langsung di public/ (mis. image/... atau images/...)
            if (is_file(public_path($clean))) {
                return asset(self::encodePublicPath($clean));
            }

            // 2. Jika path diawali storage/...
            if (str_starts_with($clean, 'storage/')) {
                if (is_file(public_path($clean))) {
                    return asset(self::encodePublicPath($clean));
                }
                $storageRel = substr($clean, 8);
                if (Storage::disk('public')->exists($storageRel)) {
                    return asset(self::encodePublicPath($clean));
                }
            }

            // 3. Jika path relatif dari disk public (mis. kamar/xxx.jpg)
            if (is_file(public_path('storage/' . $clean)) || Storage::disk('public')->exists($clean)) {
                return asset(self::encodePublicPath('storage/' . $clean));
            }

            // 4. Jika AWS_URL / Supabase Storage dikonfigurasi
            $cleanForS3 = preg_replace('#^(storage|public)/#', '', $clean) ?: $clean;
            $bucket = trim((string) config('filesystems.disks.s3.bucket'), '/');
            $awsUrl = rtrim((string) config('filesystems.disks.s3.url'), '/');
            if ($awsUrl !== '') {
                $pathForUrl = ($bucket !== '' && str_starts_with($cleanForS3, $bucket . '/'))
                    ? substr($cleanForS3, strlen($bucket) + 1)
                    : $cleanForS3;
                return $awsUrl . '/' . $pathForUrl;
            }

            $endpoint = rtrim((string) config('filesystems.disks.s3.endpoint'), '/');
            if ($endpoint !== '' && $bucket !== '' && str_contains($endpoint, 'supabase.co')) {
                $publicBase = preg_replace(
                    '#^https?://([^.]+)(?:\.storage)?\.supabase\.co.*$#',
                    'https://$1.supabase.co/storage/v1/object/public/' . $bucket,
                    $endpoint
                );
                if ($publicBase) {
                    $pathForUrl = ($bucket !== '' && str_starts_with($cleanForS3, $bucket . '/'))
                        ? substr($cleanForS3, strlen($bucket) + 1)
                        : $cleanForS3;
                    return rtrim($publicBase, '/') . '/' . $pathForUrl;
                }
            }
        }

        // Fallback otomatis ke foto kamar lokal yang ikut ter-deploy di public/image
        $angkaNomor = (int) preg_replace('/\D/', '', (string) $this->nomor_kamar);
        $index = $angkaNomor > 0 ? $angkaNomor - 1 : (int) ($this->id ?? 0);

        return asset(self::encodePublicPath(self::defaultFotoForTipe($this->tipe, $index)));
    }

    /**
     * Periksa apakah kamar masih tersedia.
     */
    public function getTersediaAttribute(): bool
    {
        return $this->status === 'tersedia'
            && $this->jumlah_penghuni < $this->kapasitas;
    }

    /**
     * Perbarui status berdasarkan kapasitas dan booking aktif.
     */
    public function perbaruiStatusOtomatis(): void
    {
        if ($this->status === 'maintenance') {
            return;
        }

        // Hanya booking yang sudah disetujui yang menahan kamar.
        // Booking berstatus menunggu tidak mengurangi ketersediaan.
        $masihAdaBookingAktif = $this->bookings()
            ->where('status', 'disetujui')
            ->whereDoesntHave('contract')
            ->exists();

        if ($this->status === 'booked_dp' && $masihAdaBookingAktif) {
            return;
        }

        $this->status = $this->jumlah_penghuni >= $this->kapasitas
            ? 'terisi'
            : 'tersedia';

        $this->save();
    }

    /**
     * Relasi booking.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Relasi fasilitas.
     */
    public function facilities(): BelongsToMany
    {
        return $this->belongsToMany(
            Facility::class,
            'facility_kamar'
        );
    }

    /**
     * Relasi kontrak.
     */
    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }
}
