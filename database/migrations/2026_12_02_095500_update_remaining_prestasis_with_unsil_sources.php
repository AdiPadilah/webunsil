<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('prestasis')) {
            return;
        }

        $now = now();
        $updates = [
            [
                'match_like' => '%unsil-final-bridge-competition%',
                'judul_like' => '%National Bridge Design Competition%',
                'payload' => [
                    'judul' => 'Babak Final National Bridge Design Competition dalam Ajang Bergengsi SCIENCE 2026',
                    'mahasiswa' => 'Himpunan Mahasiswa Sipil (HMS) FT UNSIL',
                    'kategori' => 'jembatan',
                    'label_meta' => 'Website Resmi UNSIL • 20 Oktober 2026',
                    'tingkat' => 'Nasional',
                    'tahun' => 2026,
                    'penyelenggara' => 'Aula Gedung Teknik Sipil UNSIL • Sumber: Website Resmi UNSIL',
                    'deskripsi' => 'Dilansir dari unsil.ac.id (20/10/2026), Himpunan Mahasiswa Sipil (HMS) FT UNSIL menyelenggarakan babak final National Bridge Design Competition dalam ajang SCIENCE 2026 di Aula Gedung Teknik Sipil UNSIL (19/10/2026). Kompetisi yang dihadiri Kaprodi Andhy Romdani, Ph.D. dan tiga dosen juri Teknik Sipil UNSIL ini mempertemukan finalis UNDIP (Tim Joetata & Tim Circle Zenith) serta UNTIDAR (Tim Eljatar Closingan).',
                    'foto' => 'images/unsil-final-bridge-competition.jpeg',
                    'link_url' => 'https://unsil.ac.id/2026/10/20/himpunan-mahasiswa-sipil-ft-unsil-selenggarakan-babak-final-national-bridge-design-competition-dalam-ajang-bergengsi-science-2026/',
                    'is_published' => true,
                    'updated_at' => $now,
                ],
            ],
            [
                'match_like' => '%unsil-seminar-jalan-tol%',
                'judul_like' => '%Jalan Tol Berkelanjutan%',
                'payload' => [
                    'judul' => 'Seminar Nasional SCIENCE 2026 Himpunan Mahasiswa Sipil UNSIL Angkat Strategi Pembangunan Jalan Tol Berkelanjutan',
                    'mahasiswa' => 'Himpunan Mahasiswa Sipil (HMS) FT UNSIL',
                    'kategori' => 'lomba',
                    'label_meta' => 'Website Resmi UNSIL • 20 Oktober 2026',
                    'tingkat' => 'Nasional',
                    'tahun' => 2026,
                    'penyelenggara' => 'Auditorium Rektorat UNSIL • Sumber: Website Resmi UNSIL',
                    'deskripsi' => 'Dilansir dari unsil.ac.id (20/10/2026), Himpunan Mahasiswa Sipil (HMS) FT UNSIL menggelar Seminar Nasional SCIENCE 2026 bertema “Sustainable Strategies for Toll Road Construction and Planning” di Auditorium Rektorat UNSIL bersama Wakil Dekan I Dr. Ir. Yusep Ramdani, S.T., M.T., Kaprodi Andhy Romdani, Ph.D., dan narasumber Ir. Darmawan Adi Susanto, S.T., M.T., IPU, ASEAN Eng. dari PT Adhi Karya (Persero) Tbk.',
                    'foto' => 'images/unsil-seminar-jalan-tol.jpeg',
                    'link_url' => 'https://unsil.ac.id/2026/10/20/seminar-nasional-science-2026-himpunan-mahasiswa-sipil-unsil-angkat-strategi-pembangunan-jalan-tol-berkelanjutan/',
                    'is_published' => true,
                    'updated_at' => $now,
                ],
            ],
        ];

        foreach ($updates as $item) {
            $existing = DB::table('prestasis')
                ->where('foto', 'like', $item['match_like'])
                ->orWhere('judul', 'like', $item['judul_like'])
                ->first();

            if ($existing) {
                DB::table('prestasis')->where('id', $existing->id)->update($item['payload']);
            } else {
                DB::table('prestasis')->insert(array_merge($item['payload'], ['created_at' => $now]));
            }
        }
    }

    public function down(): void
    {
        // Non-destructive data update
    }
};
