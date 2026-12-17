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

        Prestasi::whereIn('judul', [
            'Muhamad Nizar Fauzi Raih Juara 1 Desain Logo Dies Natalis UNSIL 2026 & Juara 2 Desain Plakat UNSIL',
            'Rizal Fahmi Raih Juara 1 Lomba Nasional AutoCAD Competition 2026',
        ])->update(['deskripsi' => null]);
    }
};
