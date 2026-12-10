<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('complaints')) {
            return;
        }

        Schema::table('complaints', function (Blueprint $table) {
            if (! Schema::hasColumn('complaints', 'foto_data')) {
                $table->longText('foto_data')->nullable()->after('foto');
            }

            if (! Schema::hasColumn('complaints', 'foto_mime')) {
                $table->string('foto_mime', 100)->nullable()->after('foto_data');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('complaints')) {
            return;
        }

        Schema::table('complaints', function (Blueprint $table) {
            $cols = array_values(array_filter(
                ['foto_data', 'foto_mime'],
                fn (string $col) => Schema::hasColumn('complaints', $col)
            ));

            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
