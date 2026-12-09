@extends('layouts.app')

@section('title', 'Visi & Misi | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Visi, Misi, Tujuan, Sasaran Strategis (2026–2028), Peta Jalan Akreditasi Unggul, dan Indikator Kinerja Program Studi S-1 Teknik Sipil FT Universitas Siliwangi.')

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

    {{-- Hero Header (Clean & Focused) --}}
    <section class="bg-[#0B2A4A] text-white py-12 md:py-16 border-b border-blue-950 relative overflow-hidden">
        <div class="absolute inset-0 opacity-[0.05] bg-repeat pointer-events-none"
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
            <p class="text-amber-400 font-semibold text-xs">
                Periode Pengembangan 2026–2028 &bull; Target Akreditasi Unggul 2028
            </p>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white mt-1.5">
                Visi &amp; Misi
            </h1>
            <p class="text-slate-300 text-sm sm:text-base mt-3 max-w-3xl leading-relaxed">
                Penurunan Visi, Misi, Tujuan, dan Sasaran (VMTS) Program Studi S-1 Teknik Sipil Universitas Siliwangi yang selaras dengan Universitas dan Fakultas Teknik menuju pemantapan daya saing hingga tahun 2030.
            </p>
        </div>
    </section>

    <div class="bg-slate-50 py-12 md:py-16 space-y-12">

        {{-- 1. Visi & 6 Unsur Makna (Satu Panel Terpadu) --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-12">
                    {{-- Kolom Kiri: Rumusan Visi --}}
                    <div class="lg:col-span-5 p-7 sm:p-9 bg-slate-50/70 border-b lg:border-b-0 lg:border-r border-slate-200 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-4">
                                <span class="text-xs font-bold text-[#0070BA]">Rumusan Visi Program Studi</span>
                                <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold">
                                    Target 2028
                                </span>
                            </div>

                            <blockquote class="text-lg sm:text-xl font-bold font-heading text-[#0B2A4A] leading-relaxed border-l-4 border-amber-500 pl-4 py-1">
                                {{ $setting->visiTeks() }}
                            </blockquote>

                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mt-5">
                                {{ $setting->visiDeskripsi() }}
                            </p>
                        </div>

                        <div class="mt-6 pt-4 border-t border-slate-200 text-[11px] text-slate-500">
                            Dokumen acuan: VMTS Universitas Siliwangi 2026–2030 dan Rancangan VMTS Fakultas Teknik UNSIL 2026–2030.
                        </div>
                    </div>

                    {{-- Kolom Kanan: 6 Unsur Makna Visi --}}
                    <div class="lg:col-span-7 p-7 sm:p-9">
                        <h2 class="text-lg sm:text-xl font-bold text-[#0B2A4A] font-heading mb-5">
                            6 Unsur Makna Visi
                        </h2>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-5">
                            @foreach ($maknaVisi as $idx => $item)
                                <div class="flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-md bg-[#0B2A4A] text-amber-400 font-bold text-[11px] flex items-center justify-center shrink-0 mt-0.5">
                                        {{ $idx + 1 }}
                                    </span>
                                    <div>
                                        <h3 class="text-sm font-bold text-slate-900">{{ $item['judul'] }}</h3>
                                        <p class="text-xs text-slate-600 leading-relaxed mt-1">{{ $item['deskripsi'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. Misi Program Studi (Grid 2x2 Simetris) --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6">
                <h2 class="text-2xl sm:text-3xl font-bold text-[#0B2A4A] font-heading">Misi Program Studi</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-1">Empat pilar pelaksanaan pendidikan, penelitian, pengabdian kepada masyarakat, serta tata kelola dan kerja sama.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach ($misiList as $index => $misi)
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#0070BA] flex items-center justify-center text-base shrink-0 mt-0.5">
                            <i class="{{ $misiIcons[$index] ?? 'fa-solid fa-compass' }}" aria-hidden="true"></i>
                        </div>
                        <div>
                            <span class="text-[11px] font-bold text-amber-600 block">Misi {{ $index + 1 }}</span>
                            <h3 class="text-base font-bold text-[#0B2A4A] font-heading leading-snug mt-0.5">
                                {{ $misi['judul'] ?? '' }}
                            </h3>
                            <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed mt-2">
                                {{ $misi['deskripsi'] ?? '' }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 3. Dokumen VMTS Terstruktur (4 Tab Utama agar Rapi & Tidak Menumpuk) --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                {{-- Bar Navigasi Section --}}
                <div class="px-5 sm:px-7 py-4 border-b border-slate-200 bg-slate-50/70 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <div role="tablist" aria-label="Bagian Rancangan VMTS" class="flex items-center gap-2 overflow-x-auto no-scrollbar">
                        @foreach ([
                            0 => 'Tujuan & Sasaran',
                            1 => 'Peta Jalan 2026–2030',
                            2 => 'Keselarasan VMTS',
                            3 => 'Indikator & Kekhasan',
                        ] as $sectionIdx => $sectionLabel)
                            <button type="button"
                                    role="tab"
                                    id="vmts-tab-{{ $sectionIdx }}"
                                    aria-controls="vmts-section-{{ $sectionIdx }}"
                                    aria-selected="{{ $sectionIdx === 0 ? 'true' : 'false' }}"
                                    onclick="selectVmtsSection({{ $sectionIdx }})"
                                    data-vmts-tab="{{ $sectionIdx }}"
                                    class="shrink-0 px-3.5 py-2 rounded-lg text-xs font-semibold transition {{ $sectionIdx === 0 ? 'bg-[#0B2A4A] text-white shadow-xs' : 'bg-white text-slate-700 border border-slate-200 hover:border-blue-300 hover:text-[#0070BA]' }}">
                                {{ $sectionLabel }}
                            </button>
                        @endforeach
                    </div>

                    <button type="button"
                            onclick="toggleAllVmtsSections()"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#0070BA] hover:text-[#0B2A4A] transition self-start lg:self-auto shrink-0">
                        <i class="fa-solid fa-expand text-[11px]" aria-hidden="true"></i>
                        <span id="vmts-expand-label">Tampilkan Semua Bagian</span>
                    </button>
                </div>

                {{-- Panel 0: Tujuan & Sasaran Strategis --}}
                <div role="tabpanel"
                     id="vmts-section-0"
                     aria-labelledby="vmts-tab-0"
                     data-vmts-section="0"
                     class="p-6 sm:p-8 space-y-10">

                    {{-- 5 Tujuan (Daftar Bernomor Simetris tanpa Orphan Box) --}}
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold text-[#0B2A4A] font-heading">
                            5 Tujuan Program Studi Teknik Sipil
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1 mb-5">
                            Sasaran jangka menengah yang diturunkan langsung dari misi program studi.
                        </p>

                        <div class="divide-y divide-slate-100 border border-slate-200 rounded-xl overflow-hidden">
                            @foreach ($tujuanList as $idx => $tujuan)
                                <div class="p-4 sm:px-5 flex flex-col sm:flex-row sm:items-start gap-2 sm:gap-5 bg-white hover:bg-slate-50/70 transition-colors">
                                    <div class="sm:w-48 shrink-0 flex items-center gap-2.5">
                                        <span class="w-6 h-6 rounded-md bg-blue-50 text-[#0B2A4A] font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ $idx + 1 }}
                                        </span>
                                        <span class="text-xs font-bold text-[#0B2A4A]">{{ $tujuan['label'] }}</span>
                                    </div>
                                    <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed pl-8 sm:pl-0">
                                        {{ $tujuan['teks'] }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- 6 Sasaran Strategis (Master-Detail Kiri-Kanan) --}}
                    <div class="pt-8 border-t border-slate-200">
                        <h2 class="text-xl sm:text-2xl font-bold text-[#0B2A4A] font-heading">
                            Sasaran Strategis Program Studi (2026–2028)
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1 mb-5">
                            Pilih sasaran di sebelah kiri untuk melihat rincian target operasionalnya.
                        </p>

                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                            <div role="tablist" aria-label="Daftar Sasaran Strategis" class="lg:col-span-4 space-y-2">
                                @foreach ($sasaranStrategis as $idx => $sasaran)
                                    <button type="button"
                                            role="tab"
                                            id="sasaran-tab-{{ $idx }}"
                                            aria-controls="sasaran-panel-{{ $idx }}"
                                            aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                                            onclick="selectSasaranTab({{ $idx }})"
                                            data-sasaran-tab="{{ $idx }}"
                                            class="w-full text-left px-4 py-3 rounded-xl border transition flex items-center justify-between gap-3 {{ $idx === 0 ? 'bg-[#0B2A4A] text-white border-[#0B2A4A]' : 'bg-slate-50 text-slate-700 border-slate-200 hover:border-blue-300 hover:bg-white' }}">
                                        <div class="min-w-0">
                                            <span class="text-[11px] font-bold block {{ $idx === 0 ? 'text-amber-400' : 'text-[#0070BA]' }}" data-tab-kicker>
                                                {{ $sasaran['kode'] }}
                                            </span>
                                            <span class="text-xs font-bold leading-snug block mt-0.5">
                                                {{ $sasaran['judul'] }}
                                            </span>
                                        </div>
                                        <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md shrink-0 {{ $idx === 0 ? 'bg-white/15 text-slate-100' : 'bg-white text-slate-500 border border-slate-200' }}" data-tab-count>
                                            {{ count($sasaran['poin']) }}
                                        </span>
                                    </button>
                                @endforeach
                            </div>

                            <div class="lg:col-span-8">
                                @foreach ($sasaranStrategis as $idx => $sasaran)
                                    <div role="tabpanel"
                                         id="sasaran-panel-{{ $idx }}"
                                         aria-labelledby="sasaran-tab-{{ $idx }}"
                                         data-sasaran-panel="{{ $idx }}"
                                         class="{{ $idx === 0 ? '' : 'hidden' }} rounded-xl border border-slate-200 bg-slate-50/50 p-5 sm:p-6">
                                        <div class="pb-4 mb-4 border-b border-slate-200">
                                            <span class="text-xs font-bold text-[#0070BA]">{{ $sasaran['kode'] }}</span>
                                            <h3 class="text-lg font-bold text-[#0B2A4A] font-heading mt-0.5">{{ $sasaran['judul'] }}</h3>
                                            <p class="text-xs text-slate-500 mt-1">{{ $sasaran['ringkas'] }}</p>
                                        </div>

                                        <ul class="space-y-2.5">
                                            @foreach ($sasaran['poin'] as $poin)
                                                <li class="flex items-start gap-2.5 text-xs sm:text-[13px] text-slate-700 leading-relaxed">
                                                    <i class="fa-solid fa-circle-check text-[#0070BA] text-xs mt-1 shrink-0" aria-hidden="true"></i>
                                                    <span>{{ $poin }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Panel 1: Peta Jalan Pencapaian Unggul 2026–2030 (4 Baris Horizontal Lega) --}}
                <div role="tabpanel"
                     id="vmts-section-1"
                     aria-labelledby="vmts-tab-1"
                     data-vmts-section="1"
                     class="hidden p-6 sm:p-8 border-t border-slate-200">
                    <div class="mb-6">
                        <h2 class="text-xl sm:text-2xl font-bold text-[#0B2A4A] font-heading">
                            Peta Jalan Pencapaian Unggul 2026–2030
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">
                            Empat tahapan bertahap dari konsolidasi standar LAM Teknik hingga pemantapan keunggulan.
                        </p>
                    </div>

                    <div class="space-y-4">
                        @foreach ($petaJalan as $stageIdx => $stage)
                            <div class="rounded-xl border p-5 sm:p-6 {{ $stage['featured'] ? 'border-amber-400 bg-amber-50/40' : 'border-slate-200 bg-white' }}">
                                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                                    <div class="lg:col-span-4">
                                        <div class="flex items-center gap-2.5 mb-1.5">
                                            <span class="px-2.5 py-1 rounded-md text-xs font-bold font-heading {{ $stage['featured'] ? 'bg-[#0B2A4A] text-amber-400' : 'bg-blue-50 text-[#0B2A4A]' }}">
                                                {{ $stage['tahun'] }}
                                            </span>
                                            <span class="text-[11px] font-semibold text-slate-500">
                                                Tahap {{ $stageIdx + 1 }}
                                            </span>
                                        </div>
                                        <h3 class="text-base font-bold text-[#0B2A4A] font-heading leading-snug">
                                            {{ $stage['fase'] }}
                                        </h3>
                                    </div>

                                    <ul class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 text-xs sm:text-[13px] text-slate-700 leading-relaxed">
                                        @foreach ($stage['poin'] as $item)
                                            <li class="flex items-start gap-2">
                                                <i class="fa-solid fa-check text-[10px] mt-1.5 shrink-0 {{ $stage['featured'] ? 'text-amber-600' : 'text-[#0070BA]' }}" aria-hidden="true"></i>
                                                <span>{{ $item }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Panel 2: Arah Penurunan & Matriks Keterkaitan VMTS --}}
                <div role="tabpanel"
                     id="vmts-section-2"
                     aria-labelledby="vmts-tab-2"
                     data-vmts-section="2"
                     class="hidden p-6 sm:p-8 border-t border-slate-200 space-y-8">
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold text-[#0B2A4A] font-heading">
                            Arah Penurunan Visi
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1 mb-5">
                            Keselarasan nilai utama dari tingkat Universitas dan Fakultas hingga keilmuan Teknik Sipil.
                        </p>

                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                            @foreach ($penurunanVisi as $tierIdx => $tier)
                                <div class="rounded-xl border p-5 {{ $tier['highlight'] ? 'border-[#0070BA] bg-blue-50/40' : 'border-slate-200 bg-white' }}">
                                    <div class="flex items-center justify-between gap-2 mb-2.5">
                                        <span class="text-[11px] font-bold text-[#0070BA]">Tingkat {{ $tierIdx + 1 }}</span>
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $tier['highlight'] ? 'bg-[#0B2A4A] text-amber-400' : 'bg-slate-100 text-slate-600' }}">
                                            {{ $tier['target'] }}
                                        </span>
                                    </div>
                                    <h3 class="text-sm sm:text-base font-bold text-[#0B2A4A] font-heading">{{ $tier['tingkat'] }}</h3>
                                    <p class="text-xs text-slate-600 leading-relaxed mt-2">{{ $tier['arah'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 mb-4">
                            <h3 class="text-lg font-bold text-[#0B2A4A] font-heading">
                                Matriks Keterkaitan VMTS Universitas, Fakultas, dan Program Studi
                            </h3>
                            <span class="text-[11px] text-slate-500">Geser ke samping pada layar kecil</span>
                        </div>

                        <div class="overflow-x-auto border border-slate-200 rounded-xl">
                            <table class="w-full text-left border-collapse min-w-[700px]">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-[#0B2A4A]">
                                        <th class="px-4 py-3 w-32">Unsur</th>
                                        <th class="px-4 py-3">Universitas Siliwangi</th>
                                        <th class="px-4 py-3">Fakultas Teknik</th>
                                        <th class="px-4 py-3 bg-blue-50/70">Program Studi Teknik Sipil</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-xs sm:text-[13px]">
                                    @foreach ($matriksKeterkaitan as $row)
                                        <tr>
                                            <td class="px-4 py-3 font-bold text-[#0B2A4A] align-top whitespace-nowrap">{{ $row['unsur'] }}</td>
                                            <td class="px-4 py-3 text-slate-600 align-top leading-relaxed">{{ $row['unsil'] }}</td>
                                            <td class="px-4 py-3 text-slate-600 align-top leading-relaxed">{{ $row['ft'] }}</td>
                                            <td class="px-4 py-3 bg-blue-50/35 text-slate-800 font-medium align-top leading-relaxed">{{ $row['prodi'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Panel 3: Indikator Kinerja Strategis 2028 & Kekhasan Keilmuan --}}
                <div role="tabpanel"
                     id="vmts-section-3"
                     aria-labelledby="vmts-tab-3"
                     data-vmts-section="3"
                     class="hidden p-6 sm:p-8 border-t border-slate-200 space-y-8">
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold text-[#0B2A4A] font-heading">
                            Indikator Kinerja Strategis 2028
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1 mb-5">
                            Sepuluh bidang tolok ukur keberhasilan pencapaian akreditasi Unggul tahun 2028.
                        </p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach ($indikatorKinerja as $idx => $iks)
                                <div class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 bg-slate-50/60">
                                    <span class="text-xs font-bold text-slate-400 w-5 shrink-0 mt-0.5">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                    <div>
                                        <span class="text-xs font-bold text-[#0B2A4A]">{{ $iks['bidang'] }}</span>
                                        <p class="text-xs text-slate-600 leading-relaxed mt-0.5">{{ $iks['indikator'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-6 border-t border-slate-200">
                        <h3 class="text-lg sm:text-xl font-bold text-[#0B2A4A] font-heading">
                            Kekhasan Keilmuan Program Studi
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 mt-1 mb-5">
                            <strong class="text-slate-800">Sustainable Infrastructure Engineering</strong> (Rekayasa Infrastruktur Berkelanjutan) menjadi payung keunggulan, didukung fokus ketahanan infrastruktur dan digitalisasi konstruksi.
                        </p>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @foreach ($kekhasanKeilmuan as $idx => $fokus)
                                <div class="rounded-xl border p-5 flex flex-col justify-between {{ $idx === 0 ? 'border-[#0070BA] bg-blue-50/40' : 'border-slate-200 bg-white' }}">
                                    <div>
                                        <div class="flex items-center justify-between gap-2 mb-3">
                                            <span class="text-[11px] font-bold text-[#0070BA]">{{ $fokus['peran'] }}</span>
                                            <div class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-[#0B2A4A] flex items-center justify-center text-xs shrink-0">
                                                <i class="{{ $fokus['ikon'] }}" aria-hidden="true"></i>
                                            </div>
                                        </div>
                                        <h4 class="text-sm font-bold text-[#0B2A4A] font-heading leading-snug">{{ $fokus['judul'] }}</h4>
                                        <p class="text-xs text-slate-600 leading-relaxed mt-2">{{ $fokus['deskripsi'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-5 space-y-2.5 text-xs text-slate-600">
                        <div class="font-bold text-[#0B2A4A]">Alur Matriks Operasional Renstra &amp; Evaluasi</div>
                        <p class="leading-relaxed text-slate-700">
                            {{ implode(' → ', $alurOperasional) }}
                        </p>
                        <div class="pt-2 border-t border-slate-200 text-[11px] text-slate-500">
                            Dokumen Acuan: VMTS Universitas Siliwangi 2026–2030 &bull; Rancangan VMTS Fakultas Teknik Universitas Siliwangi 2026–2030.
                        </div>
                    </div>
                </div>

            </div>
        </section>

    </div>
@endsection

@push('scripts')
<script>
    let allVmtsExpanded = false;

    function selectVmtsSection(activeIndex) {
        allVmtsExpanded = false;
        const expandLabel = document.getElementById('vmts-expand-label');
        if (expandLabel) {
            expandLabel.textContent = 'Tampilkan Semua Bagian';
        }

        document.querySelectorAll('[data-vmts-tab]').forEach(function (tab) {
            const idx = Number(tab.getAttribute('data-vmts-tab'));
            const isActive = idx === activeIndex;

            tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
            tab.classList.toggle('bg-[#0B2A4A]', isActive);
            tab.classList.toggle('text-white', isActive);
            tab.classList.toggle('shadow-xs', isActive);
            tab.classList.toggle('bg-white', !isActive);
            tab.classList.toggle('text-slate-700', !isActive);
            tab.classList.toggle('border', !isActive);
            tab.classList.toggle('border-slate-200', !isActive);
        });

        document.querySelectorAll('[data-vmts-section]').forEach(function (section) {
            const idx = Number(section.getAttribute('data-vmts-section'));
            section.classList.toggle('hidden', idx !== activeIndex);
        });
    }

    function toggleAllVmtsSections() {
        allVmtsExpanded = !allVmtsExpanded;
        const expandLabel = document.getElementById('vmts-expand-label');
        if (expandLabel) {
            expandLabel.textContent = allVmtsExpanded ? 'Mode Tab Ringkas' : 'Tampilkan Semua Bagian';
        }

        if (!allVmtsExpanded) {
            selectVmtsSection(0);
            return;
        }

        document.querySelectorAll('[data-vmts-section]').forEach(function (section) {
            section.classList.remove('hidden');
        });
    }

    function selectSasaranTab(activeIndex) {
        document.querySelectorAll('[data-sasaran-tab]').forEach(function (tab) {
            const idx = Number(tab.getAttribute('data-sasaran-tab'));
            const isActive = idx === activeIndex;
            const kicker = tab.querySelector('[data-tab-kicker]');
            const count = tab.querySelector('[data-tab-count]');

            tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
            tab.classList.toggle('bg-[#0B2A4A]', isActive);
            tab.classList.toggle('text-white', isActive);
            tab.classList.toggle('border-[#0B2A4A]', isActive);
            tab.classList.toggle('bg-slate-50', !isActive);
            tab.classList.toggle('text-slate-700', !isActive);
            tab.classList.toggle('border-slate-200', !isActive);

            if (kicker) {
                kicker.classList.toggle('text-amber-400', isActive);
                kicker.classList.toggle('text-[#0070BA]', !isActive);
            }
            if (count) {
                count.classList.toggle('bg-white/15', isActive);
                count.classList.toggle('text-slate-100', isActive);
                count.classList.toggle('bg-white', !isActive);
                count.classList.toggle('text-slate-500', !isActive);
                count.classList.toggle('border', !isActive);
                count.classList.toggle('border-slate-200', !isActive);
            }
        });

        document.querySelectorAll('[data-sasaran-panel]').forEach(function (panel) {
            const idx = Number(panel.getAttribute('data-sasaran-panel'));
            panel.classList.toggle('hidden', idx !== activeIndex);
        });
    }
</script>
@endpush
