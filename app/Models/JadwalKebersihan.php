<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JadwalKebersihan extends Model
{
    protected $table = 'jadwal_kebersihans';

    protected $fillable = [
        'petugas_id',
        'dibuat_oleh',
        'kamar_id',
        'judul',
        'area',
        'instruksi',
        'tanggal',
        'waktu_mulai',
        'waktu_selesai',
        'status',
        'catatan_petugas',
        'diselesaikan_pada',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'diselesaikan_pada' => 'datetime',
        ];
    }

    // Petugas yang bertanggung jawab
    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    // Owner yang membuat jadwal
    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    // Kamar terkait jadwal, jika ada
    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class, 'kamar_id');
    }

    // Daftar checklist dalam jadwal
    public function checklists(): HasMany
    {
        return $this->hasMany(
            ChecklistKebersihan::class,
            'jadwal_kebersihan_id'
        );
    }
}
