<?php

use App\Models\Kamar;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('kamars') || ! Schema::hasColumn('kamars', 'foto')) {
            return;
        }

        Kamar::query()
            ->where(function ($query): void {
                $query->whereNull('foto')
                    ->orWhere('foto', '');
            })
            ->orderBy('id')
            ->get()
            ->each(function (Kamar $kamar): void {
                $angkaNomor = (int) preg_replace('/\D/', '', (string) $kamar->nomor_kamar);
                $index = $angkaNomor > 0 ? $angkaNomor - 1 : (int) $kamar->id;

                $kamar->forceFill([
                    'foto' => Kamar::defaultFotoForTipe($kamar->tipe, $index),
                ])->saveQuietly();
            });
    }

    public function down(): void
    {
        // Tidak perlu mengosongkan kembali foto kamar bawaan.
    }
};
