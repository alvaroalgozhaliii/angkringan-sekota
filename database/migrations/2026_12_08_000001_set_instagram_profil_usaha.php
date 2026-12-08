<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('profil_usaha', 'instagram')) {
            DB::table('profil_usaha')
                ->where('id', 1)
                ->update(['instagram' => '@angkringan_sekota']);
        }
    }

    public function down(): void {}
};
