<?php

use App\Models\Article;
use App\Models\Mitra;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $slugs = [
            'dosen-penguji-eksternal-seminar-hasil-disertasi-uns-2026',
            'seminar-internasional-indonesia-taiwan-2026',
            'workshop-penulisan-artikel-jurnal-internasional-q1-pasti-2026',
        ];

        Article::query()
            ->whereIn('slug', $slugs)
            ->get()
            ->each(function (Article $article): void {
                $cleaned = preg_replace(
                    '/<div class="p-3 text-xs text-slate-600 bg-slate-50 border-t border-slate-100 leading-relaxed">.*?<\/div>/s',
                    '',
                    (string) $article->content
                );

                if (is_string($cleaned) && $cleaned !== $article->content) {
                    $article->update(['content' => $cleaned]);
                }
            });

        foreach ([Mitra::defaultPksSeedData(), Mitra::defaultSidangS3UnsSeedData()] as $seed) {
            Mitra::query()
                ->where('nama', $seed['nama'])
                ->get()
                ->each(function (Mitra $mitra): void {
                    $cleanedGallery = collect($mitra->galeri ?? [])
                        ->map(fn (mixed $item): mixed => is_array($item) ? array_merge($item, ['caption' => '']) : $item)
                        ->values()
                        ->all();

                    $mitra->update(['galeri' => $cleanedGallery]);
                });
        }
    }

    public function down(): void
    {
        // Pembersihan caption foto dokumentasi tidak perlu dikembalikan pada rollback parsial.
    }
};
