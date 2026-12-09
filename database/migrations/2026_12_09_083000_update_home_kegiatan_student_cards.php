<?php

declare(strict_types=1);

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        $cards = SiteSetting::defaults()['home_kegiatan_cards'];

        SiteSetting::query()->get()->each(function (SiteSetting $setting) use ($cards): void {
            $setting->forceFill([
                'home_kegiatan_cards' => $cards,
            ])->save();
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        $legacyCards = [
            [
                'tanggal' => '',
                'judul' => 'SCIENCE: Bridge Competition',
                'deskripsi' => 'Ajang tahunan bergengsi National Bridge Design Competition & Lomba Kuat Tekan Beton.',
                'foto' => 'images/event-1.jpg',
                'fallback' => 'https://images.unsplash.com/photo-1567427017947-545c5f8d16ad?q=80&w=600',
                'tautan_url' => '/himpunan-mahasiswa',
            ],
            [
                'tanggal' => '',
                'judul' => 'Organisasi HMS FT UNSIL',
                'deskripsi' => 'Wadah pengembangan kepemimpinan, keprofesian, dan solidaritas mahasiswa Teknik Sipil UNSIL.',
                'foto' => 'images/hms-unsil.jpg',
                'fallback' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?q=80&w=600',
                'tautan_url' => '/himpunan-mahasiswa',
            ],
            [
                'tanggal' => '12 Oktober 2026',
                'judul' => 'Seminar Internasional Indonesia-Taiwan',
                'deskripsi' => '"Bridging Futures" — Peluang studi S2 & S3 di Taiwan bersama Yanuar Haryanto, Ph.D. dari NCKU.',
                'foto' => 'images/seminar-taiwan-ncku.jpg',
                'fallback' => 'images/seminar-taiwan-ncku.jpg',
                'tautan_url' => '/berita/seminar-internasional-indonesia-taiwan-2026',
            ],
        ];

        SiteSetting::query()->get()->each(function (SiteSetting $setting) use ($legacyCards): void {
            $setting->forceFill([
                'home_kegiatan_cards' => $legacyCards,
            ])->save();
        });
    }
};
