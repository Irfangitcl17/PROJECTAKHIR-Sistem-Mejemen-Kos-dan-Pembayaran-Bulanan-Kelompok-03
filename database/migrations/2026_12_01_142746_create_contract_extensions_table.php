
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('contract_extensions', function (Blueprint $table) {
            $table->id();

            // Kontrak yang ingin diperpanjang
            $table->foreignId('contract_id')
                ->constrained('contracts')
                ->cascadeOnDelete();

            // Penghuni yang mengajukan
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Admin yang memproses pengajuan
            $table->foreignId('diproses_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Riwayat tanggal kontrak
            $table->date('tanggal_akhir_sebelumnya');
            $table->date('tanggal_akhir_diajukan');

            // Durasi perpanjangan dalam bulan
            $table->unsignedSmallInteger('durasi_bulan');

            // Harga sewa baru jika ada penyesuaian
            $table->unsignedBigInteger('harga_sewa_baru')->nullable();

            // Catatan dari penghuni dan Admin
            $table->text('catatan_penghuni')->nullable();
            $table->text('catatan_admin')->nullable();

            // Status pengajuan
            $table->string('status', 30)
                ->default('menunggu')
                ->index();

            // Waktu keputusan Admin
            $table->timestamp('diproses_at')->nullable();

            $table->timestamps();

            // Mempermudah pencarian riwayat perpanjangan kontrak
            $table->index(['contract_id', 'status']);
            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('contract_extensions');
    }
};
