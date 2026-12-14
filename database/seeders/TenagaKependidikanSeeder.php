<?php

namespace Database\Seeders;

use App\Models\TenagaKependidikan;
use Illuminate\Database\Seeder;

class TenagaKependidikanSeeder extends Seeder
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function profiles(): array
    {
        return [
            [
                'slug' => 'tazkiatunafs-sholihah',
                'nama' => 'Tazkiatunafs Sholihah, S.T.',
                'nip' => '199807272025062013',
                'jabatan' => 'Pranata Laboratorium Pendidikan Ahli Pertama',
                'bidang' => 'laboratorium',
                'homebase' => 'Program Studi S-1 Teknik Sipil • Fakultas Teknik Universitas Siliwangi',
                'email' => null,
                'telepon' => null,
                'foto' => 'images/tendik/tazkiatunafs-sholihah.jpg',
                'biografi' => 'Pranata Laboratorium Pendidikan Ahli Pertama pada Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi sejak tahun 2025. Alumni Sarjana Teknik Sipil Universitas Siliwangi (lulus tahun 2022) dengan pengalaman teknis pada proyek konstruksi bendungan strategis nasional, pendampingan tata guna air irigasi, pengawasan konsultan, serta pekerjaan estimator dan drafter infrastruktur jalan dan sumber daya air.',
                'keahlian' => [
                    'Pengelolaan Laboratorium Teknik Sipil',
                    'Drafting & Gambar Teknik (CAD)',
                    'Estimasi Biaya Konstruksi',
                    'Pengawasan Konstruksi & Irigasi',
                ],
                'pendidikan' => [
                    [
                        'jenjang' => 'S-1',
                        'periode' => 'Lulus 2022',
                        'institusi' => 'Universitas Siliwangi',
                        'prodi' => 'Jurusan Teknik Sipil',
                        'tugas_akhir' => 'Bandingan Analisis Gagal Lahan Pada Daerah Irigasi Cimulu',
                        'pembimbing' => 'Dr. Ir. H. Asep Kurnia Hidayat, M.T. (Pembimbing 1); Ir. Pengki Irawan, S.TP., M.Si. (Pembimbing 2); Novia Komala Sari, S.Pd., M.T. (Penguji)',
                    ],
                ],
                'pengalaman_kerja' => [
                    [
                        'tag' => 'Pranata Laboratorium Pendidikan Ahli Pertama',
                        'periode' => '2025 – Sekarang',
                        'instansi' => 'Teknik Sipil, Fakultas Teknik, Universitas Siliwangi',
                        'jabatan' => 'Pranata Laboratorium Pendidikan Ahli Pertama',
                        'deskripsi' => 'Mendukung operasional praktikum, pengelolaan alat pengujian, dan layanan laboratorium Program Studi S-1 Teknik Sipil FT UNSIL.',
                    ],
                    [
                        'tag' => 'Tenaga Teknis - Drafter',
                        'periode' => '2024',
                        'instansi' => 'UPTD Wilayah V Bina Marga Jawa Barat',
                        'jabatan' => 'Tenaga Teknis - Drafter',
                        'deskripsi' => 'Penyusunan gambar teknis dan dokumentasi rekayasa jalan serta infrastruktur kebinamargaan.',
                    ],
                    [
                        'tag' => 'Tenaga Teknis - Estimator',
                        'periode' => '2023',
                        'instansi' => 'UPTD Wilayah V Bina Marga Jawa Barat',
                        'jabatan' => 'Tenaga Teknis - Estimator',
                        'deskripsi' => 'Perhitungan volume pekerjaan dan estimasi rencana anggaran biaya pekerjaan jalan dan jembatan.',
                    ],
                    [
                        'tag' => 'Konsultan Pengawas',
                        'periode' => '2023',
                        'instansi' => 'PT Geodinamik Konsultan',
                        'jabatan' => 'Konsultan Pengawas',
                        'deskripsi' => 'Pengawasan mutu pelaksanaan pekerjaan konstruksi dan pelaporan progres lapangan.',
                    ],
                    [
                        'tag' => 'Tenaga Pendamping Masyarakat',
                        'periode' => '2023',
                        'instansi' => 'Program Percepatan Peningkatan Tata Guna Air Irigasi (P3-TGAI) BBWS Cimanuk Cisanggarung',
                        'jabatan' => 'Tenaga Pendamping Masyarakat',
                        'deskripsi' => 'Pendampingan teknis dan administrasi P3A dalam pembangunan serta peningkatan jaringan irigasi desa.',
                    ],
                    [
                        'tag' => 'Freelance Drafter',
                        'periode' => '2023',
                        'instansi' => 'PT Infinity Land Connecting',
                        'jabatan' => 'Freelance Drafter',
                        'deskripsi' => 'Penyusunan gambar perencanaan kerja dan detail teknis proyek.',
                    ],
                    [
                        'tag' => 'Magang Proyek',
                        'periode' => '2020',
                        'instansi' => 'Proyek Bendungan Leuwikeris Paket 4 – Waskita Karya–BRP–Hutama Karya KSO',
                        'jabatan' => 'Mahasiswa Magang',
                        'deskripsi' => 'Pelaksanaan kerja praktik lapangan pada Proyek Strategis Nasional Bendungan Leuwikeris Paket 4.',
                    ],
                ],
                'urutan' => 2,
                'is_published' => true,
            ],
            [
                'slug' => 'cucu-saepudin',
                'nama' => 'Cucu Saepudin, S.T.',
                'nip' => null,
                'jabatan' => 'Laboran Teknik Sipil',
                'bidang' => 'laboratorium',
                'homebase' => 'Program Studi S-1 Teknik Sipil • Fakultas Teknik Universitas Siliwangi',
                'email' => 'cucusaepudin28@gmail.com',
                'telepon' => '(0265) 330634',
                'foto' => 'images/tendik/cucu-saepudin.jpg',
                'biografi' => 'Tenaga Kependidikan (Laboran) pada Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi (Jl. Mugarsari, Kec. Tamansari, Kota Tasikmalaya). Alumni S-1 Teknik Sipil Universitas Siliwangi (2006–2012) yang memiliki rekam jejak luas sejak tahun 2007 dalam perencanaan struktur bangunan gedung, jembatan, jaringan irigasi, breakwater pelabuhan, investigasi tanah lapangan (Sondir & SPT), serta manajemen proyek konstruksi industri dan bangunan bertingkat.',
                'keahlian' => [
                    'Investigasi Tanah (Uji Sondir & SPT)',
                    'Analisis & Perencanaan Struktur Gedung',
                    'Perencanaan & Pengawasan Jembatan',
                    'Manajemen Proyek Konstruksi (PM / SM / QS / QC)',
                    'Bangunan Pantai (Breakwater) & Irigasi',
                ],
                'pendidikan' => [
                    [
                        'jenjang' => 'S-1',
                        'periode' => '2006 – 2012',
                        'institusi' => 'Universitas Siliwangi',
                        'prodi' => 'Jurusan Teknik Sipil',
                        'tugas_akhir' => "1. Perencanaan gedung perkuliahan di Kota Tasikmalaya\n2. Analisis variasi tipe dinding penahan tanah\n3. Aplikasi MS Project pada proyek RUSUNAWA UNSIL UNPER\n4. Campuran beton mutu tinggi 55 MPa dengan bahan tambah Sikamen\n5. Analisis struktur beton bertulang dan struktur komposit jembatan BBI Perikanan Kab. Ciamis",
                        'pembimbing' => 'Ir. Agus Widodo; Herianto, M.T.; Dr. Ir. Yusep Ramdani, M.T.; Ir. Murdini Mukshin, M.T.',
                    ],
                ],
                'pengalaman_kerja' => [
                    [
                        'tag' => 'Anggota',
                        'periode' => '2025',
                        'instansi' => 'Perhitungan Struktur Gedung Asrama (5 Lantai) Pesantren Al-Idrisiyyah Cisayong Kab. Tasikmalaya',
                        'jabatan' => 'Tim Struktur',
                        'deskripsi' => 'Perhitungan struktur bangunan gedung asrama 5 lantai Pesantren Al-Idrisiyyah Cisayong Kabupaten Tasikmalaya.',
                    ],
                    [
                        'tag' => 'Anggota',
                        'periode' => '2025',
                        'instansi' => 'Pengujian Daya Dukung Tanah dengan Alat SPT Gedung Asrama (5 Lantai) Pesantren Al-Idrisiyyah Cisayong',
                        'jabatan' => 'Tim Pengujian Tanah (SPT)',
                        'deskripsi' => 'Investigasi geoteknik lapangan menggunakan uji Standard Penetration Test (SPT) di Kabupaten Tasikmalaya.',
                    ],
                    [
                        'tag' => 'Anggota',
                        'periode' => '2020',
                        'instansi' => 'Analisis Struktur Gedung Bustanul Arifin Kampus 1 UNSIL',
                        'jabatan' => 'Tim Analisis Struktur',
                        'deskripsi' => 'Evaluasi dan analisis struktur Gedung Bustanul Arifin Kampus 1 Universitas Siliwangi.',
                    ],
                    [
                        'tag' => 'Anggota',
                        'periode' => '2017',
                        'instansi' => 'Perencanaan Jalan Kampus 2 Mugarsari Tahap II',
                        'jabatan' => 'Tim Perencanaan Jalan',
                        'deskripsi' => 'Perencanaan teknis infrastruktur jalan kawasan Kampus 2 Mugarsari UNSIL Tahap II.',
                    ],
                    [
                        'tag' => 'Ketua',
                        'periode' => '2016',
                        'instansi' => 'Pengawasan Jembatan Pantai Timur Kab. Pangandaran',
                        'jabatan' => 'Ketua Tim Pengawasan',
                        'deskripsi' => 'Pengawasan pelaksanaan konstruksi Jembatan Pantai Timur Kabupaten Pangandaran.',
                    ],
                    [
                        'tag' => 'Ketua',
                        'periode' => '2016',
                        'instansi' => 'Pengawasan Jembatan Madasari Kab. Pangandaran',
                        'jabatan' => 'Ketua Tim Pengawasan',
                        'deskripsi' => 'Pengawasan pelaksanaan konstruksi Jembatan Madasari Kabupaten Pangandaran.',
                    ],
                    [
                        'tag' => 'Ketua',
                        'periode' => '2016',
                        'instansi' => 'Pengawasan Jembatan Gimbal Kab. Pangandaran',
                        'jabatan' => 'Ketua Tim Pengawasan',
                        'deskripsi' => 'Pengawasan pelaksanaan konstruksi Jembatan Gimbal Kabupaten Pangandaran.',
                    ],
                    [
                        'tag' => 'Ketua',
                        'periode' => '2016',
                        'instansi' => 'Pengawasan Jembatan Sintok Kab. Pangandaran',
                        'jabatan' => 'Ketua Tim Pengawasan',
                        'deskripsi' => 'Pengawasan pelaksanaan konstruksi Jembatan Sintok Kabupaten Pangandaran.',
                    ],
                    [
                        'tag' => 'Anggota',
                        'periode' => '2016',
                        'instansi' => 'Perencanaan Jembatan Pantai Timur Kab. Pangandaran',
                        'jabatan' => 'Tim Perencanaan Jembatan',
                        'deskripsi' => 'Perencanaan teknis struktur Jembatan Pantai Timur Kabupaten Pangandaran.',
                    ],
                    [
                        'tag' => 'Anggota',
                        'periode' => '2016',
                        'instansi' => 'Perencanaan Jembatan Madasari Kab. Pangandaran',
                        'jabatan' => 'Tim Perencanaan Jembatan',
                        'deskripsi' => 'Perencanaan teknis struktur Jembatan Madasari Kabupaten Pangandaran.',
                    ],
                    [
                        'tag' => 'Anggota',
                        'periode' => '2016',
                        'instansi' => 'Perencanaan Jembatan Gimbal Kab. Pangandaran',
                        'jabatan' => 'Tim Perencanaan Jembatan',
                        'deskripsi' => 'Perencanaan teknis struktur Jembatan Gimbal Kabupaten Pangandaran.',
                    ],
                    [
                        'tag' => 'Anggota',
                        'periode' => '2016',
                        'instansi' => 'Perencanaan Jembatan Sintok Kab. Pangandaran',
                        'jabatan' => 'Tim Perencanaan Jembatan',
                        'deskripsi' => 'Perencanaan teknis struktur Jembatan Sintok Kabupaten Pangandaran.',
                    ],
                    [
                        'tag' => 'Ketua',
                        'periode' => '2015',
                        'instansi' => 'Pengawasan Sarana Pelabuhan Penangkapan Ikan PPI Cikidang Kab. Pangandaran (CV. CES)',
                        'jabatan' => 'Ketua Tim Pengawasan',
                        'deskripsi' => 'Pengawasan pembangunan sarana pelabuhan penangkapan ikan PPI Cikidang Kabupaten Pangandaran.',
                    ],
                    [
                        'tag' => 'Ketua',
                        'periode' => '2015',
                        'instansi' => 'Pengawasan Pengerukan Pelabuhan Penangkapan Ikan PPI Cikidang Kab. Pangandaran (CV. CES)',
                        'jabatan' => 'Ketua Tim Pengawasan',
                        'deskripsi' => 'Pengawasan pekerjaan pengerukan kolam Pelabuhan Penangkapan Ikan PPI Cikidang Kabupaten Pangandaran.',
                    ],
                    [
                        'tag' => 'Ketua',
                        'periode' => '2014',
                        'instansi' => 'Proyek Pembangunan Supermarket Borma Katapang Bandung (PT. AJS)',
                        'jabatan' => 'PM (Project Manager)',
                        'deskripsi' => 'Manajemen proyek pembangunan gedung Supermarket Borma Katapang, Bandung.',
                    ],
                    [
                        'tag' => 'Ketua',
                        'periode' => '2014',
                        'instansi' => 'Proyek Pembangunan Pabrik dan Gudang Eiger Tahap II (PT. AJS)',
                        'jabatan' => 'PM (Project Manager)',
                        'deskripsi' => 'Manajemen proyek pembangunan fasilitas pabrik dan gudang Eiger Tahap II.',
                    ],
                    [
                        'tag' => 'Ketua',
                        'periode' => '2014',
                        'instansi' => 'Proyek Pembangunan Pabrik HALDIN Kawasan Industri MM 2100 (PT. AJS)',
                        'jabatan' => 'PM (Project Manager)',
                        'deskripsi' => 'Manajemen proyek pembangunan pabrik industri PT HALDIN di Kawasan Industri MM 2100.',
                    ],
                    [
                        'tag' => 'Anggota',
                        'periode' => '2013',
                        'instansi' => 'Proyek Pembangunan Pabrik HALDIN Kawasan Industri MM 2100 (PT. AJS)',
                        'jabatan' => 'SM (Site Manager)',
                        'deskripsi' => 'Pengendalian operasional lapangan proyek pembangunan pabrik PT HALDIN Kawasan Industri MM 2100.',
                    ],
                    [
                        'tag' => 'Anggota',
                        'periode' => '2012',
                        'instansi' => 'Proyek Pembangunan Pabrik Wafer Karina Nabati Rancaekek (PT. AJS)',
                        'jabatan' => 'SE (Site Engineer)',
                        'deskripsi' => 'Rekayasa teknik dan koordinasi pelaksanaan lapangan pembangunan pabrik wafer Rancaekek.',
                    ],
                    [
                        'tag' => 'Anggota',
                        'periode' => '2012',
                        'instansi' => 'Proyek Pembangunan Pabrik Kertas Eco Paper Indonesia Cibogo Kab. Subang (PT. AJS)',
                        'jabatan' => 'QC (Quantity Control)',
                        'deskripsi' => 'Pengendalian kuantitas dan kesesuaian pelaksanaan proyek pembangunan pabrik kertas Cibogo, Subang.',
                    ],
                    [
                        'tag' => 'Anggota',
                        'periode' => '2012',
                        'instansi' => 'Proyek Pembangunan Pabrik & Gudang SHARP Electronic Indonesia KIIC Karawang Barat',
                        'jabatan' => 'QS (Quantity Surveyor) • PT. AJS, PT. MSA, Shimizu Kontraktor',
                        'deskripsi' => 'Perhitungan kuantitas pekerjaan proyek pabrik dan gudang SHARP Electronic Indonesia KIIC Karawang Barat.',
                    ],
                    [
                        'tag' => 'Anggota',
                        'periode' => '2011',
                        'instansi' => 'Perencanaan Jembatan BBI Perikanan Kab. Ciamis (CV. CES)',
                        'jabatan' => 'Tim Perencanaan',
                        'deskripsi' => 'Perencanaan struktur jembatan BBI Perikanan Kabupaten Ciamis.',
                    ],
                    [
                        'tag' => 'Anggota',
                        'periode' => '2009',
                        'instansi' => 'Perencanaan Break Water Bojongsalawe Kab. Pangandaran (CV. CES)',
                        'jabatan' => 'Tim Perencanaan',
                        'deskripsi' => 'Perencanaan struktur bangunan pemecah gelombang (breakwater) Bojongsalawe Kab. Pangandaran.',
                    ],
                    [
                        'tag' => 'Anggota',
                        'periode' => '2009',
                        'instansi' => 'Perencanaan Break Water Pelabuhan PPI Cikidang Kab. Pangandaran (CV. CES)',
                        'jabatan' => 'Tim Perencanaan',
                        'deskripsi' => 'Perencanaan bangunan pemecah gelombang (breakwater) Pelabuhan PPI Cikidang Kab. Pangandaran.',
                    ],
                    [
                        'tag' => 'Anggota',
                        'periode' => '2008',
                        'instansi' => 'Pendataan Jaringan Irigasi Citumang Kab. Pangandaran (CV. CES)',
                        'jabatan' => 'Tim Survei & Pendataan',
                        'deskripsi' => 'Inventarisasi dan pendataan teknis jaringan irigasi Citumang Kabupaten Pangandaran.',
                    ],
                    [
                        'tag' => 'Anggota',
                        'periode' => '2008',
                        'instansi' => 'Pendataan Jaringan Irigasi Selacai Kab. Ciamis (CV. CES)',
                        'jabatan' => 'Tim Survei & Pendataan',
                        'deskripsi' => 'Inventarisasi dan pendataan teknis jaringan irigasi Selacai Kabupaten Ciamis.',
                    ],
                    [
                        'tag' => 'Anggota',
                        'periode' => '2008',
                        'instansi' => 'Perencanaan Padat Karya Produktif Kota Tasikmalaya',
                        'jabatan' => 'Tim Perencanaan',
                        'deskripsi' => 'Penyusunan perencanaan program infrastruktur padat karya produktif Kota Tasikmalaya.',
                    ],
                    [
                        'tag' => 'Anggota',
                        'periode' => '2007',
                        'instansi' => 'Uji Sondir & Uji SPT Daya Dukung Tanah Gedung Rusunawa UNSIL Kampus 1 UNPER',
                        'jabatan' => 'Tim Geoteknik Lapangan',
                        'deskripsi' => 'Pengujian daya dukung tanah menggunakan uji sondir dan SPT untuk Gedung Rusunawa Universitas Siliwangi.',
                    ],
                    [
                        'tag' => 'Anggota',
                        'periode' => '2007',
                        'instansi' => 'Perencanaan Gedung Dinas Kehutanan dan Perkebunan Kab. Tasikmalaya (CV. CES)',
                        'jabatan' => 'Tim Perencanaan',
                        'deskripsi' => 'Perencanaan gedung Dinas Kehutanan dan Perkebunan Kabupaten Tasikmalaya.',
                    ],
                    [
                        'tag' => 'Anggota',
                        'periode' => '2007',
                        'instansi' => 'Uji Sondir Komplek Perkantoran Bupati Kab. Tasikmalaya',
                        'jabatan' => 'Tim Geoteknik Lapangan',
                        'deskripsi' => 'Pengujian sondir daya dukung tanah komplek perkantoran Bupati Kabupaten Tasikmalaya.',
                    ],
                    [
                        'tag' => 'Anggota',
                        'periode' => '2007',
                        'instansi' => 'Perencanaan Gedung Islamic Center Kec. Singaparna & Komplek Perkantoran Bupati Kab. Tasikmalaya (CV. CES)',
                        'jabatan' => 'Tim Perencanaan',
                        'deskripsi' => 'Perencanaan bangunan gedung Islamic Center Kecamatan Singaparna di komplek perkantoran Bupati Kab. Tasikmalaya.',
                    ],
                ],
                'urutan' => 1,
                'is_published' => true,
            ],
        ];
    }

    public function run(): void
    {
        foreach (static::profiles() as $row) {
            TenagaKependidikan::updateOrCreate(
                ['slug' => $row['slug']],
                $row,
            );
        }
    }
}
