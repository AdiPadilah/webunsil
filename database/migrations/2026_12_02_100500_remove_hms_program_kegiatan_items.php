<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('kemahasiswaan_items')) {
            return;
        }

        DB::table('kemahasiswaan_items')
            ->where('bagian', 'hms')
            ->delete();
    }

    public function down(): void
    {
        // Non-destructive cleanup for removed HMS section
    }
};
