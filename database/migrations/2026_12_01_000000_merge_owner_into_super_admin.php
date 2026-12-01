<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->where('role', 'owner')
            ->update(['role' => 'super_admin']);

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('pegawai', 'super_admin') NOT NULL DEFAULT 'pegawai'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('owner', 'pegawai', 'super_admin') NOT NULL DEFAULT 'pegawai'");
        }
    }
};
