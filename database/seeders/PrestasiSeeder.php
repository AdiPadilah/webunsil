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
            ],
            [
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
                'judul' => 'Kolaborasi Riset Teknik Sipil UNSIL dalam Penanganan Sedimentasi Segara Anakan',
                'mahasiswa' => 'Dosen & Mahasiswa Keairan Teknik Sipil FT UNSIL',
                'kategori' => 'publikasi',
                'label_meta' => 'Website Resmi UNSIL • 22 Maret 2024',
                'tingkat' => 'Kolaborasi Nasional',
                'tahun' => 2024,
                'penyelenggara' => 'BBWS Citanduy & HATHI Cabang Banjar • Sumber: Website Resmi UNSIL',
                'deskripsi' => 'Dilansir dari unsil.ac.id (22/03/2024), Balai Besar Wilayah Sungai (BBWS) Citanduy berkolaborasi dengan Jurusan Teknik Sipil Universitas Siliwangi dan HATHI Cabang Banjar menggelar Pelantikan Pengurus HATHI 2024–2027 dan Focus Group Discussion (FGD) “Penanganan Sedimentasi Segara Anakan” dalam rangka Hari Air Dunia ke-32 di Auditorium Gedung Data Center FT UNSIL, termasuk pengusulannya sebagai pilot project 10th World Water Forum 2024.',
                'foto' => 'images/unsil-hathi-segara-anakan.png',
                'link_url' => 'https://unsil.ac.id/2024/03/22/pelantikan-pengurus-hathi-cabang-banjar-periode-2024-2027-dan-fgd-penanganan-sedimentasi-segara-anakan-dalam-rangka-hari-air-dunia-ke-32-kerjasama-bbws-citanduy-dengan-jurusan-teknik-sipil-unsil/',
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
