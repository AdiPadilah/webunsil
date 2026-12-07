<?php

use App\Models\Article;
use Database\Seeders\ArticleSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $data = ArticleSeeder::seminarJepang2026ArticleData();
        $source = public_path($data['thumbnail']);
        $target = 'articles/seminar-jepang-2026-foto-2.jpg';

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
            ->where('slug', 'seminar-studi-dan-bekerja-di-jepang-ft-unsil-2026')
            ->delete();
    }
};
