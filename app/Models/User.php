<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'kode_pengguna',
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

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function pembayaranDiverifikasi(): HasMany
    {
        return $this->hasMany(
            Pembayaran::class,
            'diverifikasi_oleh'
        );
    }

        public function tenantProfile(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(TenantProfile::class);
    }

    public function contracts(): \Illuminate\Database\Eloquent\Relations\HasMany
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
}
