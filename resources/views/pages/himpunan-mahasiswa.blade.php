@extends('layouts.app')

@section('title', 'Himpunan Mahasiswa (HMS) | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Profil Himpunan Mahasiswa Sipil (HMS) Fakultas Teknik Universitas Siliwangi: kegiatan SCIENCE, pengembangan kepemimpinan, pengabdian, dan prestasi mahasiswa.')

@section('content')
@php
    $setting = $siteSetting ?? \App\Models\SiteSetting::current();
@endphp

    {{-- Hero Banner --}}
    <section class="bg-[#0B2A4A] text-white py-12 md:py-16 border-b border-blue-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium flex-wrap">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition">
                    <i class="fa-solid fa-house text-[10px]"></i> Beranda
                </a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('mahasiswa-alumni') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Mahasiswa dan Alumni</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">Himpunan Mahasiswa (HMS)</span>
            </nav>
            <p class="text-[#0070BA] font-medium text-xs">
                Organisasi Kemahasiswaan Program Studi
            </p>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white mt-1">
                Himpunan Mahasiswa (HMS)
            </h1>
        </div>
    </section>

    {{-- Konten Utama --}}
    <section class="py-12 md:py-16 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

            {{-- Video Dokumentasi Kegiatan HMS --}}
            <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm reveal">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-7">
                        <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-sm bg-slate-900">
                            <video controls
                                   preload="metadata"
                                   playsinline
                                   poster="{{ asset('images/hms-jembatan-balsa-poster.jpg') }}"
                                   class="w-full aspect-video bg-slate-900 object-contain">
                                <source src="{{ asset('videos/hms/sipil-apresiasi-jembatan-balsa.mp4') }}" type="video/mp4">
                            </video>
                        </div>
                    </div>
                    <div class="lg:col-span-5 space-y-4">
                        <span class="text-xs text-[#0070BA] font-semibold uppercase tracking-wider block">
                            Video Kegiatan • @hmsft_unsil
                        </span>
                        <h3 class="text-2xl sm:text-3xl font-bold text-[#0B2A4A] font-heading">
                            Sipil Apresiasi Jembatan Balsa
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Dokumentasi kegiatan Prakaderisasi Utama oleh Departemen Pengembangan Sumber Daya Mahasiswa (PSDM) HMS FT-UNSIL bersama Angkatan 2024. Mahasiswa merancang dan merakit model jembatan berbahan kayu balsa untuk menguji konsep struktur, gaya, kestabilan, ketelitian, dan efisiensi material.
                        </p>
                        <div class="pt-2">
                            <a href="https://www.instagram.com/reel/DKQwpd1ocAm/"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0070BA] hover:bg-[#005a96] text-white text-xs font-semibold transition shadow-sm">
                                <i class="fa-brands fa-instagram text-sm text-amber-300"></i>
                                <span>Tonton di Instagram (@hmsft_unsil)</span>
                                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Aktivitas Resmi HMS (Sumber Website UNSIL) --}}
            @php
                $hmsActivities = [
                    [
                        'date' => '23 Oktober 2026',
                        'tag' => 'Kunjungan Ilmiah • SCIENCE 2026',
                        'title' => 'Himpunan Mahasiswa Sipil Universitas Siliwangi Perluas Wawasan Keteknikan melalui Kunjungan Ilmiah ke Bendungan Leuwikeris',
                        'summary' => 'HMS UNSIL yang dipimpin Ketua HMS Muhammad Naufal Alwan dan Ketua Pelaksana Restu Ramadhan bersama empat dosen Teknik Sipil meninjau Bendungan Leuwikeris (22/10/2026) bersama Kepala UPB Soni Senjaya Efendi, S.T., M.T. guna mempelajari konstruksi, instrumentasi, deformasi, rembesan, dan bangunan pelimpah.',
                        'image' => 'images/unsil-kunjungan-leuwikeris.jpeg',
                        'url' => 'https://unsil.ac.id/2026/10/23/himpunan-mahasiswa-sipil-universitas-siliwangi-perluas-wawasan-keteknikan-melalui-kunjungan-ilmiah-ke-bendungan-leuwikeris/',
                    ],
                    [
                        'date' => '20 Oktober 2026',
                        'tag' => 'Seminar Nasional • SCIENCE 2026',
                        'title' => 'Seminar Nasional SCIENCE 2026 Himpunan Mahasiswa Sipil UNSIL Angkat Strategi Pembangunan Jalan Tol Berkelanjutan',
                        'summary' => 'Digelar di Auditorium Rektorat UNSIL (20/10/2026) dengan tema “Sustainable Strategies for Toll Road Construction and Planning”, menghadirkan Wakil Dekan I Dr. Ir. Yusep Ramdani, Kaprodi Andhy Romdani, Ph.D., dan narasumber Ir. Darmawan Adi Susanto, S.T., M.T., IPU, ASEAN Eng. dari PT Adhi Karya (Persero) Tbk.',
                        'image' => 'images/unsil-seminar-jalan-tol.jpeg',
                        'url' => 'https://unsil.ac.id/2026/10/20/seminar-nasional-science-2026-himpunan-mahasiswa-sipil-unsil-angkat-strategi-pembangunan-jalan-tol-berkelanjutan/',
                    ],
                    [
                        'date' => '20 Oktober 2026',
                        'tag' => 'Kompetisi Nasional • SCIENCE 2026',
                        'title' => 'Himpunan Mahasiswa Sipil FT-Unsil Selenggarakan Babak Final National Bridge Design Competition dalam Ajang Bergengsi SCIENCE 2026',
                        'summary' => 'Berlangsung di Aula Gedung Teknik Sipil UNSIL (19/10/2026) bersama juri dosen Teknik Sipil UNSIL, babak final kompetisi rancang jembatan nasional ini menobatkan Tim Joetata (UNDIP) sebagai Juara 1, Tim Eljatar Closingan (UNTIDAR) Juara 2, dan Tim Circle Zenith (UNDIP) Juara 3.',
                        'image' => 'images/unsil-final-bridge-competition.jpeg',
                        'url' => 'https://unsil.ac.id/2026/10/20/himpunan-mahasiswa-sipil-ft-unsil-selenggarakan-babak-final-national-bridge-design-competition-dalam-ajang-bergengsi-science-2026/',
                    ],
                ];
            @endphp

            <div class="bg-white rounded-2xl p-6 sm:p-10 lg:p-12 border border-slate-200 shadow-sm space-y-10 reveal">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 pb-6 border-b border-slate-200">
                    <div>
                        <span class="text-xs text-[#0070BA] font-semibold uppercase tracking-wider block">
                            Liputan Resmi unsil.ac.id
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-bold text-[#0B2A4A] font-heading mt-1">
                            Aktivitas Himpunan Mahasiswa Sipil (HMS)
                        </h2>
                    </div>
                    <a href="https://unsil.ac.id/category/berita/"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-50 hover:bg-blue-50 text-xs font-semibold text-[#0070BA] border border-slate-200 transition">
                        <i class="fa-solid fa-newspaper"></i>
                        <span>Portal Berita UNSIL (unsil.ac.id)</span>
                        <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                    </a>
                </div>

                <div class="divide-y divide-slate-200">
                    @foreach($hmsActivities as $activity)
                        <article class="py-10 lg:py-12 first:pt-0 last:pb-0 group">
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center">
                                <div class="lg:col-span-7 flex flex-col items-start">
                                    <span class="text-xs font-semibold uppercase tracking-wider text-[#0070BA] mb-2">
                                        {{ $activity['tag'] }} • {{ $activity['date'] }}
                                    </span>
                                    <h3 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 font-heading leading-tight mb-4">
                                        {{ $activity['title'] }}
                                    </h3>
                                    <p class="text-xs sm:text-sm font-medium text-slate-500 mb-3">
                                        Himpunan Mahasiswa Sipil (HMS) FT UNSIL • Sumber: Website Resmi UNSIL
                                    </p>
                                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed mb-6 text-justify sm:text-left">
                                        {{ $activity['summary'] }}
                                    </p>
                                    <div class="flex flex-wrap items-center gap-3">
                                        <a href="{{ $activity['url'] }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="inline-flex items-center justify-center gap-2 bg-[#0070BA] hover:bg-[#005a96] text-white font-semibold px-8 py-3 rounded-full text-sm shadow-sm hover:shadow transition">
                                            <span>Baca di Website UNSIL</span>
                                            <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                                        </a>
                                        <a href="{{ $activity['url'] }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600 hover:text-[#0070BA] bg-slate-100 hover:bg-blue-50 px-3.5 py-2 rounded-full border border-slate-200 transition">
                                            <i class="fa-solid fa-newspaper text-[#0070BA]"></i>
                                            <span>Sumber: <strong class="text-slate-800">Website UNSIL</strong> (unsil.ac.id)</span>
                                        </a>
                                    </div>
                                </div>
                                <div class="lg:col-span-5 order-first lg:order-last">
                                    <div class="w-full aspect-[4/3] rounded-[28px] overflow-hidden bg-slate-100 shadow-sm">
                                        <img loading="lazy"
                                             src="{{ asset($activity['image']) }}"
                                             alt="{{ $activity['title'] }}"
                                             class="w-full h-full object-cover object-[center_30%] group-hover:scale-105 transition-transform duration-500">
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

        </div>
    </section>

@endsection
