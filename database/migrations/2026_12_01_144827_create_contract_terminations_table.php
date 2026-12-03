
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contract_terminations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('contract_id')
                ->constrained('contracts')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('diproses_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->date('tanggal_pengajuan_keluar');

            $table->text('alasan_penghentian');

            // Total kewajiban sewa yang dihitung ketika pengajuan dibuat.
            $table->unsignedBigInteger('total_kewajiban_sewa')
                ->default(0);

            // Pembayaran yang sudah diverifikasi.
            $table->unsignedBigInteger('total_sudah_dibayar')
                ->default(0);

            // Sisa kewajiban yang harus dibayar.
            $table->unsignedBigInteger('sisa_kewajiban')
                ->default(0);

            $table->text('catatan_admin')->nullable();

            $table->string('status', 30)
                ->default('menunggu')
                ->index();

            $table->timestamp('diproses_at')->nullable();

            $table->timestamp('diselesaikan_at')->nullable();

            $table->timestamps();

            $table->index(['contract_id', 'status']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contract_terminations');
    }
};
