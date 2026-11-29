<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('ALTER TABLE kamars DROP CONSTRAINT IF EXISTS kamars_status_check');
        DB::statement("ALTER TABLE kamars ADD CONSTRAINT kamars_status_check CHECK (status IN ('tersedia', 'booked_dp', 'terisi', 'maintenance'))");

        DB::statement('ALTER TABLE pembayarans DROP CONSTRAINT IF EXISTS pembayarans_metode_pembayaran_check');
        DB::statement("ALTER TABLE pembayarans ADD CONSTRAINT pembayarans_metode_pembayaran_check CHECK (metode_pembayaran IN ('transfer', 'tunai', 'qris'))");
    }

    public function down(): void
    {
        // Tidak perlu rollback karena migration sumber sudah menangani rollback.
    }
};
