@extends('layouts.app')

@section('title', 'Visi & Misi | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Rancangan Visi, Misi, Tujuan, Sasaran Strategis (2026–2028), Peta Jalan Akreditasi Unggul, dan Indikator Kinerja Program Studi S-1 Teknik Sipil FT Universitas Siliwangi.')

@section('content')
@php
    $setting = $setting ?? \App\Models\SiteSetting::current();
    $misiList = $setting->misiItems();

    $maknaVisi = [
        [
            'judul' => 'Unggul',
            'deskripsi' => 'Mengarahkan program studi pada pencapaian dan pemeliharaan mutu pendidikan, penelitian, pengabdian, tata kelola, serta sumber daya manusia.',
        ],
        [
            'judul' => 'Profesional',
            'deskripsi' => 'Menekankan kompetensi lulusan sesuai standar keilmuan, etika keinsinyuran, dan kebutuhan dunia kerja.',
        ],
        [
            'judul' => 'Inovatif',
            'deskripsi' => 'Mendorong penelitian dan pengembangan teknologi serta solusi rekayasa sipil.',
        ],
        [
            'judul' => 'Berkarakter Technopreneur',
            'deskripsi' => 'Menumbuhkan inisiatif, kepemimpinan, dan kemampuan mengembangkan inovasi menjadi produk atau jasa bernilai.',
        ],
        [
            'judul' => 'Berwawasan Kebangsaan',
            'deskripsi' => 'Menjaga nilai Pancasila, UUD 1945, Bhinneka Tunggal Ika, dan NKRI dalam kehidupan akademik serta praktik profesi.',
        ],
        [
            'judul' => 'Rekayasa Infrastruktur Berkelanjutan',
            'deskripsi' => 'Menegaskan kekhasan keilmuan melalui efisiensi sumber daya, kepedulian lingkungan, dan kontribusi terhadap pembangunan berkelanjutan.',
        ],
    ];

    $misiIcons = [
        'fa-solid fa-graduation-cap',
        'fa-solid fa-flask',
        'fa-solid fa-hand-holding-heart',
        'fa-solid fa-sitemap',
    ];

    $tujuanList = [
        [
            'label' => 'Lulusan Berdaya Saing',
            'teks' => 'Menghasilkan lulusan Teknik Sipil yang kompeten, profesional, berintegritas, berdaya saing, dan memiliki kemampuan technopreneurship sesuai kebutuhan dunia kerja dan perkembangan teknologi.',
        ],
        [
            'label' => 'Riset & Inovasi',
            'teks' => 'Mengembangkan kualitas penelitian dan inovasi rekayasa sipil yang berorientasi pada penyelesaian permasalahan infrastruktur, konstruksi, lingkungan, sumber daya air, transportasi, dan mitigasi bencana.',
        ],
        [
            'label' => 'Pengabdian Berdampak',
            'teks' => 'Menghasilkan kegiatan pengabdian kepada masyarakat berbasis penerapan ilmu pengetahuan dan teknologi tepat guna untuk mendukung pembangunan infrastruktur dan pemberdayaan masyarakat.',
        ],
        [
            'label' => 'Tata Kelola Bermutu',
            'teks' => 'Mewujudkan tata kelola program studi yang efektif, transparan, akuntabel, berbasis data, dan berorientasi pada peningkatan mutu berkelanjutan.',
        ],
        [
            'label' => 'Jejaring Kerja Sama',
            'teks' => 'Mengembangkan jejaring kerja sama yang produktif dan berkelanjutan dengan pemerintah, industri konstruksi, asosiasi profesi, lembaga penelitian, perguruan tinggi, dan masyarakat pada tingkat lokal, nasional, maupun internasional.',
        ],
    ];

    $sasaranStrategis = [
        [
            'kode' => 'Sasaran 1',
            'judul' => 'Peningkatan Mutu Pendidikan dan Lulusan',
            'ringkas' => 'Kurikulum OBE, relevansi industri, kelulusan tepat waktu, sertifikasi, dan prestasi mahasiswa.',
            'ikon' => 'fa-solid fa-user-graduate',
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
            'ikon' => 'fa-solid fa-users-gear',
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
            'ikon' => 'fa-solid fa-microscope',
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
            'ikon' => 'fa-solid fa-people-carry-box',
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
            'ikon' => 'fa-solid fa-shield-halved',
            'poin' => [
                'Tercapainya akreditasi Program Studi Teknik Sipil dengan predikat Unggul paling lambat tahun 2028.',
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
            'ikon' => 'fa-solid fa-handshake',
            'poin' => [
                'Meningkatnya kerja sama aktif dengan perusahaan konstruksi, konsultan perencana, kontraktor, pemerintah, dan asosiasi profesi.',
                'Meningkatnya program magang, praktik kerja lapangan, kuliah praktisi, dan pembelajaran kolaboratif dengan industri.',
                'Meningkatnya kerja sama penelitian dan pengabdian dengan mitra eksternal.',
                'Meningkatnya partisipasi dosen dan mahasiswa dalam kegiatan akademik tingkat nasional dan internasional.',
                'Terwujudnya jejaring alumni yang aktif dalam mendukung pengembangan kompetensi mahasiswa dan peningkatan mutu program studi.',
            ],
        ],
    ];

    $penurunanVisi = [
        [
            'tingkat' => 'Universitas Siliwangi',
            'target' => '2030',
            'arah' => 'Menjadi Perguruan Tinggi Unggul Berwawasan Kebangsaan dan Berkarakter Wirausaha Pada Tahun 2030.',
            'highlight' => false,
        ],
        [
            'tingkat' => 'Fakultas Teknik',
            'target' => '2030',
            'arah' => 'Menjadi Fakultas Teknik yang unggul, inklusif, adaptif, berwawasan kebangsaan, berkarakter technopreneur, dan berdampak dalam pengembangan rekayasa dan teknologi berkelanjutan pada Tahun 2030.',
            'highlight' => false,
        ],
        [
            'tingkat' => 'Program Studi Teknik Sipil',
            'target' => 'Target 2028',
            'arah' => 'Menjadi program studi yang unggul dalam menghasilkan lulusan profesional, inovatif, berkarakter technopreneur, dan berwawasan kebangsaan melalui pengembangan rekayasa infrastruktur berkelanjutan.',
            'highlight' => true,
        ],
    ];

    $matriksKeterkaitan = [
        [
            'unsur' => 'Visi',
            'unsil' => 'Unggul, berwawasan kebangsaan, berkarakter wirausaha',
            'ft' => 'Unggul, inklusif, adaptif, technopreneur, berdampak',
            'prodi' => 'Unggul, profesional, inovatif, technopreneur, infrastruktur berkelanjutan',
        ],
        [
            'unsur' => 'Misi 1',
            'unsil' => 'Pendidikan berkualitas',
            'ft' => 'Pendidikan teknik berbasis OBE',
            'prodi' => 'Pendidikan teknik sipil berbasis OBE dan kebutuhan industri',
        ],
        [
            'unsur' => 'Misi 2',
            'unsil' => 'Penelitian kolaboratif inovatif',
            'ft' => 'Riset terapan dan inovasi rekayasa',
            'prodi' => 'Riset dan inovasi teknologi konstruksi serta infrastruktur',
        ],
        [
            'unsur' => 'Misi 3',
            'unsil' => 'Pengabdian kepada masyarakat',
            'ft' => 'Pengabdian berbasis teknologi tepat guna',
            'prodi' => 'Penerapan teknologi sipil untuk pembangunan infrastruktur masyarakat',
        ],
        [
            'unsur' => 'Misi 4',
            'unsil' => 'Tata kelola berintegritas',
            'ft' => 'Tata kelola, K3, dan Green Campus',
            'prodi' => 'Tata kelola mutu, laboratorium, K3, dan keberlanjutan',
        ],
        [
            'unsur' => 'Tujuan',
            'unsil' => 'Lulusan kompeten dan profesional serta tujuan tridarma dan tata kelola',
            'ft' => 'Pendidikan kolaboratif, ekosistem riset, pengabdian technopreneurship, tata kelola dan lingkungan',
            'prodi' => 'Lulusan kompeten, riset berdampak, pengabdian, tata kelola, dan jejaring kerja sama',
        ],
        [
            'unsur' => 'Target Waktu',
            'unsil' => 'Unggul tahun 2030',
            'ft' => 'Unggul tahun 2030',
            'prodi' => 'Target akreditasi Unggul tahun 2028',
        ],
    ];

    $petaJalan = [
        [
            'tahun' => '2026',
            'fase' => 'Konsolidasi & Pemenuhan Standar',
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
            'fase' => 'Akselerasi & Peningkatan Kinerja',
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
    ];

    $indikatorKinerja = [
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
    ];

    $kekhasanKeilmuan = [
        [
            'judul' => 'Sustainable Infrastructure Engineering',
            'peran' => 'Payung Keunggulan',
            'deskripsi' => 'Infrastruktur berkelanjutan, material ramah lingkungan, konstruksi hijau, dan efisiensi sumber daya.',
            'ikon' => 'fa-solid fa-leaf',
        ],
        [
            'judul' => 'Resilient Infrastructure Engineering',
            'peran' => 'Fokus Riset & Pembelajaran',
            'deskripsi' => 'Ketahanan infrastruktur terhadap bencana, banjir, perubahan iklim, dan risiko kegagalan struktur.',
            'ikon' => 'fa-solid fa-shield-halved',
        ],
        [
            'judul' => 'Digital Construction and Engineering',
            'peran' => 'Fokus Riset & Pembelajaran',
            'deskripsi' => 'BIM, digitalisasi konstruksi, manajemen proyek, kecerdasan artifisial, dan teknologi rekayasa.',
            'ikon' => 'fa-solid fa-cubes',
        ],
    ];

    $alurOperasional = [
        'Misi',
        'Tujuan',
        'Sasaran',
        'Indikator Kinerja',
        'Target 2026',
        'Target 2027',
        'Target 2028',
        'Program Strategis',
        'Penanggung Jawab',
    ];
@endphp

    {{-- Hero Header --}}
    <section class="bg-[#0B2A4A] text-white py-12 md:py-16 border-b border-blue-950 relative overflow-hidden">
        <div class="absolute inset-0 opacity-[0.06] bg-repeat pointer-events-none"
             style="background-image: url('{{ asset('images/corak-busur-gold.png') }}'); background-size: 260px auto;"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition">
                    <i class="fa-solid fa-house text-[10px]"></i> Beranda
                </a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('tentang-kami') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Tentang Kami</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">Visi &amp; Misi</span>
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="max-w-3xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold text-amber-300 mb-3">
                        <span>Rancangan VMTS</span>
                        <span class="text-white/40">&bull;</span>
                        <span>Periode Pengembangan 2026–2028</span>
                    </div>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white">
                        Visi &amp; Misi
                    </h1>
                    <p class="text-slate-300 text-sm sm:text-base mt-3 leading-relaxed">
                        Arah kebijakan vertikal Program Studi S-1 Teknik Sipil Universitas Siliwangi menuju akreditasi Unggul 2028 serta pemantapan mutu dan daya saing hingga 2030.
                    </p>
                </div>

                <div class="grid grid-cols-3 gap-2.5 sm:gap-3 shrink-0">
                    <div class="bg-white/10 border border-white/15 rounded-xl px-3.5 py-2.5">
                        <span class="block text-[10px] uppercase tracking-wider text-slate-300 font-semibold">Target</span>
                        <span class="block text-sm sm:text-base font-bold text-amber-400 font-heading mt-0.5">Unggul 2028</span>
                    </div>
                    <div class="bg-white/10 border border-white/15 rounded-xl px-3.5 py-2.5">
                        <span class="block text-[10px] uppercase tracking-wider text-slate-300 font-semibold">Pemantapan</span>
                        <span class="block text-sm sm:text-base font-bold text-white font-heading mt-0.5">2029–2030</span>
                    </div>
                    <div class="bg-white/10 border border-white/15 rounded-xl px-3.5 py-2.5">
                        <span class="block text-[10px] uppercase tracking-wider text-slate-300 font-semibold">Struktur</span>
                        <span class="block text-sm sm:text-base font-bold text-white font-heading mt-0.5">4 Misi &bull; 6 Sasaran</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Quick Jump Navigation --}}
    <div class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <nav aria-label="Navigasi bagian Visi dan Misi" class="flex items-center gap-2 overflow-x-auto no-scrollbar text-xs font-semibold">
                <a href="#visi" class="shrink-0 px-3 py-1.5 rounded-lg bg-[#0B2A4A] text-white hover:bg-[#123861] transition">Visi &amp; Makna</a>
                <a href="#misi-tujuan" class="shrink-0 px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-blue-50 hover:text-[#0070BA] transition">Misi &amp; Tujuan</a>
                <a href="#sasaran" class="shrink-0 px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-blue-50 hover:text-[#0070BA] transition">Sasaran 2026–2028</a>
                <a href="#keselarasan" class="shrink-0 px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-blue-50 hover:text-[#0070BA] transition">Keselarasan VMTS</a>
                <a href="#peta-jalan" class="shrink-0 px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-blue-50 hover:text-[#0070BA] transition">Peta Jalan 2026–2030</a>
                <a href="#indikator" class="shrink-0 px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-blue-50 hover:text-[#0070BA] transition">Indikator &amp; Kekhasan</a>
            </nav>
        </div>
    </div>

    <div class="bg-slate-50 py-12 md:py-16 space-y-16">

        {{-- 1. Visi Program Studi & Makna Unsur Visi --}}
        <section id="visi" class="scroll-mt-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-[#0B2A4A] via-[#0e345c] to-[#124275] text-white p-7 sm:p-10 shadow-xl border border-blue-950">
                <div class="absolute inset-0 opacity-[0.06] bg-repeat pointer-events-none"
                     style="background-image: url('{{ asset('images/corak-busur-gold.png') }}'); background-size: 240px auto;"></div>

                <div class="relative z-10 max-w-4xl">
                    <div class="flex flex-wrap items-center gap-2.5 mb-4">
                        <span class="px-3 py-1 rounded-full bg-amber-400 text-[#0B2A4A] text-[11px] font-bold uppercase tracking-wider">
                            Visi Program Studi
                        </span>
                        <span class="text-xs font-semibold text-amber-300">
                            Target Pencapaian Tahun 2028
                        </span>
                    </div>

                    <blockquote class="text-xl sm:text-2xl lg:text-[26px] font-bold font-heading leading-relaxed text-white border-l-4 border-amber-400 pl-5 py-1">
                        {{ $setting->visiTeks() }}
                    </blockquote>

                    <p class="text-slate-200 text-xs sm:text-sm leading-relaxed mt-5 max-w-3xl">
                        {{ $setting->visiDeskripsi() }}
                    </p>
                </div>
            </div>

            <div>
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-5">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-[#0070BA]">Penjabaran Konseptual</span>
                        <h2 class="text-xl sm:text-2xl font-bold text-[#0B2A4A] font-heading mt-0.5">6 Unsur Makna Visi</h2>
                    </div>
                    <p class="text-xs text-slate-500">Landasan nilai pendidikan, riset, pengabdian, dan tata kelola Teknik Sipil UNSIL.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($maknaVisi as $idx => $item)
                        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs hover:border-blue-300 hover:shadow-md transition">
                            <div class="flex items-center gap-3 mb-2.5">
                                <span class="w-7 h-7 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <h3 class="text-sm sm:text-base font-bold text-[#0B2A4A] font-heading">{{ $item['judul'] }}</h3>
                            </div>
                            <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed">{{ $item['deskripsi'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 2. Misi & Tujuan Program Studi --}}
        <section id="misi-tujuan" class="scroll-mt-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div>
                <div class="mb-6">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#0070BA]">Pelaksanaan Tri Dharma &amp; Tata Kelola</span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#0B2A4A] font-heading mt-0.5">Misi Program Studi</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach ($misiList as $index => $misi)
                        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between border-t-4 {{ $index % 2 === 0 ? 'border-t-[#0B2A4A]' : 'border-t-[#0070BA]' }}">
                            <div>
                                <div class="flex items-center justify-between gap-3 mb-3">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-slate-100 text-[#0B2A4A] text-[11px] font-bold uppercase tracking-wider">
                                        Misi {{ $index + 1 }}
                                    </span>
                                    <div class="w-9 h-9 rounded-lg bg-blue-50 text-[#0070BA] flex items-center justify-center text-sm shrink-0">
                                        <i class="{{ $misiIcons[$index] ?? 'fa-solid fa-compass' }}" aria-hidden="true"></i>
                                    </div>
                                </div>
                                <h3 class="text-base sm:text-lg font-bold text-slate-900 font-heading leading-snug">
                                    {{ $misi['judul'] ?? '' }}
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mt-2.5">
                                    {{ $misi['deskripsi'] ?? '' }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-slate-100 mb-6">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-amber-600">Orientasi Capaian</span>
                        <h2 class="text-xl sm:text-2xl font-bold text-[#0B2A4A] font-heading mt-0.5">5 Tujuan Program Studi Teknik Sipil</h2>
                    </div>
                    <span class="text-xs text-slate-500 font-medium">Penjabaran langsung dari keempat misi prodi</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($tujuanList as $idx => $tujuan)
                        <div class="flex items-start gap-3.5 p-4 rounded-xl bg-slate-50 border border-slate-200/80 {{ $idx === 4 ? 'md:col-span-2' : '' }}">
                            <span class="w-8 h-8 rounded-lg bg-[#0B2A4A] text-amber-400 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">
                                {{ $idx + 1 }}
                            </span>
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-[#0070BA] block">
                                    {{ $tujuan['label'] }}
                                </span>
                                <p class="text-xs sm:text-sm text-slate-700 leading-relaxed mt-1">
                                    {{ $tujuan['teks'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 3. Sasaran Strategis 2026–2028 --}}
        <section id="sasaran" class="scroll-mt-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#0070BA]">Periode 2026–2028</span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#0B2A4A] font-heading mt-0.5">Sasaran Strategis Program Studi</h2>
                    <p class="text-xs sm:text-sm text-slate-600 mt-1">Pilih salah satu sasaran untuk melihat rincian indikator pencapaian, atau tampilkan semua sekaligus.</p>
                </div>
                <button type="button" id="toggle-all-sasaran-btn"
                        onclick="toggleAllSasaran()"
                        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-[#0B2A4A] hover:border-[#0070BA] hover:text-[#0070BA] transition self-start sm:self-auto shrink-0 shadow-xs">
                    <i class="fa-solid fa-layer-group text-[11px]" aria-hidden="true"></i>
                    <span id="toggle-all-sasaran-label">Tampilkan Semua Sasaran</span>
                </button>
            </div>

            {{-- Tab Selector --}}
            <div role="tablist" aria-label="Daftar Sasaran Strategis" id="sasaran-tablist"
                 class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5 mb-5">
                @foreach ($sasaranStrategis as $idx => $sasaran)
                    <button type="button"
                            role="tab"
                            id="sasaran-tab-{{ $idx }}"
                            aria-controls="sasaran-panel-{{ $idx }}"
                            aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                            onclick="selectSasaranTab({{ $idx }})"
                            data-sasaran-tab="{{ $idx }}"
                            class="text-left rounded-xl p-3.5 border transition flex flex-col justify-between gap-2 {{ $idx === 0 ? 'bg-[#0B2A4A] text-white border-[#0B2A4A] shadow-md' : 'bg-white text-slate-700 border-slate-200 hover:border-blue-300' }}">
                        <div class="flex items-center justify-between gap-2 w-full">
                            <span class="text-[11px] font-bold uppercase tracking-wider {{ $idx === 0 ? 'text-amber-400' : 'text-[#0070BA]' }}" data-tab-kicker>
                                {{ $sasaran['kode'] }}
                            </span>
                            <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded {{ $idx === 0 ? 'bg-white/15 text-slate-200' : 'bg-slate-100 text-slate-500' }}" data-tab-count>
                                {{ count($sasaran['poin']) }}
                            </span>
                        </div>
                        <span class="text-xs font-bold leading-snug line-clamp-2">{{ $sasaran['judul'] }}</span>
                    </button>
                @endforeach
            </div>

            {{-- Tab Panels --}}
            <div class="space-y-4">
                @foreach ($sasaranStrategis as $idx => $sasaran)
                    <div role="tabpanel"
                         id="sasaran-panel-{{ $idx }}"
                         aria-labelledby="sasaran-tab-{{ $idx }}"
                         data-sasaran-panel="{{ $idx }}"
                         class="{{ $idx === 0 ? '' : 'hidden' }} bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100 mb-5">
                            <div class="flex items-start gap-3.5">
                                <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#0070BA] flex items-center justify-center text-base shrink-0">
                                    <i class="{{ $sasaran['ikon'] }}" aria-hidden="true"></i>
                                </div>
                                <div>
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-amber-600 block">{{ $sasaran['kode'] }}</span>
                                    <h3 class="text-lg sm:text-xl font-bold text-[#0B2A4A] font-heading">{{ $sasaran['judul'] }}</h3>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $sasaran['ringkas'] }}</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-semibold self-start sm:self-center shrink-0">
                                {{ count($sasaran['poin']) }} Indikator Sasaran
                            </span>
                        </div>

                        <ul class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach ($sasaran['poin'] as $poin)
                                <li class="flex items-start gap-2.5 p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                                    <i class="fa-solid fa-circle-check text-[#0070BA] text-xs mt-1 shrink-0" aria-hidden="true"></i>
                                    <span class="text-xs sm:text-[13px] text-slate-700 leading-relaxed">{{ $poin }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 4. Arah Penurunan Visi & Matriks Keterkaitan VMTS --}}
        <section id="keselarasan" class="scroll-mt-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-[#0070BA]">Keselarasan Kebijakan Vertikal</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-[#0B2A4A] font-heading mt-0.5">Arah Penurunan &amp; Matriks Keterkaitan VMTS</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-1 max-w-3xl">
                    Penurunan visi menjaga keselarasan nilai utama Universitas Siliwangi dan Fakultas Teknik, sekaligus menegaskan kekhasan keilmuan Teknik Sipil.
                </p>
            </div>

            {{-- 3-Tier Cascade --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 items-stretch">
                @foreach ($penurunanVisi as $tierIdx => $tier)
                    <div class="relative rounded-2xl p-6 flex flex-col justify-between {{ $tier['highlight'] ? 'bg-[#0B2A4A] text-white border-2 border-amber-400/70 shadow-lg' : 'bg-white text-slate-800 border border-slate-200 shadow-xs' }}">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="text-[11px] font-bold uppercase tracking-wider {{ $tier['highlight'] ? 'text-amber-400' : 'text-[#0070BA]' }}">
                                    Tingkat {{ $tierIdx + 1 }}
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $tier['highlight'] ? 'bg-amber-400 text-[#0B2A4A]' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $tier['target'] }}
                                </span>
                            </div>
                            <h3 class="text-base sm:text-lg font-bold font-heading {{ $tier['highlight'] ? 'text-white' : 'text-[#0B2A4A]' }}">
                                {{ $tier['tingkat'] }}
                            </h3>
                            <p class="text-xs sm:text-[13px] leading-relaxed mt-2.5 {{ $tier['highlight'] ? 'text-slate-200' : 'text-slate-600' }}">
                                {{ $tier['arah'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Matriks Keterkaitan Table --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <h3 class="text-base font-bold text-[#0B2A4A] font-heading">Matriks Keterkaitan VMTS Universitas, Fakultas, dan Program Studi</h3>
                    <span class="text-[11px] font-medium text-slate-500">Geser tabel ke samping pada layar kecil</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[720px]">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-600">
                                <th class="px-5 py-3.5 w-32">Unsur</th>
                                <th class="px-5 py-3.5">Universitas Siliwangi</th>
                                <th class="px-5 py-3.5">Fakultas Teknik</th>
                                <th class="px-5 py-3.5 bg-blue-50/70 text-[#0B2A4A]">Program Studi Teknik Sipil</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs sm:text-[13px]">
                            @foreach ($matriksKeterkaitan as $row)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="px-5 py-3.5 font-bold text-[#0B2A4A] align-top whitespace-nowrap">{{ $row['unsur'] }}</td>
                                    <td class="px-5 py-3.5 text-slate-600 align-top leading-relaxed">{{ $row['unsil'] }}</td>
                                    <td class="px-5 py-3.5 text-slate-600 align-top leading-relaxed">{{ $row['ft'] }}</td>
                                    <td class="px-5 py-3.5 bg-blue-50/35 text-slate-800 font-medium align-top leading-relaxed">{{ $row['prodi'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- 5. Peta Jalan Pencapaian Unggul 2026–2030 --}}
        <section id="peta-jalan" class="scroll-mt-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6">
                <span class="text-xs font-bold uppercase tracking-wider text-amber-600">Linimasa Strategis</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-[#0B2A4A] font-heading mt-0.5">Peta Jalan Pencapaian Unggul 2026–2030</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-1">Empat tahapan terukur dari konsolidasi standar LAM Teknik hingga pemantapan keunggulan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">
                @foreach ($petaJalan as $stageIdx => $stage)
                    <div class="rounded-2xl p-6 flex flex-col {{ $stage['featured'] ? 'bg-[#0B2A4A] text-white border-2 border-amber-400 shadow-xl' : 'bg-white text-slate-800 border border-slate-200 shadow-sm' }}">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="px-3 py-1 rounded-lg text-sm font-black font-heading {{ $stage['featured'] ? 'bg-amber-400 text-[#0B2A4A]' : 'bg-blue-50 text-[#0B2A4A]' }}">
                                {{ $stage['tahun'] }}
                            </span>
                            <span class="text-[11px] font-semibold uppercase tracking-wider {{ $stage['featured'] ? 'text-amber-300' : 'text-slate-400' }}">
                                Tahap 0{{ $stageIdx + 1 }}
                            </span>
                        </div>

                        <h3 class="text-base font-bold font-heading leading-snug mb-4 {{ $stage['featured'] ? 'text-white' : 'text-[#0B2A4A]' }}">
                            {{ $stage['fase'] }}
                        </h3>

                        <ul class="space-y-2.5 text-xs leading-relaxed {{ $stage['featured'] ? 'text-slate-200' : 'text-slate-600' }}">
                            @foreach ($stage['poin'] as $item)
                                <li class="flex items-start gap-2">
                                    <i class="fa-solid fa-check text-[10px] mt-1 shrink-0 {{ $stage['featured'] ? 'text-amber-400' : 'text-[#0070BA]' }}" aria-hidden="true"></i>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 6. Indikator Kinerja Strategis & Kekhasan Keilmuan --}}
        <section id="indikator" class="scroll-mt-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                {{-- Indikator Kinerja Strategis 2028 --}}
                <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-slate-100">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#0070BA]">Tolok Ukur Capaian</span>
                        <h2 class="text-xl sm:text-2xl font-bold text-[#0B2A4A] font-heading mt-0.5">Indikator Kinerja Strategis 2028</h2>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @foreach ($indikatorKinerja as $idx => $iks)
                            <div class="px-6 py-3.5 flex flex-col sm:flex-row sm:items-center gap-1.5 sm:gap-4 hover:bg-slate-50/70 transition-colors">
                                <div class="sm:w-36 shrink-0 flex items-center gap-2.5">
                                    <span class="text-[11px] font-bold text-slate-400 w-5">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-blue-50 text-[#0B2A4A] text-xs font-bold">
                                        {{ $iks['bidang'] }}
                                    </span>
                                </div>
                                <p class="text-xs sm:text-[13px] text-slate-700 leading-relaxed pl-7 sm:pl-0">
                                    {{ $iks['indikator'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Kekhasan Keilmuan & Tindak Lanjut --}}
                <div class="lg:col-span-5 space-y-6">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                        <span class="text-xs font-bold uppercase tracking-wider text-amber-600">Identitas Akademik</span>
                        <h2 class="text-xl font-bold text-[#0B2A4A] font-heading mt-0.5">Kekhasan Keilmuan Program Studi</h2>
                        <p class="text-xs text-slate-600 leading-relaxed mt-2">
                            <strong class="text-slate-800">Sustainable Infrastructure Engineering</strong> (Rekayasa Infrastruktur Berkelanjutan) menjadi payung keunggulan, didukung fokus ketahanan infrastruktur dan digitalisasi konstruksi.
                        </p>

                        <div class="space-y-3 mt-5">
                            @foreach ($kekhasanKeilmuan as $idx => $fokus)
                                <div class="p-4 rounded-xl {{ $idx === 0 ? 'bg-blue-50/70 border border-blue-200' : 'bg-slate-50 border border-slate-200/80' }}">
                                    <div class="flex items-start gap-3">
                                        <div class="w-8 h-8 rounded-lg {{ $idx === 0 ? 'bg-[#0B2A4A] text-amber-400' : 'bg-white text-[#0070BA] border border-slate-200' }} flex items-center justify-center text-xs shrink-0 mt-0.5">
                                            <i class="{{ $fokus['ikon'] }}" aria-hidden="true"></i>
                                        </div>
                                        <div>
                                            <span class="text-[10px] font-bold uppercase tracking-wider {{ $idx === 0 ? 'text-[#0070BA]' : 'text-slate-500' }}">
                                                {{ $fokus['peran'] }}
                                            </span>
                                            <h3 class="text-sm font-bold text-[#0B2A4A] font-heading leading-snug">{{ $fokus['judul'] }}</h3>
                                            <p class="text-xs text-slate-600 leading-relaxed mt-1">{{ $fokus['deskripsi'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-[#0070BA]">Tindak Lanjut Operasional</span>
                            <h3 class="text-base font-bold text-[#0B2A4A] font-heading mt-0.5">Alur Matriks Renstra &amp; Evaluasi</h3>
                        </div>

                        <div class="flex flex-wrap items-center gap-1.5 text-[11px]">
                            @foreach ($alurOperasional as $stepIdx => $step)
                                <span class="px-2 py-1 rounded-md bg-slate-100 text-slate-700 font-semibold">{{ $step }}</span>
                                @if ($stepIdx < count($alurOperasional) - 1)
                                    <i class="fa-solid fa-arrow-right text-[9px] text-slate-400" aria-hidden="true"></i>
                                @endif
                            @endforeach
                        </div>

                        <div class="pt-3 border-t border-slate-100 text-xs text-slate-600 space-y-1">
                            <span class="font-bold text-slate-800 block text-[11px] uppercase tracking-wider">Dokumen Acuan</span>
                            <p>&bull; Visi, Misi, Tujuan, dan Sasaran (VMTS) Universitas Siliwangi 2026–2030.</p>
                            <p>&bull; Rancangan Visi, Misi, Tujuan, dan Sasaran (VMTS) Fakultas Teknik Universitas Siliwangi 2026–2030.</p>
                        </div>
                    </div>
                </div>

            </div>
        </section>

    </div>
@endsection

@push('scripts')
<script>
    let allSasaranExpanded = false;

    function selectSasaranTab(activeIndex) {
        allSasaranExpanded = false;
        const toggleLabel = document.getElementById('toggle-all-sasaran-label');
        if (toggleLabel) {
            toggleLabel.textContent = 'Tampilkan Semua Sasaran';
        }

        document.querySelectorAll('[data-sasaran-tab]').forEach(function (tab) {
            const idx = Number(tab.getAttribute('data-sasaran-tab'));
            const isActive = idx === activeIndex;
            const kicker = tab.querySelector('[data-tab-kicker]');
            const count = tab.querySelector('[data-tab-count]');

            tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
            tab.classList.toggle('bg-[#0B2A4A]', isActive);
            tab.classList.toggle('text-white', isActive);
            tab.classList.toggle('border-[#0B2A4A]', isActive);
            tab.classList.toggle('shadow-md', isActive);
            tab.classList.toggle('bg-white', !isActive);
            tab.classList.toggle('text-slate-700', !isActive);
            tab.classList.toggle('border-slate-200', !isActive);

            if (kicker) {
                kicker.classList.toggle('text-amber-400', isActive);
                kicker.classList.toggle('text-[#0070BA]', !isActive);
            }
            if (count) {
                count.classList.toggle('bg-white/15', isActive);
                count.classList.toggle('text-slate-200', isActive);
                count.classList.toggle('bg-slate-100', !isActive);
                count.classList.toggle('text-slate-500', !isActive);
            }
        });

        document.querySelectorAll('[data-sasaran-panel]').forEach(function (panel) {
            const idx = Number(panel.getAttribute('data-sasaran-panel'));
            panel.classList.toggle('hidden', idx !== activeIndex);
        });
    }

    function toggleAllSasaran() {
        allSasaranExpanded = !allSasaranExpanded;
        const toggleLabel = document.getElementById('toggle-all-sasaran-label');
        if (toggleLabel) {
            toggleLabel.textContent = allSasaranExpanded ? 'Mode Tab Ringkas' : 'Tampilkan Semua Sasaran';
        }

        if (!allSasaranExpanded) {
            selectSasaranTab(0);
            return;
        }

        document.querySelectorAll('[data-sasaran-panel]').forEach(function (panel) {
            panel.classList.remove('hidden');
        });
    }
</script>
@endpush
