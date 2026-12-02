<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChecklistKebersihan extends Model
{
    protected $table = 'checklist_kebersihans';

    protected $fillable = [
        'jadwal_kebersihan_id',
        'nama_tugas',
        'selesai',
        'catatan',
        'diselesaikan_pada',
    ];

    protected function casts(): array
    {
        return [
            'selesai' => 'boolean',
            'diselesaikan_pada' => 'datetime',
        ];
    }

    // Jadwal induk checklist
    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(
            JadwalKebersihan::class,
            'jadwal_kebersihan_id'
        );
    }
}
