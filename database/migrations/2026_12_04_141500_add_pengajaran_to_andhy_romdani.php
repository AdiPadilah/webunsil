<?php

use App\Models\Dosen;
use Database\Seeders\DosenBiodataSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $profile = DosenBiodataSeeder::profiles()['andhy-romdani'] ?? null;
        $dosen = Dosen::where('slug', 'andhy-romdani')->first();

        if (! $dosen || ! is_array($profile)) {
            return;
        }

        $dosen->forceFill([
            'pengajaran' => $profile['pengajaran'],
            'urutan_bagian' => $profile['urutan_bagian'],
        ])->save();
    }

    public function down(): void
    {
        // Daftar mata kuliah yang diampu tetap dipertahankan saat rollback.
    }
};
