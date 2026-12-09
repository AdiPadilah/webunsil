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

        $previousCards = [
            [
                'tanggal' => '20 Oktober 2026',
                'judul' => 'SCIENCE: Bridge Competition',
                'deskripsi' => 'Babak final National Bridge Design Competition yang diselenggarakan Himpunan Mahasiswa Sipil (HMS) FT UNSIL.',
                'foto' => 'images/unsil-final-bridge-competition.jpeg',
                'fallback' => 'images/hms-jembatan-balsa-poster.jpg',
                'tautan_url' => '/berita/kompetisi-jembatan-nasional-science-2026',
            ],
            [
                'tanggal' => '20 Oktober 2026',
                'judul' => 'Seminar Nasional SCIENCE 2026 HMS UNSIL',
                'deskripsi' => 'Seminar Nasional SCIENCE 2026 oleh HMS FT UNSIL bersama PT Adhi Karya membahas strategi pembangunan jalan tol berkelanjutan.',
                'foto' => 'images/unsil-seminar-jalan-tol.jpeg',
                'fallback' => 'images/hms-jembatan-balsa-poster.jpg',
                'tautan_url' => '/berita/seminar-nasional-science-2026-jalan-tol-berkelanjutan',
            ],
            [
                'tanggal' => '5 Desember 2026',
                'judul' => 'KKN UNSIL Periode 1 T.A. 2026/2027',
                'deskripsi' => 'Pelepasan dan pembekalan mahasiswa peserta KKN Tematik Universitas Siliwangi bertema pemberdayaan desa era Industri 4.0.',
                'foto' => 'images/kkn-2026/foto-bimbingan-2.jpg',
                'fallback' => 'images/kkn-2026/zoom-pelepasan.jpg',
                'tautan_url' => '/berita/detail/peluncuran-kkn-unsil-periode-1-tahun-akademik-2026-2027',
            ],
        ];

        SiteSetting::query()->get()->each(function (SiteSetting $setting) use ($previousCards): void {
            $setting->forceFill([
                'home_kegiatan_cards' => $previousCards,
            ])->save();
        });
    }
};
