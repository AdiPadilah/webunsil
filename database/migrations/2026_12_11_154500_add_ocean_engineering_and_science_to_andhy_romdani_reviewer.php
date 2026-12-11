<?php

use App\Models\Dosen;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $dosen = Dosen::where('slug', 'andhy-romdani')->first();
        if (! $dosen) {
            return;
        }

        $targetTitle = 'Journal of Ocean Engineering and Science';
        $targetImage = 'images/jurnal/ocean_engineering_and_science.jpg';

        $bagianTambahan = is_array($dosen->bagian_tambahan) ? $dosen->bagian_tambahan : [];
        $updated = false;

        foreach ($bagianTambahan as $sectionIndex => $section) {
            if (! is_array($section) || mb_strtolower((string) ($section['judul'] ?? '')) !== 'international reviewer') {
                continue;
            }

            $items = is_array($section['items'] ?? null) ? $section['items'] : [];
            $existingIndex = collect($items)->search(
                fn (mixed $item): bool => is_array($item) && mb_strtolower(trim((string) ($item['judul'] ?? ''))) === mb_strtolower($targetTitle)
            );

            if ($existingIndex === false) {
                $items[] = [
                    'judul' => $targetTitle,
                    'gambar' => $targetImage,
                ];
                $bagianTambahan[$sectionIndex]['items'] = array_values($items);
                $updated = true;
            } elseif (empty($items[$existingIndex]['gambar'])) {
                $items[$existingIndex]['gambar'] = $targetImage;
                $bagianTambahan[$sectionIndex]['items'] = array_values($items);
                $updated = true;
            }
        }

        if ($updated) {
            $dosen->forceFill(['bagian_tambahan' => array_values($bagianTambahan)])->save();
        }
    }

    public function down(): void
    {
        $dosen = Dosen::where('slug', 'andhy-romdani')->first();
        if (! $dosen) {
            return;
        }

        $bagianTambahan = is_array($dosen->bagian_tambahan) ? $dosen->bagian_tambahan : [];
        $updated = false;

        foreach ($bagianTambahan as $sectionIndex => $section) {
            if (! is_array($section) || mb_strtolower((string) ($section['judul'] ?? '')) !== 'international reviewer') {
                continue;
            }

            $items = is_array($section['items'] ?? null) ? $section['items'] : [];
            $filtered = array_values(array_filter(
                $items,
                fn (mixed $item): bool => ! is_array($item) || mb_strtolower(trim((string) ($item['judul'] ?? ''))) !== 'journal of ocean engineering and science'
            ));

            if (count($filtered) !== count($items)) {
                $bagianTambahan[$sectionIndex]['items'] = $filtered;
                $updated = true;
            }
        }

        if ($updated) {
            $dosen->forceFill(['bagian_tambahan' => array_values($bagianTambahan)])->save();
        }
    }
};
