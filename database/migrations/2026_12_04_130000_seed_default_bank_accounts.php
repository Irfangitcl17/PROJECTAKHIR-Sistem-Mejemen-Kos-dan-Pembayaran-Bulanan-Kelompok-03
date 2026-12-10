<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('bank_accounts')) {
            return;
        }

        $hasActiveAccount = DB::table('bank_accounts')
            ->where('is_aktif', true)
            ->exists();

        if ($hasActiveAccount) {
            return;
        }

        $now = now();

        $defaults = [
            [
                'nama_bank' => 'BCA',
                'nomor_rekening' => '1234567890',
                'atas_nama' => 'KosHaven - Hunian Nyaman',
                'is_aktif' => true,
            ],
            [
                'nama_bank' => 'BRI',
                'nomor_rekening' => '0987654321',
                'atas_nama' => 'KosHaven - Hunian Nyaman',
                'is_aktif' => true,
            ],
        ];

        foreach ($defaults as $account) {
            $exists = DB::table('bank_accounts')
                ->where('nomor_rekening', $account['nomor_rekening'])
                ->exists();

            if ($exists) {
                DB::table('bank_accounts')
                    ->where('nomor_rekening', $account['nomor_rekening'])
                    ->update([
                        'nama_bank' => $account['nama_bank'],
                        'atas_nama' => $account['atas_nama'],
                        'is_aktif' => true,
                        'updated_at' => $now,
                    ]);
            } else {
                DB::table('bank_accounts')->insert([
                    'nama_bank' => $account['nama_bank'],
                    'nomor_rekening' => $account['nomor_rekening'],
                    'atas_nama' => $account['atas_nama'],
                    'is_aktif' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        // Biarkan data rekening tetap aman saat rollback.
    }
};
