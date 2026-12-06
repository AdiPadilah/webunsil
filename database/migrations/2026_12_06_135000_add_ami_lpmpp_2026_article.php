<?php

use App\Models\Article;
use Database\Seeders\ArticleSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $data = ArticleSeeder::amiLpmppArticleData();
        $source = public_path($data['thumbnail']);
        $target = 'articles/ami-lpmpp-2026-foto-1.jpg';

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
        Article::query()
            ->where('slug', 'audit-mutu-internal-ami-teknik-sipil-lpmpp-unsil-2026')
            ->delete();
    }
};
