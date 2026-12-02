<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContractExtension extends Model
{
    protected $table = 'contract_extensions';

    protected $fillable = [
        'contract_id',
        'user_id',
        'diproses_oleh',
        'tanggal_akhir_sebelumnya',
        'tanggal_akhir_diajukan',
        'durasi_bulan',
        'harga_sewa_baru',
        'catatan_penghuni',
        'catatan_admin',
        'status',
        'diproses_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_akhir_sebelumnya' => 'date',
            'tanggal_akhir_diajukan' => 'date',
            'durasi_bulan' => 'integer',
            'harga_sewa_baru' => 'integer',
            'diproses_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    /**
     * Kontrak yang diajukan untuk diperpanjang.
     */
    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    /**
     * Penghuni yang mengajukan perpanjangan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Admin yang memproses pengajuan.
     */
    public function diprosesOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    /*
    |--------------------------------------------------------------------------
    | Scope
    |--------------------------------------------------------------------------
    */

    /**
     * Mengambil pengajuan yang masih menunggu.
     */
    public function scopeMenunggu($query)
    {
        return $query->where('status', 'menunggu');
    }

    /**
     * Mengambil pengajuan yang sudah disetujui.
     */
    public function scopeDisetujui($query)
    {
        return $query->where('status', 'disetujui');
    }

    /**
     * Mengambil pengajuan yang ditolak.
     */
    public function scopeDitolak($query)
    {
        return $query->where('status', 'ditolak');
    }

    /*
    |--------------------------------------------------------------------------
    | Pemeriksaan Status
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
}
