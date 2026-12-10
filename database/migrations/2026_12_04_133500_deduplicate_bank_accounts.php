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

        $seen = [];
        $duplicateIds = [];

        $rows = DB::table('bank_accounts')
            ->select(['id', 'nama_bank', 'nomor_rekening'])
            ->orderBy('id')
            ->get();

        foreach ($rows as $row) {
            $key = strtoupper(trim((string) $row->nama_bank)) . '|' . trim((string) $row->nomor_rekening);

            if (isset($seen[$key])) {
                $duplicateIds[] = $row->id;
            } else {
                $seen[$key] = true;
            }
        }

        if ($duplicateIds !== []) {
            DB::table('bank_accounts')
                ->whereIn('id', $duplicateIds)
                ->delete();
        }
    }

    public function down(): void
    {
        // Tidak perlu mengembalikan baris duplikat.
    }
};
