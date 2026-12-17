<?php

namespace Database\Seeders;

use App\Models\Prestasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class PrestasiSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'judul' => 'Muhamad Nizar Fauzi Raih Juara 1 Desain Logo Dies Natalis UNSIL 2026 & Juara 2 Desain Plakat UNSIL',
                'mahasiswa' => 'Muhamad Nizar Fauzi',
                'kategori' => 'lomba',
                'label_meta' => 'Instagram @sipilunsil • 14 Desember 2026',
                'tingkat' => 'Juara 1 & Juara 2 Universitas',
                'tahun' => 2026,
                'penyelenggara' => 'Dies Natalis ke-48 Universitas Siliwangi • Sumber: Instagram @sipilunsil',
                'deskripsi' => 'Mahasiswa Program Studi Teknik Sipil Universitas Siliwangi, Muhamad Nizar Fauzi, menorehkan prestasi membanggakan dengan meraih Juara 1 Desain Logo Dies Natalis UNSIL 2026 dan Juara 2 Desain Plakat UNSIL dalam rangka Dies Natalis ke-48 Universitas Siliwangi. Dua pencapaian ini menjadi bukti kreativitas dan kontribusi mahasiswa dalam bidang desain serta pengembangan identitas institusi. Program Studi Teknik Sipil UNSIL menyampaikan apresiasi atas prestasi tersebut dan berharap keberhasilan Nizar dapat menginspirasi mahasiswa lainnya untuk terus berkarya, berinovasi, dan mengukir prestasi di berbagai bidang.',
                'foto' => 'images/prestasi-kaleidoskop-muhamad-nizar-fauzi-2026.jpg',
                'link_url' => 'https://www.instagram.com/p/Dg9L27Dz7b-/',
            ],
            [
                'judul' => 'Rizal Fahmi Raih Juara 1 Lomba Nasional AutoCAD Competition 2026',
                'mahasiswa' => 'Rizal Fahmi (Angkatan 2025)',
                'kategori' => 'lomba',
                'label_meta' => 'Instagram @sipilunsil • 16 Desember 2026',
                'tingkat' => 'Juara 1 Nasional',
                'tahun' => 2026,
                'penyelenggara' => 'Program Studi Teknik Sipil, Institut Teknologi dan Bisnis Riau Pesisir (9 Juli 2026) • Sumber: Instagram @sipilunsil',
                'deskripsi' => 'Prestasi membanggakan kembali ditorehkan mahasiswa Program Studi Teknik Sipil Universitas Siliwangi (UNSIL). Rizal Fahmi, mahasiswa Angkatan 2025, berhasil meraih Juara I Lomba Nasional AutoCAD Competition dalam rangka Dies Natalis ke-1 Program Studi Teknik Sipil Institut Teknologi dan Bisnis Riau Pesisir. Kompetisi yang diselenggarakan pada Kamis (9/7/2026) di Institut Teknologi dan Bisnis Riau Pesisir tersebut menjadi ajang unjuk kemampuan dan kreativitas mahasiswa dalam bidang desain berbantuan komputer. Capaian ini menjadi kebanggaan bagi Program Studi Teknik Sipil UNSIL sekaligus menunjukkan potensi mahasiswa dalam berkompetisi di tingkat nasional. Program Studi Teknik Sipil UNSIL menyampaikan apresiasi atas pencapaian tersebut dan berharap keberhasilan Rizal Fahmi dapat menjadi inspirasi bagi mahasiswa lainnya untuk terus mengembangkan kompetensi, meningkatkan daya saing, serta mengukir prestasi di berbagai ajang akademik maupun nonakademik.',
                'foto' => 'images/prestasi-kaleidoskop-rizal-fahmi-2026.jpg',
                'link_url' => 'https://www.instagram.com/p/DhAKgsyznx1/',
            ],
            [
                'judul' => 'Fahmi Rahmat Amanulloh, Mahasiswa Unsil Berhasil Terbitkan Tiga Jurnal Internasional',
                'mahasiswa' => 'Fahmi Rahmat Amanulloh (Pembimbing: Andhy Romdani, S.T., M.Eng., Ph.D.)',
                'kategori' => 'publikasi',
                'label_meta' => 'Radar Tasik • 26 Oktober 2025',
                'tingkat' => 'Scopus Q1, Q2, Q4 & Sinta',
                'tahun' => 2025,
                'penyelenggara' => 'Program Studi S-1 Teknik Sipil UNSIL • Sumber: Radar Tasik',
                'deskripsi' => 'Dilansir dari Radar Tasik (26/10/2025), Fahmi Rahmat Amanulloh (24), mahasiswa semester 7 Teknik Sipil Universitas Siliwangi penerima beasiswa KIP Kuliah sekaligus anggota tim riset Sumber Daya Air di bawah bimbingan Andhy Romdani, S.T., M.Eng., Ph.D., berhasil menerbitkan tiga artikel di jurnal internasional bereputasi Scopus Q1 (Journal of Natural Hazards Research), Q2 (Journal of Water and Climate Change), dan Q4 (Journal of the Civil Engineering Forum), serta dua artikel jurnal nasional terindeks Sinta (Journal of Medica Hospitalia dan Journal of Omni-Akuatika).',
                'foto' => 'images/unsil-fahmi-rahmat.jpeg',
                'link_url' => 'https://radartasik.id/2025/10/26/fahmi-rahmat-amanulloh-mahasiswa-unsil-berhasil-terbitkan-tiga-jurnal-internasional/',
            ],
            [
                'judul' => 'Tim “YATRA LAH YA” Raih Juara Harapan 2 National Tidar Paper Competition 2025',
                'mahasiswa' => 'Silva Darma Yunani, Nurul Fauziah, Razi Alfa Azkia (Tim YATRA LAH YA)',
                'kategori' => 'lomba',
                'label_meta' => 'Instagram @sipilunsil • 16 Desember 2026',
                'tingkat' => 'Juara Harapan 2 Nasional',
                'tahun' => 2025,
                'penyelenggara' => 'Himpunan Mahasiswa Teknik Sipil Universitas Tidar, Magelang (24 Agustus 2025) • Sumber: Instagram @sipilunsil',
                'deskripsi' => 'Mahasiswa Program Studi Teknik Sipil Universitas Siliwangi yang tergabung dalam Tim YATRA LAH YA, yaitu Silva Darma Yunani, Nurul Fauziah, dan Razi Alfa Azkia, berhasil meraih Juara Harapan 2 pada ajang National Tidar Paper Competition dalam rangkaian Civil Engineering Education Festival 2025. Kompetisi tingkat nasional yang mengangkat tema "Inovasi Infrastruktur Transportasi Menuju Mobilitas Ramah Lingkungan" ini diselenggarakan oleh Himpunan Mahasiswa Teknik Sipil Universitas Tidar di Magelang pada 24 Agustus 2025. Program Studi Teknik Sipil UNSIL mengapresiasi pencapaian ini dan berharap keberhasilan Tim YATRA LAH YA terus menginspirasi mahasiswa lain untuk aktif berkarya serta berkompetisi di tingkat nasional.',
                'foto' => 'images/prestasi-kaleidoskop-yatra-lah-ya-2025.jpg',
                'link_url' => 'https://www.instagram.com/p/DhA09QiTBQY/',
            ],
            [
                'judul' => 'Muhammad Raka El Ghifari: Lulusan Teknik Sipil Unsil Taklukkan Dua Jurnal Internasional Bereputasi Scopus',
                'mahasiswa' => 'Muhammad Raka El Ghifari (Pembimbing: Andhy Romdani, S.T., M.Eng., Ph.D.)',
                'kategori' => 'publikasi',
                'label_meta' => 'Website Resmi UNSIL • 22 Agustus 2025',
                'tingkat' => 'Scopus Q2, Sinta 1 & Sinta 3',
                'tahun' => 2025,
                'penyelenggara' => 'Program Studi S-1 Teknik Sipil UNSIL • Sumber: Website Resmi UNSIL',
                'deskripsi' => 'Dilansir dari unsil.ac.id (22/08/2025), Muhammad Raka El Ghifari, lulusan Teknik Sipil Universitas Siliwangi kelahiran Garut di bawah bimbingan Andhy Romdani, S.T., M.Eng., Ph.D., menembus dua jurnal internasional bereputasi Scopus: The International Journal of River Basin Management (Q2, Taylor & Francis, UK) dan Journal of Civil Engineering Forum (Scopus & Sinta 1, UGM), serta satu artikel lintas disiplin di Jurnal Medica Hospitalia (Sinta 3, RS Kariadi) menjelang wisuda 21 Agustus 2025.',
                'foto' => 'images/unsil-muhammad-raka.jpeg',
                'link_url' => 'https://unsil.ac.id/2025/08/22/muhammad-raka-el-ghifari-lulusan-teknik-sipil-unsil-taklukkan-dua-jurnal-internasional-bereputasi-scopus/',
            ],
            [
                'judul' => 'M. Raka El Ghifari, Wisudawan Unsil Tasikmalaya Sukses Tembus Panggung Akademik Dunia',
                'mahasiswa' => 'Muhammad Raka El Ghifari (Pembimbing: Andhy Romdani, S.T., M.Eng., Ph.D.)',
                'kategori' => 'publikasi',
                'label_meta' => 'Kabar Tasikmalaya • 22 Agustus 2025',
                'tingkat' => 'Scopus Q2, Sinta 1 & Sinta 3',
                'tahun' => 2025,
                'penyelenggara' => 'Program Studi S-1 Teknik Sipil UNSIL • Sumber: Kabar Tasikmalaya',
                'deskripsi' => 'Dilansir dari Kabar Tasikmalaya (22/08/2025), wisudawan S-1 Teknik Sipil UNSIL berusia 22 tahun di Kampus 1 UNSIL (21/08/2025), Muhammad Raka El Ghifari, dibimbing Andhy Romdani, S.T., M.Eng., Ph.D. dalam riset keairan serta proteksi sungai dan pantai hingga menembus dua jurnal internasional Scopus dan satu jurnal Sinta 3 lintas disiplin kedokteran klinis.',
                'foto' => 'images/unsil-raka-kabar-tasikmalaya.jpg',
                'link_url' => 'https://kabartasikmalaya.pikiran-rakyat.com/kabar-tasikmalaya/pr-3259590696/m-raka-el-ghifari-wisudawan-unsil-tasikmalaya-sukses-tembus-panggung-akademik-dunia',
            ],
            [
                'judul' => 'Tim “Tirta Adhipermana” Juara 1 National Paper Competition 2023',
                'mahasiswa' => 'Ria (Ketua), Farhan, Alfarozi (Pembimbing: Andhy Romdani, S.T., M.Eng., Ph.D.)',
                'kategori' => 'lomba',
                'label_meta' => 'Website Resmi UNSIL • 9 November 2023',
                'tingkat' => 'Juara 1 Nasional',
                'tahun' => 2023,
                'penyelenggara' => 'The 4th AISCE – HMS Universitas Syiah Kuala, Aceh • Sumber: Website Resmi UNSIL',
                'deskripsi' => 'Dilansir dari unsil.ac.id (09/11/2023), tim “Tirta Adhipermana” Jurusan Teknik Sipil Universitas Siliwangi yang beranggotakan Ria (Ketua), Farhan, dan Alfarozi di bawah bimbingan Andhy Romdani, S.T., M.Eng., Ph.D. meraih Juara 1 National Paper Competition (NPC) pada The 4th Aceh International Symposium on Civil Engineering (AISCE 2023), 25–26 Oktober 2023. Mengusung topik “Aplikasi Sumur Artesis Inovatif sebagai Solusi Krisis Air Bersih Pasca-Bencana Gempa Bumi dan Strategi Perwujudan Sustainable Development Goals (SDGs)”, tim ini menyisihkan 81 peserta dari berbagai perguruan tinggi se-Indonesia.',
                'foto' => 'images/unsil-tirta-adhipermana-npc.jpeg',
                'link_url' => 'https://unsil.ac.id/2023/11/09/tim-tirta-adhipermana-jurusan-teknik-sipil-universitas-siliwangi-menyabet-juara-1-national-paper-competition-npc-2023/',
            ],
            [
                'judul' => 'Program Kreativitas Mahasiswa (PKM) Teknik Sipil: “Jalur Sutra Bulak Laut”',
                'mahasiswa' => 'Firman Abdurrohman & Tim (Pembimbing: Andhy Romdani, S.T., M.Eng.)',
                'kategori' => 'lomba',
                'label_meta' => 'Website Resmi UNSIL • 17 Mei 2018',
                'tingkat' => 'Pendanaan Nasional Ristekdikti',
                'tahun' => 2018,
                'penyelenggara' => 'Ristekdikti • Program Studi Teknik Sipil FT UNSIL • Sumber: Website Resmi UNSIL',
                'deskripsi' => 'Dilansir dari unsil.ac.id (17/05/2018), tim Program Kreativitas Mahasiswa (PKM) Pengabdian kepada Masyarakat Program Studi Teknik Sipil FT UNSIL yang diketuai Firman Abdurrohman bersama dosen pembina Andhy Romdani, S.T., M.Eng. berhasil lolos pendanaan nasional Ristekdikti 2018 ke jajaran tim nasional perguruan tinggi terpilih melalui program pemberdayaan masyarakat festival kuliner hasil laut di Bulak Laut, Pangandaran (12–13/05/2018).',
                'foto' => 'images/unsil-pkm-bulak-laut-2018.jpg',
                'link_url' => 'https://unsil.ac.id/2018/05/17/program-kreatifitas-mahasiswa-pkm-jalur-sutra-bulak-laut/',
            ],
        ];

        foreach (array_reverse($items) as $row) {
            if (! empty($row['foto'])) {
                $source = public_path($row['foto']);
                $target = 'prestasi/' . basename($row['foto']);

                if (is_file($source)) {
                    if (! Storage::disk('public')->exists($target)) {
                        Storage::disk('public')->put($target, file_get_contents($source));
                    }

                    $row['foto'] = $target;
                }
            }

            Prestasi::updateOrCreate(
                ['judul' => $row['judul']],
                array_merge($row, ['is_published' => true])
            );
        }
    }
}
