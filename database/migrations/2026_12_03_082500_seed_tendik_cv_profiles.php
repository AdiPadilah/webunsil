<?php

use App\Models\TenagaKependidikan;
use Database\Seeders\TenagaKependidikanSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('tenaga_kependidikans') || ! Schema::hasColumn('tenaga_kependidikans', 'slug')) {
            return;
        }

        foreach (TenagaKependidikanSeeder::profiles() as $row) {
            TenagaKependidikan::updateOrCreate(
                ['slug' => $row['slug']],
                $row,
            );
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tenaga_kependidikans') && Schema::hasColumn('tenaga_kependidikans', 'slug')) {
            TenagaKependidikan::whereIn('slug', ['tazkiatunafs-sholihah', 'cucu-saepudin'])->delete();
        }
    }
};
