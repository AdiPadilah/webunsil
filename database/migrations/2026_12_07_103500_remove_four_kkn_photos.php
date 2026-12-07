<?php

use App\Models\Article;
use App\Models\KknActivity;
use Database\Seeders\ArticleSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $removed = [
            'images/kkn-2026/banner-tema.jpg',
            'images/kkn-2026/zoom-sambutan-lppm.jpg',
            'images/kkn-2026/zoom-sambutan-irani.jpg',
            'images/kkn-2026/zoom-lppm-mc.jpg',
        ];

        KknActivity::query()
            ->get()
            ->each(function (KknActivity $kkn) use ($removed): void {
                $filtered = collect($kkn->photos ?? [])
                    ->reject(function (mixed $item) use ($removed): bool {
                        $path = is_array($item) ? (string) ($item['image'] ?? '') : (string) $item;
                        $clean = ltrim(str_replace('\\', '/', $path), '/');

                        return in_array($clean, $removed, true);
                    })
                    ->values()
                    ->all();

                $kkn->update(['photos' => $filtered]);
            });

        $articleData = ArticleSeeder::kknPeluncuran2026ArticleData();
        Article::query()
            ->where('slug', $articleData['slug'])
            ->update(['content' => $articleData['content']]);
    }

    public function down(): void
    {
        // Biarkan penghapusan 4 foto KKN tetap aman pada rollback parsial.
    }
};
