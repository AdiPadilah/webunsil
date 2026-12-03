<?php

use App\Models\TenagaKependidikan;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('tenaga_kependidikans') || ! Schema::hasColumn('tenaga_kependidikans', 'slug')) {
            return;
        }

        TenagaKependidikan::where('slug', 'cucu-saepudin')->update(['urutan' => 1]);
        TenagaKependidikan::where('slug', 'tazkiatunafs-sholihah')->update(['urutan' => 2]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('tenaga_kependidikans') || ! Schema::hasColumn('tenaga_kependidikans', 'slug')) {
            return;
        }

        TenagaKependidikan::where('slug', 'tazkiatunafs-sholihah')->update(['urutan' => 1]);
        TenagaKependidikan::where('slug', 'cucu-saepudin')->update(['urutan' => 2]);
    }
};
