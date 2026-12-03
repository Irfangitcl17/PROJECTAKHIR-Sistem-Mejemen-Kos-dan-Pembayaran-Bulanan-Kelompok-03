<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Complaint extends Model
{
    protected $fillable = [
        'user_id',
        'kamar_id',
        'ditangani_oleh',
        'kategori',
        'judul',
        'deskripsi',
        'foto',
        'catatan_petugas',
        'status',
        'tanggal_laporan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_laporan' => 'date',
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

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditangani_oleh');
    }
<<<<<<< HEAD

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? route('keluhan.foto', $this) : null;
    }
}
=======
}
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
