<?php

namespace Database\Seeders;

use App\Models\ProsesPublikasi;
use Illuminate\Database\Seeder;

class ProsesPublikasiSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            [
                'nama_mahasiswa' => 'Fahmi Rahmat Amanulloh',
                'npm' => '227011001',
                'judul_artikel' => 'Does ENSO-driven Climate Variability Increase Coastal Flooding? Insights from the Brebes Coastal Area, Indonesia',
                'dosen_pembimbing_1' => 'Andhy Romdani, S.T., M.Eng., Ph.D.',
                'dosen_pembimbing_2' => 'Galih Rahmat Jatnika, S.T., M.T.',
                'dosen_penguji_1' => 'Dr. Ir. Empung, S.T., M.T.',
                'dosen_penguji_2' => 'Ir. Pengki Irawan, S.TP., M.Si.',
                'konten_berita' => 'prestasi/unsil-fahmi-rahmat.jpeg',
                'nama_jurnal' => 'Journal of Natural Hazards Research',
                'sinta' => null,
                'scopus' => 'Q1',
                'tanggal_terbit' => '2025-10-21',
                'link' => 'https://radartasik.id/2025/10/26/fahmi-rahmat-amanulloh-mahasiswa-unsil-berhasil-terbitkan-tiga-jurnal-internasional/',
                'progres' => 'Published',
                'status' => 'Selesai',
                'urutan' => 1,
                'is_published' => true,
            ],
            [
                'nama_mahasiswa' => 'Muhammad Raka El Ghifari',
                'npm' => '217011002',
                'judul_artikel' => 'Analisis Dinamika Sedimen dan Proteksi Wilayah Pantai Pesisir Selatan Jawa Barat',
                'dosen_pembimbing_1' => 'Andhy Romdani, S.T., M.Eng., Ph.D.',
                'dosen_pembimbing_2' => 'Raden Roro Dita Arviananda, S.Pd., M.Eng.',
                'dosen_penguji_1' => 'Herianto, S.T., M.T.',
                'dosen_penguji_2' => 'Novia Komala Sari, S.Pd., M.T.',
                'konten_berita' => 'prestasi/unsil-muhammad-raka.jpeg',
                'nama_jurnal' => 'Journal of Civil Engineering Forum',
                'sinta' => 'Sinta 1',
                'scopus' => 'Q2',
                'tanggal_terbit' => '2025-08-21',
                'link' => 'https://unsil.ac.id/2025/08/22/muhammad-raka-el-ghifari-lulusan-teknik-sipil-unsil-taklukkan-dua-jurnal-internasional-bereputasi-scopus/',
                'progres' => 'Published',
                'status' => 'Selesai',
                'urutan' => 2,
                'is_published' => true,
            ],
            [
                'nama_mahasiswa' => 'Nadia Kusuma Putri',
                'npm' => '227011034',
                'judul_artikel' => 'Evaluasi Kinerja Campuran Aspal Beton AC-WC dengan Bahan Tambah Limbah Plastik Polipropilena',
                'dosen_pembimbing_1' => 'Herianto, S.T., M.T.',
                'dosen_pembimbing_2' => 'Ir. Nina Herlina, Dra., M.T.',
                'dosen_penguji_1' => 'Ir. Hendra, S.T., M.Sc.',
                'dosen_penguji_2' => 'Dr. Gary Raya Prima, S.Pd., M.T.',
                'nama_jurnal' => 'Jurnal Konstruksia',
                'sinta' => 'Sinta 2',
                'scopus' => null,
                'tanggal_terbit' => '2026-11-18',
                'link' => 'https://jurnal.umj.ac.id/index.php/konstruksia',
                'progres' => 'Accepted / LoA',
                'status' => 'Disetujui',
                'urutan' => 3,
                'is_published' => true,
            ],
            [
                'nama_mahasiswa' => 'Dimas Pratama Putra',
                'npm' => '227011058',
                'judul_artikel' => 'Analisis Daya Dukung Fondasi Tiang Bor pada Tanah Lempung Lunak Menggunakan Pemodelan Elemen Hingga',
                'dosen_pembimbing_1' => 'Zakwan Gusnadi, S.T., M.T.',
                'dosen_pembimbing_2' => 'Ir. Fitriana Sarifah, S.T., M.T.',
                'dosen_penguji_1' => 'Dr. Ir. Empung, S.T., M.T.',
                'dosen_penguji_2' => 'Galih Rahmat Jatnika, S.T., M.T.',
                'nama_jurnal' => 'Jurnal Teknik Sipil',
                'sinta' => 'Sinta 3',
                'scopus' => null,
                'tanggal_terbit' => null,
                'link' => null,
                'progres' => 'Under Review',
                'status' => 'Diproses',
                'urutan' => 4,
                'is_published' => true,
            ],
            [
                'nama_mahasiswa' => 'Alya Ramadhani',
                'npm' => '237011019',
                'judul_artikel' => 'Penerapan Building Information Modeling (BIM) 4D untuk Optimasi Penjadwalan Proyek Gedung Bertingkat',
                'dosen_pembimbing_1' => 'Dr. Gary Raya Prima, S.Pd., M.T.',
                'dosen_pembimbing_2' => 'Novia Komala Sari, S.Pd., M.T.',
                'dosen_penguji_1' => 'Herianto, S.T., M.T.',
                'dosen_penguji_2' => 'Ir. Nina Herlina, Dra., M.T.',
                'nama_jurnal' => 'Journal of Applied Civil and Environmental Engineering',
                'sinta' => 'Sinta 2',
                'scopus' => null,
                'tanggal_terbit' => null,
                'link' => null,
                'progres' => 'Revisi Naskah',
                'status' => 'Revisi',
                'urutan' => 5,
                'is_published' => true,
            ],
        ];

        foreach ($samples as $sample) {
            ProsesPublikasi::updateOrCreate(
                ['npm' => $sample['npm'], 'judul_artikel' => $sample['judul_artikel']],
                $sample
            );
        }
    }
}
