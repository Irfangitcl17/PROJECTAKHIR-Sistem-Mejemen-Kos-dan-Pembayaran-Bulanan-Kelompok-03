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
            DB::statement("ALTER TABLE pembayarans MODIFY COLUMN metode_pembayaran ENUM('transfer', 'tunai', 'qris', 'midtrans') NOT NULL");
        } elseif ($driver === 'pgsql') {
            DB::statement('ALTER TABLE pembayarans DROP CONSTRAINT IF EXISTS pembayarans_metode_pembayaran_check');
            DB::statement("ALTER TABLE pembayarans ADD CONSTRAINT pembayarans_metode_pembayaran_check CHECK (metode_pembayaran IN ('transfer', 'tunai', 'qris', 'midtrans'))");
        } else {
            Schema::table('pembayarans', function (Blueprint $table) {
                $table->string('metode_pembayaran', 30)->change();
            });
        }

        Schema::table('pembayarans', function (Blueprint $table) {
            if (! Schema::hasColumn('pembayarans', 'snap_token')) {
                $table->string('snap_token', 255)->nullable()->after('referensi_gateway');
            }
            if (! Schema::hasColumn('pembayarans', 'gateway_redirect_url')) {
                $table->string('gateway_redirect_url', 500)->nullable()->after('snap_token');
            }
            if (! Schema::hasColumn('pembayarans', 'gateway_status')) {
                $table->string('gateway_status', 50)->nullable()->after('gateway_redirect_url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            foreach (['gateway_status', 'gateway_redirect_url', 'snap_token'] as $col) {
                if (Schema::hasColumn('pembayarans', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        DB::table('pembayarans')
            ->where('metode_pembayaran', 'midtrans')
            ->update(['metode_pembayaran' => 'transfer']);

        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE pembayarans MODIFY COLUMN metode_pembayaran ENUM('transfer', 'tunai', 'qris') NOT NULL");
        } elseif ($driver === 'pgsql') {
            DB::statement('ALTER TABLE pembayarans DROP CONSTRAINT IF EXISTS pembayarans_metode_pembayaran_check');
            DB::statement("ALTER TABLE pembayarans ADD CONSTRAINT pembayarans_metode_pembayaran_check CHECK (metode_pembayaran IN ('transfer', 'tunai', 'qris'))");
        }
    }
};
