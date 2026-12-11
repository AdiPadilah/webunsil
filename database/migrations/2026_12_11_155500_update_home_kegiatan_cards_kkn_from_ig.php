<?php

declare(strict_types=1);

use App\Models\Article;
use App\Models\KknActivity;
use App\Models\SiteSetting;
use Database\Seeders\ArticleSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('site_settings')) {
            $kegiatanCards = SiteSetting::defaults()['home_kegiatan_cards'];

            SiteSetting::query()->get()->each(function (SiteSetting $setting) use ($kegiatanCards): void {
                $setting->forceFill([
                    'home_kegiatan_cards' => $kegiatanCards,
                ])->save();
            });
        }

        if (Schema::hasTable('kkn_activities')) {
            $defaultPhotos = KknActivity::defaultSeedData()[0]['photos'] ?? [];

            KknActivity::query()->get()->each(function (KknActivity $activity) use ($defaultPhotos): void {
                $activity->forceFill(['photos' => $defaultPhotos])->save();
            });
        }

        if (Schema::hasTable('articles')) {
            $kknArticle = ArticleSeeder::kknPeluncuran2026ArticleData();

            Article::query()
                ->where('slug', $kknArticle['slug'])
                ->update(['content' => $kknArticle['content']]);
        }
    }

    public function down(): void
    {
        // Biarkan dokumentasi dan kartu KKN tetap tersimpan pada rollback parsial.
    }
};
