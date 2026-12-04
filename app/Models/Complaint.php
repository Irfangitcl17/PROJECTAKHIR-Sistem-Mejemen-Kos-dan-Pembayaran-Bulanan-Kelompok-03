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
        'foto_data',
        'foto_mime',
        'catatan_petugas',
        'status',
        'tanggal_laporan',
    ];

    protected $hidden = [
        'foto_data',
    ];

    public function getFotoUrlAttribute(): ?string
    {
        if (empty($this->foto) && empty($this->foto_data)) {
            return null;
        }

        return route('laporan-kerusakan.foto', $this);
    }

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
}
