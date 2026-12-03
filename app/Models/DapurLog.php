<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DapurLog extends Model
{
    protected $fillable = [
        'dicatat_oleh',
        'area',
        'status_gas',
        'status_kompor',
        'status_kebersihan',
        'stok_galon',
        'catatan',
        'perlu_tindakan',
    ];

    protected function casts(): array
    {
        return [
            'stok_galon' => 'integer',
            'perlu_tindakan' => 'boolean',
        ];
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }
}
