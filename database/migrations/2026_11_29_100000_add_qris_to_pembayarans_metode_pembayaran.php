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
            DB::statement("ALTER TABLE pembayarans MODIFY COLUMN metode_pembayaran ENUM('transfer', 'tunai', 'qris') NOT NULL");
        } elseif ($driver === 'pgsql') {
            DB::statement('ALTER TABLE pembayarans DROP CONSTRAINT IF EXISTS pembayarans_metode_pembayaran_check');
            DB::statement("ALTER TABLE pembayarans ADD CONSTRAINT pembayarans_metode_pembayaran_check CHECK (metode_pembayaran IN ('transfer', 'tunai', 'qris'))");
        } else {
            Schema::table('pembayarans', function (Blueprint $table) {
                $table->enum('metode_pembayaran', [
                    'transfer',
                    'tunai',
                    'qris',
                ])->change();
            });
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        DB::table('pembayarans')
            ->where('metode_pembayaran', 'qris')
            ->update(['metode_pembayaran' => 'transfer']);

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE pembayarans MODIFY COLUMN metode_pembayaran ENUM('transfer', 'tunai') NOT NULL");
        } elseif ($driver === 'pgsql') {
            DB::statement('ALTER TABLE pembayarans DROP CONSTRAINT IF EXISTS pembayarans_metode_pembayaran_check');
            DB::statement("ALTER TABLE pembayarans ADD CONSTRAINT pembayarans_metode_pembayaran_check CHECK (metode_pembayaran IN ('transfer', 'tunai'))");
        } else {
            Schema::table('pembayarans', function (Blueprint $table) {
                $table->enum('metode_pembayaran', [
                    'transfer',
                    'tunai',
                ])->change();
            });
        }
    }
};
