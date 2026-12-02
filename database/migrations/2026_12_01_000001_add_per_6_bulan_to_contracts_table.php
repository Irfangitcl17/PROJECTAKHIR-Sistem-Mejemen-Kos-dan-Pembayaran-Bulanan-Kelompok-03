
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement("
                ALTER TABLE contracts
                MODIFY siklus_tagihan
                ENUM('bulanan', 'per_3_bulan', 'per_6_bulan', 'tahunan')
                NOT NULL DEFAULT 'bulanan'
            ");

            return;
        }

        if ($driver === 'pgsql') {
            DB::statement("
                ALTER TABLE contracts
                DROP CONSTRAINT IF EXISTS contracts_siklus_tagihan_check
            ");

            DB::statement("
                ALTER TABLE contracts
                ADD CONSTRAINT contracts_siklus_tagihan_check
                CHECK (
                    siklus_tagihan IN (
                        'bulanan',
                        'per_3_bulan',
                        'per_6_bulan',
                        'tahunan'
                    )
                )
            ");
        }
    }

    public function down(): void
    {
        $driver = DB::connection()->getDriverName();

        // Ubah data 6 bulan menjadi bulanan sebelum
        // mengembalikan enum ke pilihan sebelumnya.
        if ($driver === 'mysql') {
            DB::table('contracts')
                ->where('siklus_tagihan', 'per_6_bulan')
                ->update(['siklus_tagihan' => 'bulanan']);

            DB::statement("
                ALTER TABLE contracts
                MODIFY siklus_tagihan
                ENUM('bulanan', 'per_3_bulan', 'tahunan')
                NOT NULL DEFAULT 'bulanan'
            ");

            return;
        }

        if ($driver === 'pgsql') {
            DB::table('contracts')
                ->where('siklus_tagihan', 'per_6_bulan')
                ->update(['siklus_tagihan' => 'bulanan']);

            DB::statement("
                ALTER TABLE contracts
                DROP CONSTRAINT IF EXISTS contracts_siklus_tagihan_check
            ");

            DB::statement("
                ALTER TABLE contracts
                ADD CONSTRAINT contracts_siklus_tagihan_check
                CHECK (
                    siklus_tagihan IN (
                        'bulanan',
                        'per_3_bulan',
                        'tahunan'
                    )
                )
            ");
        }
    }
};
