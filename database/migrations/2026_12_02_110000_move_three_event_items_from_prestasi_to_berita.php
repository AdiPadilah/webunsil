<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('prestasis')) {
            DB::table('prestasis')
                ->where(function ($query): void {
                    $query->where('judul', 'like', '%National Bridge Design Competition%')
                        ->orWhere('judul', 'like', '%Jalan Tol Berkelanjutan%')
                        ->orWhere('judul', 'like', '%Segara Anakan%')
                        ->orWhere('foto', 'like', '%unsil-final-bridge-competition%')
                        ->orWhere('foto', 'like', '%unsil-seminar-jalan-tol%')
                        ->orWhere('foto', 'like', '%unsil-hathi-segara-anakan%');
                })
                ->delete();
        }

        if (! Schema::hasTable('articles')) {
            return;
        }

        $now = now();
        $articles = [
            [
                'slug' => 'seminar-nasional-science-2026-jalan-tol-berkelanjutan',
                'title' => 'Seminar Nasional SCIENCE 2026 Himpunan Mahasiswa Sipil UNSIL Angkat Strategi Pembangunan Jalan Tol Berkelanjutan',
                'category' => 'Berita',
                'thumbnail' => 'images/unsil-seminar-jalan-tol.jpeg',
                'excerpt' => 'Himpunan Mahasiswa Sipil (HMS) FT UNSIL menggelar Seminar Nasional SCIENCE 2026 bertema Sustainable Strategies for Toll Road Construction and Planning bersama PT Adhi Karya (Persero) Tbk.',
                'content' => '<p>Dilansir dari unsil.ac.id (20/10/2026), Himpunan Mahasiswa Sipil (HMS) Fakultas Teknik Universitas Siliwangi menggelar Seminar Nasional SCIENCE 2026 bertema <strong>“Sustainable Strategies for Toll Road Construction and Planning”</strong> di Auditorium Rektorat UNSIL.</p><p>Kegiatan ini dihadiri Wakil Dekan I Dr. Ir. Yusep Ramdani, S.T., M.T., Ketua Program Studi Teknik Sipil Andhy Romdani, S.T., M.Eng., Ph.D., dan menghadirkan narasumber Ir. Darmawan Adi Susanto, S.T., M.T., IPU, ASEAN Eng. dari PT Adhi Karya (Persero) Tbk.</p><p><a href="https://unsil.ac.id/2026/10/20/seminar-nasional-science-2026-himpunan-mahasiswa-sipil-unsil-angkat-strategi-pembangunan-jalan-tol-berkelanjutan/" target="_blank" rel="noopener noreferrer" class="text-[#0070BA] font-semibold hover:underline">Sumber: Website Resmi UNSIL (unsil.ac.id) &rarr;</a></p>',
                'published_at' => '2026-10-20 08:30:00',
            ],
            [
                'slug' => 'kompetisi-jembatan-nasional-science-2026',
                'title' => 'Babak Final National Bridge Design Competition dalam Ajang Bergengsi SCIENCE 2026',
                'category' => 'Berita',
                'thumbnail' => 'images/unsil-final-bridge-competition.jpeg',
                'excerpt' => 'Himpunan Mahasiswa Sipil (HMS) FT UNSIL menyelenggarakan babak final National Bridge Design Competition SCIENCE 2026 di Aula Gedung Teknik Sipil UNSIL.',
                'content' => '<p>Dilansir dari unsil.ac.id (20/10/2026), Himpunan Mahasiswa Sipil (HMS) FT UNSIL menyelenggarakan babak final <strong>National Bridge Design Competition</strong> dalam ajang SCIENCE 2026 di Aula Gedung Teknik Sipil UNSIL, Senin (19/10/2026).</p><p>Kompetisi yang dihadiri Ketua Program Studi Andhy Romdani, Ph.D. dan tiga dosen juri Teknik Sipil UNSIL ini mempertemukan finalis dari Universitas Diponegoro (Tim Joetata &amp; Tim Circle Zenith) serta Universitas Tidar (Tim Eljatar Closingan).</p><p><a href="https://unsil.ac.id/2026/10/20/himpunan-mahasiswa-sipil-ft-unsil-selenggarakan-babak-final-national-bridge-design-competition-dalam-ajang-bergengsi-science-2026/" target="_blank" rel="noopener noreferrer" class="text-[#0070BA] font-semibold hover:underline">Sumber: Website Resmi UNSIL (unsil.ac.id) &rarr;</a></p>',
                'published_at' => '2026-10-20 08:00:00',
            ],
            [
                'slug' => 'hathi-fgd-sedimentasi-segara-anakan-teknik-sipil-unsil-2024',
                'title' => 'Kolaborasi Riset Teknik Sipil UNSIL dalam Penanganan Sedimentasi Segara Anakan',
                'category' => 'Berita',
                'thumbnail' => 'images/unsil-hathi-segara-anakan.png',
                'excerpt' => 'BBWS Citanduy berkolaborasi dengan Jurusan Teknik Sipil UNSIL dan HATHI Cabang Banjar menggelar Pelantikan Pengurus HATHI 2024–2027 dan FGD Penanganan Sedimentasi Segara Anakan.',
                'content' => '<p>Dilansir dari unsil.ac.id (22/03/2024), Balai Besar Wilayah Sungai (BBWS) Citanduy berkolaborasi dengan Jurusan Teknik Sipil Universitas Siliwangi dan HATHI Cabang Banjar menggelar Pelantikan Pengurus HATHI periode 2024–2027 sekaligus Focus Group Discussion (FGD) bertajuk <strong>“Penanganan Sedimentasi Segara Anakan”</strong> dalam rangka Hari Air Dunia ke-32 di Auditorium Gedung Data Center FT UNSIL.</p><p>Forum strategis ini turut merumuskan solusi teknis penanganan sedimentasi Laguna Segara Anakan dan pengusulannya sebagai <em>pilot project</em> pada <strong>10th World Water Forum 2024</strong> di Bali.</p><p><a href="https://unsil.ac.id/2024/03/22/pelantikan-pengurus-hathi-cabang-banjar-periode-2024-2027-dan-fgd-penanganan-sedimentasi-segara-anakan-dalam-rangka-hari-air-dunia-ke-32-kerjasama-bbws-citanduy-dengan-jurusan-teknik-sipil-unsil/" target="_blank" rel="noopener noreferrer" class="text-[#0070BA] font-semibold hover:underline">Sumber: Website Resmi UNSIL (unsil.ac.id) &rarr;</a></p>',
                'published_at' => '2024-03-22 09:00:00',
            ],
        ];

        foreach ($articles as $row) {
            $slug = $row['slug'];
            $existing = DB::table('articles')->where('slug', $slug)->first();

            $payload = [
                'title' => $row['title'],
                'category' => $row['category'],
                'excerpt' => $row['excerpt'],
                'content' => $row['content'],
                'is_published' => true,
                'updated_at' => $now,
            ];

            if ($existing) {
                DB::table('articles')->where('id', $existing->id)->update($payload);
            } else {
                DB::table('articles')->insert(array_merge($payload, [
                    'slug' => $slug,
                    'thumbnail' => $row['thumbnail'],
                    'published_at' => $row['published_at'],
                    'created_at' => $now,
                ]));
            }
        }
    }

    public function down(): void
    {
        // Non-destructive content migration
    }
};
