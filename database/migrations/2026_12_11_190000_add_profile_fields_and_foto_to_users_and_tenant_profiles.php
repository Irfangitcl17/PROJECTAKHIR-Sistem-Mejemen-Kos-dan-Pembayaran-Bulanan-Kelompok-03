<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (! Schema::hasColumn('users', 'foto_data')) {
                    $table->longText('foto_data')->nullable();
                }

                if (! Schema::hasColumn('users', 'foto_mime')) {
                    $table->string('foto_mime', 100)->nullable();
                }
            });
        }

        if (Schema::hasTable('tenant_profiles')) {
            Schema::table('tenant_profiles', function (Blueprint $table) {
                if (! Schema::hasColumn('tenant_profiles', 'jenis_kelamin')) {
                    $table->string('jenis_kelamin', 30)->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                $cols = array_values(array_filter([
                    Schema::hasColumn('users', 'foto_data') ? 'foto_data' : null,
                    Schema::hasColumn('users', 'foto_mime') ? 'foto_mime' : null,
                ]));

                if ($cols !== []) {
                    $table->dropColumn($cols);
                }
            });
        }

        if (Schema::hasTable('tenant_profiles')) {
            Schema::table('tenant_profiles', function (Blueprint $table) {
                if (Schema::hasColumn('tenant_profiles', 'jenis_kelamin')) {
                    $table->dropColumn('jenis_kelamin');
                }
            });
        }
    }
};
