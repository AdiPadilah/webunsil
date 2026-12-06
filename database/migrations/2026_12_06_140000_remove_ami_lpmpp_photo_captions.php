<?php

use App\Models\Article;
use Database\Seeders\ArticleSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $data = ArticleSeeder::amiLpmppArticleData();

        Article::query()
            ->where('slug', $data['slug'])
            ->update(['content' => $data['content']]);
    }

    public function down(): void
    {
        // Reversible via seeder/prior migration.
    }
};
