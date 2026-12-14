<?php

declare(strict_types=1);

use App\Models\Dosen;
use Database\Seeders\DosenBiodataSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $profile = DosenBiodataSeeder::profiles()['hidayanto'] ?? null;
        if (! is_array($profile)) {
            return;
        }

        $dosen = Dosen::query()->where('slug', 'hidayanto')->first();
        if (! $dosen) {
            return;
        }

        $dosen->forceFill([
            'bagian_tambahan' => $profile['bagian_tambahan'] ?? [],
            'urutan_bagian' => $profile['urutan_bagian'] ?? [],
            'pengalaman_kerja' => $profile['pengalaman_kerja'] ?? [],
        ])->save();
    }

    public function down(): void
    {
        $dosen = Dosen::query()->where('slug', 'hidayanto')->first();
        if (! $dosen) {
            return;
        }

        $dosen->forceFill([
            'bagian_tambahan' => null,
            'urutan_bagian' => null,
        ])->save();
    }
};
