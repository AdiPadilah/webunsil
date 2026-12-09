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

        $cards = SiteSetting::defaults()['home_prodi_cards'];

        SiteSetting::query()->get()->each(function (SiteSetting $setting) use ($cards): void {
            $setting->forceFill([
                'home_prodi_cards' => $cards,
            ])->save();
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        $previousCards = [
            [
                'judul' => 'Capaian Pembelajaran Lulusan',
                'deskripsi' => 'Capaian Pembelajaran Lulusan mahasiswa Program Studi Teknik Sipil Universitas Siliwangi.',
                'foto' => 'images/laboratorium/lab-mrk-bim-kelas.jpg',
                'fallback' => 'images/laboratorium/lab-transportasi-praktikum.jpg',
                'tautan_url' => '/kurikulum',
            ],
            [
                'judul' => 'Profil Profesional Mandiri',
                'deskripsi' => 'Cerminan pencapaian kualitas yang diharapkan dari lulusan Teknik Sipil UNSIL.',
                'foto' => 'images/unsil-kunjungan-leuwikeris.jpeg',
                'fallback' => 'images/lab-civil.jpg',
                'tautan_url' => '/visi-misi',
            ],
            [
                'judul' => 'Prestasi Mahasiswa',
                'deskripsi' => 'Prestasi dan capaian membanggakan mahasiswa Teknik Sipil di tingkat nasional dan regional.',
                'foto' => 'images/hms-unsil.jpg',
                'fallback' => 'images/event-2.jpg',
                'tautan_url' => '/prestasi-mahasiswa',
            ],
        ];

        SiteSetting::query()->get()->each(function (SiteSetting $setting) use ($previousCards): void {
            $setting->forceFill([
                'home_prodi_cards' => $previousCards,
            ])->save();
        });
    }
};
