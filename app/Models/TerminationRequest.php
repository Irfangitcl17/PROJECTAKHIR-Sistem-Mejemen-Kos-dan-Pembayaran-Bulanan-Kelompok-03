<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TerminationRequest extends Model
{
    protected $fillable = [
        'user_id',
        'booking_id',
        'kamar_id',
        'tanggal_keluar_rencana',
        'alasan',
        'status',
        'ditinjau_oleh',
        'catatan_petugas',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_keluar_rencana' => 'date',
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class);
    }

    public function peninjau(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditinjau_oleh');
    }
}
