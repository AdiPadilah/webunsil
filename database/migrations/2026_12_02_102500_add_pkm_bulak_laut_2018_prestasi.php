<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('prestasis')) {
            return;
        }

        $now = now();
        $source = public_path('images/unsil-pkm-bulak-laut-2018.jpg');
        $target = 'prestasi/unsil-pkm-bulak-laut-2018.jpg';
        $fotoPath = 'images/unsil-pkm-bulak-laut-2018.jpg';

        if (is_file($source)) {
            Storage::disk('public')->put($target, file_get_contents($source));
            $fotoPath = $target;
        }

        $linkUrl = 'https://unsil.ac.id/2018/05/17/program-kreatifitas-mahasiswa-pkm-jalur-sutra-bulak-laut/';
        $judul = 'Program Kreativitas Mahasiswa (PKM) Teknik Sipil: “Jalur Sutra Bulak Laut”';

        $payload = [
            'judul' => $judul,
            'mahasiswa' => 'Firman Abdurrohman & Tim (Pembimbing: Andhy Romdani, S.T., M.Eng.)',
            'kategori' => 'lomba',
            'label_meta' => 'Website Resmi UNSIL • 17 Mei 2018',
            'tingkat' => 'Pendanaan Nasional Ristekdikti',
            'tahun' => 2018,
            'penyelenggara' => 'Ristekdikti • Program Studi Teknik Sipil FT UNSIL • Sumber: Website Resmi UNSIL',
            'deskripsi' => 'Dilansir dari unsil.ac.id (17/05/2018), tim Program Kreativitas Mahasiswa (PKM) Pengabdian kepada Masyarakat Program Studi Teknik Sipil FT UNSIL yang diketuai Firman Abdurrohman bersama dosen pembina Andhy Romdani, S.T., M.Eng. berhasil lolos pendanaan nasional Ristekdikti 2018 ke jajaran tim nasional perguruan tinggi terpilih melalui program pemberdayaan masyarakat festival kuliner hasil laut di Bulak Laut, Pangandaran (12–13/05/2018).',
            'foto' => $fotoPath,
            'link_url' => $linkUrl,
            'is_published' => true,
            'updated_at' => $now,
        ];

        $existing = DB::table('prestasis')
            ->where('link_url', $linkUrl)
            ->orWhere('judul', $judul)
            ->first();

        if ($existing) {
            DB::table('prestasis')->where('id', $existing->id)->update($payload);
        } else {
            DB::table('prestasis')->insert(array_merge($payload, ['created_at' => $now]));
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('prestasis')) {
            DB::table('prestasis')
                ->where('link_url', 'https://unsil.ac.id/2018/05/17/program-kreatifitas-mahasiswa-pkm-jalur-sutra-bulak-laut/')
                ->delete();
        }
    }
};
