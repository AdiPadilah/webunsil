<?php

use App\Models\Prestasi;
use Database\Seeders\PrestasiSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('prestasis')) {
            return;
        }

        (new PrestasiSeeder())->run();
    }

    public function down(): void
    {
        if (! Schema::hasTable('prestasis')) {
            return;
        }

        Prestasi::where('judul', 'Tim “YATRA LAH YA” Raih Juara Harapan 2 National Tidar Paper Competition 2025')
            ->update(['deskripsi' => null]);
    }
};
