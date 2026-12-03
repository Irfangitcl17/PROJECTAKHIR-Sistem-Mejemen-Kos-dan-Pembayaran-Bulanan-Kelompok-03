
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'is_master')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_master')
                    ->default(false)
                    ->after('role');
            });
        }

        // Tandai Owner Master jika akunnya sudah tersedia.
        DB::table('users')
            ->where('email', 'admin@koshaven.com')
            ->where('role', 'owner')
            ->update(['is_master' => true]);

        // Tandai Petugas Master jika akunnya sudah tersedia.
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
