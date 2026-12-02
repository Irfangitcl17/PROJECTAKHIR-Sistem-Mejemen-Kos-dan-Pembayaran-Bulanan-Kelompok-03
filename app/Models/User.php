<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'phone',
    'password',
    'role',
])]
#[Hidden([
    'password',
    'remember_token',
])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Mendapatkan atribut yang harus di-cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_master' => 'boolean',
        ];
    }

    /**
     * Memeriksa role pengguna.
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Memeriksa apakah pengguna adalah Owner.
     */
    public function isOwner(): bool
    {
        return $this->hasRole('owner');
    }

    /**
     * Memeriksa apakah pengguna adalah Petugas.
     */
    public function isPetugas(): bool
    {
        return $this->hasRole('petugas');
    }

    /**
     * Memeriksa apakah pengguna adalah User.
     */
    public function isUser(): bool
    {
        return $this->hasRole('user');
    }

    /**
     * Alias kompatibilitas sementara untuk kode lama.
     *
     * @deprecated Gunakan isOwner().
     */
    public function isAdmin(): bool
    {
        return $this->isOwner();
    }

    /**
     * Alias kompatibilitas sementara untuk kode lama.
     *
     * @deprecated Gunakan isUser().
     */
    public function isPenghuni(): bool
    {
        return $this->isUser();
    }

    /**
     * Relasi booking milik pengguna.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Relasi pembayaran milik pengguna.
     */
    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    /**
     * Relasi pembayaran yang diverifikasi pengguna.
     */
    public function pembayaranDiverifikasi(): HasMany
    {
        return $this->hasMany(
            Pembayaran::class,
            'diverifikasi_oleh'
        );
    }

    /**
     * Relasi profil penyewa.
     */
    public function tenantProfile(): HasOne
    {
        return $this->hasOne(TenantProfile::class);
    }

    /**
     * Relasi kontrak pengguna.
     */
    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }

    /**
     * Jadwal kebersihan yang ditugaskan kepada user.
     */
    public function jadwalKebersihan(): HasMany
    {
        return $this->hasMany(
            JadwalKebersihan::class,
            'petugas_id'
        );
    }

    /**
     * Jadwal kebersihan yang dibuat oleh owner.
     */
    public function jadwalDibuat(): HasMany
    {
        return $this->hasMany(
            JadwalKebersihan::class,
            'dibuat_oleh'
        );
    }
}
