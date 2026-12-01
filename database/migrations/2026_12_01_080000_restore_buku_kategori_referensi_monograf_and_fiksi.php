<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('bukus')
            ->where('kategori', 'referensi')
            ->update(['kategori' => 'non-fiksi']);

        DB::table('bukus')
            ->where('kategori', 'monograf')
            ->update(['kategori' => 'fiksi']);
    }

    public function down(): void
    {
        DB::table('bukus')
            ->where('kategori', 'non-fiksi')
            ->update(['kategori' => 'referensi']);

        DB::table('bukus')
            ->where('kategori', 'fiksi')
            ->update(['kategori' => 'monograf']);
    }
};
