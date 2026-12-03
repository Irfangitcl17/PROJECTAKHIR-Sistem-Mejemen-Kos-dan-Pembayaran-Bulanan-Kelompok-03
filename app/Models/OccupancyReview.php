<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OccupancyReview extends Model
{
    protected $fillable = [
        'booking_id',
        'user_id',
        'kamar_id',
        'petugas_id',
        'jenis_temuan',
        'status_tinjauan',
        'hasil_tinjauan',
        'tindakan',
        'tanggal_tinjauan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_tinjauan' => 'date',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
