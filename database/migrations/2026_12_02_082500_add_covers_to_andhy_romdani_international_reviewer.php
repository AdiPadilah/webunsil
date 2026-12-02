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

        $presetReviewer = DosenBiodataSeeder::profiles()['andhy-romdani']['bagian_tambahan'][0] ?? null;
        if (! is_array($presetReviewer)) {
            return;
        }

        $coverByTitle = collect($presetReviewer['items'] ?? [])
            ->filter(fn (mixed $item): bool => is_array($item) && filled($item['judul'] ?? null) && filled($item['gambar'] ?? null))
            ->mapWithKeys(fn (array $item): array => [mb_strtolower(trim((string) $item['judul'])) => $item['gambar']])
            ->all();

        $bagianTambahan = is_array($dosen->bagian_tambahan) ? $dosen->bagian_tambahan : [];
        $updated = false;

        foreach ($bagianTambahan as $sectionIndex => $section) {
            if (! is_array($section) || mb_strtolower((string) ($section['judul'] ?? '')) !== 'international reviewer') {
                continue;
            }

            $items = is_array($section['items'] ?? null) ? $section['items'] : [];
            foreach ($items as $itemIndex => $item) {
                if (! is_array($item)) {
                    continue;
                }
                $key = mb_strtolower(trim((string) ($item['judul'] ?? '')));
                if ($key !== '' && isset($coverByTitle[$key]) && empty($item['gambar'])) {
                    $items[$itemIndex]['gambar'] = $coverByTitle[$key];
                    $updated = true;
                }
            }
            $bagianTambahan[$sectionIndex]['items'] = $items;
        }

        if ($updated) {
            $dosen->forceFill(['bagian_tambahan' => array_values($bagianTambahan)])->save();
        }
    }

    public function down(): void
    {
        // Sampul jurnal International Reviewer tidak perlu dihapus saat rollback.
    }
};
