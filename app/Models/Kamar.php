<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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
     * URL publik foto kamar (mendukung URL penuh, Supabase Storage via AWS_URL / AWS_ENDPOINT, dan fallback disk lokal).
     */
    public function getFotoUrlAttribute(): ?string
    {
        $path = trim((string) ($this->foto ?? ''));

        if ($path === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $cleanPath = ltrim(str_replace('\\', '/', $path), '/');
        $cleanPath = preg_replace('#^(storage|public)/#', '', $cleanPath) ?: $cleanPath;

        $bucket = trim((string) config('filesystems.disks.s3.bucket'), '/');

        // 1. Jika AWS_URL disetel (mis. https://<ref>.supabase.co/storage/v1/object/public/<bucket>)
        $awsUrl = rtrim((string) config('filesystems.disks.s3.url'), '/');
        if ($awsUrl !== '') {
            $pathForUrl = $cleanPath;
            if ($bucket !== '' && str_starts_with($pathForUrl, $bucket . '/')) {
                $pathForUrl = substr($pathForUrl, strlen($bucket) + 1);
            }

            return $awsUrl . '/' . $pathForUrl;
        }

        // 2. Derivasi otomatis URL publik Supabase dari AWS_ENDPOINT + AWS_BUCKET
        $endpoint = rtrim((string) config('filesystems.disks.s3.endpoint'), '/');
        if ($endpoint !== '' && $bucket !== '' && str_contains($endpoint, 'supabase.co')) {
            $publicBase = preg_replace(
                '#^https?://([^.]+)(?:\.storage)?\.supabase\.co.*$#',
                'https://$1.supabase.co/storage/v1/object/public/' . $bucket,
                $endpoint
            );

            if ($publicBase) {
                $pathForUrl = $cleanPath;
                if (str_starts_with($pathForUrl, $bucket . '/')) {
                    $pathForUrl = substr($pathForUrl, strlen($bucket) + 1);
                }

                return rtrim($publicBase, '/') . '/' . $pathForUrl;
            }
        }

        // 3. Fallback disk lokal
        return asset('storage/' . $cleanPath);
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
