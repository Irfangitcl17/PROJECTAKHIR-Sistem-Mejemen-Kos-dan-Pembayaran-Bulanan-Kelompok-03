<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            if (! Schema::hasColumn('pembayarans', 'bukti_data')) {
                $table->longText('bukti_data')->nullable()->after('bukti_pembayaran');
            }

            if (! Schema::hasColumn('pembayarans', 'bukti_mime')) {
                $table->string('bukti_mime', 100)->nullable()->after('bukti_data');
            }

            if (! Schema::hasColumn('pembayarans', 'bukti_nama')) {
                $table->string('bukti_nama', 255)->nullable()->after('bukti_mime');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['bukti_data', 'bukti_mime', 'bukti_nama'],
                fn (string $col) => Schema::hasColumn('pembayarans', $col)
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
