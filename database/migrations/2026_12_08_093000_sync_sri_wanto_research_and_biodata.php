<?php

use App\Models\Dosen;
use Database\Seeders\DosenBiodataSeeder;
use Database\Seeders\PenelitianSeeder;
use Database\Seeders\PengabdianSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        if (app()->runningUnitTests() && ! Dosen::query()->where('slug', 'sri-wanto')->exists()) {
            return;
        }

        (new PenelitianSeeder())->run();
        (new PengabdianSeeder())->run();

        $profile = DosenBiodataSeeder::profiles()['sri-wanto'] ?? null;
        if (! is_array($profile)) {
            return;
        }

        $dosen = Dosen::query()->where('slug', 'sri-wanto')->first();
        if (! $dosen) {
            return;
        }

        $dosen->forceFill([
            'sinkron_penelitian' => (bool) ($profile['sinkron_penelitian'] ?? true),
            'sinkron_pengabdian' => (bool) ($profile['sinkron_pengabdian'] ?? true),
            'kata_kunci_riset' => $profile['kata_kunci_riset'] ?? [],
            'tautan_riset' => $profile['tautan_riset'] ?? [],
            'ringkasan_statistik' => $profile['ringkasan_statistik'] ?? [],
            'publikasi' => $profile['publikasi'] ?? [],
            'urutan_bagian' => $profile['urutan_bagian'] ?? [],
        ])->save();
    }

    public function down(): void
    {
        $dosen = Dosen::query()->where('slug', 'sri-wanto')->first();
        if (! $dosen) {
            return;
        }

        $dosen->forceFill([
            'sinkron_penelitian' => false,
            'sinkron_pengabdian' => false,
            'kata_kunci_riset' => null,
        ])->save();
    }
};
