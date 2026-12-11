<?php

declare(strict_types=1);

use App\Models\Article;
use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('site_settings')) {
            $defaults = SiteSetting::defaults();

            SiteSetting::query()->get()->each(function (SiteSetting $setting) use ($defaults): void {
                $setting->forceFill([
                    'home_prodi_cards' => $defaults['home_prodi_cards'],
                    'home_kegiatan_cards' => $defaults['home_kegiatan_cards'],
                ])->save();
            });
        }

        if (Schema::hasTable('articles')) {
            $auditoriumGroup = public_path('images/seminar-taiwan-auditorium-group.jpg');
            $targetThumb = 'articles/seminar-taiwan-auditorium-group.jpg';
            if (is_file($auditoriumGroup) && ! Storage::disk('public')->exists($targetThumb)) {
                Storage::disk('public')->put($targetThumb, file_get_contents($auditoriumGroup));
            }

            Article::query()
                ->where('slug', 'fahmi-rahmat-el-ghifari-teknik-sipil-scopus')
                ->update([
                    'excerpt' => '“Mahasiswa Ajaib” dari UNSIL: Fahmi Rahmat Amanulloh Pecahkan Rekor Tembus 3 Jurnal Internasional dan 2 Nasional di Semester 7.',
                ]);

            Article::query()
                ->where('slug', 'seminar-internasional-indonesia-taiwan-2026')
                ->update([
                    'thumbnail' => is_file($auditoriumGroup) ? $targetThumb : 'images/seminar-taiwan-auditorium-group.jpg',
                    'excerpt' => 'Teknik Sipil Unsil Buka Peluang Kerja Sama Beasiswa S2 dan S3 Luar Negeri dengan Kampus Top Taiwan (National Cheng Kung University)',
                ]);
        }
    }

    public function down(): void
    {
        // Biarkan data kartu dan ringkasan artikel tetap tersinkron pada rollback parsial.
    }
};
