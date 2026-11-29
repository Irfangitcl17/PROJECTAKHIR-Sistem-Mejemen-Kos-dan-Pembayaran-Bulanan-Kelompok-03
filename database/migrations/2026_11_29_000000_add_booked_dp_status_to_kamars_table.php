<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE kamars MODIFY COLUMN status ENUM('tersedia', 'booked_dp', 'terisi', 'maintenance') NOT NULL DEFAULT 'tersedia'");
        } elseif ($driver === 'pgsql') {
            DB::statement('ALTER TABLE kamars DROP CONSTRAINT IF EXISTS kamars_status_check');
            DB::statement("ALTER TABLE kamars ADD CONSTRAINT kamars_status_check CHECK (status IN ('tersedia', 'booked_dp', 'terisi', 'maintenance'))");
        } else {
            Schema::table('kamars', function (Blueprint $table) {
                $table->enum('status', [
                    'tersedia',
                    'booked_dp',
                    'terisi',
                    'maintenance',
                ])->default('tersedia')->change();
            });
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        DB::table('kamars')
            ->where('status', 'booked_dp')
            ->update(['status' => 'tersedia']);

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE kamars MODIFY COLUMN status ENUM('tersedia', 'terisi', 'maintenance') NOT NULL DEFAULT 'tersedia'");
        } elseif ($driver === 'pgsql') {
            DB::statement('ALTER TABLE kamars DROP CONSTRAINT IF EXISTS kamars_status_check');
            DB::statement("ALTER TABLE kamars ADD CONSTRAINT kamars_status_check CHECK (status IN ('tersedia', 'terisi', 'maintenance'))");
        } else {
            Schema::table('kamars', function (Blueprint $table) {
                $table->enum('status', [
                    'tersedia',
                    'terisi',
                    'maintenance',
                ])->default('tersedia')->change();
            });
        }
    }
};
