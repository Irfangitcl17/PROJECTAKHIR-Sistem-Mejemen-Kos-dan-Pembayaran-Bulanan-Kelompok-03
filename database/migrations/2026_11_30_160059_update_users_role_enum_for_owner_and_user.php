<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Mengubah role lama menjadi role baru tanpa menghapus data pengguna.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        // MySQL: izinkan role lama dan baru sementara.
        if ($driver === 'mysql') {
            DB::statement("
                ALTER TABLE users
                MODIFY role ENUM(
                    'admin',
                    'owner',
                    'petugas',
                    'penghuni',
                    'user'
                ) NOT NULL DEFAULT 'penghuni'
            ");
        }

        // PostgreSQL: lepaskan constraint lama agar konversi role diizinkan.
        if ($driver === 'pgsql') {
            DB::statement(
                'ALTER TABLE users DROP CONSTRAINT IF EXISTS users_role_check'
            );
        }

        // Konversi akun lama.
        DB::table('users')
            ->where('role', 'admin')
            ->update(['role' => 'owner']);

        DB::table('users')
            ->where('role', 'penghuni')
            ->update(['role' => 'user']);

        // MySQL: tetapkan daftar role final.
        if ($driver === 'mysql') {
            DB::statement("
                ALTER TABLE users
                MODIFY role ENUM(
                    'owner',
                    'petugas',
                    'user'
                ) NOT NULL DEFAULT 'user'
            ");
        }

        // PostgreSQL: pasang constraint dengan daftar role final.
        if ($driver === 'pgsql') {
            DB::statement("
                ALTER TABLE users
                ADD CONSTRAINT users_role_check
                CHECK (role IN ('owner', 'petugas', 'user'))
            ");
        }
    }

    /**
     * Mengembalikan role ke nama sebelumnya.
     */
    public function down(): void
    {
        $driver = DB::getDriverName();

        // MySQL: izinkan role sebelum proses rollback.
        if ($driver === 'mysql') {
            DB::statement("
                ALTER TABLE users
                MODIFY role ENUM(
                    'owner',
                    'admin',
                    'petugas',
                    'user',
                    'penghuni'
                ) NOT NULL DEFAULT 'user'
            ");
        }

        // PostgreSQL: lepaskan constraint final sebelum rollback role.
        if ($driver === 'pgsql') {
            DB::statement(
                'ALTER TABLE users DROP CONSTRAINT IF EXISTS users_role_check'
            );
        }

        // Kembalikan nama role.
        DB::table('users')
            ->where('role', 'owner')
            ->update(['role' => 'admin']);

        DB::table('users')
            ->where('role', 'user')
            ->update(['role' => 'penghuni']);

        // MySQL: tetapkan daftar role lama.
        if ($driver === 'mysql') {
            DB::statement("
                ALTER TABLE users
                MODIFY role ENUM(
                    'admin',
                    'petugas',
                    'penghuni'
                ) NOT NULL DEFAULT 'penghuni'
            ");
        }

        // PostgreSQL: pasang kembali constraint role lama.
        if ($driver === 'pgsql') {
            DB::statement("
                ALTER TABLE users
                ADD CONSTRAINT users_role_check
                CHECK (role IN ('admin', 'petugas', 'penghuni'))
            ");
        }
    }
};