<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_kebersihans', function (Blueprint $table) {
            $table->id();

            // Petugas yang bertanggung jawab
            $table->foreignId('petugas_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Owner yang membuat jadwal
            $table->foreignId('dibuat_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Kamar bersifat opsional karena jadwal bisa untuk area bersama
            $table->foreignId('kamar_id')
                ->nullable()
                ->constrained('kamars')
                ->nullOnDelete();

            $table->string('judul', 150);
            $table->string('area', 100);
            $table->text('instruksi')->nullable();

            $table->date('tanggal');
            $table->time('waktu_mulai')->nullable();
            $table->time('waktu_selesai')->nullable();

            $table->enum('status', [
                'dijadwalkan',
                'dikerjakan',
                'selesai',
                'dibatalkan',
            ])->default('dijadwalkan');

            $table->text('catatan_petugas')->nullable();
            $table->timestamp('diselesaikan_pada')->nullable();

            $table->timestamps();

            $table->index(['tanggal', 'status']);
            $table->index('petugas_id');
        });

        Schema::create('checklist_kebersihans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('jadwal_kebersihan_id')
                ->constrained('jadwal_kebersihans')
                ->cascadeOnDelete();

            $table->string('nama_tugas', 150);
            $table->boolean('selesai')->default(false);
            $table->text('catatan')->nullable();
            $table->timestamp('diselesaikan_pada')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('checklist_kebersihans');
        Schema::dropIfExists('jadwal_kebersihans');
    }
};
