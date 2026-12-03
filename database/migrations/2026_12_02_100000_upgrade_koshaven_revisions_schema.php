<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::connection()->getDriverName();

        // 1. Update users: role -> owner, petugas, user + kode_pengguna unik
        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS users_role_check');
            DB::statement("ALTER TABLE users ALTER COLUMN role SET DEFAULT 'user'");
        } elseif ($driver === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role VARCHAR(20) NOT NULL DEFAULT 'user'");
        } else {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role', 20)->default('user')->change();
            });
        }

        DB::table('users')->where('role', 'admin')->update(['role' => 'owner']);
        DB::table('users')->where('role', 'penghuni')->update(['role' => 'user']);

        if ($driver === 'pgsql') {
            DB::statement("ALTER TABLE users ADD CONSTRAINT users_role_check CHECK (role IN ('owner', 'petugas', 'user'))");
        }

        if (! Schema::hasColumn('users', 'kode_pengguna')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('kode_pengguna', 30)->nullable()->unique()->after('id');
            });

            // Isi kode_pengguna untuk user yang sudah ada
            $users = DB::table('users')->orderBy('id')->get();
            foreach ($users as $u) {
                $prefix = match ($u->role) {
                    'owner' => 'OWN',
                    'petugas' => 'PTG',
                    default => 'USR',
                };
                DB::table('users')
                    ->where('id', $u->id)
                    ->update(['kode_pengguna' => $prefix . '-' . str_pad((string) $u->id, 4, '0', STR_PAD_LEFT)]);
            }
        }

        // 2. Update bookings: siklus_tagihan + konfirmasi penempatan setelah DP
        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'siklus_tagihan')) {
                $table->string('siklus_tagihan', 30)->default('bulanan')->after('kebijakan_dp');
            }
            if (! Schema::hasColumn('bookings', 'jam_kedatangan')) {
                $table->string('jam_kedatangan', 20)->nullable()->after('tanggal_masuk');
            }
            if (! Schema::hasColumn('bookings', 'catatan_penempatan')) {
                $table->text('catatan_penempatan')->nullable()->after('jam_kedatangan');
            }
            if (! Schema::hasColumn('bookings', 'penempatan_dikonfirmasi_at')) {
                $table->timestamp('penempatan_dikonfirmasi_at')->nullable()->after('catatan_penempatan');
            }
        });

        // 3. Update contracts: dukung per_6_bulan
        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE contracts DROP CONSTRAINT IF EXISTS contracts_siklus_tagihan_check');
            DB::statement("ALTER TABLE contracts ADD CONSTRAINT contracts_siklus_tagihan_check CHECK (siklus_tagihan IN ('bulanan', 'per_3_bulan', 'per_6_bulan', 'tahunan'))");
        } elseif ($driver === 'mysql') {
            DB::statement("ALTER TABLE contracts MODIFY siklus_tagihan ENUM('bulanan', 'per_3_bulan', 'per_6_bulan', 'tahunan') NOT NULL DEFAULT 'bulanan'");
        } else {
            Schema::table('contracts', function (Blueprint $table) {
                $table->string('siklus_tagihan', 30)->default('bulanan')->change();
            });
        }

        // 4. Update complaints: kamar_id nullable agar keluhan dapur/fasilitas umum bisa dikirim
        Schema::table('complaints', function (Blueprint $table) {
            $table->unsignedBigInteger('kamar_id')->nullable()->change();
        });

        // 5. Tabel Pengajuan Pemberhentian Ngekos (User -> Petugas/Owner)
        if (! Schema::hasTable('termination_requests')) {
            Schema::create('termination_requests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
                $table->foreignId('kamar_id')->constrained('kamars')->cascadeOnDelete();
                $table->date('tanggal_keluar_rencana');
                $table->text('alasan');
                $table->string('status', 30)->default('menunggu')->index();
                $table->foreignId('ditinjau_oleh')->nullable()->constrained('users')->nullOnDelete();
                $table->text('catatan_petugas')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
            });
        }

        // 6. Tabel Peninjauan Penghuni Tidak Menempati (Petugas)
        if (! Schema::hasTable('occupancy_reviews')) {
            Schema::create('occupancy_reviews', function (Blueprint $table) {
                $table->id();
                $table->foreignId('booking_id')->nullable()->constrained('bookings')->nullOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('kamar_id')->constrained('kamars')->cascadeOnDelete();
                $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('jenis_temuan', 50)->default('tidak_menempati_kamar');
                $table->string('status_tinjauan', 30)->default('perlu_tinjauan')->index();
                $table->text('hasil_tinjauan')->nullable();
                $table->text('tindakan')->nullable();
                $table->date('tanggal_tinjauan');
                $table->timestamps();
            });
        }

        // 7. Tabel Monitoring Dapur & Gas (Petugas -> Dapur Bersama)
        if (! Schema::hasTable('dapur_logs')) {
            Schema::create('dapur_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('dicatat_oleh')->constrained('users')->cascadeOnDelete();
                $table->string('area', 100)->default('Dapur Bersama');
                $table->string('status_gas', 30)->default('tersedia'); // tersedia, menipis, habis
                $table->string('status_kompor', 30)->default('baik'); // baik, perlu_dibersihkan, perlu_perbaikan
                $table->string('status_kebersihan', 30)->default('bersih'); // bersih, cukup, perlu_dibersihkan
                $table->unsignedInteger('stok_galon')->nullable();
                $table->text('catatan')->nullable();
                $table->boolean('perlu_tindakan')->default(false);
                $table->timestamps();
            });
        }

        // 8. Tabel Tugas Operasional Petugas (Penjaga, Pembersih, Pengelola)
        if (! Schema::hasTable('petugas_tasks')) {
            Schema::create('petugas_tasks', function (Blueprint $table) {
                $table->id();
                $table->foreignId('petugas_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('kamar_id')->nullable()->constrained('kamars')->nullOnDelete();
                $table->string('peran_tugas', 30)->default('pembersih'); // penjaga, pembersih, pengelola
                $table->string('judul', 150);
                $table->text('deskripsi')->nullable();
                $table->string('status', 30)->default('terjadwal')->index(); // terjadwal, dikerjakan, selesai
                $table->date('tanggal_tugas');
                $table->text('catatan_hasil')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('petugas_tasks');
        Schema::dropIfExists('dapur_logs');
        Schema::dropIfExists('occupancy_reviews');
        Schema::dropIfExists('termination_requests');

        Schema::table('bookings', function (Blueprint $table) {
            foreach (['siklus_tagihan', 'jam_kedatangan', 'catatan_penempatan', 'penempatan_dikonfirmasi_at'] as $col) {
                if (Schema::hasColumn('bookings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        if (Schema::hasColumn('users', 'kode_pengguna')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique(['kode_pengguna']);
                $table->dropColumn('kode_pengguna');
            });
        }
    }
};
