<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'kamar_id',
        'tanggal_booking',
        'tanggal_masuk',
        'jam_kedatangan',
        'catatan_penempatan',
        'penempatan_dikonfirmasi_at',
        'tanggal_keluar',
        'alasan_keluar',
        'nominal_dp',
        'durasi_sewa_bulan',
        'skema_pembayaran',
        'tenggat_dp',
        'kebijakan_dp',
        'siklus_tagihan',
        'status',
        'catatan',
        'alasan_penolakan',
        'dp_hangus',
        'dibatalkan_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_booking' => 'date',
            'tanggal_masuk' => 'date',
            'penempatan_dikonfirmasi_at' => 'datetime',
            'tanggal_keluar' => 'date',
            'nominal_dp' => 'integer',
            'durasi_sewa_bulan' => 'integer',
            'tenggat_dp' => 'datetime',
            'dp_hangus' => 'integer',
            'dibatalkan_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class);
    }

    public function contract(): HasOne
    {
        return $this->hasOne(Contract::class);
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function tagihans(): HasMany
    {
        return $this->hasMany(Tagihan::class);
    }

    public function terminationRequests(): HasMany
    {
        return $this->hasMany(TerminationRequest::class);
    }

    public function occupancyReviews(): HasMany
    {
        return $this->hasMany(OccupancyReview::class);
    }
}
