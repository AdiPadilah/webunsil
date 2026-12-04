<?php

use App\Models\Article;
use Database\Seeders\ArticleSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $data = ArticleSeeder::pastiQ1ArticleData();
        $existing = Article::query()->where('slug', $data['slug'])->first();

        Article::updateOrCreate(
            ['slug' => $data['slug']],
            [
                'title' => $data['title'],
                'category' => $data['category'],
                'thumbnail' => $existing?->thumbnail ?? $data['thumbnail'],
                'excerpt' => $data['excerpt'],
                'content' => $data['content'],
                'published_at' => $data['published_at'],
                'is_published' => $data['is_published'],
            ]
        );
    }

    public function down(): void
    {
        // Non-destructive content update.
    }
};
