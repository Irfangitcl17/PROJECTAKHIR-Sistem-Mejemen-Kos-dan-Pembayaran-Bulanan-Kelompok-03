
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->unsignedBigInteger('dp_hangus')
                ->default(0)
                ->after('nominal_dp');

            $table->timestamp('dibatalkan_at')
                ->nullable()
                ->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'dp_hangus',
                'dibatalkan_at',
            ]);
        });
    }
};
