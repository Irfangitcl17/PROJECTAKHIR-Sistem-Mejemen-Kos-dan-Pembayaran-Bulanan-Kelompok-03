<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('bookings', 'durasi_sewa_bulan')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->unsignedSmallInteger('durasi_sewa_bulan')
                    ->default(1)
                    ->after('tanggal_masuk');
            });
        }

        if (!Schema::hasColumn('bookings', 'skema_pembayaran')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->string('skema_pembayaran', 20)
                    ->default('bulanan')
                    ->after('durasi_sewa_bulan');
            });
        }

        if (!Schema::hasColumn('contracts', 'durasi_bulan')) {
            Schema::table('contracts', function (Blueprint $table) {
                $table->unsignedSmallInteger('durasi_bulan')
                    ->default(1)
                    ->after('harga_sewa');
            });
        }

        if (!Schema::hasColumn('contracts', 'skema_pembayaran')) {
            Schema::table('contracts', function (Blueprint $table) {
                $table->string('skema_pembayaran', 20)
                    ->default('bulanan')
                    ->after('durasi_bulan');
            });
        }
    }

    public function down(): void
    {
        foreach (['skema_pembayaran', 'durasi_bulan'] as $column) {
            if (Schema::hasColumn('contracts', $column)) {
                Schema::table('contracts', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }

        foreach (['skema_pembayaran', 'durasi_sewa_bulan'] as $column) {
            if (Schema::hasColumn('bookings', $column)) {
                Schema::table('bookings', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }
    }
};
