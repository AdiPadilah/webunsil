<?php

namespace Database\Seeders;

use App\Models\ArsipSurat;
use Illuminate\Database\Seeder;

class ArsipSuratSeeder extends Seeder
{
    public function run(): void
    {
        self::syncInitialRecords();
    }

    public static function syncInitialRecords(): void
    {
        foreach (self::records() as $row) {
            $key = [
                'kategori' => $row['kategori'],
                'tahun' => $row['tahun'],
                'nomor_urut' => $row['nomor_urut'],
            ];

            $existing = ArsipSurat::query()->where($key)->first();
            $attributes = [
                'tanggal_surat' => $row['tanggal_surat'],
                'nomor_surat' => $row['nomor_surat'],
                'perihal' => $row['perihal'],
                'atas_nama' => $row['atas_nama'] ?? null,
                'tujuan' => $row['tujuan'] ?? null,
                'status' => $row['status'] ?? null,
                'keterangan' => $row['keterangan'] ?? null,
                'nama_dokumen' => $row['nama_dokumen'] ?? null,
                'is_published' => true,
            ];

            if ($existing) {
                $existing->update($attributes);
            } else {
                ArsipSurat::create(array_merge($key, $attributes));
            }
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function records(): array
    {
        $keluarRaw = <<<'CSV'
1|2026-11-03|226/UN.58.13.02/UN/2026|Undangan Sidang Akhir|Rizky Fauzan Kuswandin|Pembimbing dan Penguji|Selesai|
2|2026-11-03|227/UN.58.13.02/UN/2026|Undangan Sidang Akhir|Gresta Maulani|Pembimbing dan Penguji|Selesai|
3|2026-11-03|228/UN.58.13.02/AK/2026|Ajuan Surat Ketersediaan Dosen Team Teaching|Dari Jurusan|Dekan Fakultas Teknik|Dikembalikan|Dibuatkan langsung oleh jurusan ke dosen bersangkutan
4|2026-11-04|229/UN.58.13.02/ KR.01/2026|Permohonan Penerbitan Surat Tugas Tim Workshop ISO Fakultas Teknik|Andhy Romdani, Ph.D. DKK|Dekan Fakultas Teknik|Dikembalikan|Undangan acara ditetapkan oleh fakultas
5|2026-11-04|230/UN.58.13.02/ KR.01/2026|Permohonan Penerbitan Surat Tugas Mahasiswa Tim Workshop ISO Fakultas Teknik|Hardy Lowrensius Sianturi DKK|Dekan Fakultas Teknik|Dikembalikan|Undangan acara ditetapkan oleh fakultas
6|2026-11-05|231/UN.58.13.02/DI.03/2026|Ajuan Surat Permohonan Pembaruan Website dan Pengajuan Subdomain Program Studi Teknik Sipil|Dari Jurusan|Dekan Fakultas Teknik|Selesai|
7|2026-11-03|232/UN.58.13.02/UN/2026|Undangan Kesediaan Menjadi Dosen Pengajar Team Teaching|Prof. Dr. Ir. Aripin., M.Eng. IPU.,Asean Eng.|Prof. Dr. Ir. Aripin., M.Eng. IPU.,Asean Eng.|Ditunda|
8|2026-11-03|233/UN.58.13.02/UN/2026|Undangan Kesediaan Menjadi Dosen Pengajar Team Teaching|Prof. Dr. Ir. Asep Andang, M.T., IPU., ASEAN Eng.|Prof. Dr. Ir. Asep Andang, M.T., IPU., ASEAN Eng.|Ditunda|
9|2026-11-03|234/UN.58.13.02/UN/2026|Undangan Kesediaan Menjadi Dosen Pengajar Team Teaching|Prof. Dr. Ir. Nundang Busaeri, M.T., IPU., ASEAN Eng.|Prof. Dr. Ir. Nundang Busaeri, M.T., IPU., ASEAN Eng.|Ditunda|
10|2026-11-03|235/UN.58.13.02/UN/2026|Undangan Kesediaan Menjadi Dosen Pengajar Team Teaching|Prof. Dr. H. Rudi Priyadi, Ir., M.S.|Prof. Dr. H. Rudi Priyadi, Ir., M.S.|Ditunda|
11|2026-11-09|236/UN.58.13.02/ KR.01/2026|Permohonan Pembuatan Surat Tugas|Galih Rahmat Jatnika|Dekan Fakultas Teknik|Diajukan|
12|2026-11-09|237/UN.58.13.02/ KR.01/2026|Permohonan Pembuatan Surat Keputusan|Andhy Romdani, Ph.D. DKK|Dekan Fakultas Teknik|Diajukan|
13|2026-11-09|238/UN.58.13.02/ KR.01/2026|Permohonan Pembuatan Surat Keputusan|Andhy Romdani, Ph.D. DKK|Dekan Fakultas Teknik|Diajukan|
14|2026-11-11|239/UN.58.13.02/AK/2026|Absen Pulang Tidak Terekam|Dari Jurusan|TIK|Selesai|
15|2026-11-10|240/UN.58.13.02/UN/2026|Undangan Sidang Akhir|Karnaen|Pembimbing dan Penguji|Selesai|
16|2026-11-11|241/UN.58.13.02/KR.03/2026|Permohonan Pengajuan Barang ATK Akreditasi|Dari Jurusan|Dekan Fakultas Teknik|Diajukan|
17|2026-11-11|242/UN.58.13.02/KR.03/2026|Permohonan Pengajuan Alat Kelengkapan Gedung|Dari Jurusan|Dekan Fakultas Teknik|Diajukan|
18|2026-11-12|243/UN.58.13.02/ PM.01.09/2026|Ajuan Dosen Pembimbing Lapangan (DPL)|Andhy Romdani, Ph.D. DKK|Dekan Fakultas Teknik|Selesai|
19|2026-11-12|244/UN.58.13.02/AK/2026|Permohonan Pengantar Pembukaan Syntesis|Rijal Faiq Hibatullah|Dekan Fakultas Teknik|Diajukan|
20|2026-11-12|245/UN.58.13.02/AK/2026|Usulan Jabatan Fungsional Dosen|Hidayanto, M.T.|Dekan Fakultas Teknik|Diajukan|
21|2026-11-12|246/UN.58.13.02/TS/2026|Permohonan Penataan dan Penelitian Administrasi Laboratorium|Dari Jurusan|Dekan Fakultas Teknik|Diajukan|
22|2026-11-12|247/UN.58.13.02/TS/2026|Jawaban Permohonan Tenaga Ahli|Dari Jurusan|Dekan Fakultas Teknik|Diajukan|
23|2026-11-13|248/UN.58.13.02/KP.005/2026|Permohonan Penugasan Tenaga Administrasi|Dari Jurusan|Wadek II|Selesai|
24|2026-11-16|249/UN.58.13.02/UN/2026|Undangan Sidang Akhir|Alifya Natasya|Pembimbing dan Penguji|Selesai|
25|2026-11-16|250/UN.58.13.02/UN/2026|Undangan Rapat Koordinasi Teknik Sipil|Seluruh Dosen Teknik Sipil dan Tenaga Kependidikan|Seluruh Dosen Teknik Sipil dan Tenaga Kependidikan|Selesai|
26|2026-11-17|251/UN.58.13.02/AK/2026|Permohonan Usulan Kenaikan Pangkat dan Golongan|Andhy Romdani, Ph.D. DKK|Dekan Fakultas Teknik|Diajukan|
27|2026-11-17|252/UN.58.13.02/KR.01/2026|Surat Tugas Membantu Penataan Laboratorium dalam Persiapan Akreditasi Teknik Sipil 2027|||Selesai|
28|2026-11-18|253/UN.58.13.02/AK/2026|Permohonan Pembuatan Surat Undangan Narasumber||Dekan Fakultas Teknik|Diajukan|
29|2026-11-19|254/UN.58.13.02/AK/2026|Usulan Kebutuhan Formasi Jabatan Fungsional Dosen||Rektorat Universitas Siliwangi||
30|2026-11-19|255/UN.58.13.02/AK/2026|Permohonan Izin Pelaksanaan Kegiatan Workshop||Dekan Fakultas Teknik|Diajukan|
31|2026-11-19|256/UN.58.13.02/AK/2026|Permohonan Kesediaan Menjadi Narasumber||Dr. Eng. Ir. Halwan Saifullah, S.T., M.T., IPU|Diajukan|
32|2026-11-19|257/UN.58.13.02/UN/2026|Undangan Sidang Akhir||Pembimbing dan Penguji|Selesai|
33|2026-11-19|258/UN.58.13.02/UN/2026|Undangan Ujian Hasil Penelitian||Pembimbing dan Penguji|Selesai|
34|2026-11-19|259/UN.58.13.02/UN/2026|Undangan Ujian Hasil Penelitian||Pembimbing dan Penguji|Selesai|
35|2026-11-19|260/UN.58.13.02/UN/2026|Undangan Seminar Proposal||Pembimbing dan Penguji|Selesai|
36|2026-11-23|261/UN.58.13.02/AK/2026|Permohonan Fasilitas Permintaan Data||Dekan Fakultas Teknik|Diajukan|
37|2026-11-23|262/UN.58.13.02/UN/2026|Undangan Ujian Hasil Penelitian|Vibby|Pembimbing dan Penguji|Selesai|
38|2026-11-23|263/UN.58.13.02/UN/2026|Undangan Ujian Hasil Penelitian|Defina|Pembimbing dan Penguji|Selesai|
39|2026-11-25|264/UN.58.13.02/AK/2026|Permohonan Pengadaan Peralatan Ruang Perpustakaan|Dari Jurusan|Dekan Fakultas Teknik|Diajukan|
40|2026-11-25|265/UN.58.13.02/AK/2026|Permohonan Penerbitan Surat Tugas|Dari Jurusan|Dekan Fakultas Teknik|Selesai|
41|2026-11-25|266/UN.58.13.02/AK/2026|Permohonan Penerbitan Surat Tugas|Dari Jurusan|Dekan Fakultas Teknik|Selesai|
42|2026-11-25|267/UN.58.13.02/AK/2026|Permohonan Pengadaan Peralatan Ruang Office Boy|Dari Jurusan|Dekan Fakultas Teknik|Diajukan|
43|2026-11-26|268/UN.58.13.02/UN/2026|Undangan Audit Mutu Internal (AMI)|Dari Jurusan|Dekan Fakultas Teknik|Selesai|
44|2026-11-26|269/UN.58.13.02/UN/2026|Permohonan Pengiriman Curriculum Vitae (CV)|Dari Jurusan|Seluruh Dosen Teknik Sipil dan Tenaga Kependidikan|Selesai|
45|2026-11-26|270/UN.58.13.02/UN/2026|Permohonan Bantuan Konsumsi AMI Teknik Sipil|Dari Jurusan|Dekan Fakultas Teknik|Diajukan|
46|2026-11-26|271/UN.58.13.02/UN/2026|Permohonan Dokumen Akreditasi Teknik Sipil 2022|Dari Jurusan|Ketua LPMPP|Diajukan|
47|2026-11-26|272/UN.58.13.02/UN/2026|Undangan Sidang Akhir||Pembimbing dan Penguji|Selesai|
48|2026-11-26|273/UN.58.13.02/UN/2026|Undangan Sidang Akhir||Pembimbing dan Penguji|Diajukan|
49|2026-11-26|274/UN.58.13.02/UN/2026|Undangan Seminar Proposal||Pembimbing dan Penguji|Ditunda|pergantian jadwal sidang
50|2026-11-30|275/UN.58.13.02/AK/2026|Usulan Kuota Penerimaan Mahasiswa Baru Tahun 2027|Dari Jurusan|Dekan Fakultas Teknik|Diajukan|
51|2026-11-30|276/UN.58.13.02/AK/2026|Permohonan Penyesuaian/Perbaikan Pemasangan Gordin|Dari Jurusan|Dekan Fakultas Teknik|Diajukan|
52|2026-12-01|277/UN.58.13.02/AK/2026|Permohonan Keikutsertaan dalam Lokakarya|Dari Jurusan|Dekan Fakultas Teknik|Selesai|
53|2026-12-02|278/UN.58.13.02/UN/2026|Undangan Ujian Hasil Penelitian||Pembimbing dan Penguji|Diajukan|
54|2026-12-02|279/UN.58.13.02/UN/2026|Undangan Ujian Hasil Penelitian||Pembimbing dan Penguji|Diajukan|
55|2026-12-02|280/UN.58.13.02/UN/2026|Undangan Seminar Proposal|Aa M. Arifin|Pembimbing dan Penguji|Ditunda|
56|2026-12-02|281/UN.58.13.02/UN/2026|Undangan Sidang Akhir||Pembimbing dan Penguji|Ditunda|
57|2026-12-03|282/UN.58.13.02/KR.01/2026|Permohonan Keikutsertaan dalam Lokakarya||Sri Wanto, M.T.|Diajukan|
58|2026-12-03|283/UN.58.13.02/KR.01/2026|Permohonan Keikutsertaan dalam Lokakarya||Haniful Birri Ramdani|Diajukan|
59|2026-12-03|284/UN.58.13.02/KR.01/2026|Permohonan Keikutsertaan dalam Lokakarya||Tazkiatunafs Sholihah, S.T.|Diajukan|
60|2026-12-03|285/UN.58.13.02/KR.01/2026|Permohonan Keikutsertaan dalam Lokakarya||Sektio Mukti Wibowo, S.T.|Diajukan|
61|2026-12-03|286/UN.58.13.02/KR.01/2026|Permohonan Keikutsertaan dalam Lokakarya||Muhammad Iqbal Tawakal, S.T.|Diajukan|
62|2026-12-03|287/UN.58.13.02/KR.01/2026|Permohonan Keikutsertaan dalam Lokakarya||Soni Senjaya Efendi, S.T., M.T.|Diajukan|
63|2026-12-04|288/UN.58.13.02/KR.01/2026|Permohonan Keikutsertaan dalam Lokakarya|Dari Jurusan|Dekan Fakultas Teknik|Ditunda|
64|2026-12-07|289/UN.58.13.02/UN/2026|Undangan Ujian Hasil Penelitian|Dari Jurusan|Pembimbing dan Penguji|Diajukan|
65|2026-12-07|290/UN.58.13.02/UN/2026.|Undangan Ujian Proposal|Dari Jurusan|Pembimbing dan Penguji|Diajukan|
66|2026-12-07|291/UN.58.13.02/UN/2026|Surat Keterangan Sri Wanto|Sri Wanto|Ketua Jurusan|Selesai|
67|2026-12-07|292/UN.58.13.02/UN/2026|Undangan Sidang Akhir||Pembimbing dan Penguji|Ditunda|
68|2026-12-08|293/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
69|2026-12-08|294/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
70|2026-12-08|295/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
71|2026-12-08|296/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
72|2026-12-11|297/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
73|2026-12-11|298/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
74|2026-12-11|299/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
75|2026-12-11|300/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
76|2026-12-11|300/UN.58.13.02/UN/2026|Undangan Ujian Proposal Penelitian|Dari Jurusan|Pembimbing dan Penguji|Selesai|
77|2026-12-11|301/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
78|2026-12-11|302/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
79|2026-12-11|303/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
80|2026-12-11|304/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
81|2026-12-11|305/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
82|2026-12-11|306/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
83|2026-12-11|307/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
84|2026-12-11|308/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
85|2026-12-11|309/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
86|2026-12-11|310/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
87|2026-12-11|311/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
88|2026-12-11|312/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
89|2026-12-11|313/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
90|2026-12-11|314/UN.58.13.02/UN/2026|Undangan Sidang Akhir|Dari Jurusan|Pembimbing dan Penguji|Selesai|
91|2026-12-11|315/UN.58.13.02/UN/2026|Undangan Sidang Akhir|Dari Jurusan|Pembimbing dan Penguji|Selesai|
92|2026-12-11|316/UN.58.13.02/UN/2026|Undangan Sidang Akhir|Dari Jurusan|Pembimbing dan Penguji|Selesai|
93|2026-12-11|317/UN.58.13.02/UN/2026|Undangan Sidang Akhir|Dari Jurusan|Pembimbing dan Penguji|Selesai|
94|2026-12-11|318/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
95|2026-12-11|319/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
96|2026-12-11|320/UN.58.13.02/UN/2026|Undangan Sidang Akhir|Dari Jurusan|Pembimbing dan Penguji|Ditunda|Pergantian Jadwal Sidang
97|2026-12-11|321/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
98|2026-12-11|322/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
99|2026-12-11|323/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
100|2026-12-11|324/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
101|2026-12-11|325/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
102|2026-12-11|326/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
103|2026-12-11|327/UN.58.13.02/AK/2026|Permohonan Fasilitas Permintaan Data|Dari Jurusan|Dekan Fakultas Teknik|Diajukan|
104|2026-12-11|328/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
105|2026-12-14|329/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
106|2026-12-14|330/UN.58.13.02/PP.08.04/2026|Persetujuan Pembimbing Skripsi|Dari Jurusan|Dosen Pembimbing|Selesai|
CSV;

        $records = [];

        foreach (explode("\n", trim($keluarRaw)) as $line) {
            [$no, $tanggal, $nomor, $perihal, $atasNama, $tujuan, $status, $keterangan] = array_pad(explode('|', $line), 8, '');
            $records[] = [
                'kategori' => ArsipSurat::KATEGORI_KELUAR,
                'tahun' => 2026,
                'nomor_urut' => (int) $no,
                'tanggal_surat' => $tanggal ?: null,
                'nomor_surat' => trim($nomor) ?: null,
                'perihal' => trim($perihal),
                'atas_nama' => trim($atasNama) ?: null,
                'tujuan' => trim($tujuan) ?: null,
                'status' => trim($status) ?: null,
                'keterangan' => trim($keterangan) ?: null,
                'nama_dokumen' => null,
            ];
        }

        $masuk = [
            [1, '2026-11-01', '019/UN.58.13/HMJ.33.13.2/2026', 'Undangan Orasi dan Debat', 'Ketua Jurusan', 'Diterima', '019_Undangan Orasi Debat.pdf'],
            [2, '2026-11-19', '003/UN58.13/BLM.31/SPmj/Pan.MUMASFT2026/XI/2026', 'Peminjaman Ruangan', 'Ketua Jurusan', 'Diterima', '003_Peminjaman Barang BLM.pdf'],
            [3, '2026-11-23', '047/UN58.13/L.AGRI/2026', 'Peminjaman Alat', 'Ketua Jurusan', 'Diterima', '047_Peminjaman alat .pdf'],
            [4, '2026-11-25', '007/UN58.13/BLM.31?SPmj/2026', 'Peminjaman Ruangan', 'Ketua Jurusan', 'Diterima', '007_Peminjaman Ruangan BLM.pdf'],
            [5, '2026-11-30', '030/UN.58.13/BLM.31/SUnd/2026', 'Undangan', 'Ketua Jurusan', 'Diterima', '030_Undangan BLM.pdf'],
            [6, '2026-11-30', 'Surat Pernyataan BLM', 'Pernyataan', null, 'Diterima', 'SURAT PERNYATAAN BLM.pdf'],
        ];

        foreach ($masuk as [$no, $tanggal, $nomor, $perihal, $tujuan, $status, $dokumen]) {
            $records[] = [
                'kategori' => ArsipSurat::KATEGORI_MASUK,
                'tahun' => 2026,
                'nomor_urut' => $no,
                'tanggal_surat' => $tanggal,
                'nomor_surat' => $nomor,
                'perihal' => $perihal,
                'atas_nama' => null,
                'tujuan' => $tujuan,
                'status' => $status,
                'keterangan' => null,
                'nama_dokumen' => $dokumen,
            ];
        }

        $tugas = [
            [1, '2026-10-09', '2975/UN58.13/KR.01/2026', 'Persiapan Kegiatan Seminar Internasional', 'Selesai', '2975_SURAT TUGAS.pdf'],
            [2, '2026-10-20', '3081/UN.58.13/pp.05.01/2026', 'Persiapan Akreditasi Program Studi Teknik Sipil', 'Selesai', 'No. 3081 Surat Tugas Akreditasi Program Studi Teknik Sipil 2027.pdf'],
            [3, '2026-10-16', '3368/UN58.13.KP.05.00/2026', 'Penugasan Tenaga Administrasi', 'Selesai', 'No.3368 Surat Tugas Tazkiatunaf S.pdf'],
        ];

        foreach ($tugas as [$no, $tanggal, $nomor, $perihal, $status, $dokumen]) {
            $records[] = [
                'kategori' => ArsipSurat::KATEGORI_TUGAS,
                'tahun' => 2026,
                'nomor_urut' => $no,
                'tanggal_surat' => $tanggal,
                'nomor_surat' => $nomor,
                'perihal' => $perihal,
                'atas_nama' => null,
                'tujuan' => null,
                'status' => $status,
                'keterangan' => null,
                'nama_dokumen' => $dokumen,
            ];
        }

        $keputusan = [
            [1, '2026-10-28', '3176/UN58.13/p/2026', 'Pembentukan Tim Penyusun Akreditasi', 'Selesai', 'No. 3176 SK Pembentukan Tim Penyusun Dokumen Akreditasi Program Studi Teknik Sipil.pdf'],
            [2, '2026-10-29', '3189/UN.58.13/P/2026', 'Penyusunan Proposal Pendirian Program Studi S2 Teknik Sipil FT UNSIL', 'Selesai', 'No. 3189 SK Tentang Tim Penyusun Proposal Pendirian Program Studi S2 Teknik Sipil FT UNSIL.pdf'],
        ];

        foreach ($keputusan as [$no, $tanggal, $nomor, $perihal, $status, $dokumen]) {
            $records[] = [
                'kategori' => ArsipSurat::KATEGORI_KEPUTUSAN,
                'tahun' => 2026,
                'nomor_urut' => $no,
                'tanggal_surat' => $tanggal,
                'nomor_surat' => $nomor,
                'perihal' => $perihal,
                'atas_nama' => null,
                'tujuan' => null,
                'status' => $status,
                'keterangan' => null,
                'nama_dokumen' => $dokumen,
            ];
        }

        return $records;
    }
}
