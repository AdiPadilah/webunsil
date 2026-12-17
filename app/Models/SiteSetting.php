<?php

namespace App\Models;

use App\Models\Concerns\ResolvesPublicImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    use ResolvesPublicImage;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'mahasiswa_aktif' => 'integer',
            'mahasiswa_laki_laki' => 'integer',
            'mahasiswa_perempuan' => 'integer',
            'total_lulusan' => 'integer',
            'prestasi_mahasiswa' => 'integer',
            'aktivitas_dosen' => 'integer',
            'misi_items' => 'array',
            'sejarah_stats' => 'array',
            'sejarah_tonggak' => 'array',
            'home_prodi_cards' => 'array',
            'home_kegiatan_cards' => 'array',
            'lokasi_transportasi' => 'array',
            'akademik_menu_cards' => 'array',
            'akademik_bidang_cards' => 'array',
            'fasilitas_items' => 'array',
            'riset_kolaborasi_cards' => 'array',
            'riset_penelitian_poin' => 'array',
            'riset_pkm_poin' => 'array',
            'administrasi_lecturers' => 'array',
            'administrasi_concentrations' => 'array',
            'administrasi_years' => 'array',
            'vmts_detail' => 'array',
            'alur_pengurusan' => 'array',
            'kurikulum_detail' => 'array',
        ];
    }

    /**
     * Default real UNSIL program study profile values.
     *
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'mahasiswa_aktif' => 567,
            'mahasiswa_laki_laki' => 375,
            'mahasiswa_perempuan' => 192,
            'total_lulusan' => 1191,
            'prestasi_mahasiswa' => 80,
            'aktivitas_dosen' => 264,
            'kaprodi_nama' => 'Andhy Romdani, S.T., M.Eng., Ph.D.',
            'kaprodi_jabatan' => 'Ketua Program Studi Teknik Sipil',
            'kaprodi_foto' => 'images/koordinator-prodi.jpg',
            'kaprodi_kutipan' => null,
            'kaprodi_sambutan' => "Perkembangan teknologi, transformasi digital, dan tantangan lingkungan terus mengubah wajah dunia teknik sipil. Kondisi ini membuka peluang baru bagi pengembangan ilmu pengetahuan, inovasi rekayasa, dan solusi infrastruktur yang lebih cerdas, tangguh, serta berkelanjutan. Teknik Sipil Universitas Siliwangi hadir sebagai ruang akademik untuk mengeksplorasi potensi tersebut melalui pendidikan, penelitian, dan pengembangan teknologi.\n\nKe depan, pengembangan program studi diarahkan pada penguatan kualitas pendidikan, riset inovatif, pemanfaatan teknologi, serta kolaborasi dengan berbagai mitra di tingkat nasional dan internasional. Lingkungan akademik yang terbuka dan kolaboratif menjadi fondasi untuk mendorong lahirnya gagasan, karya, dan kontribusi yang relevan dengan perkembangan dunia rekayasa. Peningkatan mutu dan daya saing akademik menjadi bagian penting dalam perjalanan menuju program studi yang semakin progresif dan berwawasan global.\n\nMasa depan Teknik Sipil Universitas Siliwangi dibangun melalui semangat untuk terus belajar, berinovasi, berkolaborasi, dan memberikan dampak nyata. Setiap gagasan, penelitian, prestasi, dan kontribusi sivitas akademika merupakan bagian dari perjalanan tersebut. Mari menjadi bagian dari perjalanan Teknik Sipil UNSIL dalam membangun pengetahuan, menciptakan inovasi, dan menghadirkan masa depan infrastruktur yang lebih baik.",
            'akreditasi_peringkat' => 'BAIK',
            'akreditasi_lembaga' => 'LAM Teknik (Keteknikan)',
            'akreditasi_sk' => '0182/SK/LAM Teknik/AS/VIII/2023',
            'akreditasi_berlaku' => '21 Agustus 2023 - 20 Agustus 2028',
            'kontak_email' => 'sipil@unsil.ac.id',
            'jam_layanan' => 'Senin s.d. Jumat, 07.30 - 16.00 WIB',
            'layanan_portal_url' => 'https://s.id/Tugas-akhir-TSipil',
            'instagram_url' => 'https://instagram.com/sipilunsil',
            'alumni_tracer_url' => null,
            'visi_teks' => '“Menjadi Program Studi Teknik Sipil yang unggul dalam menghasilkan lulusan profesional, inovatif, berkarakter technopreneur, dan berwawasan kebangsaan melalui pengembangan rekayasa infrastruktur berkelanjutan pada 2028.”',
            'visi_deskripsi' => 'Rumusan Visi, Misi, Tujuan, dan Sasaran (VMTS) periode pengembangan 2026–2028 disusun selaras secara vertikal dengan VMTS Universitas Siliwangi 2026–2030 dan Fakultas Teknik 2026–2030, dengan target strategis pencapaian akreditasi Unggul pada 2028 serta pemantapan mutu dan daya saing hingga 2030.',
            'misi_items' => [
                [
                    'judul' => 'Pendidikan dan Pengembangan Kompetensi',
                    'deskripsi' => 'Menyelenggarakan pendidikan teknik sipil yang berkualitas, inklusif, adaptif, dan berbasis luaran Outcome-Based Education untuk menghasilkan lulusan yang kompeten, profesional, berintegritas, serta mampu beradaptasi dengan perkembangan ilmu pengetahuan, teknologi, dan kebutuhan dunia kerja.',
                ],
                [
                    'judul' => 'Penelitian dan Inovasi',
                    'deskripsi' => 'Mengembangkan penelitian dan inovasi di bidang teknik sipil yang kolaboratif, aplikatif, dan berdaya saing melalui pengembangan teknologi konstruksi, infrastruktur berkelanjutan, serta rekayasa yang berorientasi pada penyelesaian permasalahan masyarakat dan pembangunan wilayah.',
                ],
                [
                    'judul' => 'Pengabdian kepada Masyarakat',
                    'deskripsi' => 'Menyelenggarakan pengabdian kepada masyarakat melalui penerapan ilmu pengetahuan, hasil penelitian, dan teknologi tepat guna di bidang teknik sipil untuk mendukung pembangunan infrastruktur, pemberdayaan masyarakat, serta peningkatan kualitas lingkungan dan kesejahteraan masyarakat.',
                ],
                [
                    'judul' => 'Tata Kelola dan Kerja Sama',
                    'deskripsi' => 'Mewujudkan tata kelola program studi yang transparan, akuntabel, adaptif, dan berorientasi pada peningkatan mutu berkelanjutan melalui penguatan sumber daya manusia, optimalisasi sarana dan prasarana, budaya keselamatan kerja, serta pengembangan kerja sama dengan dunia usaha, dunia industri, pemerintah, dan institusi akademik.',
                ],
            ],
            'sejarah_kutipan' => '“Fakultas Teknik resmi didirikan melalui Surat Keputusan Yayasan Pembina Universitas Siliwangi (YUS) Nomor: 05/Kep/I-1/YUS/1984 pada tanggal 31 Desember 1984. Program Studi Teknik Sipil menjadi program studi rekayasa pertama dan tertua yang melandasi berdirinya fakultas ini.”',
            'sejarah_narasi' => "Kebutuhan mendesak akan tenaga ahli rekayasa infrastruktur di kawasan Priangan Timur (yang mencakup Tasikmalaya, Ciamis, Garut, Banjar, dan Pangandaran) menjadi latar belakang historis berdirinya pendidikan teknik di Universitas Siliwangi. Para pendiri universitas yang diprakarsai oleh pejuang dan tokoh Kodam Siliwangi memandang penting hadirnya institusi keteknikan yang sanggup menjawab tantangan pembangunan fisik daerah.\n\nPada dekade 1980-an hingga 1990-an, perkuliahan berpusat di Kampus 1 Jalan Siliwangi No. 24 Kahuripan, Kota Tasikmalaya. Dengan fasilitas perintisan, civitas akademika mendirikan Laboratorium Pengujian Bahan Konstruksi dan Mekanika Tanah pertama di wilayah Priangan Timur. Laboratorium ini tidak hanya menjadi kawah candradimuka praktikum mahasiswa, tetapi juga rujukan pengujian mutu beton, agregat, dan daya dukung tanah bagi proyek-proyek strategis dinas pekerjaan umum setempat.\n\nPerjalanan berlanjut dengan pencapaian akreditasi nasional dari Badan Akreditasi Nasional Perguruan Tinggi (BAN-PT) pada era 2000-an. Kurikulum secara berkesinambungan diselaraskan dengan standar Badan Kerja Sama Jurusan Teknik Sipil (BKS-TS) Indonesia dan kebutuhan industri jasa konstruksi nasional.\n\nTitik tolak paling monumental dalam sejarah institusi terjadi pada tanggal 2 April 2014, ketika Presiden Republik Indonesia Dr. H. Susilo Bambang Yudhoyono menetapkan Peraturan Presiden (Perpres) Nomor 24 Tahun 2014 tentang Pendirian Universitas Siliwangi sebagai Perguruan Tinggi Negeri (PTN). Penegerian ini membuka babak baru akselerasi mutu: rekrutmen dosen-dosen bergelar Doktor (S-3) lulusan kampus top nasional dan mancanegara, perluasan riset terapan, serta pembiayaan sarana prasarana modern dari APBN.\n\nKini, memasuki era industri konstruksi cerdas dan digital, Program Studi Teknik Sipil UNSIL telah memusatkan perkuliahan dan pusat laboratorium terpadu di Kampus 2 Mugarsari, Tamansari, Kota Tasikmalaya. Dengan perolehan akreditasi “Baik Sekali” dari Lembaga Akreditasi Mandiri Teknik (LAM Teknik), program studi terus bertransformasi mengimplementasikan kurikulum Outcome-Based Education (OBE) berstandar IABEE demi mewujudkan Visi 2030 sebagai pusat keunggulan keteknikan sipil yang berwawasan kebangsaan dan berkarakter wirausaha.",
            'sejarah_foto' => 'images/arsip-unsil-1984.jpg',
            'sejarah_stats' => [
                ['label' => 'Tahun Berdiri', 'nilai' => '1984', 'keterangan' => 'SK Pembina YUS 31 Des 1984'],
                ['label' => 'Status Negeri (PTN)', 'nilai' => '2014', 'keterangan' => 'Perpres RI No. 24 Tahun 2014'],
                ['label' => 'Masa Pengabdian', 'nilai' => '40+ Tahun', 'keterangan' => 'Membangun Bangsa'],
                ['label' => 'Kiprah Alumni', 'nilai' => '3.500+', 'keterangan' => 'Insinyur & Praktisi'],
            ],
            'sejarah_tonggak' => [
                [
                    'periode' => '31 Des 1984',
                    'fase' => 'Fase Perintisan',
                    'judul' => 'Pendirian Jurusan Teknik Sipil',
                    'deskripsi' => 'SK Yayasan No. 05/Kep/I-1/YUS/1984. Program studi rekayasa perdana Fakultas Teknik untuk mencetak insinyur sipil di Priangan Timur.',
                    'ikon' => 'fa-solid fa-flag',
                    'gaya' => 'navy',
                ],
                [
                    'periode' => 'Dekade 1990-an',
                    'fase' => 'Standardisasi Lab',
                    'judul' => 'Perintisan Laboratorium & Kurikulum',
                    'deskripsi' => 'Kurikulum Konsorsium Keteknikan Nasional. Lab Uji Bahan & Mekanika Tanah pertama di Priangan Timur.',
                    'ikon' => 'fa-solid fa-flask',
                    'gaya' => 'blue',
                ],
                [
                    'periode' => 'Dekade 2000-an',
                    'fase' => 'Pengakuan Nasional',
                    'judul' => 'Akreditasi BAN-PT & Prestasi Mahasiswa',
                    'deskripsi' => 'Akreditasi resmi BAN-PT. Mahasiswa berprestasi kompetisi jembatan, karya ilmiah, dan pengabdian kebencanaan Jawa Barat.',
                    'ikon' => 'fa-solid fa-award',
                    'gaya' => 'emerald',
                ],
                [
                    'periode' => '2 April 2014',
                    'fase' => 'Tonggak Bersejarah',
                    'judul' => 'Penegerian UNSIL Menjadi PTN',
                    'deskripsi' => 'Perpres RI No. 24 Tahun 2014 oleh Presiden SBY. UNSIL resmi menjadi PTN sehingga fasilitas, riset, dan kuota nasional meningkat drastis.',
                    'ikon' => 'fa-solid fa-star',
                    'gaya' => 'amber',
                ],
                [
                    'periode' => 'Tahun 2019',
                    'fase' => 'Fasilitas Baru',
                    'judul' => 'Kampus 2 Mugarsari & Labtek Terpadu',
                    'deskripsi' => 'Gedung perkuliahan & Labtek terpadu di Mugarsari, Tamansari, Tasikmalaya dengan peralatan uji modern berstandar SNI.',
                    'ikon' => 'fa-solid fa-building',
                    'gaya' => 'indigo',
                ],
                [
                    'periode' => '2023 — Kini',
                    'fase' => 'Visi 2030',
                    'judul' => 'LAM Teknik & Kurikulum OBE',
                    'deskripsi' => 'Akreditasi "Baik Sekali" LAM Teknik. OBE, MBKM dengan BUMN Karya & PUPR, riset NCKU Taiwan menuju akreditasi IABEE.',
                    'ikon' => 'fa-solid fa-graduation-cap',
                    'gaya' => 'gold',
                ],
            ],
            'hero_foto' => 'images/gedung-rektorat-unsil.jpg',
            'hero_judul' => 'Program Studi',
            'hero_judul_sorotan' => 'Teknik Sipil',
            'hero_subjudul' => 'Fakultas Teknik Universitas Siliwangi',
            'hero_deskripsi' => 'Mengembangkan ilmu pengetahuan, teknologi, dan inovasi untuk menjawab tantangan di bidang infrastruktur, teknologi, dan lingkungan. Menghadirkan gagasan, penelitian, dan karya rekayasa yang mendorong terciptanya infrastruktur yang tangguh, cerdas, dan berkelanjutan.',
            'home_prodi_cards' => [
                [
                    'judul' => 'Teknik Sipil Unsil Buka Peluang Kerja Sama Beasiswa S2 dan S3 Luar Negeri dengan Kampus Top Taiwan (National Cheng Kung University)',
                    'deskripsi' => '',
                    'foto' => 'images/seminar-taiwan-auditorium-group.jpg',
                    'fallback' => 'images/seminar-taiwan-cover.jpg',
                    'tautan_url' => '/berita/seminar-internasional-indonesia-taiwan-2026',
                ],
                [
                    'judul' => '“Mahasiswa Ajaib” dari UNSIL: Fahmi Rahmat Amanulloh Pecahkan Rekor Tembus 3 Jurnal Internasional dan 2 Nasional di Semester 7.',
                    'deskripsi' => '',
                    'foto' => 'images/unsil-fahmi-rahmat.jpeg',
                    'fallback' => 'images/unsil-fahmi-rahmat.jpeg',
                    'tautan_url' => '/berita/fahmi-rahmat-el-ghifari-teknik-sipil-scopus',
                ],
                [
                    'judul' => 'Muhammad Raka El Ghifari, Lulusan Teknik Sipil UNSIL, Menembus 2 Jurnal Internasional Bereputasi Scopus dan Satu Artikel SINTA.',
                    'deskripsi' => '',
                    'foto' => 'images/unsil-raka-kabar-tasikmalaya.jpg',
                    'fallback' => 'images/unsil-muhammad-raka.jpeg',
                    'tautan_url' => '/prestasi-mahasiswa',
                ],
            ],
            'home_kegiatan_cards' => [
                [
                    'tanggal' => '10 Desember 2026',
                    'judul' => 'Dosen Pembimbing Lapangan (DPL) KKN UNSIL Beraksi!',
                    'deskripsi' => 'Galih Rahmat Jatnika, M.T., Sri Wanto, M.T., dan Andhy Romdani, Ph.D. membimbing mahasiswa UNSIL ber-KKN di tengah keramahan warga dan panorama Kabupaten Tasikmalaya.',
                    'foto' => 'images/kkn-2026/dpl-cigalontang-andhy.jpg',
                    'fallback' => 'images/kkn-2026/foto-bimbingan-2.jpg',
                    'tautan_url' => '/kkn',
                ],
                [
                    'tanggal' => '4 Desember 2026',
                    'judul' => 'Duta Pengabdian kepada Masyarakat KKN UNSIL',
                    'deskripsi' => 'Kuliah Kerja Nyata (KKN) adalah momen termanis mempraktikkan ilmu di tengah warga. Selamat bertugas Duta Pengabdian, mengaumlah seperti Macan Siliwangi!',
                    'foto' => 'images/kkn-2026/poster.jpg',
                    'fallback' => 'images/kkn-2026/foto-bimbingan-1.jpg',
                    'tautan_url' => '/kkn',
                ],
                [
                    'tanggal' => '4 Desember 2026',
                    'judul' => 'Pelepasan Peserta KKN Periode 1 T.A. 2026/2027',
                    'deskripsi' => 'Semangat dan hati-hati di lokasi KKN! Semoga lancar, memberi manfaat bagi masyarakat, dan menjadi kenangan kita yang nyata.',
                    'foto' => 'images/kkn-2026/zoom-pelepasan.jpg',
                    'fallback' => 'images/kkn-2026/foto-bimbingan-2.jpg',
                    'tautan_url' => '/kkn',
                ],
            ],
            'lokasi_judul' => 'UNSIL Kampus 2 Mugarsari — Fakultas Teknik',
            'lokasi_subjudul' => 'Universitas Siliwangi, Tasikmalaya, Jawa Barat',
            'lokasi_alamat' => 'Jl. Mugarsari, Kelurahan Mugarsari, Kec. Tamansari, Kota Tasikmalaya, Jawa Barat 46196',
            'lokasi_maps_url' => 'https://maps.app.goo.gl/szSbqfg9FWsZnMc67',
            'lokasi_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.883726715206!2d108.24907807499997!3d-7.379663392629738!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f5817bf80530b%3A0x170d075986c8ed42!2sUNIVERSITAS%20SILIWANGI%20-%20KAMPUS%202%20MUGARSARI!5e0!3m2!1sid!2sid!4v1731900000000!5m2!1sid!2sid',
            'lokasi_transportasi' => [
                ['poin' => '±7 km dari Stasiun Tasikmalaya'],
                ['poin' => '±12 km dari Terminal Indihiang'],
                ['poin' => 'Area parkir kendaraan tersedia di dalam kampus'],
            ],
            'footer_deskripsi' => 'Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi menghasilkan lulusan insinyur sipil yang profesional, inovatif, berwawasan kebangsaan, dan berjiwa wirausaha.',
            'footer_alamat' => 'Kampus 2 Mugarsari, Kec. Tamansari, Kota Tasikmalaya, Jawa Barat 46196',
            'tentang_sejarah_foto' => 'images/gedung-rektorat-unsil.jpg',
            'tentang_dosen_foto' => 'images/workshop-obe.jpg',
            'akademik_menu_cards' => [
                [
                    'judul' => 'Program',
                    'foto' => 'images/lab-civil.jpg',
                    'fallback' => 'images/gedung-rektorat-unsil.jpg',
                    'tautan_url' => '/kurikulum',
                ],
                [
                    'judul' => 'Peraturan & Informasi',
                    'foto' => 'images/tugu-fakultas-teknik-unsil.jpg',
                    'fallback' => 'images/tugu-fakultas-teknik-unsil.jpg',
                    'tautan_url' => '/layanan',
                ],
                [
                    'judul' => 'Pengumuman Akademik',
                    'foto' => 'images/wisuda-unsil.jpg',
                    'fallback' => 'images/wisuda-unsil.jpg',
                    'tautan_url' => '/berita',
                ],
            ],
            'akademik_bidang_intro' => 'Kurikulum S-1 Teknik Sipil FT UNSIL mencakup lima pilar utama rekayasa sipil yang memadukan teori fundamental, komputasi terapan, dan pengujian laboratorium modern.',
            'akademik_bidang_cards' => [
                [
                    'judul' => 'Rekayasa Struktur dan Bahan',
                    'foto' => 'images/unsil-final-bridge-competition.jpeg',
                    'fallback' => 'images/unsil-final-bridge-competition.jpeg',
                    'hover_color' => 'amber',
                ],
                [
                    'judul' => 'Rekayasa Sumber Daya Air',
                    'foto' => 'images/unsil-kunjungan-leuwikeris.jpeg',
                    'fallback' => 'images/unsil-kunjungan-leuwikeris.jpeg',
                    'hover_color' => 'cyan',
                ],
                [
                    'judul' => 'Rekayasa Geoteknik',
                    'foto' => 'images/tugu-fakultas-teknik-unsil.jpg',
                    'fallback' => 'images/tugu-fakultas-teknik-unsil.jpg',
                    'hover_color' => 'amber',
                ],
                [
                    'judul' => 'Rekayasa Transportasi dan Jalan Raya',
                    'foto' => 'images/unsil-seminar-jalan-tol.jpeg',
                    'fallback' => 'images/unsil-seminar-jalan-tol.jpeg',
                    'hover_color' => 'amber',
                ],
                [
                    'judul' => 'Manajemen Rekayasa Konstruksi',
                    'foto' => 'images/gedung-rektorat-unsil.jpg',
                    'fallback' => 'images/gedung-unsil.jpg',
                    'hover_color' => 'emerald',
                ],
            ],
            'fasilitas_items' => [
                [
                    'key' => 'laboratorium',
                    'anchor' => 'laboratorium',
                    'route_name' => 'laboratorium',
                    'judul' => 'Laboratorium',
                    'deskripsi' => 'Pusat pengujian material beton & baja, mekanika tanah, hidraulika, aspal transportasi, pemodelan struktur SAP2000, dan pengukuran topografi.',
                    'fallback' => 'images/laboratorium/lab-struktur-utm-2.jpg',
                    'tautan_label' => 'Lihat Detail Laboratorium',
                ],
                [
                    'key' => 'kelas',
                    'anchor' => 'kelas',
                    'route_name' => 'kelas',
                    'judul' => 'Ruang Kelas',
                    'deskripsi' => 'Ruang perkuliahan nyaman berpenyejuk udara, proyektor multimedia, kursi kuliah ergonomis, dan akses internet nirkabel Eduroam.',
                    'fallback' => 'images/kelas-1.jpg',
                    'tautan_label' => 'Lihat Detail Ruang Kelas',
                ],
                [
                    'key' => 'aula',
                    'anchor' => 'aula',
                    'route_name' => 'aula',
                    'judul' => 'Ruang Aula',
                    'deskripsi' => 'Gedung pertemuan serbaguna untuk penyelenggaraan seminar nasional, kuliah tamu praktisi BUMN, yudisium, dan acara kemahasiswaan.',
                    'fallback' => 'images/event-1.jpg',
                    'tautan_label' => 'Lihat Detail Ruang Aula',
                ],
                [
                    'key' => 'auditorium',
                    'anchor' => 'auditorium',
                    'route_name' => 'auditorium',
                    'judul' => 'Ruang Auditorium',
                    'deskripsi' => 'Ruang teater dan seminar skala besar untuk kuliah umum keinsinyuran, presentasi ilmiah, dan seremonial akademik program studi.',
                    'fallback' => 'images/event-2.jpg',
                    'tautan_label' => 'Lihat Detail Ruang Auditorium',
                ],
                [
                    'key' => 'ruang-seminar',
                    'anchor' => 'ruang-seminar',
                    'route_name' => 'ruang-seminar',
                    'judul' => 'Ruang Seminar',
                    'deskripsi' => 'Ruang presentasi dan seminar akademik Program Studi S-1 Teknik Sipil untuk seminar keilmuan, kuliah tamu, dan pemaparan karya ilmiah.',
                    'fallback' => 'images/ruang-seminar-1.jpg',
                    'tautan_label' => 'Lihat Detail Ruang Seminar',
                ],
                [
                    'key' => 'ruang-sidang',
                    'anchor' => 'ruang-sidang',
                    'route_name' => 'ruang-sidang',
                    'judul' => 'Ruang Sidang',
                    'deskripsi' => 'Ruang pelaksanaan seminar proposal, seminar hasil, dan sidang akhir skripsi lengkap dengan proyektor, papan tulis, dan tata kursi peserta.',
                    'fallback' => 'images/ruang-sidang-1.jpg',
                    'tautan_label' => 'Lihat Detail Ruang Sidang',
                ],
                [
                    'key' => 'ruang-rapat',
                    'anchor' => 'ruang-rapat',
                    'route_name' => 'ruang-rapat',
                    'judul' => 'Ruang Rapat',
                    'deskripsi' => 'Sarana ruang rapat boardroom representatif dengan fasilitas hybrid meeting, smart display, pendingin udara, dan koneksi internet stabil untuk koordinasi prodi.',
                    'fallback' => 'images/ruang-rapat-1.jpg',
                    'tautan_label' => 'Lihat Detail Ruang Rapat',
                ],
                [
                    'key' => 'ruang-kbk',
                    'anchor' => 'ruang-konsentrasi-keahlian',
                    'route_name' => 'ruang-konsentrasi-keahlian',
                    'judul' => 'Konsentrasi Bidang Keahlian (KBK)',
                    'deskripsi' => 'Pusat kolaborasi riset 5 Kelompok Bidang Keahlian, koordinasi keilmuan dosen, bimbingan tugas akhir, dan asistensi kepakaran mahasiswa.',
                    'fallback' => 'images/ruang-kbk-1.jpg',
                    'tautan_label' => 'Lihat Detail Konsentrasi Bidang Keahlian (KBK)',
                ],
                [
                    'key' => 'ruang-komunal',
                    'anchor' => 'ruang-komunal-mahasiswa',
                    'route_name' => 'ruang-komunal-mahasiswa',
                    'judul' => 'Ruang Komunal Mahasiswa',
                    'deskripsi' => 'Area komunal mahasiswa dilengkapi meja belajar bersama, stopkontak, dan papan informasi untuk diskusi kelompok serta kegiatan kemahasiswaan.',
                    'fallback' => 'images/ruang-komunal-2.jpg',
                    'tautan_label' => 'Lihat Detail Ruang Komunal',
                ],
                [
                    'key' => 'kantin',
                    'anchor' => 'kantin',
                    'route_name' => 'kantin',
                    'judul' => 'Kantin',
                    'deskripsi' => 'Pusat santap kuliner mahasiswa dengan sajian higienis terjangkau dan area semi-outdoor untuk bersantai di sela perkuliahan.',
                    'fallback' => 'images/kantin-1.jpg',
                    'tautan_label' => 'Lihat Detail Kantin',
                ],
            ],
            'riset_kolaborasi_foto' => 'images/unsil-kunjungan-leuwikeris.jpeg',
            'riset_kolaborasi_judul' => 'Kunjungan & Studi Lapangan Bersama Industri',
            'riset_kolaborasi_deskripsi' => 'Sinergi perkuliahan dengan proyek infrastruktur nyata bersama kontraktor dan pengelola bendungan.',
            'riset_kolaborasi_cards' => [
                [
                    'judul' => 'BUMN & Kontraktor Nasional',
                    'deskripsi' => 'Program magang industri bersertifikat MBKM, rekrutmen lulusan, serta kuliah tamu pakar konstruksi nasional.',
                    'ikon' => 'fa-solid fa-building-flag',
                    'warna' => 'blue',
                ],
                [
                    'judul' => 'Instansi Pemerintah & Dinas PUPR',
                    'deskripsi' => 'Sinergi bersama Dinas Bina Marga & Penataan Ruang, BBWS Citanduy, dan Pemda dalam kajian infrastruktur dan mitigasi SDA.',
                    'ikon' => 'fa-solid fa-landmark',
                    'warna' => 'amber',
                ],
                [
                    'judul' => 'Asosiasi Profesi PII & LPJK',
                    'deskripsi' => 'Dukungan pembinaan sertifikasi kompetensi keinsinyuran dan sertifikat keahlian kerja konstruksi bagi lulusan.',
                    'ikon' => 'fa-solid fa-certificate',
                    'warna' => 'emerald',
                ],
            ],
            'riset_penelitian_foto' => 'images/unsil-seminar-hathi-air.jpg',
            'riset_penelitian_poin' => [
                ['poin' => 'Pemanfaatan fly ash dan geopolimer untuk beton berkelanjutan ramah lingkungan beremisi karbon rendah.'],
                ['poin' => 'Stabilisasi tanah lempung ekspansif dengan bahan tambah mineral lokal untuk fondasi dan perkuatan lereng.'],
                ['poin' => 'Kajian kinerja campuran aspal panas daur ulang (Reclaimed Asphalt Pavement) untuk konstruksi jalan raya.'],
                ['poin' => 'Pemodelan hidraulik limpasan hujan dan tata kelola drainase perkotaan adaptif terhadap perubahan iklim.'],
            ],
            'riset_pkm_foto' => 'images/event-1.jpg',
            'riset_pkm_poin' => [
                ['poin' => 'Pendampingan teknis pembangunan dan pemeliharaan sarana jembatan perintis dan jalan desa.'],
                ['poin' => 'Sosialisasi dan pelatihan konstruksi rumah sederhana tahan gempa bagi tukang bangunan dan warga.'],
                ['poin' => 'Perencanaan saluran drainase penanggulangan genangan air dan penataan sanitasi pemukiman warga.'],
                ['poin' => 'Edukasi mitigasi risiko tanah longsor bagi warga di perbukitan rawan bencana Priangan Timur.'],
            ],
            'mahasiswa_alumni_hms_deskripsi' => 'Organisasi kemahasiswaan tingkat program studi yang aktif mengembangkan kepemimpinan, kompetensi teknis, dan kebersamaan mahasiswa. HMS rutin menyelenggarakan seminar rekayasa infrastruktur, kegiatan pengabdian masyarakat, dan kompetisi rancang jembatan nasional (SCIENCE).',
            'mahasiswa_alumni_hms_sorotan' => 'Keikutsertaan dan raihan finalis dalam Lomba Kuat Tekan Beton Nasional, Bridge Design Competition, dan Program Kreativitas Mahasiswa (PKM).',
            'mahasiswa_alumni_alumni_deskripsi' => 'Jejaring alumni Sarjana Teknik Sipil UNSIL yang berkarier di BUMN konstruksi nasional (Wika, PT PP, Adhi Karya, Waskita, Hutama Karya), instansi pemerintah dan Kementerian PUPR, konsultan perencana/pengawas, perbankan, dan kontraktor mandiri.',
            'mahasiswa_alumni_alumni_sorotan' => 'Pendataan masa tunggu kerja dan umpan balik pengguna lulusan untuk penyelarasan kurikulum dengan kebutuhan industri konstruksi modern.',
            'alumni_foto' => 'images/wisuda-unsil.jpg',
            'alumni_label' => 'IKATSI Universitas Siliwangi',
            'alumni_judul' => 'Menghubungkan Lulusan di Industri Konstruksi & Pemerintahan',
            'alumni_deskripsi' => "Ikatan Alumni Teknik Sipil (IKATSI) UNSIL mewadahi jejaring lulusan Sarjana Teknik (S.T.) yang berkarier di BUMN konstruksi nasional (Wika, PT PP, Adhi Karya, Waskita, Hutama Karya), instansi pemerintah dan Kementerian PUPR, konsultan perencana maupun pengawas, perbankan, serta kontraktor mandiri.\n\nSinergi antara alumni dan Program Studi berperan aktif dalam pembekalan karier lulusan baru serta penyelarasan kompetensi akademik dengan kebutuhan industri jasa konstruksi.",
            'alumni_berita_url' => '/berita',
            'vmts_detail' => static::defaultVmtsDetail(),
            'alur_pengurusan' => config('alur_pengurusan', []),
            'kurikulum_detail' => static::defaultKurikulumDetail(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultVmtsDetail(): array
    {
        return [
            'makna_visi' => [
                ['judul' => 'Unggul', 'deskripsi' => 'Mengarahkan program studi pada pencapaian dan pemeliharaan mutu pendidikan, penelitian, pengabdian, tata kelola, serta sumber daya manusia.'],
                ['judul' => 'Profesional', 'deskripsi' => 'Menekankan kompetensi lulusan sesuai standar keilmuan, etika keinsinyuran, dan kebutuhan dunia kerja.'],
                ['judul' => 'Inovatif', 'deskripsi' => 'Mendorong penelitian dan pengembangan teknologi serta solusi rekayasa sipil.'],
                ['judul' => 'Berkarakter Technopreneur', 'deskripsi' => 'Menumbuhkan inisiatif, kepemimpinan, dan kemampuan mengembangkan inovasi menjadi produk atau jasa bernilai.'],
                ['judul' => 'Berwawasan Kebangsaan', 'deskripsi' => 'Menjaga nilai Pancasila, UUD 1945, Bhinneka Tunggal Ika, dan NKRI dalam kehidupan akademik serta praktik profesi.'],
                ['judul' => 'Rekayasa Infrastruktur Berkelanjutan', 'deskripsi' => 'Menegaskan kekhasan keilmuan melalui efisiensi sumber daya, kepedulian lingkungan, dan kontribusi terhadap pembangunan berkelanjutan.'],
            ],
            'tujuan' => [
                ['label' => 'Lulusan Berdaya Saing', 'teks' => 'Menghasilkan lulusan Teknik Sipil yang kompeten, profesional, berintegritas, berdaya saing, dan memiliki kemampuan technopreneurship sesuai kebutuhan dunia kerja dan perkembangan teknologi.'],
                ['label' => 'Riset & Inovasi', 'teks' => 'Mengembangkan kualitas penelitian dan inovasi rekayasa sipil yang berorientasi pada penyelesaian permasalahan infrastruktur, konstruksi, lingkungan, sumber daya air, transportasi, dan mitigasi bencana.'],
                ['label' => 'Pengabdian Berdampak', 'teks' => 'Menghasilkan kegiatan pengabdian kepada masyarakat berbasis penerapan ilmu pengetahuan dan teknologi tepat guna untuk mendukung pembangunan infrastruktur dan pemberdayaan masyarakat.'],
                ['label' => 'Tata Kelola Bermutu', 'teks' => 'Mewujudkan tata kelola program studi yang efektif, transparan, akuntabel, berbasis data, dan berorientasi pada peningkatan mutu berkelanjutan.'],
                ['label' => 'Jejaring Kerja Sama', 'teks' => 'Mengembangkan jejaring kerja sama yang produktif dan berkelanjutan dengan pemerintah, industri konstruksi, asosiasi profesi, lembaga penelitian, perguruan tinggi, dan masyarakat pada tingkat lokal, nasional, maupun internasional.'],
            ],
            'sasaran' => [
                [
                    'kode' => 'Sasaran 1',
                    'judul' => 'Peningkatan Mutu Pendidikan dan Lulusan',
                    'ringkas' => 'Kurikulum OBE, relevansi industri, kelulusan tepat waktu, sertifikasi, dan prestasi mahasiswa.',
                    'poin' => [
                        'Terwujudnya kurikulum Teknik Sipil berbasis OBE yang dievaluasi secara berkala dan melibatkan pemangku kepentingan.',
                        'Meningkatnya relevansi pembelajaran dengan kebutuhan industri konstruksi dan perkembangan teknologi rekayasa sipil.',
                        'Meningkatnya persentase mahasiswa yang lulus tepat waktu.',
                        'Meningkatnya persentase lulusan yang memperoleh pekerjaan, melanjutkan studi, atau berwirausaha sesuai bidang keilmuan.',
                        'Meningkatnya kompetensi mahasiswa melalui sertifikasi keahlian, pelatihan, magang industri, dan pengalaman proyek.',
                        'Meningkatnya prestasi akademik dan nonakademik mahasiswa pada tingkat regional, nasional, dan internasional.',
                        'Terlaksananya pembelajaran berbasis proyek, studi kasus, laboratorium, dan praktik lapangan.',
                    ],
                ],
                [
                    'kode' => 'Sasaran 2',
                    'judul' => 'Peningkatan Kualitas Sumber Daya Manusia',
                    'ringkas' => 'Kualifikasi dosen, sertifikasi insinyur, publikasi bereputasi, dan kompetensi laboran/tendik.',
                    'poin' => [
                        'Meningkatnya kualifikasi akademik dan jabatan fungsional dosen.',
                        'Meningkatnya jumlah dosen yang memiliki sertifikasi profesi insinyur dan sertifikasi kompetensi sesuai bidang keahlian.',
                        'Meningkatnya produktivitas publikasi ilmiah dosen pada jurnal nasional terakreditasi dan jurnal internasional bereputasi.',
                        'Meningkatnya keterlibatan dosen sebagai narasumber, tenaga ahli, reviewer, dan anggota asosiasi profesi.',
                        'Meningkatnya kompetensi tenaga kependidikan dan laboran untuk mendukung layanan akademik dan praktikum.',
                    ],
                ],
                [
                    'kode' => 'Sasaran 3',
                    'judul' => 'Peningkatan Penelitian dan Inovasi Rekayasa Sipil',
                    'ringkas' => 'Peta jalan riset, keterlibatan mahasiswa, sitasi, prototipe, HKI, dan ketahanan wilayah Priangan Timur.',
                    'poin' => [
                        'Terwujudnya peta jalan penelitian Teknik Sipil yang selaras dengan arah penelitian Fakultas Teknik dan Universitas Siliwangi.',
                        'Meningkatnya jumlah penelitian dosen yang melibatkan mahasiswa.',
                        'Meningkatnya publikasi ilmiah dan sitasi hasil penelitian dosen serta mahasiswa.',
                        'Meningkatnya jumlah penelitian kolaboratif dengan pemerintah, industri konstruksi, dan perguruan tinggi lain.',
                        'Meningkatnya hasil penelitian yang menghasilkan prototipe, teknologi tepat guna, paten, hak cipta, dan produk inovasi.',
                        'Meningkatnya penelitian yang berkontribusi terhadap pengembangan infrastruktur berkelanjutan dan ketahanan wilayah Priangan Timur.',
                    ],
                ],
                [
                    'kode' => 'Sasaran 4',
                    'judul' => 'Peningkatan Kualitas Pengabdian kepada Masyarakat',
                    'ringkas' => 'Penerapan teknologi tepat guna, desa binaan, kolaborasi daerah, dan luaran tereplikasi.',
                    'poin' => [
                        'Meningkatnya kegiatan pengabdian berbasis hasil penelitian dan kompetensi keilmuan Teknik Sipil.',
                        'Meningkatnya penerapan teknologi tepat guna untuk mendukung pembangunan infrastruktur desa dan masyarakat.',
                        'Meningkatnya keterlibatan mahasiswa dalam kegiatan pengabdian kepada masyarakat.',
                        'Terbangunnya desa atau wilayah binaan melalui pendampingan teknis bidang infrastruktur.',
                        'Meningkatnya kolaborasi pengabdian dengan pemerintah daerah, industri, dan lembaga masyarakat.',
                        'Meningkatnya luaran pengabdian yang dapat dimanfaatkan dan direplikasi oleh masyarakat.',
                    ],
                ],
                [
                    'kode' => 'Sasaran 5',
                    'judul' => 'Penguatan Tata Kelola dan Penjaminan Mutu',
                    'ringkas' => 'Akreditasi Unggul 2028, siklus PPEPP, sistem informasi terintegrasi, laboratorium, dan budaya K3.',
                    'poin' => [
                        'Tercapainya akreditasi Program Studi Teknik Sipil dengan predikat Unggul paling lambat 2028.',
                        'Terlaksananya sistem penjaminan mutu internal secara konsisten melalui siklus PPEPP.',
                        'Terintegrasinya data akademik, kemahasiswaan, penelitian, pengabdian, SDM, dan kerja sama dalam sistem informasi program studi.',
                        'Meningkatnya kualitas pelayanan akademik dan administrasi yang efektif, transparan, dan responsif.',
                        'Meningkatnya kualitas dan pemanfaatan laboratorium, peralatan praktikum, ruang pembelajaran, dan fasilitas pendukung.',
                        'Terwujudnya budaya akademik, integritas, keselamatan dan kesehatan kerja (K3), serta lingkungan pembelajaran yang inklusif.',
                    ],
                ],
                [
                    'kode' => 'Sasaran 6',
                    'judul' => 'Penguatan Kerja Sama dan Daya Saing',
                    'ringkas' => 'Kemitraan industri konstruksi, magang & kuliah praktisi, forum internasional, dan jejaring alumni.',
                    'poin' => [
                        'Meningkatnya kerja sama aktif dengan perusahaan konstruksi, konsultan perencana, kontraktor, pemerintah, dan asosiasi profesi.',
                        'Meningkatnya program magang, praktik kerja lapangan, kuliah praktisi, dan pembelajaran kolaboratif dengan industri.',
                        'Meningkatnya kerja sama penelitian dan pengabdian dengan mitra eksternal.',
                        'Meningkatnya partisipasi dosen dan mahasiswa dalam kegiatan akademik tingkat nasional dan internasional.',
                        'Terwujudnya jejaring alumni yang aktif dalam mendukung pengembangan kompetensi mahasiswa dan peningkatan mutu program studi.',
                    ],
                ],
            ],
            'penurunan' => [
                ['tingkat' => 'Universitas Siliwangi', 'target' => '2030', 'arah' => 'Menjadi Perguruan Tinggi Unggul Berwawasan Kebangsaan dan Berkarakter Wirausaha pada 2030.', 'highlight' => false],
                ['tingkat' => 'Fakultas Teknik', 'target' => '2030', 'arah' => 'Menjadi Fakultas Teknik yang unggul, inklusif, adaptif, berwawasan kebangsaan, berkarakter technopreneur, dan berdampak dalam pengembangan rekayasa dan teknologi berkelanjutan pada 2030.', 'highlight' => false],
                ['tingkat' => 'Program Studi Teknik Sipil', 'target' => 'Target 2028', 'arah' => 'Menjadi program studi yang unggul dalam menghasilkan lulusan profesional, inovatif, berkarakter technopreneur, dan berwawasan kebangsaan melalui pengembangan rekayasa infrastruktur berkelanjutan.', 'highlight' => true],
            ],
            'matriks' => [
                ['unsur' => 'Visi', 'unsil' => 'Unggul, berwawasan kebangsaan, berkarakter wirausaha', 'ft' => 'Unggul, inklusif, adaptif, technopreneur, berdampak', 'prodi' => 'Unggul, profesional, inovatif, technopreneur, infrastruktur berkelanjutan'],
                ['unsur' => 'Misi 1', 'unsil' => 'Pendidikan berkualitas', 'ft' => 'Pendidikan teknik berbasis OBE', 'prodi' => 'Pendidikan teknik sipil berbasis OBE dan kebutuhan industri'],
                ['unsur' => 'Misi 2', 'unsil' => 'Penelitian kolaboratif inovatif', 'ft' => 'Riset terapan dan inovasi rekayasa', 'prodi' => 'Riset dan inovasi teknologi konstruksi serta infrastruktur'],
                ['unsur' => 'Misi 3', 'unsil' => 'Pengabdian kepada masyarakat', 'ft' => 'Pengabdian berbasis teknologi tepat guna', 'prodi' => 'Penerapan teknologi sipil untuk pembangunan infrastruktur masyarakat'],
                ['unsur' => 'Misi 4', 'unsil' => 'Tata kelola berintegritas', 'ft' => 'Tata kelola, K3, dan Green Campus', 'prodi' => 'Tata kelola mutu, laboratorium, K3, dan keberlanjutan'],
                ['unsur' => 'Tujuan', 'unsil' => 'Lulusan kompeten dan profesional serta tujuan tridarma dan tata kelola', 'ft' => 'Pendidikan kolaboratif, ekosistem riset, pengabdian technopreneurship, tata kelola dan lingkungan', 'prodi' => 'Lulusan kompeten, riset berdampak, pengabdian, tata kelola, dan jejaring kerja sama'],
                ['unsur' => 'Target Waktu', 'unsil' => 'Unggul 2030', 'ft' => 'Unggul 2030', 'prodi' => 'Target akreditasi Unggul 2028'],
            ],
            'peta_jalan' => [
                [
                    'tahun' => '2026',
                    'fase' => 'Konsolidasi dan Pemenuhan Standar',
                    'featured' => false,
                    'poin' => [
                        'Evaluasi menyeluruh terhadap kondisi eksisting program studi.',
                        'Analisis kesenjangan terhadap instrumen akreditasi LAM Teknik yang berlaku.',
                        'Penyelarasan dan penguatan kurikulum berbasis OBE.',
                        'Penguatan dokumen SPMI dan pelaksanaan PPEPP.',
                        'Penyusunan peta jalan penelitian dan pengabdian.',
                        'Pemetaan kompetensi dosen, laboratorium, mahasiswa, dan alumni.',
                    ],
                ],
                [
                    'tahun' => '2027',
                    'fase' => 'Akselerasi dan Peningkatan Kinerja',
                    'featured' => false,
                    'poin' => [
                        'Peningkatan publikasi dan penelitian kolaboratif.',
                        'Penguatan kerja sama aktif dengan industri konstruksi.',
                        'Peningkatan sertifikasi kompetensi mahasiswa.',
                        'Peningkatan prestasi mahasiswa dan rekognisi dosen.',
                        'Optimalisasi laboratorium dan fasilitas pembelajaran.',
                        'Peningkatan luaran penelitian dan pengabdian.',
                        'Penyusunan serta validasi bukti kinerja akreditasi.',
                    ],
                ],
                [
                    'tahun' => '2028',
                    'fase' => 'Pencapaian Akreditasi Unggul',
                    'featured' => true,
                    'poin' => [
                        'Pemenuhan seluruh persyaratan akreditasi.',
                        'Penguatan bukti implementasi dan dampak tridarma.',
                        'Evaluasi ketercapaian indikator kinerja program studi.',
                        'Pengajuan dan pencapaian akreditasi Unggul.',
                        'Penguatan sistem keberlanjutan mutu program studi.',
                    ],
                ],
                [
                    'tahun' => '2029–2030',
                    'fase' => 'Pemantapan Keunggulan',
                    'featured' => false,
                    'poin' => [
                        'Mempertahankan predikat Unggul.',
                        'Meningkatkan rekognisi nasional dan internasional.',
                        'Memperluas kolaborasi penelitian dan pendidikan.',
                        'Meningkatkan hilirisasi inovasi rekayasa sipil.',
                        'Memperkuat reputasi program studi dalam pengembangan infrastruktur berkelanjutan.',
                    ],
                ],
            ],
            'indikator' => [
                ['bidang' => 'Akreditasi', 'indikator' => 'Akreditasi Unggul LAM Teknik.'],
                ['bidang' => 'Kurikulum', 'indikator' => 'Implementasi OBE dan evaluasi CPL secara berkala.'],
                ['bidang' => 'Lulusan', 'indikator' => 'Peningkatan kelulusan tepat waktu dan relevansi pekerjaan lulusan.'],
                ['bidang' => 'SDM', 'indikator' => 'Peningkatan kualifikasi, jabatan fungsional, dan sertifikasi dosen.'],
                ['bidang' => 'Penelitian', 'indikator' => 'Peningkatan publikasi bereputasi dan penelitian kolaboratif.'],
                ['bidang' => 'Pengabdian', 'indikator' => 'Peningkatan penerapan hasil penelitian bagi masyarakat.'],
                ['bidang' => 'Mahasiswa', 'indikator' => 'Peningkatan prestasi, sertifikasi, dan keterlibatan dalam riset.'],
                ['bidang' => 'Kerja Sama', 'indikator' => 'Peningkatan kerja sama aktif dan berdampak dengan industri.'],
                ['bidang' => 'Laboratorium', 'indikator' => 'Peningkatan standar, kelayakan, dan utilisasi laboratorium.'],
                ['bidang' => 'Tata Kelola', 'indikator' => 'Implementasi PPEPP dan pengelolaan data berbasis sistem informasi.'],
            ],
            'kekhasan' => [
                ['judul' => 'Sustainable Infrastructure Engineering', 'peran' => 'Payung Keunggulan', 'deskripsi' => 'Infrastruktur berkelanjutan, material ramah lingkungan, konstruksi hijau, dan efisiensi sumber daya.', 'ikon' => 'fa-solid fa-leaf'],
                ['judul' => 'Resilient Infrastructure Engineering', 'peran' => 'Fokus Riset & Pembelajaran', 'deskripsi' => 'Ketahanan infrastruktur terhadap bencana, banjir, perubahan iklim, dan risiko kegagalan struktur.', 'ikon' => 'fa-solid fa-shield-halved'],
                ['judul' => 'Digital Construction and Engineering', 'peran' => 'Fokus Riset & Pembelajaran', 'deskripsi' => 'BIM, digitalisasi konstruksi, manajemen proyek, kecerdasan artifisial, dan teknologi rekayasa.', 'ikon' => 'fa-solid fa-cubes'],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function resolvedVmtsDetail(): array
    {
        $defaults = static::defaultVmtsDetail();
        $stored = is_array($this->getAttribute('vmts_detail')) ? $this->getAttribute('vmts_detail') : [];
        $result = [];

        foreach ($defaults as $key => $defaultItems) {
            $items = is_array($stored[$key] ?? null) && $stored[$key] !== [] ? array_values($stored[$key]) : $defaultItems;
            if (in_array($key, ['sasaran', 'peta_jalan'], true)) {
                $items = array_map(static function (mixed $entry): array {
                    if (! is_array($entry)) {
                        return [];
                    }
                    $poin = $entry['poin'] ?? [];
                    if (is_string($poin)) {
                        $poin = preg_split('/\r?\n/', $poin) ?: [];
                    }
                    $entry['poin'] = is_array($poin)
                        ? array_values(array_filter(array_map(static fn (mixed $v): string => trim((string) $v), $poin)))
                        : [];

                    return $entry;
                }, $items);
            }
            $result[$key] = $items;
        }

        return $result;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function resolvedAlurPengurusan(string $workflowKey): ?array
    {
        $default = config("alur_pengurusan.{$workflowKey}");
        $storedAll = is_array($this->getAttribute('alur_pengurusan')) ? $this->getAttribute('alur_pengurusan') : [];
        $stored = $storedAll[$workflowKey] ?? null;

        if (! is_array($stored) || empty($stored['sections'])) {
            return is_array($default) ? $default : null;
        }

        $merged = array_merge(is_array($default) ? $default : [], $stored);
        $sections = collect($stored['sections'] ?? [])->values();
        $merged['total_tahap'] = $sections->sum(static fn (mixed $sec): int => is_array($sec) ? count($sec['steps'] ?? []) : 0);

        return $merged;
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultKurikulumDetail(): array
    {
        return [
            'profil_intro' => 'Pendidikan Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi dirancang mengacu pada KKNI Level 6 Sarjana untuk menghasilkan lulusan yang memiliki kemampuan manajerial, adaptif, inovatif, serta siap berkontribusi dalam pengembangan rekayasa infrastruktur berkelanjutan dan berwawasan lingkungan.',
            'profil_kkni' => 'Berdasarkan Tingkat Kemampuan Kerja KKNI Level 6, lulusan mampu mengaplikasikan, mengkaji, membuat desain, serta memanfaatkan IPTEKS dalam menyelesaikan permasalahan rekayasa sipil, didukung penguasaan konsep teoritis pengetahuan keteknikan secara mendalam.',
            'profil_lulusan' => [
                ['peran' => 'Perancang', 'deskripsi' => 'Mampu merancang bangunan dan infrastruktur teknik sipil berbasis standar teknis, analisis data, dan rekayasa berkelanjutan.'],
                ['peran' => 'Manajer', 'deskripsi' => 'Memiliki kemampuan manajerial proyek konstruksi, pengendalian mutu, biaya, waktu, dan keselamatan kerja.'],
                ['peran' => 'Peneliti', 'deskripsi' => 'Mampu mengkaji, menganalisis, dan mengembangkan inovasi teknologi serta metode penyelesaian masalah ketekniksipilan.'],
                ['peran' => 'Pelaksana / Pembangun', 'deskripsi' => 'Siap melaksanakan pembangunan konstruksi secara profesional, efisien, dan sesuai spesifikasi teknis.'],
                ['peran' => 'Operator / Pengelola', 'deskripsi' => 'Mampu mengoperasikan, mengevaluasi, dan memelihara infrastruktur teknik sipil secara berkelanjutan.'],
            ],
            'peo' => [
                'Memiliki kemampuan profesional dalam kegiatan perancangan, pelaksanaan/pembangunan, operasi dan pemeliharaan, serta evaluasi ilmiah di bidang teknik sipil yang berwawasan lingkungan.',
                'Mampu berperan nyata dalam merumuskan dan menyelesaikan persoalan permasalahan infrastruktur publik berbasis pertimbangan dengan pendekatan multidisiplin.',
                'Mampu menerapkan prinsip kepemimpinan yang didukung kemampuan bekerja sama dalam tim, berkomunikasi, dan penguasaan teknologi informasi untuk meningkatkan karier profesional.',
            ],
            'cpl' => [
                'Memiliki kemampuan mengaplikasikan matematika, sains, dan teknologi dalam bidang teknik sipil.',
                'Memiliki kemampuan perancangan, pengumpulan, interpretasi, analisis, dan evaluasi data.',
                'Memiliki kemampuan perancangan, pelaksanaan/pembangunan, operasi dan pemeliharaan sistem serta infrastruktur bidang teknik sipil sesuai kebutuhan dengan mempertimbangkan kendala ekonomi, sosial, lingkungan, kesehatan, dan keselamatan.',
                'Memiliki kemampuan bekerja sama dalam tim monodisiplin, multidisiplin, maupun lintas budaya.',
                'Memiliki kemampuan mengidentifikasi, mengevaluasi, dan memformulasi penyelesaian permasalahan bidang teknik sipil dengan mempertimbangkan aspek multidisiplin dan potensi pemanfaatan sumber daya lokal.',
                'Memiliki pemahaman kepemimpinan, tanggung jawab, dan etika profesi berasaskan Pancasila.',
                'Memiliki pengetahuan komprehensif tentang dampak dilaksanakannya pembangunan infrastruktur terhadap aspek sosial, ekonomi, dan lingkungan.',
                'Memiliki kemauan dan kemampuan untuk pengembangan diri, kewirausahaan, dan pembelajaran sepanjang hayat.',
                'Memiliki pengetahuan tentang perkembangan isu-isu terkini dalam bidang teknik sipil.',
                'Memiliki kemampuan dan keterampilan mengaplikasikan teknologi dan piranti lunak terkini dalam bidang teknik sipil.',
            ],
            'gelar' => 'Sarjana Teknik (S.T.)',
            'syarat_catatan' => 'Pengecekan kelulusan dilakukan ketika mahasiswa telah menempuh minimal 144 SKS, termasuk KKN, Kerja Praktik, dan Tugas Akhir, serta diverifikasi oleh bagian akademik program studi dan fakultas.',
            'syarat_kelulusan' => [
                'Total SKS yang telah ditempuh >= 144 SKS.',
                'Indeks Prestasi Kumulatif (IPK) >= 2,00.',
                'Mata kuliah yang mendapatkan nilai "D" < 25%.',
                'Tidak memiliki nilai "E".',
                'Nilai mata kuliah Pancasila, Agama, Kewarganegaraan, dan Kuliah Kerja Nyata (KKN) >= "C".',
            ],
            'kurikulum_ringkas' => 'Program studi Teknik Sipil berlangsung selama 8 semester. Pada Semester I–VI mahasiswa mengambil mata kuliah wajib, sedangkan mata kuliah pilihan diambil pada Semester VI–VIII sesuai spesialisasi peminatan (Struktur, Sumber Daya Air, Transportasi, Geoteknik, dan Manajemen Rekayasa Konstruksi). Kurikulum ini mencakup 32 SKS matematika dan sains dasar serta 93 SKS mata kuliah keteknikan.',
            'keterangan_kode' => 'Keterangan: (P) Praktikum • (PS) Proyek / Studio • (*) Mata kuliah pilihan & perancangan disesuaikan dengan peminatan hingga memenuhi minimal 144 SKS.',
            'semester_list' => [
                [
                    'semester' => 'Semester I',
                    'total_sks' => 22,
                    'mata_kuliah' => [
                        ['nama' => 'Pancasila', 'sks' => 2],
                        ['nama' => 'Pendidikan Kewarganegaraan', 'sks' => 2],
                        ['nama' => 'Fisika Dasar', 'sks' => 4],
                        ['nama' => 'Kimia (P)', 'sks' => 4],
                        ['nama' => 'Kalkulus Dasar (PS)', 'sks' => 4],
                        ['nama' => 'Statistika dan Probabilitas', 'sks' => 2],
                        ['nama' => 'Gambar Bangunan Teknik Sipil (PS)', 'sks' => 4],
                    ],
                ],
                [
                    'semester' => 'Semester II',
                    'total_sks' => 22,
                    'mata_kuliah' => [
                        ['nama' => 'Agama', 'sks' => 2],
                        ['nama' => 'Konsep Keteknikan untuk Peradaban', 'sks' => 2],
                        ['nama' => 'Bahasa Indonesia', 'sks' => 2],
                        ['nama' => 'Fisika Mekanika (P)', 'sks' => 3],
                        ['nama' => 'Kalkulus dan Geometri Analitik (PS)', 'sks' => 4],
                        ['nama' => 'Pengantar Teknik Transportasi', 'sks' => 2],
                        ['nama' => 'Pengantar Geologi dan Geoteknik', 'sks' => 2],
                        ['nama' => 'Mekanika Fluida (P)', 'sks' => 3],
                        ['nama' => 'Pemrograman Komputer (PS)', 'sks' => 2],
                    ],
                ],
                [
                    'semester' => 'Semester III',
                    'total_sks' => 21,
                    'mata_kuliah' => [
                        ['nama' => 'Persamaan Diferensial', 'sks' => 3],
                        ['nama' => 'Pengantar Teknik Lingkungan (PS)', 'sks' => 2],
                        ['nama' => 'Analisis Struktur Statis Tertentu (P)', 'sks' => 3],
                        ['nama' => 'Perencanaan Transportasi', 'sks' => 2],
                        ['nama' => 'Hidrologi', 'sks' => 2],
                        ['nama' => 'Mekanika Tanah Dasar (P)', 'sks' => 2],
                        ['nama' => 'Teknik Lalu Lintas', 'sks' => 2],
                        ['nama' => 'Material Teknik Sipil (P)', 'sks' => 3],
                        ['nama' => 'Mekanika Bahan', 'sks' => 2],
                    ],
                ],
                [
                    'semester' => 'Semester IV',
                    'total_sks' => 20,
                    'mata_kuliah' => [
                        ['nama' => 'Metode Numerik', 'sks' => 3],
                        ['nama' => 'Hidraulika Saluran Terbuka', 'sks' => 2],
                        ['nama' => 'Perancangan Geometri Jalan (PS)', 'sks' => 3],
                        ['nama' => 'Sistem Drainase dan Jaringan Air Limbah', 'sks' => 2],
                        ['nama' => 'Teknik Fondasi Dangkal', 'sks' => 2],
                        ['nama' => 'Manajemen Sumber Daya Air (SDA)', 'sks' => 2],
                        ['nama' => 'Mekanika Tanah – Tegangan dan Deformasi (P)', 'sks' => 2],
                        ['nama' => 'Geomatika dan Sistem Informasi Geografis', 'sks' => 2],
                        ['nama' => 'Analisis Struktur Statis Tak Tentu', 'sks' => 2],
                    ],
                ],
                [
                    'semester' => 'Semester V',
                    'total_sks' => 20,
                    'mata_kuliah' => [
                        ['nama' => 'Pengantar Perangkat Lunak Teknik Sipil', 'sks' => 2],
                        ['nama' => 'Struktur Baja', 'sks' => 3],
                        ['nama' => 'Perancangan Perkerasan (P)', 'sks' => 3],
                        ['nama' => 'Solusi Numerik Persamaan Diferensial', 'sks' => 2],
                        ['nama' => 'Teknik Irigasi (PS)', 'sks' => 3],
                        ['nama' => 'Pengolahan Air – Air Limbah dan Pemanfaatan Ulang (P)', 'sks' => 2],
                        ['nama' => 'Teknik Fondasi Dalam', 'sks' => 2],
                        ['nama' => 'Struktur Beton Bertulang', 'sks' => 3],
                    ],
                ],
                [
                    'semester' => 'Semester VI',
                    'total_sks' => 19,
                    'mata_kuliah' => [
                        ['nama' => 'Manajemen Konstruksi', 'sks' => 2],
                        ['nama' => 'Perangkat Lunak Teknik Sipil (PS): A. Struktur / B. Hidro / C. Transportasi / D. Geoteknik / E. Lingkungan', 'sks' => 2],
                        ['nama' => 'Dinamika Struktur dan Teknik Gempa', 'sks' => 3],
                        ['nama' => 'Kewirausahaan dan Life Skill', 'sks' => 2],
                        ['nama' => 'Analisis Struktur Metode Matriks (PS)', 'sks' => 2],
                        ['nama' => 'Pelabuhan', 'sks' => 2],
                        ['nama' => 'Pemindahan Tanah Mekanis', 'sks' => 2],
                        ['nama' => 'Ekonomi Teknik', 'sks' => 2],
                        ['nama' => 'Teknik Jalan Rel', 'sks' => 2],
                    ],
                ],
                [
                    'semester' => 'Semester VII & VIII',
                    'total_sks' => 14,
                    'mata_kuliah' => [
                        ['nama' => 'Kuliah Kerja Nyata (KKN)', 'sks' => 3],
                        ['nama' => 'Kerja Praktik', 'sks' => 2],
                        ['nama' => 'Tugas Akhir', 'sks' => 5],
                        ['nama' => 'Perancangan Bangunan Teknik Sipil*', 'sks' => 4],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function resolvedKurikulumDetail(): array
    {
        $defaults = static::defaultKurikulumDetail();
        $stored = is_array($this->getAttribute('kurikulum_detail')) ? $this->getAttribute('kurikulum_detail') : [];

        $normalizeLines = static function (mixed $value, array $fallback): array {
            if (is_string($value)) {
                $value = preg_split('/\r?\n/', $value) ?: [];
            }
            if (! is_array($value) || $value === []) {
                return $fallback;
            }
            $cleaned = array_values(array_filter(array_map(static fn (mixed $v): string => is_scalar($v) ? trim((string) $v) : '', $value)));

            return $cleaned !== [] ? $cleaned : $fallback;
        };

        $semesters = is_array($stored['semester_list'] ?? null) && $stored['semester_list'] !== []
            ? array_values($stored['semester_list'])
            : $defaults['semester_list'];

        $semesters = array_values(array_filter(array_map(static function (mixed $sem): array {
            if (! is_array($sem)) {
                return [];
            }
            $courses = array_values(array_filter(array_map(static function (mixed $mk): array {
                if (! is_array($mk) || blank($mk['nama'] ?? null)) {
                    return [];
                }

                return [
                    'nama' => trim((string) $mk['nama']),
                    'kode' => trim((string) ($mk['kode'] ?? '')),
                    'sks' => (int) ($mk['sks'] ?? 0),
                ];
            }, is_array($sem['mata_kuliah'] ?? null) ? $sem['mata_kuliah'] : [])));

            $computedSks = array_sum(array_column($courses, 'sks'));

            return [
                'semester' => trim((string) ($sem['semester'] ?? 'Semester')),
                'total_sks' => (int) ($sem['total_sks'] ?? 0) > 0 ? (int) $sem['total_sks'] : $computedSks,
                'mata_kuliah' => $courses,
            ];
        }, $semesters), static fn (array $s): bool => $s !== [] && $s['mata_kuliah'] !== []));

        return [
            'profil_intro' => filled($stored['profil_intro'] ?? null) ? (string) $stored['profil_intro'] : $defaults['profil_intro'],
            'profil_kkni' => filled($stored['profil_kkni'] ?? null) ? (string) $stored['profil_kkni'] : $defaults['profil_kkni'],
            'profil_lulusan' => is_array($stored['profil_lulusan'] ?? null) && $stored['profil_lulusan'] !== []
                ? array_values($stored['profil_lulusan'])
                : $defaults['profil_lulusan'],
            'peo' => $normalizeLines($stored['peo'] ?? null, $defaults['peo']),
            'cpl' => $normalizeLines($stored['cpl'] ?? null, $defaults['cpl']),
            'gelar' => filled($stored['gelar'] ?? null) ? (string) $stored['gelar'] : $defaults['gelar'],
            'syarat_catatan' => filled($stored['syarat_catatan'] ?? null) ? (string) $stored['syarat_catatan'] : $defaults['syarat_catatan'],
            'syarat_kelulusan' => $normalizeLines($stored['syarat_kelulusan'] ?? null, $defaults['syarat_kelulusan']),
            'kurikulum_ringkas' => filled($stored['kurikulum_ringkas'] ?? null) ? (string) $stored['kurikulum_ringkas'] : $defaults['kurikulum_ringkas'],
            'keterangan_kode' => filled($stored['keterangan_kode'] ?? null) ? (string) $stored['keterangan_kode'] : $defaults['keterangan_kode'],
            'semester_list' => $semesters !== [] ? $semesters : $defaults['semester_list'],
        ];
    }

    public function instagramUrl(): string
    {
        $url = trim((string) $this->instagram_url);

        return $url !== '' ? $url : (string) static::defaults()['instagram_url'];
    }

    public function instagramHandle(): string
    {
        $path = trim((string) (parse_url($this->instagramUrl(), PHP_URL_PATH) ?? ''), '/');

        return $path !== '' ? '@' . explode('/', $path)[0] : '@sipilunsil';
    }

    public function portalUrl(): string
    {
        $url = trim((string) $this->layanan_portal_url);

        if ($url !== '') {
            return $url;
        }

        return (string) static::defaults()['layanan_portal_url'];
    }

    public function portalHost(): string
    {
        $url = $this->portalUrl();
        $host = parse_url($url, PHP_URL_HOST) ?? '';
        $path = parse_url($url, PHP_URL_PATH) ?? '';
        $formatted = trim($host . $path, '/');

        return $formatted !== '' ? $formatted : $url;
    }

    private static ?int $cachedRequestId = null;

    private static ?self $cachedCurrent = null;

    protected static function booted(): void
    {
        $flush = static function (): void {
            static::$cachedRequestId = null;
            static::$cachedCurrent = null;
        };

        static::saved($flush);
        static::deleted($flush);
    }

    public static function clearCache(): void
    {
        static::$cachedRequestId = null;
        static::$cachedCurrent = null;
    }

    public static function current(): self
    {
        $requestId = app()->bound('request') ? spl_object_id(request()) : 0;

        if (static::$cachedCurrent !== null && static::$cachedRequestId === $requestId) {
            return static::$cachedCurrent;
        }

        try {
            if (Schema::hasTable('site_settings')) {
                $existing = static::query()->latest('id')->first();
                if ($existing) {
                    static::$cachedRequestId = $requestId;
                    static::$cachedCurrent = $existing;

                    return $existing;
                }
            }
        } catch (\Throwable) {
            // Fallback gracefully before migrations run.
        }

        return new self(static::defaults());
    }

    public function getKaprodiFotoUrlAttribute(): string
    {
        return static::resolvePublicUrl($this->kaprodi_foto) ?? asset('images/koordinator-prodi.jpg');
    }

    public function visiTeks(): string
    {
        $value = trim((string) $this->visi_teks);

        return $value !== '' ? $value : (string) static::defaults()['visi_teks'];
    }

    public function visiDeskripsi(): string
    {
        $value = trim((string) $this->visi_deskripsi);

        return $value !== '' ? $value : (string) static::defaults()['visi_deskripsi'];
    }

    /**
     * @return list<array{judul: string, deskripsi: string}>
     */
    public function misiItems(): array
    {
        $items = $this->misi_items;

        if (! is_array($items) || $items === []) {
            return static::defaults()['misi_items'];
        }

        return array_values(array_filter(
            $items,
            static fn ($item): bool => is_array($item) && trim((string) ($item['judul'] ?? '')) !== ''
        ));
    }

    public function sejarahKutipan(): string
    {
        $value = trim((string) $this->sejarah_kutipan);

        return $value !== '' ? $value : (string) static::defaults()['sejarah_kutipan'];
    }

    /**
     * @return list<string>
     */
    public function sejarahNarasiParagraphs(): array
    {
        $raw = trim((string) $this->sejarah_narasi);
        if ($raw === '') {
            $raw = (string) static::defaults()['sejarah_narasi'];
        }

        $parts = preg_split("/\r?\n\s*\r?\n/", $raw) ?: [];

        return array_values(array_filter(array_map('trim', $parts), static fn (string $p): bool => $p !== ''));
    }

    public function sejarahFotoUrl(): string
    {
        return static::resolvePublicUrl($this->sejarah_foto) ?? asset('images/arsip-unsil-1984.jpg');
    }

    /**
     * @return list<array{label: string, nilai: string, keterangan: string}>
     */
    public function sejarahStats(): array
    {
        $items = $this->sejarah_stats;

        if (! is_array($items) || $items === []) {
            return static::defaults()['sejarah_stats'];
        }

        return array_values(array_filter(
            $items,
            static fn ($item): bool => is_array($item) && trim((string) ($item['nilai'] ?? '')) !== ''
        ));
    }

    /**
     * @return list<array{periode: string, fase: string, judul: string, deskripsi: string, ikon: string, gaya: string}>
     */
    public function sejarahTonggak(): array
    {
        $items = $this->sejarah_tonggak;

        if (! is_array($items) || $items === []) {
            return static::defaults()['sejarah_tonggak'];
        }

        return array_values(array_filter(
            $items,
            static fn ($item): bool => is_array($item) && trim((string) ($item['judul'] ?? '')) !== ''
        ));
    }

    public function resolvedText(string $attribute): string
    {
        $value = trim((string) $this->getAttribute($attribute));

        return $value !== '' ? $value : (string) (static::defaults()[$attribute] ?? '');
    }

    public function resolvedUrlPath(?string $path, string $defaultPath = '/'): string
    {
        $value = trim((string) $path);
        if ($value === '') {
            $value = $defaultPath;
        }

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://') || str_starts_with($value, 'mailto:')) {
            return $value;
        }

        return url('/' . ltrim($value, '/'));
    }

    public function resolvedMediaUrl(string $attribute, ?string $fallbackAsset = null): string
    {
        $default = (string) (static::defaults()[$attribute] ?? $fallbackAsset ?? 'images/gedung-rektorat-unsil.jpg');

        return static::resolvePublicUrl($this->getAttribute($attribute))
            ?? ($default !== '' ? asset($default) : '');
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function resolvedRepeater(string $attribute, string $requiredKey): array
    {
        $items = $this->getAttribute($attribute);

        if (! is_array($items) || $items === []) {
            return static::defaults()[$attribute];
        }

        $filtered = array_values(array_filter(
            $items,
            static fn ($item): bool => is_array($item) && trim((string) ($item[$requiredKey] ?? '')) !== ''
        ));

        return $filtered !== [] ? $filtered : static::defaults()[$attribute];
    }

    /**
     * @return list<string>
     */
    public function alumniDeskripsiParagraphs(): array
    {
        $raw = $this->resolvedText('alumni_deskripsi');
        $parts = preg_split("/\r?\n\s*\r?\n/", $raw) ?: [];

        return array_values(array_filter(array_map('trim', $parts), static fn (string $p): bool => $p !== ''));
    }

    /**
     * @return list<string>
     */
    public function resolvedAdministrasiLecturers(): array
    {
        $stored = $this->getAttribute('administrasi_lecturers');
        if (is_array($stored) && $stored !== []) {
            $cleaned = array_values(array_unique(array_filter(array_map(
                static fn (mixed $v): string => trim((string) $v),
                $stored
            ))));
            if ($cleaned !== []) {
                return $cleaned;
            }
        }

        if (! Schema::hasTable('dosens')) {
            return [];
        }

        return Dosen::published()
            ->orderBy('urutan')
            ->orderBy('nama')
            ->pluck('nama')
            ->map(static fn (mixed $v): string => trim((string) $v))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @return list<string>
     */
    public function resolvedAdministrasiConcentrations(): array
    {
        $stored = $this->getAttribute('administrasi_concentrations');
        if (is_array($stored) && $stored !== []) {
            $cleaned = array_values(array_unique(array_filter(array_map(
                static fn (mixed $v): string => trim((string) $v),
                $stored
            ))));
            if ($cleaned !== []) {
                return $cleaned;
            }
        }

        return SkripsiMonitoring::DEFAULT_CONCENTRATIONS;
    }

    /**
     * @return list<string>
     */
    public function resolvedAdministrasiYears(): array
    {
        $stored = $this->getAttribute('administrasi_years');
        if (! is_array($stored)) {
            return [];
        }

        return collect($stored)
            ->map(static fn (mixed $v): string => trim((string) $v))
            ->filter(static fn (string $v): bool => preg_match('/^\d{4}$/', $v) === 1)
            ->unique()
            ->sortByDesc(static fn (string $y): string => $y, SORT_NATURAL)
            ->values()
            ->all();
    }

    public function resolvedAdministrasiSignerName(): string
    {
        $kaprodi = trim((string) ($this->kaprodi_nama ?: 'Andhy Romdani, S.T., M.Eng., Ph.D.'));
        $lecturers = $this->resolvedAdministrasiLecturers();

        if (in_array($kaprodi, $lecturers, true)) {
            return $kaprodi;
        }

        $targetBase = self::normalizeBasePersonName($kaprodi);
        if ($targetBase !== '') {
            foreach ($lecturers as $lecturer) {
                if (self::normalizeBasePersonName($lecturer) === $targetBase) {
                    return $lecturer;
                }
            }
        }

        return $kaprodi;
    }

    public static function normalizeBasePersonName(string $name): string
    {
        $base = explode(',', trim($name), 2)[0];
        $base = preg_replace('/^(?:(?:prof|dr|eng|ir|drs|dra|h|hj)\.?\s+)+/iu', '', trim($base)) ?? $base;
        $base = preg_replace('/\s+/u', ' ', trim($base)) ?? trim($base);

        return mb_strtolower($base);
    }
}
