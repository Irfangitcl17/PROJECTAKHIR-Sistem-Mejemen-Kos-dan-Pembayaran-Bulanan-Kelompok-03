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
    'kode_pengguna',
    'name',
    'email',
    'phone',
    'password',
    'role',
    'foto_data',
    'foto_mime',
])]
#[Hidden([
    'password',
    'remember_token',
    'foto_data',
    'foto_mime',
])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected static function booted(): void
    {
        static::created(function (User $user): void {
            if (! empty($user->kode_pengguna)) {
                return;
            }

            $prefix = match (true) {
                $user->isOwner() => 'OWN',
                $user->isPetugas() => 'PTG',
                default => 'USR',
            };

            $user->forceFill([
                'kode_pengguna' => $prefix . '-' . str_pad((string) $user->id, 4, '0', STR_PAD_LEFT),
            ])->saveQuietly();
        });
    }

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
     * Memeriksa role pengguna (mendukung alias owner/admin dan user/penghuni).
     */
    public function hasRole(string $role): bool
    {
        if (in_array($role, ['owner', 'admin'], true)) {
            return in_array($this->role, ['owner', 'admin'], true);
        }

        if (in_array($role, ['user', 'penghuni'], true)) {
            return in_array($this->role, ['user', 'penghuni'], true);
        }

        return $this->role === $role;
    }

    public function isOwner(): bool
    {
        return $this->hasRole('owner');
    }

    /**
     * Alias kompatibilitas untuk Owner / Admin.
     */
    public function isAdmin(): bool
    {
        return $this->isOwner();
    }

    /**
     * Memeriksa apakah pengguna adalah Petugas.
     */
    public function isPetugas(): bool
    {
        return $this->hasRole('petugas');
    }

    public function isUser(): bool
    {
        return $this->hasRole('user');
    }

    /**
     * Alias kompatibilitas untuk User / Penghuni.
     */
    public function isPenghuni(): bool
    {
        return $this->isUser();
    }

    public function getRoleLabelAttribute(): string
    {
        return match (true) {
            $this->isOwner() => 'Owner',
            $this->isPetugas() => 'Petugas',
            default => 'User',
        };
    }

    public function getKodeIdentitasAttribute(): string
    {
        if (! empty($this->kode_pengguna)) {
            return $this->kode_pengguna;
        }

        $prefix = match (true) {
            $this->isOwner() => 'OWN',
            $this->isPetugas() => 'PTG',
            default => 'USR',
        };

        return $prefix . '-' . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    public function getFotoUrlAttribute(): ?string
    {
        if (empty($this->foto_data)) {
            return null;
        }

        return route('profil.foto', [
            'user' => $this->id,
            'v' => $this->updated_at?->timestamp ?? 1,
        ]);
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

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }

    public function terminationRequests(): HasMany
    {
        return $this->hasMany(TerminationRequest::class);
    }

    public function occupancyReviews(): HasMany
    {
        return $this->hasMany(OccupancyReview::class);
    }

    public function petugasTasks(): HasMany
    {
        return $this->hasMany(PetugasTask::class, 'petugas_id');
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
