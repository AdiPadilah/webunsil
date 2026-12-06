<?php

use App\Models\Article;
use Database\Seeders\ArticleSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $data = ArticleSeeder::kknPeluncuran2026ArticleData();
        $source = public_path($data['thumbnail']);
        $target = 'articles/kkn-2026-zoom-pelepasan.jpg';

        if (is_file($source)) {
            if (! Storage::disk('public')->exists($target)) {
                Storage::disk('public')->put($target, file_get_contents($source));
            }

            $data['thumbnail'] = $target;
        }

        Article::updateOrCreate(['slug' => $data['slug']], $data);
    }

    public function down(): void
    {
        // Biarkan data berita KKN 2026 tetap ada pada rollback parsial pembaruan konten.
    }
};
