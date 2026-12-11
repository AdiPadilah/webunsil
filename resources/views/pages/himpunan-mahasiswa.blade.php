@extends('layouts.app')

@section('title', 'Himpunan Mahasiswa Sipil (HMS) | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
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
                <span class="text-slate-200">Himpunan Mahasiswa Sipil (HMS)</span>
            </nav>
            <p class="text-[#0070BA] font-medium text-xs">
                Organisasi Kemahasiswaan Program Studi
            </p>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white mt-1">
                Himpunan Mahasiswa Sipil (HMS)
            </h1>
        </div>
    </section>

    {{-- Konten Utama --}}
    <section class="py-12 md:py-16 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

            {{-- Video Dokumentasi Kegiatan HMS --}}
            @foreach(($hmsVideos ?? collect()) as $video)
                <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm reveal">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-7">
                            <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-sm bg-slate-900">
                                @if($video->video_url)
                                    <video controls
                                           preload="metadata"
                                           playsinline
                                           @if($video->gambar_url) poster="{{ $video->gambar_url }}" @endif
                                           class="w-full aspect-video bg-slate-900 object-contain">
                                        <source src="{{ $video->video_url }}" type="video/mp4">
                                    </video>
                                @elseif($video->gambar_url)
                                    <img loading="lazy" src="{{ $video->gambar_url }}" alt="{{ $video->judul }}" class="w-full aspect-video object-cover">
                                @endif
                            </div>
                        </div>
                        <div class="lg:col-span-5 space-y-4">
                            @if(filled($video->tag))
                                <span class="text-xs text-[#0070BA] font-semibold uppercase tracking-wider block">
                                    {{ $video->tag }}
                                </span>
                            @endif
                            <h3 class="text-2xl sm:text-3xl font-bold text-[#0B2A4A] font-heading">
                                {{ $video->judul }}
                            </h3>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                {{ $video->ringkasan }}
                            </p>
                            @if(filled($video->tautan_url))
                                <div class="pt-2">
                                    <a href="{{ $video->tautan_url }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0070BA] hover:bg-[#005a96] text-white text-xs font-semibold transition shadow-sm">
                                        <i class="fa-brands fa-instagram text-sm text-amber-300"></i>
                                        <span>{{ $video->tautan_label ?: 'Lihat Tautan Terkait' }}</span>
                                        <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- Aktivitas Resmi HMS --}}
            <div class="bg-white rounded-2xl p-6 sm:p-10 lg:p-12 border border-slate-200 shadow-sm space-y-10 reveal">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 pb-6 border-b border-slate-200">
                    <div>
                        <span class="text-xs text-[#0070BA] font-semibold uppercase tracking-wider block">
                            Liputan &amp; Dokumentasi Resmi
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

                @if(($hmsActivities ?? collect())->isNotEmpty())
                    <div class="divide-y divide-slate-200">
                        @foreach($hmsActivities as $activity)
                            @php
                                $isInstagramSource = str_contains(strtolower((string) $activity->tautan_url), 'instagram.com');
                            @endphp
                            <article class="py-10 lg:py-12 first:pt-0 last:pb-0 group">
                                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center">
                                    <div class="lg:col-span-7 flex flex-col items-start">
                                        @if(filled($activity->tag) || filled($activity->tanggal_label))
                                            <span class="text-xs font-semibold uppercase tracking-wider text-[#0070BA] mb-2">
                                                {{ collect([$activity->tag, $activity->tanggal_label])->filter()->implode(' • ') }}
                                            </span>
                                        @endif
                                        <h3 class="text-lg sm:text-xl lg:text-2xl font-bold text-slate-900 font-heading leading-snug mb-3">
                                            {{ $activity->judul }}
                                        </h3>
                                        <p class="text-xs sm:text-sm font-medium text-slate-500 mb-3">
                                            Himpunan Mahasiswa Sipil (HMS) FT UNSIL • Sumber: {{ $isInstagramSource ? 'Instagram (@sipilunsil)' : 'Website Resmi UNSIL' }}
                                        </p>
                                        <p class="whitespace-pre-line text-slate-600 text-sm sm:text-base leading-relaxed mb-6 text-justify sm:text-left">{{ trim((string) $activity->ringkasan) }}</p>
                                        @if(filled($activity->tautan_url))
                                            <div class="flex flex-wrap items-center gap-3">
                                                <a href="{{ $activity->tautan_url }}"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   class="inline-flex items-center justify-center gap-2 bg-[#0070BA] hover:bg-[#005a96] text-white font-semibold px-8 py-3 rounded-full text-sm shadow-sm hover:shadow transition">
                                                    <span>{{ $activity->tautan_label ?: ($isInstagramSource ? 'Lihat di Instagram' : 'Baca di Website UNSIL') }}</span>
                                                    <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                                                </a>
                                                <a href="{{ $activity->tautan_url }}"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600 hover:text-[#0070BA] bg-slate-100 hover:bg-blue-50 px-3.5 py-2 rounded-full border border-slate-200 transition">
                                                    @if($isInstagramSource)
                                                        <i class="fa-brands fa-instagram text-[#0070BA]"></i>
                                                        <span>Sumber: <strong class="text-slate-800">Instagram</strong> (@sipilunsil)</span>
                                                    @else
                                                        <i class="fa-solid fa-newspaper text-[#0070BA]"></i>
                                                        <span>Sumber: <strong class="text-slate-800">Website UNSIL</strong> (unsil.ac.id)</span>
                                                    @endif
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="lg:col-span-5 order-first lg:order-last">
                                        @if($activity->gambar_url)
                                            <div class="w-full aspect-[4/3] rounded-[28px] overflow-hidden bg-slate-100 shadow-sm">
                                                <img loading="lazy"
                                                     src="{{ $activity->gambar_url }}"
                                                     alt="{{ $activity->judul }}"
                                                     class="w-full h-full object-cover object-[center_30%] group-hover:scale-105 transition-transform duration-500">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-500 text-center py-8">
                        Belum ada aktivitas Himpunan Mahasiswa Sipil (HMS) yang ditampilkan saat ini.
                    </p>
                @endif
            </div>

        </div>
    </section>

@endsection
