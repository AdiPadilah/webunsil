@extends('layouts.app')

@section('title', 'Kalender & Pedoman Akademik | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Kalender Akademik Universitas Siliwangi TA 2026/2027 (SK Rektor No. 964/UN58/P/2026), arsip kalender akademik 2016-2027, dan Peraturan Rektor No. 8 Tahun 2026 tentang Pedoman Akademik UNSIL.')

@section('content')
@php
    $scheduleGroups = [
        'gasal' => [
            'label' => 'Semester Gasal',
            'period' => 'Agustus - Desember 2026',
            'sections' => [
                [
                    'heading' => 'Pra-Akademik & Registrasi',
                    'rows' => [
                        ['Persiapan kelengkapan perangkat pembelajaran', '8 - 12 Juni 2026'],
                        ['Simulasi dan penetapan kebutuhan ruang kelas', '15, 17 - 19 Juni 2026'],
                        ['Penyusunan dan pengunggahan jadwal kuliah di Sintesys', '22 - 26 Juni 2026'],
                        ['Pengajuan pindah studi, cuti akademik, aktif kembali, dan pengunduran diri', '20 - 24 Juli 2026'],
                        ['Awal Semester Gasal Tahun Akademik 2026/2027', '1 Agustus 2026'],
                        ['Heregistrasi keuangan (UKT), perwalian DPA, dan pengisian KRS mahasiswa lama', '1 - 8 Agustus 2026'],
                        ['Penyisiran dan penyelesaian status mahasiswa (DO, Non-Aktif, IPK < 2,0)', '10 - 14 Agustus 2026'],
                    ],
                ],
                [
                    'heading' => 'Perkuliahan, Ujian & Penetapan Nilai',
                    'rows' => [
                        ['Awal kuliah dan kuliah perdana mahasiswa baru', '11 Agustus 2026'],
                        ['Rekonsiliasi data mahasiswa', '15 - 16 Agustus 2026'],
                        ['Pelaksanaan Kartu Perubahan Rencana Studi (KPRS)', '18 - 21 Agustus 2026'],
                        ['Penerbitan SK Rektor tentang Status Mahasiswa', '28 Agustus 2026'],
                        ['Ujian Tengah Semester (UTS)', '28 September - 3 Oktober 2026'],
                        ['Publikasi hasil UTS kepada mahasiswa', '7 Oktober 2026'],
                        ['Verifikasi kehadiran mahasiswa', '16 - 21 November 2026'],
                        ['Pekan Sunyi', '23 - 28 November 2026'],
                        ['Ujian Akhir Semester (UAS)', '30 November - 5 Desember 2026'],
                        ['Akhir kuliah Semester Gasal', '5 Desember 2026'],
                        ['Kuliah Kerja Nyata (KKN) Periode I', '1 - 31 Desember 2026'],
                        ['Pengisian nilai dosen dan evaluasi PBM mahasiswa di Sintesys', '14 - 17 Desember 2026'],
                        ['Masa sanggah nilai', '18, 21 - 22 Desember 2026'],
                        ['Finalisasi nilai akhir di Sistem Informasi Akademik', '23 Desember 2026'],
                        ['Penetapan Nilai Akhir Semester (PENAS)', '26 Desember 2026'],
                        ['Evaluasi administrasi, heregistrasi, kelanjutan studi, dan batas masa studi', '28 Desember 2026'],
                        ['Rapat Tinjauan Manajemen (RTM)', '29 - 30 Desember 2026'],
                        ['Akhir Semester Gasal Tahun Akademik 2026/2027', '31 Desember 2026'],
                    ],
                ],
            ],
        ],
        'genap' => [
            'label' => 'Semester Genap',
            'period' => 'Januari - Juni 2027',
            'sections' => [
                [
                    'heading' => 'Pra-Akademik & Registrasi',
                    'rows' => [
                        ['Persiapan kelengkapan perangkat pembelajaran', '14 - 16 Desember 2026'],
                        ['Simulasi dan penetapan kebutuhan ruang kelas', '17 - 18 Desember 2026'],
                        ['Penyusunan dan pengunggahan jadwal kuliah di Sintesys', '28 - 31 Desember 2026'],
                        ['Pengajuan pindah studi, cuti akademik, aktif kembali, dan pengunduran diri', '21 - 31 Desember 2026'],
                        ['Awal Semester Genap Tahun Akademik 2026/2027', '2 Januari 2027'],
                        ['Heregistrasi keuangan (UKT), perwalian DPA, dan pengisian KRS mahasiswa lama', '2 - 9 Januari 2027'],
                        ['Penyisiran dan penyelesaian status mahasiswa (DO, Non-Aktif, IPK <= 2,0)', '11 - 15 Januari 2027'],
                    ],
                ],
                [
                    'heading' => 'Perkuliahan, Ujian & Penetapan Nilai',
                    'rows' => [
                        ['Pendidikan Bela Negara (PBN)', '11 - 16 Januari 2027'],
                        ['Awal kuliah Semester Genap', '18 Januari 2027'],
                        ['Rekonsiliasi data mahasiswa', '21 - 22 Januari 2027'],
                        ['Pelaksanaan Kartu Perubahan Rencana Studi (KPRS)', '25 - 29 Januari 2027'],
                        ['Penerbitan SK Rektor tentang Status Mahasiswa', '1 Februari 2027'],
                        ['Ujian Tengah Semester (UTS)', '15 - 20 Maret 2027'],
                        ['Publikasi hasil UTS kepada mahasiswa', '25 Maret 2027'],
                        ['Sosialisasi Semester Antara', '1 April - 31 Mei 2027'],
                        ['Verifikasi kehadiran mahasiswa', '3 - 8 Mei 2027'],
                        ['Pekan Sunyi', '10 - 15 Mei 2027'],
                        ['Dies Natalis UNSIL ke-49 dan Peringatan ke-14 sebagai PTN', '20 Mei 2027'],
                        ['Ujian Akhir Semester (UAS)', '24 - 29 Mei 2027'],
                        ['Akhir kuliah Semester Genap', '29 Mei 2027'],
                        ['Kuliah Kerja Nyata (KKN) Periode II', '2 Juni - 1 Juli 2027'],
                        ['Pengisian nilai dosen dan evaluasi PBM online mahasiswa', '8 - 11 Juni 2027'],
                        ['Masa sanggah nilai', '12, 14 - 15 Juni 2027'],
                        ['Finalisasi nilai akhir di Sistem Informasi Akademik', '17 Juni 2027'],
                        ['Penetapan Nilai Akhir Semester (PENAS)', '18 Juni 2027'],
                        ['Evaluasi administrasi, kelanjutan studi, dan batas masa studi', '21 Juni 2027'],
                        ['Monitoring dan evaluasi unit kerja', '22 - 23 Juni 2027'],
                        ['Akhir Semester Genap Tahun Akademik 2026/2027', '30 Juni 2027'],
                    ],
                ],
            ],
        ],
        'antara' => [
            'label' => 'Semester Antara',
            'period' => 'Juni - Agustus 2027',
            'sections' => [
                [
                    'heading' => 'Jadwal Pelaksanaan Semester Antara 2027',
                    'rows' => [
                        ['Penyusunan dan pengunggahan jadwal kuliah di Sintesys', '1 - 2 Juni 2027'],
                        ['Registrasi administrasi/keuangan, perwalian DPA, dan pengisian KRS', '3 - 5 Juni 2027'],
                        ['Awal kuliah Semester Antara', '7 Juni 2027'],
                        ['Ujian Tengah Semester (UTS)', '28 Juni - 3 Juli 2027'],
                        ['Ujian Akhir Semester (UAS)', '26 - 31 Juli 2027'],
                        ['Akhir kuliah Semester Antara', '31 Juli 2027'],
                        ['Pengisian nilai oleh dosen pada Sintesys', '2 - 4 Agustus 2027'],
                        ['Masa sanggah nilai', '5 - 6 Agustus 2027'],
                        ['Penetapan Nilai Akhir Semester (PENAS)', '7 Agustus 2027'],
                    ],
                ],
            ],
        ],
        'universitas' => [
            'label' => 'Agenda UNSIL & PDDikti',
            'period' => '2026 - 2027',
            'sections' => [
                [
                    'heading' => 'Kegiatan Mahasiswa Baru & Universitas',
                    'rows' => [
                        ['Pelantikan Mahasiswa Baru', '4 Agustus 2026'],
                        ['Orientasi Mahasiswa Baru Universitas (OMBUS Universitas)', '5 - 7 Agustus 2026'],
                        ['OMBUS Fakultas', '8 Agustus 2026'],
                        ['OMBUS Jurusan', '9 Agustus 2026'],
                        ['Kuliah Perdana Mahasiswa Baru', '11 Agustus 2026'],
                        ['Program Bebas Buta Huruf Al-Qur\'an (B2HQ)', '22 - 23 Agustus 2026'],
                        ['Pendidikan Bela Negara (PBN)', '11 - 16 Januari 2027'],
                        ['Pengukuhan Profesor / Guru Besar', 'Maret, Juni, dan Oktober 2027'],
                        ['Malam Anugerah Prestasi (MAPRES) UNSIL', '28 Oktober 2027'],
                    ],
                ],
                [
                    'heading' => 'Pelaporan Pangkalan Data Pendidikan Tinggi (PDDikti)',
                    'rows' => [
                        ['Pelaporan biodata, kurikulum, dan kelas (Cek Poin 1 Genap)', '2 Februari - 31 Maret 2027'],
                        ['Pelaporan nilai mahasiswa (Cek Poin 2 Genap)', '1 Agustus - 23 September 2027'],
                        ['Pelaporan biodata, kurikulum, dan kelas (Cek Poin 1 Gasal)', '1 September - 31 Oktober 2027'],
                        ['Pelaporan nilai mahasiswa (Cek Poin 2 Gasal)', '2 Februari - 24 Maret 2027'],
                    ],
                ],
            ],
        ],
    ];

    $wisudaSchedule = [
        ['periode' => 'Periode I', 'daftar' => '27 Juni - 27 Juli 2026', 'pelaksanaan' => '26 - 27 Agustus 2026'],
        ['periode' => 'Periode II', 'daftar' => '18 September - 17 Oktober 2026', 'pelaksanaan' => '18 - 19 November 2026'],
        ['periode' => 'Periode III', 'daftar' => '24 Januari - 24 Februari 2027', 'pelaksanaan' => '23 - 24 Maret 2027'],
        ['periode' => 'Periode IV', 'daftar' => '24 April - 24 Mei 2027', 'pelaksanaan' => '23 - 24 Juni 2027'],
    ];

    $archiveFiles = [
        ['tahun' => '2026/2027', 'label' => 'SK Rektor No. 964/UN58/P/2026', 'pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2026-2027.pdf', 'poster' => 'documents/kalender-akademik/poster-kalender-akademik-2026-2027.png', 'active' => true],
        ['tahun' => '2025/2026', 'label' => 'SK Rektor No. 686 Tahun 2025', 'pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2025-2026.pdf', 'poster' => 'documents/kalender-akademik/poster-kalender-akademik-2025-2026.png', 'active' => false],
        ['tahun' => '2024/2025', 'label' => 'Surat Pengantar & SK Kalender TA 2024/2025', 'pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2024-2025.pdf', 'poster' => null, 'active' => false],
        ['tahun' => '2023/2024', 'label' => 'SK Rektor Kalender Akademik TA 2023/2024', 'pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2023-2024.pdf', 'poster' => null, 'active' => false],
        ['tahun' => '2022/2023', 'label' => 'Kalender Akademik UNSIL TA 2022/2023', 'pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2022-2023.pdf', 'poster' => null, 'active' => false],
        ['tahun' => '2021/2022', 'label' => 'Kalender Akademik UNSIL TA 2021/2022', 'pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2021-2022.pdf', 'poster' => null, 'active' => false],
        ['tahun' => '2020/2021', 'label' => 'Kalender Akademik UNSIL TA 2020/2021', 'pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2020-2021.pdf', 'poster' => null, 'active' => false],
        ['tahun' => '2019/2020', 'label' => 'SK Kalender Akademik TA 2019/2020', 'pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2019-2020.pdf', 'poster' => null, 'active' => false],
        ['tahun' => '2018/2019', 'label' => 'SK Kalender Akademik TA 2018/2019', 'pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2018-2019.pdf', 'poster' => null, 'active' => false],
        ['tahun' => '2017/2018', 'label' => 'SK Kalender Akademik TA 2017/2018', 'pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2017-2018.pdf', 'poster' => null, 'active' => false],
        ['tahun' => '2016/2017', 'label' => 'SK Kalender Akademik TA 2016/2017', 'pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2016-2017.pdf', 'poster' => null, 'active' => false],
    ];

    $sksLimits = [
        ['ipk' => '>= 3,00', 'sks' => 'Maksimal 24 sks'],
        ['ipk' => '2,50 - 2,99', 'sks' => 'Maksimal 23 sks'],
        ['ipk' => '2,00 - 2,49', 'sks' => 'Maksimal 22 sks'],
        ['ipk' => '1,50 - 1,99', 'sks' => 'Maksimal 17 sks'],
        ['ipk' => '<= 1,49', 'sks' => 'Maksimal 14 sks'],
    ];

    $graduationPredicates = [
        ['predikat' => 'Pujian', 'ipk' => 'IPK > 3,51', 'ketentuan' => 'Masa studi maksimal 8 semester untuk Program Sarjana/Sarjana Terapan'],
        ['predikat' => 'Sangat Memuaskan', 'ipk' => '3,01 <= IPK <= 3,50', 'ketentuan' => 'Termasuk mahasiswa dengan IPK > 3,51 yang melebihi masa studi 8 semester'],
        ['predikat' => 'Memuaskan', 'ipk' => '2,76 <= IPK <= 3,00', 'ketentuan' => 'Menyelesaikan seluruh beban belajar dan memenuhi CPL Program Studi'],
        ['predikat' => 'Lulus', 'ipk' => '2,00 <= IPK <= 2,75', 'ketentuan' => 'Memenuhi batas IPK minimum kelulusan Program Diploma/Sarjana'],
    ];

    $pedomanChapters = [
        ['bab' => 'Bab I', 'judul' => 'Ketentuan Umum (Pasal 1)'],
        ['bab' => 'Bab II', 'judul' => 'Tujuan Pendidikan (Pasal 2)'],
        ['bab' => 'Bab III', 'judul' => 'Jenis Pendidikan Tinggi (Pasal 3)'],
        ['bab' => 'Bab IV', 'judul' => 'Program Pendidikan Tinggi (Pasal 4 - 9)'],
        ['bab' => 'Bab V', 'judul' => 'Penerimaan Mahasiswa Baru & Pindahan (Pasal 10 - 16)'],
        ['bab' => 'Bab VI', 'judul' => 'Rekognisi Pembelajaran Lampau (Pasal 17 - 20)'],
        ['bab' => 'Bab VII', 'judul' => 'Registrasi, NPM, Kalender Akademik & Status Mahasiswa (Pasal 21 - 37)'],
        ['bab' => 'Bab VIII', 'judul' => 'Penyelenggaraan Pembelajaran, SKS & Masa Tempuh (Pasal 38 - 55)'],
        ['bab' => 'Bab IX', 'judul' => 'Evaluasi Hasil Belajar, Nilai & KKN (Pasal 56 - 69)'],
        ['bab' => 'Bab X', 'judul' => 'Ujian Akhir Program & Tugas Akhir Artikel Ilmiah (Pasal 70 - 104)'],
        ['bab' => 'Bab XI', 'judul' => 'Pembimbing dan Penguji Ujian Akhir Program (Pasal 105 - 115)'],
        ['bab' => 'Bab XII', 'judul' => 'Predikat Kelulusan & Lulusan Terbaik (Pasal 116 - 121)'],
        ['bab' => 'Bab XIII', 'judul' => 'Belajar di Luar Program Studi (Pasal 122)'],
        ['bab' => 'Bab XIV', 'judul' => 'Cuti Akademik / Berhenti Studi Sementara (Pasal 123 - 126)'],
        ['bab' => 'Bab XV - XVIII', 'judul' => 'Pengelola Data, Pelanggaran, Wisuda & Gelar (Pasal 127 - 136)'],
        ['bab' => 'Bab XIX - XXII', 'judul' => 'Fast Track, Penggunaan AI & Ketentuan Penutup (Pasal 137 - 140)'],
    ];
@endphp

    {{-- Header --}}
    <section class="bg-[#0B2A4A] text-white py-12 md:py-16 border-b border-blue-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition">
                    <i class="fa-solid fa-house text-[10px]"></i> Beranda
                </a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('akademik') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Akademik</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">Kalender Akademik</span>
            </nav>
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
                <div>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white">
                        Kalender Akademik
                    </h1>
                    <p class="text-slate-300 text-sm mt-2.5 max-w-2xl leading-relaxed">
                        Jadwal kegiatan akademik resmi Universitas Siliwangi Tahun Akademik 2026/2027 beserta Pedoman Akademik sebagai acuan studi mahasiswa Program Studi S-1 Teknik Sipil.
                    </p>
                </div>

                {{-- Switcher Utama: Kalender Akademik vs Pedoman Akademik --}}
                <div class="inline-flex p-1 rounded-xl bg-blue-950/80 border border-blue-800/70 self-start lg:self-auto" role="tablist" aria-label="Dokumen Akademik UNSIL">
                    <button type="button"
                            id="tab-btn-kalender"
                            role="tab"
                            aria-selected="true"
                            onclick="switchAcademicDoc('kalender')"
                            class="academic-doc-tab px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold bg-amber-400 text-slate-950 transition">
                        Kalender Akademik
                    </button>
                    <button type="button"
                            id="tab-btn-pedoman"
                            role="tab"
                            aria-selected="false"
                            onclick="switchAcademicDoc('pedoman')"
                            class="academic-doc-tab px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold text-slate-200 hover:text-white transition">
                        Pedoman Akademik
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section class="py-10 md:py-14 bg-slate-50 min-h-[60vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- TAB 1: KALENDER AKADEMIK --}}
            <div id="panel-kalender" class="space-y-8">
                {{-- Bilah Dokumen Resmi TA 2026/2027 --}}
                <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-amber-100 text-amber-900">
                                Aktif TA 2026/2027
                            </span>
                            <span class="text-xs text-slate-500">Ditetapkan 28 April 2026</span>
                        </div>
                        <h2 class="text-lg sm:text-xl font-bold text-[#0B2A4A] font-heading">
                            Keputusan Rektor UNSIL Nomor 964/UN58/P/2026
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600">
                            Kalender Akademik Universitas Siliwangi Tahun Akademik 2026/2027 (Lampiran I - V).
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                        <button type="button"
                                onclick="openPosterModal('{{ asset('documents/kalender-akademik/poster-kalender-akademik-2026-2027.png') }}', 'Poster Kalender Akademik UNSIL TA 2026/2027')"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-800 hover:bg-slate-50 text-xs font-semibold transition">
                            <i class="fa-regular fa-image text-[#0070BA]"></i>
                            <span>Lihat Infografis</span>
                        </button>
                        <a href="{{ asset('documents/kalender-akademik/sk-kalender-akademik-2026-2027.pdf') }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0B2A4A] text-white hover:bg-[#123d69] text-xs font-semibold transition">
                            <i class="fa-solid fa-file-pdf text-amber-400"></i>
                            <span>Unduh SK Resmi (PDF)</span>
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    {{-- Kolom Kiri (8/12): Jadwal Rinci Semester Aktif --}}
                    <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 overflow-hidden">
                        {{-- Filter Periode Semester --}}
                        <div class="px-5 sm:px-6 pt-4 border-b border-slate-200 flex flex-wrap items-center gap-2 sm:gap-5 bg-white" role="tablist" aria-label="Pilih periode semester kalender akademik">
                            @foreach ($scheduleGroups as $key => $group)
                                <button type="button"
                                        onclick="switchSemesterTab('{{ $key }}', this)"
                                        data-semester="{{ $key }}"
                                        class="semester-tab-btn pb-3.5 pt-1 text-xs sm:text-sm font-semibold border-b-2 transition {{ $loop->first ? 'border-[#0070BA] text-[#0B2A4A]' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                                    {{ $group['label'] }}
                                </button>
                            @endforeach
                        </div>

                        @foreach ($scheduleGroups as $key => $group)
                            <div id="semester-panel-{{ $key }}" class="semester-panel {{ $loop->first ? '' : 'hidden' }}">
                                <div class="px-5 sm:px-6 py-3.5 bg-slate-50/70 border-b border-slate-200 flex items-center justify-between gap-2">
                                    <h3 class="text-sm font-bold text-[#0B2A4A]">{{ $group['label'] }}</h3>
                                    <span class="text-xs font-medium text-slate-600 tabular-nums">{{ $group['period'] }}</span>
                                </div>

                                @foreach ($group['sections'] as $section)
                                    <div class="{{ !$loop->first ? 'border-t border-slate-200' : '' }}">
                                        <div class="px-5 sm:px-6 py-2.5 bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600">
                                            {{ $section['heading'] }}
                                        </div>
                                        <div class="divide-y divide-slate-100">
                                            @foreach ($section['rows'] as [$activity, $date])
                                                <div class="px-5 sm:px-6 py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 sm:gap-6 hover:bg-slate-50/70 transition-colors">
                                                    <span class="text-xs sm:text-sm text-slate-800 leading-relaxed">{{ $activity }}</span>
                                                    <span class="text-xs sm:text-sm font-semibold text-[#0B2A4A] tabular-nums shrink-0">{{ $date }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach

                        <div class="px-5 sm:px-6 py-3 bg-slate-50 border-t border-slate-200 text-[11px] text-slate-500">
                            Sumber resmi: Keputusan Rektor Universitas Siliwangi Nomor 964/UN58/P/2026 tanggal 28 April 2026 (unsil.ac.id/kalender-akademik).
                        </div>
                    </div>

                    {{-- Kolom Kanan (4/12): Jadwal Wisuda + Arsip SK 2016-2027 --}}
                    <div class="lg:col-span-4 space-y-6">
                        {{-- Jadwal Wisuda TA 2026/2027 --}}
                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                            <div class="px-5 py-4 border-b border-slate-200">
                                <h3 class="text-sm font-bold text-[#0B2A4A] font-heading">Periode Wisuda TA 2026/2027</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Jadwal pendaftaran dan pelaksanaan upacara wisuda</p>
                            </div>
                            <div class="divide-y divide-slate-100">
                                @foreach ($wisudaSchedule as $row)
                                    <div class="px-5 py-3.5 space-y-1">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-xs font-bold text-[#0B2A4A]">{{ $row['periode'] }}</span>
                                            <span class="text-xs font-semibold text-[#0070BA] tabular-nums">{{ $row['pelaksanaan'] }}</span>
                                        </div>
                                        <p class="text-[11px] text-slate-500 tabular-nums">
                                            Pendaftaran: {{ $row['daftar'] }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Arsip SK Kalender Akademik (2016-2027) --}}
                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                            <div class="px-5 py-4 border-b border-slate-200">
                                <h3 class="text-sm font-bold text-[#0B2A4A] font-heading">Arsip SK Kalender Akademik</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Dokumen resmi UNSIL periode 2016/2017 sampai 2026/2027</p>
                            </div>
                            <div class="divide-y divide-slate-100">
                                @foreach ($archiveFiles as $doc)
                                    @php
                                        $filePath = public_path($doc['pdf']);
                                        $sizeMb = is_file($filePath) ? number_format(filesize($filePath) / 1048576, 1) . ' MB' : '';
                                    @endphp
                                    <div class="px-5 py-3 flex items-center justify-between gap-3 hover:bg-slate-50/70 transition-colors">
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2">
                                                <span class="text-xs font-bold text-[#0B2A4A] tabular-nums">TA {{ $doc['tahun'] }}</span>
                                                @if ($doc['active'])
                                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-amber-100 text-amber-900">Aktif</span>
                                                @endif
                                            </div>
                                            <p class="text-[11px] text-slate-500 truncate mt-0.5">
                                                {{ $doc['label'] }}@if ($sizeMb !== '') ({{ $sizeMb }})@endif
                                            </p>
                                        </div>
                                        <div class="flex items-center gap-1.5 shrink-0">
                                            @if ($doc['poster'])
                                                <button type="button"
                                                        onclick="openPosterModal('{{ asset($doc['poster']) }}', 'Poster Kalender Akademik UNSIL TA {{ $doc['tahun'] }}')"
                                                        class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-slate-700 hover:border-blue-300 hover:text-[#0070BA] text-[11px] font-semibold transition">
                                                    Poster
                                                </button>
                                            @endif
                                            <a href="{{ asset($doc['pdf']) }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="px-2.5 py-1.5 rounded-lg bg-slate-100 text-[#0B2A4A] hover:bg-[#0B2A4A] hover:text-white text-[11px] font-semibold transition">
                                                PDF
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB 2: PEDOMAN AKADEMIK --}}
            <div id="panel-pedoman" class="hidden space-y-8">
                {{-- Bilah Dokumen Resmi Pedoman Akademik --}}
                <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-blue-50 text-[#0B2A4A]">
                                Peraturan Rektor Nomor 8 Tahun 2026
                            </span>
                            <span class="text-xs text-slate-500">Ditetapkan 11 September 2026 (22 Bab, 140 Pasal)</span>
                        </div>
                        <h2 class="text-lg sm:text-xl font-bold text-[#0B2A4A] font-heading">
                            Pedoman Akademik di Universitas Siliwangi
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 max-w-3xl leading-relaxed">
                            Menggantikan Peraturan Rektor Nomor 7 dan 8 Tahun 2023 sebagai acuan penyelenggaraan pendidikan, beban studi, evaluasi hasil belajar, tugas akhir, dan kelulusan di UNSIL.
                        </p>
                    </div>
                    <a href="{{ asset('documents/pedoman-akademik/peraturan-rektor-8-tahun-2026-pedoman-akademik-unsil.pdf') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0B2A4A] text-white hover:bg-[#123d69] text-xs font-semibold transition shrink-0 self-start lg:self-auto">
                        <i class="fa-solid fa-file-pdf text-amber-400"></i>
                        <span>Unduh Salinan Resmi (PDF, 4.3 MB)</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    {{-- Kolom Kiri (8/12): Ketentuan Pokok Mahasiswa Program Sarjana (S-1) --}}
                    <div class="lg:col-span-8 space-y-6">
                        {{-- Batas SKS & Kehadiran --}}
                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                            <div class="px-5 sm:px-6 py-4 border-b border-slate-200">
                                <h3 class="text-base font-bold text-[#0B2A4A] font-heading">Beban Studi, Batas SKS &amp; Masa Studi (Program Sarjana)</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Pasal 44, Pasal 49, dan Pasal 51 Peraturan Rektor Nomor 8 Tahun 2026</p>
                            </div>
                            <div class="p-5 sm:p-6 space-y-5">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm text-slate-700 leading-relaxed">
                                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                                        <p class="font-bold text-[#0B2A4A]">Beban &amp; Masa Studi Sarjana</p>
                                        <p class="mt-1 text-xs text-slate-600">Minimal 144 sks yang dirancang dalam 8 semester, dengan masa studi maksimal 14 semester.</p>
                                    </div>
                                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                                        <p class="font-bold text-[#0B2A4A]">Kehadiran &amp; Cuti Akademik</p>
                                        <p class="mt-1 text-xs text-slate-600">Kehadiran minimal 12 dari 16 pertemuan untuk UAS. Cuti akademik maksimal 2 semester (syarat minimal 36 sks, IPK &ge; 2,00 pada Semester III sampai VI).</p>
                                    </div>
                                </div>

                                <div class="border border-slate-200 rounded-xl overflow-hidden">
                                    <div class="px-4 py-2.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between text-xs font-semibold text-slate-600">
                                        <span>Indeks Prestasi Semester Sebelumnya (Pasal 49)</span>
                                        <span>Beban Maksimal</span>
                                    </div>
                                    <div class="divide-y divide-slate-100">
                                        @foreach ($sksLimits as $limit)
                                            <div class="px-4 py-2.5 flex items-center justify-between text-xs sm:text-sm">
                                                <span class="font-medium text-slate-800 tabular-nums">IPK {{ $limit['ipk'] }}</span>
                                                <span class="font-semibold text-[#0B2A4A] tabular-nums">{{ $limit['sks'] }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Ketentuan Tugas Akhir & Jalur Publikasi --}}
                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                            <div class="px-5 sm:px-6 py-4 border-b border-slate-200">
                                <h3 class="text-base font-bold text-[#0B2A4A] font-heading">Tugas Akhir &amp; Jalur Publikasi Ilmiah</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Pasal 51, Pasal 63, Pasal 71 - 75, dan Pasal 82 - 88</p>
                            </div>
                            <div class="divide-y divide-slate-100 text-xs sm:text-sm text-slate-700">
                                <div class="px-5 sm:px-6 py-4 space-y-1">
                                    <p class="font-bold text-[#0B2A4A]">Syarat Kelulusan Wajib &amp; Seminar Proposal</p>
                                    <p class="leading-relaxed">Lulus OMBUS, PBN, B2HQ, skor TELP minimal 450, telah menempuh minimal 115 sks untuk Seminar Proposal, mengikuti KKN (minimal 100 sks), serta memiliki sertifikat kompetensi untuk Sidang Akhir.</p>
                                </div>
                                <div class="px-5 sm:px-6 py-4 space-y-1">
                                    <p class="font-bold text-[#0B2A4A]">Tahapan &amp; Bobot Nilai Ujian Akhir Sarjana</p>
                                    <p class="leading-relaxed">Terdiri atas Seminar Proposal (30%), Seminar Hasil Penelitian (30%), dan Sidang Skripsi/Tugas Akhir (40%), dengan batas revisi mayor 1,5 bulan dan revisi minor 3 minggu.</p>
                                </div>
                                <div class="px-5 sm:px-6 py-4 space-y-1">
                                    <p class="font-bold text-[#0B2A4A]">Tugas Akhir Jalur Publikasi Artikel Ilmiah</p>
                                    <p class="leading-relaxed">Mahasiswa dengan artikel terbit pada jurnal nasional minimal SINTA 3 atau jurnal internasional bereputasi terindeks Scopus/Web of Science memperoleh nilai A dan tidak perlu mengikuti ujian tugas akhir; artikel pada SINTA 4 tetap wajib mengikuti ujian tugas akhir.</p>
                                </div>
                            </div>
                        </div>

                        {{-- Predikat Kelulusan --}}
                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                            <div class="px-5 sm:px-6 py-4 border-b border-slate-200">
                                <h3 class="text-base font-bold text-[#0B2A4A] font-heading">Predikat Kelulusan Program Sarjana (Pasal 116 - 117)</h3>
                            </div>
                            <div class="divide-y divide-slate-100">
                                @foreach ($graduationPredicates as $item)
                                    <div class="px-5 sm:px-6 py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 sm:gap-6">
                                        <div>
                                            <p class="text-xs sm:text-sm font-bold text-[#0B2A4A]">{{ $item['predikat'] }}</p>
                                            <p class="text-xs text-slate-500 mt-0.5">{{ $item['ketentuan'] }}</p>
                                        </div>
                                        <span class="text-xs sm:text-sm font-semibold text-[#0070BA] tabular-nums shrink-0">{{ $item['ipk'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Kolom Kanan (4/12): Indeks Bab Peraturan Rektor --}}
                    <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-200">
                            <h3 class="text-sm font-bold text-[#0B2A4A] font-heading">Daftar Bab Pedoman Akademik</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Struktur lengkap Bab I - XXII dalam berkas PDF</p>
                        </div>
                        <div class="divide-y divide-slate-100">
                            @foreach ($pedomanChapters as $chapter)
                                <div class="px-5 py-3">
                                    <span class="text-[11px] font-bold text-[#0070BA]">{{ $chapter['bab'] }}</span>
                                    <p class="text-xs text-slate-700 leading-snug mt-0.5">{{ $chapter['judul'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Modal Lightbox Infografis Kalender Akademik --}}
    <div id="kalender-poster-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/85 p-4" onclick="closePosterModal(event)">
        <div class="relative max-w-3xl w-full bg-white rounded-2xl overflow-hidden shadow-2xl border border-slate-200" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-100 bg-slate-50">
                <h3 id="kalender-poster-modal-title" class="text-xs sm:text-sm font-bold text-[#0B2A4A] font-heading pr-4">Infografis Kalender Akademik</h3>
                <button type="button" onclick="closePosterModal()" aria-label="Tutup pratinjau infografis"
                        class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-600 hover:text-slate-900 hover:bg-slate-100 flex items-center justify-center transition shrink-0">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
            <div class="bg-slate-900 flex items-center justify-center max-h-[82vh] overflow-auto p-2">
                <img id="kalender-poster-modal-img" src="" alt="" class="max-h-[78vh] w-auto max-w-full object-contain rounded">
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function switchAcademicDoc(tab) {
        const panelKalender = document.getElementById('panel-kalender');
        const panelPedoman = document.getElementById('panel-pedoman');
        const btnKalender = document.getElementById('tab-btn-kalender');
        const btnPedoman = document.getElementById('tab-btn-pedoman');
        if (!panelKalender || !panelPedoman || !btnKalender || !btnPedoman) {
            return;
        }

        const isPedoman = tab === 'pedoman';
        panelKalender.classList.toggle('hidden', isPedoman);
        panelPedoman.classList.toggle('hidden', !isPedoman);

        btnKalender.setAttribute('aria-selected', isPedoman ? 'false' : 'true');
        btnPedoman.setAttribute('aria-selected', isPedoman ? 'true' : 'false');

        btnKalender.className = 'academic-doc-tab px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition '
            + (isPedoman ? 'text-slate-200 hover:text-white' : 'bg-amber-400 text-slate-950');
        btnPedoman.className = 'academic-doc-tab px-4 py-2 rounded-lg text-xs sm:text-sm font-semibold transition '
            + (isPedoman ? 'bg-amber-400 text-slate-950' : 'text-slate-200 hover:text-white');

        if (window.history && window.history.replaceState) {
            window.history.replaceState(null, '', isPedoman ? '#pedoman-akademik' : '#kalender-akademik');
        }
    }

    function switchSemesterTab(key, button) {
        document.querySelectorAll('.semester-panel').forEach(function (panel) {
            panel.classList.add('hidden');
        });
        document.querySelectorAll('.semester-tab-btn').forEach(function (btn) {
            btn.classList.remove('border-[#0070BA]', 'text-[#0B2A4A]');
            btn.classList.add('border-transparent', 'text-slate-500');
        });

        const target = document.getElementById('semester-panel-' + key);
        if (target) {
            target.classList.remove('hidden');
        }
        if (button) {
            button.classList.remove('border-transparent', 'text-slate-500');
            button.classList.add('border-[#0070BA]', 'text-[#0B2A4A]');
        }
    }

    function openPosterModal(src, title) {
        const modal = document.getElementById('kalender-poster-modal');
        const img = document.getElementById('kalender-poster-modal-img');
        const titleEl = document.getElementById('kalender-poster-modal-title');
        if (!modal || !img || !titleEl) {
            return;
        }
        img.src = src;
        img.alt = title;
        titleEl.textContent = title;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closePosterModal(event) {
        if (event && event.target && event.target.id !== 'kalender-poster-modal') {
            return;
        }
        const modal = document.getElementById('kalender-poster-modal');
        const img = document.getElementById('kalender-poster-modal-img');
        if (!modal) {
            return;
        }
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
        if (img) {
            img.src = '';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (window.location.hash === '#pedoman-akademik') {
            switchAcademicDoc('pedoman');
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closePosterModal();
        }
    });
</script>
@endpush
