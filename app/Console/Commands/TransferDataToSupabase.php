<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use Throwable;

class TransferDataToSupabase extends Command
{
    protected $signature = 'db:transfer-to-supabase
                            {--execute : Benar-benar menjalankan pemindahan data}';

    protected $description = 'Memindahkan data bisnis MySQL ke Supabase PostgreSQL';

    /**
     * Urutan tabel mengikuti ketergantungan foreign key.
     */
    private array $tables = [
        'users',
        'facilities',
        'kamars',
        'bookings',
        'contracts',
        'tagihans',
        'facility_kamar',
        'complaints',
        'announcements',
        'expenses',
        'tenant_profiles',
        'invoice_items',
        'security_deposits',
        'pembayarans',
    ];

    public function handle(): int
    {
        $source = 'mysql';
        $target = 'pgsql_target';

        $this->info('==========================================');
        $this->info('   MYSQL TO SUPABASE DATA TRANSFER');
        $this->info('==========================================');

        try {
            // Pastikan kedua koneksi tersedia.
            DB::connection($source)->getPdo();
            DB::connection($target)->getPdo();

            $this->info('Koneksi MySQL dan Supabase berhasil.');

            $this->newLine();
            $this->info('Memeriksa struktur dan isi tabel...');

            $plans = [];

            foreach ($this->tables as $table) {
                if (!Schema::connection($source)->hasTable($table)) {
                    throw new \RuntimeException(
                        "Tabel sumber tidak ditemukan: {$table}"
                    );
                }

                if (!Schema::connection($target)->hasTable($table)) {
                    throw new \RuntimeException(
                        "Tabel tujuan tidak ditemukan: {$table}"
                    );
                }

                $sourceColumns = Schema::connection($source)
                    ->getColumnListing($table);

                $targetColumns = Schema::connection($target)
                    ->getColumnListing($table);

                $missing = array_diff($sourceColumns, $targetColumns);

                if (!empty($missing)) {
                    throw new \RuntimeException(
                        "Kolom tabel {$table} tidak tersedia di Supabase: "
                        . implode(', ', $missing)
                    );
                }

                $sourceCount = DB::connection($source)
                    ->table($table)
                    ->count();

                $targetCount = DB::connection($target)
                    ->table($table)
                    ->count();

                // Tidak boleh menimpa atau menggandakan data tujuan.
                if ($targetCount > 0) {
                    throw new \RuntimeException(
                        "Tabel Supabase {$table} sudah berisi "
                        . "{$targetCount} baris. Transfer dibatalkan "
                        . "untuk mencegah duplikasi."
                    );
                }

                $plans[$table] = [
                    'source' => $sourceCount,
                    'target' => $targetCount,
                    'columns' => $sourceColumns,
                ];

                $this->line(
                    sprintf(
                        '%-25s MySQL: %5d | Supabase: %5d',
                        $table,
                        $sourceCount,
                        $targetCount
                    )
                );
            }

            $this->newLine();

            $total = array_sum(
                array_column($plans, 'source')
            );

            $this->info("Total data yang akan dipindahkan: {$total} baris.");

            // Mode pemeriksaan saja.
            if (!$this->option('execute')) {
                $this->newLine();

                $this->warn(
                    'MODE PEMERIKSAAN: belum ada data yang dipindahkan.'
                );

                $this->info(
                    'Jika pemeriksaan sudah benar, jalankan perintah '
                    . 'dengan opsi --execute.'
                );

                return self::SUCCESS;
            }

            if (!$this->confirm(
                'Lanjutkan pemindahan data ke Supabase?',
                false
            )) {
                $this->warn('Transfer dibatalkan.');
                return self::SUCCESS;
            }

            $this->newLine();
            $this->info('Memulai pemindahan data...');

            DB::connection($target)->transaction(function () use (
                $source,
                $target,
                $plans
            ) {
                foreach ($this->tables as $table) {
                    $this->info("Memindahkan tabel: {$table}");

                    $sourceColumns = $plans[$table]['columns'];

                    $targetMetadata = DB::connection($target)
                        ->select(
                            "SELECT column_name, data_type
                             FROM information_schema.columns
                             WHERE table_schema = 'public'
                             AND table_name = ?",
                            [$table]
                        );

                    $targetTypes = [];

                    foreach ($targetMetadata as $column) {
                        $targetTypes[$column->column_name] =
                            $column->data_type;
                    }

                    $inserted = 0;

                    DB::connection($source)
                        ->table($table)
                        ->orderBy(
                            in_array('id', $sourceColumns, true)
                                ? 'id'
                                : $sourceColumns[0]
                        )
                        ->chunk(500, function ($rows) use (
                            $target,
                            $table,
                            $sourceColumns,
                            $targetTypes,
                            &$inserted
                        ) {
                            $batch = [];

                            foreach ($rows as $row) {
                                $record = [];

                                foreach ($sourceColumns as $column) {
                                    $value = $row->{$column};

                                    // Konversi 0/1 MySQL menjadi boolean
                                    // PostgreSQL jika kolom tujuan boolean.
                                    if (
                                        ($targetTypes[$column] ?? null)
                                            === 'boolean'
                                        && $value !== null
                                    ) {
                                        $value = (bool) $value;
                                    }

                                    $record[$column] = $value;
                                }

                                $batch[] = $record;
                            }

                            if (!empty($batch)) {
                                DB::connection($target)
                                    ->table($table)
                                    ->insert($batch);

                                $inserted += count($batch);
                            }
                        });

                    $this->line(
                        "  Berhasil disalin: {$inserted} baris."
                    );
                }

                // Sesuaikan sequence PostgreSQL agar ID berikutnya
                // tidak bertabrakan dengan ID hasil transfer.
                foreach ($this->tables as $table) {
                    $columns = Schema::connection($target)
                        ->getColumnListing($table);

                    if (!in_array('id', $columns, true)) {
                        continue;
                    }

                    $sequence = DB::connection($target)->selectOne(
                        "SELECT pg_get_serial_sequence(?, 'id') AS sequence",
                        ["public.{$table}"]
                    );

                    if (empty($sequence->sequence)) {
                        continue;
                    }

                    $maxId = DB::connection($target)
                        ->table($table)
                        ->max('id');

                    if ($maxId === null) {
                        continue;
                    }

                    DB::connection($target)->statement(
                        "SELECT setval(?::regclass, ?, true)",
                        [$sequence->sequence, $maxId]
                    );
                }
            });

            $this->newLine();
            $this->info('==========================================');
            $this->info('TRANSFER BERHASIL!');
            $this->info('==========================================');

            foreach ($this->tables as $table) {
                $count = DB::connection($target)
                    ->table($table)
                    ->count();

                $this->line("{$table}: {$count} baris");
            }

            return self::SUCCESS;

        } catch (Throwable $e) {
            $this->newLine();

            $this->error('TRANSFER TIDAK DAPAT DILANJUTKAN.');
            $this->error($e->getMessage());

            $this->warn(
                'Jika transfer sudah dimulai, transaksi Supabase '
                . 'akan dibatalkan secara otomatis.'
            );

            return self::FAILURE;
        }
    }
}
