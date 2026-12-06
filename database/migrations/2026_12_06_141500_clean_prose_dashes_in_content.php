<?php

use App\Models\Article;
use App\Models\Dosen;
use App\Models\SiteSetting;
use Database\Seeders\ArticleSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $amiData = ArticleSeeder::amiLpmppArticleData();
        Article::query()
            ->where('slug', $amiData['slug'])
            ->update([
                'title' => $amiData['title'],
                'content' => $amiData['content'],
            ]);

        Article::query()
            ->where('slug', 'fahmi-rahmat-el-ghifari-teknik-sipil-scopus')
            ->get()
            ->each(function (Article $article): void {
                $updated = str_replace(
                    'sebelum lulus &mdash; tiga di jurnal internasional bereputasi Scopus dan dua di jurnal nasional.',
                    'sebelum lulus, terdiri dari tiga di jurnal internasional bereputasi Scopus dan dua di jurnal nasional.',
                    (string) $article->content
                );
                if ($updated !== $article->content) {
                    $article->update(['content' => $updated]);
                }
            });

        $defaults = SiteSetting::defaults();
        SiteSetting::query()->get()->each(function (SiteSetting $setting) use ($defaults): void {
            $narasi = str_replace(
                'di kawasan Priangan Timur—yang mencakup Tasikmalaya, Ciamis, Garut, Banjar, dan Pangandaran—menjadi latar belakang',
                'di kawasan Priangan Timur (yang mencakup Tasikmalaya, Ciamis, Garut, Banjar, dan Pangandaran) menjadi latar belakang',
                (string) $setting->sejarah_narasi
            );

            $tonggak = is_array($setting->sejarah_tonggak) ? $setting->sejarah_tonggak : [];
            foreach ($tonggak as $index => $item) {
                if (! is_array($item) || ! isset($item['deskripsi'])) {
                    continue;
                }
                $item['deskripsi'] = str_replace(
                    [
                        'UNSIL resmi menjadi PTN — fasilitas, riset & kuota nasional melonjak drastis.',
                        'di Mugarsari, Tamansari, Tasikmalaya — peralatan uji modern berstandar SNI.',
                    ],
                    [
                        'UNSIL resmi menjadi PTN sehingga fasilitas, riset, dan kuota nasional meningkat drastis.',
                        'di Mugarsari, Tamansari, Tasikmalaya dengan peralatan uji modern berstandar SNI.',
                    ],
                    (string) $item['deskripsi']
                );
                $tonggak[$index] = $item;
            }

            $setting->update([
                'sejarah_narasi' => $narasi !== '' ? $narasi : $defaults['sejarah_narasi'],
                'sejarah_tonggak' => $tonggak !== [] ? $tonggak : $defaults['sejarah_tonggak'],
            ]);
        });

        Dosen::query()->whereNotNull('biografi')->get()->each(function (Dosen $dosen): void {
            $bio = str_replace(
                'Balai Penerapan Teknologi Konstruksi — Kementerian PUPR.',
                'Balai Penerapan Teknologi Konstruksi, Kementerian PUPR.',
                (string) $dosen->biografi
            );
            if ($bio !== $dosen->biografi) {
                $dosen->update(['biografi' => $bio]);
            }
        });
    }

    public function down(): void
    {
        // Non-destructive copy cleanup.
    }
};
