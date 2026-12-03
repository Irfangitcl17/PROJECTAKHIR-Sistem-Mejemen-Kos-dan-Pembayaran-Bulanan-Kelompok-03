<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Contract extends Model
{
    protected $fillable = [
        'booking_id',
        'user_id',
        'kamar_id',
        'tanggal_mulai',
        'tanggal_akhir',
        'harga_sewa',
        'durasi_bulan',
        'skema_pembayaran',
        'siklus_tagihan',
        'kondisi_awal',
        'kondisi_akhir',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_akhir' => 'date',
            'harga_sewa' => 'integer',
            'durasi_bulan' => 'integer',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI MODEL
    |--------------------------------------------------------------------------
    */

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

    public function deposit(): HasOne
    {
        return $this->hasOne(SecurityDeposit::class);
    }

    public function tagihans(): HasMany
    {
        return $this->hasMany(Tagihan::class);
    }

    // Riwayat pengajuan perpanjangan kontrak
    public function extensions(): HasMany
    {
        return $this->hasMany(ContractExtension::class);
    }

    // Riwayat pengajuan pemberhentian kontrak
    public function terminations(): HasMany
    {
        return $this->hasMany(ContractTermination::class);
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPE KONTRAK
    |--------------------------------------------------------------------------
    */

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', 'aktif');
    }

    public function scopePerluKonfirmasiKeluar(
        Builder $query
    ): Builder {
        return $query
            ->where('status', 'aktif')
            ->whereDate('tanggal_akhir', '<', now()->toDateString());
    }

    public function scopeSegeraBerakhir(
        Builder $query,
        int $jumlahHari = 7
    ): Builder {
        $hariIni = now()->toDateString();

        $batasTanggal = now()
            ->addDays(max(0, $jumlahHari))
            ->toDateString();

        return $query
            ->where('status', 'aktif')
            ->whereDate('tanggal_akhir', '>=', $hariIni)
            ->whereDate('tanggal_akhir', '<=', $batasTanggal);
    }

    /*
    |--------------------------------------------------------------------------
    | PEMERIKSAAN MASA SEWA
    |--------------------------------------------------------------------------
    */

    public function getMasaSewaBerakhirAttribute(): bool
    {
        return $this->tanggal_akhir !== null
            && $this->tanggal_akhir->lt(today());
    }

    public function getPerluKonfirmasiKeluarAttribute(): bool
    {
        return $this->status === 'aktif'
            && $this->masa_sewa_berakhir;
    }

    public function getBisaDiperpanjangAttribute(): bool
    {
        return $this->status === 'aktif';
    }
}
