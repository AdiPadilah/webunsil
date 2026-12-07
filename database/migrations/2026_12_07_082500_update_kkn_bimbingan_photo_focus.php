<?php

use App\Models\Article;
use Database\Seeders\ArticleSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('articles')) {
            return;
        }

        $data = ArticleSeeder::kknPeluncuran2026ArticleData();

        Article::query()
            ->where('slug', $data['slug'])
            ->update(['content' => $data['content']]);
    }

    public function down(): void
    {
    }
};
