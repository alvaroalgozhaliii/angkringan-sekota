<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('produk')
            ->where('status', 'tayang')
            ->update(['status' => 'aktif']);

        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE produk MODIFY COLUMN status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE produk MODIFY COLUMN status ENUM('aktif', 'nonaktif', 'tayang') NOT NULL DEFAULT 'tayang'");
        }
    }
};
