<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContractTermination extends Model
{
    protected $table = 'contract_terminations';

    protected $fillable = [
        'contract_id',
        'user_id',
        'diproses_oleh',
        'tanggal_pengajuan_keluar',
        'alasan_penghentian',
        'total_kewajiban_sewa',
        'total_sudah_dibayar',
        'sisa_kewajiban',
        'catatan_admin',
        'status',
        'diproses_at',
        'diselesaikan_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengajuan_keluar' => 'date',
            'total_kewajiban_sewa' => 'integer',
            'total_sudah_dibayar' => 'integer',
            'sisa_kewajiban' => 'integer',
            'diproses_at' => 'datetime',
            'diselesaikan_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI
    |--------------------------------------------------------------------------
    */

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function diprosesOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPE
    |--------------------------------------------------------------------------
    */

    public function scopeMenunggu(Builder $query): Builder
    {
        return $query->where('status', 'menunggu');
    }

    public function scopeDisetujui(Builder $query): Builder
    {
        return $query->where('status', 'disetujui');
    }

    public function scopeDitolak(Builder $query): Builder
    {
        return $query->where('status', 'ditolak');
    }

    public function scopeSelesai(Builder $query): Builder
    {
        return $query->where('status', 'selesai');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSOR
    |--------------------------------------------------------------------------
    */

    public function getSedangDiprosesAttribute(): bool
    {
        return $this->status === 'menunggu';
    }

    public function getSudahDisetujuiAttribute(): bool
    {
        return $this->status === 'disetujui';
    }

    public function getSudahDitolakAttribute(): bool
    {
        return $this->status === 'ditolak';
    }

    public function getSudahSelesaiAttribute(): bool
    {
        return $this->status === 'selesai';
    }
}
