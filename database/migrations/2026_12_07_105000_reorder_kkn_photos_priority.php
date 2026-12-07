<?php

use App\Models\Article;
use App\Models\KknActivity;
use Database\Seeders\ArticleSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $priorityOrder = [
            'images/kkn-2026/poster.jpg',
            'images/kkn-2026/foto-bimbingan-1.jpg',
            'images/kkn-2026/foto-bimbingan-2.jpg',
        ];

        KknActivity::query()
            ->where('article_slug', 'peluncuran-kkn-unsil-periode-1-tahun-akademik-2026-2027')
            ->get()
            ->each(function (KknActivity $kkn) use ($priorityOrder): void {
                $sorted = collect($kkn->photos ?? [])
                    ->sortBy(function (mixed $item) use ($priorityOrder): int {
                        $path = is_array($item) ? (string) ($item['image'] ?? '') : (string) $item;
                        $clean = ltrim(str_replace('\\', '/', $path), '/');
                        $idx = array_search($clean, $priorityOrder, true);

                        return $idx === false ? count($priorityOrder) : $idx;
                    })
                    ->values()
                    ->all();

                $kkn->update(['photos' => $sorted]);
            });

        $articleData = ArticleSeeder::kknPeluncuran2026ArticleData();
        Article::query()
            ->where('slug', $articleData['slug'])
            ->update(['content' => $articleData['content']]);
    }

    public function down(): void
    {
        // Biarkan urutan prioritas foto KKN pada rollback parsial.
    }
};
