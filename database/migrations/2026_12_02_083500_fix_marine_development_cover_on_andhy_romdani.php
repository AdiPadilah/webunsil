<?php

use App\Models\Dosen;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $this->swapMarineCover(
            'images/jurnal/springer_marine_development.jpg',
            'images/jurnal/marine_development.png',
        );
    }

    public function down(): void
    {
        $this->swapMarineCover(
            'images/jurnal/marine_development.png',
            'images/jurnal/springer_marine_development.jpg',
        );
    }

    private function swapMarineCover(string $from, string $to): void
    {
        $dosen = Dosen::where('slug', 'andhy-romdani')->first();
        if (! $dosen || ! is_array($dosen->bagian_tambahan)) {
            return;
        }

        $bagianTambahan = $dosen->bagian_tambahan;
        $updated = false;

        foreach ($bagianTambahan as $sectionIndex => $section) {
            if (! is_array($section) || mb_strtolower((string) ($section['judul'] ?? '')) !== 'international reviewer') {
                continue;
            }

            $items = is_array($section['items'] ?? null) ? $section['items'] : [];
            foreach ($items as $itemIndex => $item) {
                if (is_array($item) && ($item['gambar'] ?? null) === $from) {
                    $items[$itemIndex]['gambar'] = $to;
                    $updated = true;
                }
            }
            $bagianTambahan[$sectionIndex]['items'] = $items;
        }

        if ($updated) {
            $dosen->forceFill(['bagian_tambahan' => array_values($bagianTambahan)])->save();
        }
    }
};
