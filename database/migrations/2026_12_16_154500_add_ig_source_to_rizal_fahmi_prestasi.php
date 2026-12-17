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

        Prestasi::where('judul', 'Rizal Fahmi Raih Juara 1 Lomba Nasional AutoCAD Competition 2026')
            ->update([
                'label_meta' => 'Lomba Nasional • 9 Juli 2026',
                'penyelenggara' => 'Program Studi Teknik Sipil, Institut Teknologi dan Bisnis Riau Pesisir',
                'link_url' => null,
            ]);
    }
};
