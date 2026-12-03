<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PetugasTask extends Model
{
    protected $fillable = [
        'petugas_id',
        'kamar_id',
        'peran_tugas',
        'judul',
        'deskripsi',
        'status',
        'tanggal_tugas',
        'catatan_hasil',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_tugas' => 'date',
        ];
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class);
    }
}
