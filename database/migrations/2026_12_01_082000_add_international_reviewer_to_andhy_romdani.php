<?php

use App\Models\Dosen;
use Database\Seeders\DosenBiodataSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $dosen = Dosen::where('slug', 'andhy-romdani')->first();

        if (! $dosen) {
            return;
        }

        $preset = DosenBiodataSeeder::profiles()['andhy-romdani'] ?? [];
        $reviewerSection = $preset['bagian_tambahan'][0] ?? null;

        if (! is_array($reviewerSection)) {
            return;
        }

        $bagianTambahan = is_array($dosen->bagian_tambahan) ? $dosen->bagian_tambahan : [];
        $alreadyExists = collect($bagianTambahan)->contains(
            fn (mixed $item): bool => is_array($item) && mb_strtolower((string) ($item['judul'] ?? '')) === 'international reviewer'
        );

        if (! $alreadyExists) {
            $bagianTambahan[] = $reviewerSection;
        }

        $urutanBagian = is_array($dosen->urutan_bagian) ? $dosen->urutan_bagian : [];
        $hasTambahanKey = collect($urutanBagian)->contains(
            fn (mixed $item): bool => is_array($item) && ($item['key'] ?? null) === 'tambahan'
        );

        if (! $hasTambahanKey) {
            $urutanBagian[] = [
                'key' => 'tambahan',
                'judul' => 'International Reviewer',
                'subjudul' => 'Mitra bestari pada jurnal ilmiah internasional bereputasi',
                'tampil' => true,
            ];
        }

        $dosen->forceFill([
            'bagian_tambahan' => array_values($bagianTambahan),
            'urutan_bagian' => array_values($urutanBagian),
        ])->save();
    }

    public function down(): void
    {
        $dosen = Dosen::where('slug', 'andhy-romdani')->first();

        if (! $dosen) {
            return;
        }

        $bagianTambahan = collect(is_array($dosen->bagian_tambahan) ? $dosen->bagian_tambahan : [])
            ->reject(fn (mixed $item): bool => is_array($item) && mb_strtolower((string) ($item['judul'] ?? '')) === 'international reviewer')
            ->values()
            ->all();

        $urutanBagian = collect(is_array($dosen->urutan_bagian) ? $dosen->urutan_bagian : [])
            ->reject(fn (mixed $item): bool => is_array($item) && ($item['key'] ?? null) === 'tambahan')
            ->values()
            ->all();

        $dosen->forceFill([
            'bagian_tambahan' => $bagianTambahan,
            'urutan_bagian' => $urutanBagian,
        ])->save();
    }
};
