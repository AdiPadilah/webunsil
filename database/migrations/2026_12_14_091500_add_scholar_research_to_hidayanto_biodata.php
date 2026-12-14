<?php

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
            'sinkron_penelitian' => (bool) ($profile['sinkron_penelitian'] ?? true),
            'sinkron_pengabdian' => (bool) ($profile['sinkron_pengabdian'] ?? true),
            'kata_kunci_riset' => $profile['kata_kunci_riset'] ?? [],
            'tautan_riset' => $profile['tautan_riset'] ?? [],
            'ringkasan_statistik' => $profile['ringkasan_statistik'] ?? [],
            'fokus_keahlian' => $profile['fokus_keahlian'] ?? [],
            'fokus_label_style' => $profile['fokus_label_style'] ?? 'blue',
            'publikasi' => $profile['publikasi'] ?? [],
            'pengabdian_list' => $profile['pengabdian_list'] ?? [],
        ])->save();
    }

    public function down(): void
    {
        $dosen = Dosen::query()->where('slug', 'hidayanto')->first();
        if (! $dosen) {
            return;
        }

        $dosen->forceFill([
            'kata_kunci_riset' => null,
            'tautan_riset' => null,
            'ringkasan_statistik' => null,
            'fokus_keahlian' => null,
            'fokus_label_style' => null,
            'publikasi' => null,
            'pengabdian_list' => null,
        ])->save();
    }
};
