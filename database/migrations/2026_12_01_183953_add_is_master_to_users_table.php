
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pastikan kedua akun Master ditemukan dengan role yang benar.
        $ownerExists = DB::table('users')
            ->where('email', 'admin@koshaven.com')
            ->where('role', 'owner')
            ->exists();

        $petugasExists = DB::table('users')
            ->where('email', 'petugas@koshaven.test')
            ->where('role', 'petugas')
            ->exists();

        if (!$ownerExists || !$petugasExists) {
            throw new RuntimeException(
                'Akun Owner Master atau Petugas Master tidak ditemukan. Migration dibatalkan.'
            );
        }

        if (Schema::hasColumn('users', 'is_master')) {
            throw new RuntimeException(
                'Kolom is_master sudah tersedia. Periksa struktur database sebelum melanjutkan.'
            );
        }

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_master')
                ->default(false)
                ->after('role');
        });

        // Tetapkan Owner Master.
        DB::table('users')
            ->where('email', 'admin@koshaven.com')
            ->where('role', 'owner')
            ->update(['is_master' => true]);

        // Tetapkan Petugas Master.
        DB::table('users')
            ->where('email', 'petugas@koshaven.test')
            ->where('role', 'petugas')
            ->update(['is_master' => true]);
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'is_master')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('is_master');
            });
        }
    }
};
