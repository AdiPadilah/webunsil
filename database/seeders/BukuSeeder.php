<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['judul' => 'Konstruksi Struktur Jembatan', 'penulis' => 'Munadrah, M. Sang Gumilar Panca Putra, Joey Limbongan, Budwi Harsono, Agus Subrianto, Sri Agustin, Sari Utama Dewi, Sri Wanto, Zikra Fauzan Virawan, Aprilia Wulandari, Nurul Firkhati Hidayah', 'penulis_route' => 'dosen.sri-wanto', 'kategori' => 'non-fiksi', 'label' => 'Buku Referensi', 'tahun' => 2026, 'isbn' => '978-634-7526-24-3', 'cover' => 'images/buku/konstruksi-struktur-jembatan.jpg'],
            ['judul' => 'Kimia Lingkungan', 'penulis' => 'Mela Faradika, Wayan Budiarsa Suyasa, Mohammad Ikbal, Galih Rahmat Jatnika, Raden Roro Dita Arviananda, Diah Kusmardini, Ganjar Fadillah, Cahyaning Rini Utami', 'penulis_route' => 'dosen.raden-roro-dita', 'kategori' => 'non-fiksi', 'label' => 'Book Chapter', 'tahun' => 2026, 'isbn' => '978-634-7526-21-2', 'cover' => 'images/buku/kimia-lingkungan.png'],
            ['judul' => 'Inovasi Keinsinyuran untuk Reindustrialisasi: Mewujudkan Kemandirian Teknologi dan Ekonomi', 'penulis' => 'Mukhlisin, M. Ridha Al Mustafa, Andi Sahputra Depari, Muhammad Idris Juradi, Ratnah', 'penulis_route' => 'dosen.ridha-al-mustafa', 'kategori' => 'non-fiksi', 'label' => 'Buku Referensi', 'tahun' => 2025, 'isbn' => null, 'cover' => 'images/buku/inovasi-keinsinyuran-untuk-reindustrialisasi.jpg'],
            ['judul' => 'Konstruksi dan Pemeliharaan Jalan', 'penulis' => 'Munadrah, Zainal Abidin, Kukuh Mahi Sudrajat, Muhamad Anugerah Ramadhan, Muhammad Djaya Bakri, Eva Olivia Hutasoit, Kiki Frida Sulistyani, Iif Ahmad Syarif, Mariana Diah Puspitasari, Azis Susanto, Ahmad Jihad, Kartika Seinari Manggala', 'penulis_route' => 'dosen.kartika-seinari', 'kategori' => 'non-fiksi', 'label' => 'Buku Referensi', 'tahun' => 2026, 'isbn' => '9786347905208', 'cover' => 'images/buku/konstruksi-dan-pemeliharaan-jalan.jpg'],
            ['judul' => 'Manajemen Konstruksi', 'penulis' => 'Israjunna, Effy Hidayaty, M. Ridha Al Mustafa, Syahidus Syuhada, Sri Wanto, Indrajathie Aziz, Miskar Maini, Galih Rio Prayogi, Kartika Seinari Manggala, Junita Eka Susanti, Putri Ayu Dwiyana', 'penulis_route' => 'dosen.kartika-seinari', 'kategori' => 'non-fiksi', 'label' => 'Buku Referensi', 'tahun' => 2025, 'isbn' => '9786347310439', 'cover' => 'images/buku/manajemen-konstruksi.jpg'],
            ['judul' => 'Transportasi Perkerasan Jalan', 'penulis' => 'Andi Ibrahim Yunus, Norca Praditya, Isra Junna, Suyuti, Munadrah, Ahmad Tamsil Yunus, Efrilia Rahmadona, Yanny Febry Fitriani Sofyan, Intan Nuriskha Rachma, Shanti Astri Noviani, Novita Pradani', 'penulis_route' => 'dosen.shanti-astri-noviani', 'kategori' => 'non-fiksi', 'label' => 'Buku Referensi', 'tahun' => 2025, 'isbn' => '978-634-7310-03-3', 'cover' => 'images/buku/transportasi-perkerasan-jalan.jpg'],
            ['judul' => 'Timbunan dan Konstruksi Penahan Tanah', 'penulis' => 'Muhammad Nadir, Paharuddin, Syatir Suaib, Nur Aulia, Hamriani Ryka, Irwan, Beny Harjadi, Shanti Astri Noviani, Hadi Surya Wibawanto Sunarwadi', 'penulis_route' => 'dosen.shanti-astri-noviani', 'kategori' => 'non-fiksi', 'label' => 'Buku Referensi', 'tahun' => 2026, 'isbn' => '978-634-7660-00-8', 'cover' => 'images/buku/timbunan-dan-konstruksi-penahan-tanah.jpg'],
            ['judul' => 'Manajemen Sungai dan Banjir: Adaptasi terhadap Perubahan Iklim Global', 'penulis' => 'Andhy Romdani, S.T., M.Eng., Ph.D.', 'penulis_route' => 'dosen.andhy-romdani', 'kategori' => 'non-fiksi', 'label' => 'Monograf', 'tahun' => null, 'isbn' => '978-623-8221-10-3', 'cover' => 'images/buku/manajemen-sungai-dan-banjir-adaptasi-terhadap-perubahan-iklim-global.png'],
            ['judul' => 'Hidrodinamika Pantai dan Proteksi Kawasan Pesisir', 'penulis' => 'Andhy Romdani, S.T., M.Eng., Ph.D.', 'penulis_route' => 'dosen.andhy-romdani', 'kategori' => 'non-fiksi', 'label' => 'Monograf', 'tahun' => null, 'isbn' => '978-623-8267-23-4', 'cover' => 'images/buku/hidrodinamika-pantai-dan-proteksi-kawasan-pesisir.jpeg'],
            ['judul' => 'Mekanisme Pendangkalan di Alur Pelayaran Pelabuhan dan Solusi Komprehensifnya', 'penulis' => 'Andhy Romdani, S.T., M.Eng., Ph.D.', 'penulis_route' => 'dosen.andhy-romdani', 'kategori' => 'non-fiksi', 'label' => 'Monograf', 'tahun' => null, 'isbn' => '978-623-8221-67-7', 'cover' => 'images/buku/mekanisme-pendangkalan-di-alur-pelayaran-pelabuhan-dan-solusi-komprehensifnya.jpg'],
            ['judul' => 'Teknik Irigasi dan Perencanaan Swasembada Pangan', 'penulis' => 'Andhy Romdani, S.T., M.Eng., Ph.D.', 'penulis_route' => 'dosen.andhy-romdani', 'kategori' => 'non-fiksi', 'label' => 'Buku Referensi', 'tahun' => null, 'isbn' => '973-623-8267-39-2', 'cover' => 'images/buku/teknik-irigasi-dan-perencanaan-swasembada-pangan.jpg'],
            ['judul' => 'Estuari: Konsep Dasar dan Pengembangan Potensi Muara Sungai', 'penulis' => 'Andhy Romdani, S.T., M.Eng., Ph.D.', 'penulis_route' => 'dosen.andhy-romdani', 'kategori' => 'non-fiksi', 'label' => 'Monograf', 'tahun' => null, 'isbn' => '978-623-8313-56-1', 'cover' => 'images/buku/estuari-konsep-dasar-dan-usaha-pengembangan-potensi-muara-sungai.png'],
            ['judul' => 'Transpor Sedimen: Proses, Efek, dan Morfodinamika Pantai', 'penulis' => 'Andhy Romdani, S.T., M.Eng., Ph.D.', 'penulis_route' => 'dosen.andhy-romdani', 'kategori' => 'non-fiksi', 'label' => 'Monograf', 'tahun' => null, 'isbn' => '978-623-8496-78-5', 'cover' => 'images/buku/transpor-sedimen-proses-efek-dan-morfodinamika-pantai-2.jpg'],
            ['judul' => 'Mekanika Fluida: Teori Fundamental dan Aplikasinya', 'penulis' => 'Andhy Romdani, S.T., M.Eng., Ph.D.', 'penulis_route' => 'dosen.andhy-romdani', 'kategori' => 'non-fiksi', 'label' => 'Buku Referensi', 'tahun' => null, 'isbn' => '978-623-508-029-1', 'cover' => 'images/buku/mekanika-fluida-teori-fundamental-dan-aplikasinya.jpg'],
            ['judul' => 'How to Write and Publish your First Research Paper (Cara Jitu Tembus Publikasi Artikel di Jurnal Internasional)', 'penulis' => 'Andhy Romdani, S.T., M.Eng., Ph.D.', 'penulis_route' => 'dosen.andhy-romdani', 'kategori' => 'non-fiksi', 'label' => 'Buku Referensi', 'tahun' => null, 'isbn' => '978-624-226-022-7', 'cover' => 'images/buku/how-to-write-and-publish-your-first-research-paper.jpg'],
            ['judul' => 'Soal dan Penyelesaian Mekanika Fluida Dasar', 'penulis' => 'Andhy Romdani, S.T., M.Eng., Ph.D.', 'penulis_route' => 'dosen.andhy-romdani', 'kategori' => 'non-fiksi', 'label' => 'Buku Referensi', 'tahun' => null, 'isbn' => '978-623-508-432-9', 'cover' => 'images/buku/soal-dan-penyelesaian-mekanika-fluida-dasar.jpg'],
            ['judul' => 'Hidrolika: Dasar-dasar, Aplikasi, dan Perencanaan Saluran Terbuka', 'penulis' => 'Andhy Romdani, S.T., M.Eng., Ph.D.', 'penulis_route' => 'dosen.andhy-romdani', 'kategori' => 'non-fiksi', 'label' => 'Buku Referensi', 'tahun' => null, 'isbn' => '978-624-226-427-0', 'cover' => 'images/buku/hidraulika-dasar-dasar-aplikasi-dan-perencanaan-saluran-terbuka.jpg'],
            ['judul' => 'Compound Flooding: Mekanisme, Risiko, dan Strategi Ketahanan terhadap Perubahan Iklim', 'penulis' => 'Andhy Romdani, S.T., M.Eng., Ph.D.', 'penulis_route' => 'dosen.andhy-romdani', 'kategori' => 'non-fiksi', 'label' => 'Monograf', 'tahun' => null, 'isbn' => '978-624-226-450-8', 'cover' => 'images/buku/compound-flooding-di-pantai-dan-estuari.jpg'],
            ['judul' => 'Soal dan Solusi untuk Hidrolika', 'penulis' => 'Andhy Romdani, S.T., M.Eng., Ph.D.', 'penulis_route' => 'dosen.andhy-romdani', 'kategori' => 'non-fiksi', 'label' => 'Buku Referensi', 'tahun' => null, 'isbn' => '978-624-226-567-3', 'cover' => 'images/buku/soal-dan-solusi-untuk-hidraulika.jpg'],
            ['judul' => '6 Hero dan Ancaman Bom di Borobudur (Seri 1): Aksi Penyelamatan Kocak Dimulai', 'penulis' => 'Andhy Romdani, S.T., M.Eng., Ph.D.', 'penulis_route' => 'dosen.andhy-romdani', 'kategori' => 'fiksi', 'label' => 'Novel Fiksi', 'tahun' => null, 'isbn' => '978-623-508-060-4', 'cover' => 'images/buku/6-hero-dan-ancaman-bom-di-borobudur-seri-1.jpg'],
            ['judul' => '6 Hero dan Ancaman Bom di Borobudur (Seri 2): Pelumpuhan Profesor Gila Peramu Formula Penghancur', 'penulis' => 'Andhy Romdani, S.T., M.Eng., Ph.D.', 'penulis_route' => 'dosen.andhy-romdani', 'kategori' => 'fiksi', 'label' => 'Novel Fiksi', 'tahun' => null, 'isbn' => '978-623-508-074-1', 'cover' => 'images/buku/6-hero-dan-ancaman-bom-di-borobudur-seri-2.jpg'],
            ['judul' => 'Dua Burung Gereja di Kubah Emas Masjid', 'penulis' => 'Andhy Romdani, S.T., M.Eng., Ph.D.', 'penulis_route' => 'dosen.andhy-romdani', 'kategori' => 'fiksi', 'label' => 'Novel Fiksi', 'tahun' => null, 'isbn' => '978-623-508-037-6', 'cover' => 'images/buku/dua-burung-gereja-di-kubah-emas-masjid.jpg'],
            ['judul' => 'Adam dan Hawa: Ketika Mereka Bukan dari Surga', 'penulis' => 'Andhy Romdani, S.T., M.Eng., Ph.D.', 'penulis_route' => 'dosen.andhy-romdani', 'kategori' => 'fiksi', 'label' => 'Novel Fiksi', 'tahun' => null, 'isbn' => '978-624-226-110-1', 'cover' => 'images/buku/adam-dan-hawa-ketika-mereka-bukan-dari-surga.jpg'],
            ['judul' => 'Dasar-Dasar Survey dan Pemetaan', 'penulis' => 'Hidayanto, S.T., M.T.', 'penulis_route' => 'dosen.hidayanto', 'kategori' => 'non-fiksi', 'label' => 'Buku Referensi', 'tahun' => 2025, 'isbn' => '978-634-7214-92-8', 'cover' => 'images/buku/dasar-dasar-survey-dan-pemetaan.jpg'],
            ['judul' => 'Manajemen Proyek', 'penulis' => 'Sandra Melly, Iranita Haryono, Ely Mulyati, Dyah Setyawati, Andi Ibrahim Yunus, Hidayanto, Eddy Jajang Jaya Atmaja, Ulmardi', 'penulis_route' => 'dosen.hidayanto', 'kategori' => 'non-fiksi', 'label' => 'Buku Referensi', 'tahun' => 2024, 'isbn' => '978-623-8722-77-8', 'cover' => 'images/buku/manajemen-proyek.jpg'],
            ['judul' => 'Drainase Perkotaan', 'penulis' => 'Intan Nuriskha Rachma, Effy Hidayaty, Muh. Taufik Iqbal, Muji Listyo Widodo, Miskar Maini, Ahmad Syapawi, Erni Yuniarti, Tera Melya Patrice Sihombing, Anna Rosytha, Eris Nur Dirman', 'penulis_route' => 'dosen.intan-nuriskha', 'kategori' => 'non-fiksi', 'label' => 'Buku Referensi', 'tahun' => 2026, 'isbn' => '978-634-7526-35-9', 'cover' => 'images/buku/drainase-perkotaan.jpg'],
            ['judul' => 'Teknologi Beton', 'penulis' => 'Intan Nuriskha Rachma, Hermon Frederik Tambunan, Euis Kania Kurniawati, Sari Utama Dewi, Budwi Harsono, Siska Apriwelni, Anni Susilowati, Rizki Prasetiya, Fransisca Maria Farida, Rifkah, Bernaditha Catur Marina', 'penulis_route' => 'dosen.intan-nuriskha', 'kategori' => 'non-fiksi', 'label' => 'Buku Referensi', 'tahun' => 2026, 'isbn' => '978-634-7905-78-9', 'cover' => 'images/buku/teknologi-beton.jpg'],
            ['judul' => 'Mekanika Bahan', 'penulis' => 'Sri Agustin, Sary Shandy, Anhar Khalid, Arina Fatharani, Intan Nuriskha Rachma, Firda Herlina, Akbar Ela Heka', 'penulis_route' => 'dosen.intan-nuriskha', 'kategori' => 'non-fiksi', 'label' => 'Buku Ajar', 'tahun' => 2025, 'isbn' => '978-634-7214-53-9', 'cover' => 'images/buku/mekanika-bahan.jpg'],
        ];

        foreach (array_reverse($books) as $row) {
            if (! empty($row['cover'])) {
                $source = public_path($row['cover']);
                $target = 'buku-covers/' . basename($row['cover']);

                if (is_file($source)) {
                    if (! Storage::disk('public')->exists($target)) {
                        Storage::disk('public')->put($target, file_get_contents($source));
                    }

                    $row['cover'] = $target;
                }
            }

            $lookup = ! empty($row['isbn'])
                ? ['isbn' => $row['isbn'], 'penulis_route' => $row['penulis_route']]
                : ['judul' => $row['judul'], 'penulis_route' => $row['penulis_route'], 'tahun' => $row['tahun']];

            Buku::updateOrCreate(
                $lookup,
                array_merge($row, ['is_published' => true])
            );
        }
    }
}
