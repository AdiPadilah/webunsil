@extends('layouts.app')

@section('title', 'Himpunan Mahasiswa Sipil (HMS) | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Profil Himpunan Mahasiswa Sipil (HMS) Fakultas Teknik Universitas Siliwangi: kegiatan SCIENCE, pengembangan kepemimpinan, pengabdian, dan prestasi mahasiswa.')

@section('content')
@php
    $setting = $siteSetting ?? \App\Models\SiteSetting::current();
    $items = $items ?? \App\Models\KemahasiswaanItem::itemsFor('hms');
@endphp

    {{-- Hero Banner --}}
    <section class="bg-[#0B2A4A] text-white py-12 md:py-16 border-b border-blue-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium flex-wrap">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition">
                    <i class="fa-solid fa-house text-[10px]"></i> Beranda
                </a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('mahasiswa-alumni') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Mahasiswa &amp; Alumni</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">Himpunan Mahasiswa (HMS)</span>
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

            {{-- Profil Utama HMS --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm reveal">
                <div class="lg:col-span-5">
                    <div class="rounded-xl overflow-hidden bg-slate-100 border border-slate-200 aspect-[4/3]">
                        <img loading="lazy" src="{{ asset('images/hms-unsil.jpg') }}"
                             alt="Himpunan Mahasiswa Sipil (HMS) FT UNSIL"
                             class="w-full h-full object-cover"
                             onerror="this.src='{{ asset('images/event-2.jpg') }}'">
                    </div>
                </div>
                <div class="lg:col-span-7 space-y-4">
                    <span class="text-xs text-[#0070BA] font-semibold uppercase tracking-wider block">
                        HMS FT Universitas Siliwangi
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#0B2A4A] font-heading">
                        Wadah Kepemimpinan &amp; Kompetensi Mahasiswa Teknik Sipil
                    </h2>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Himpunan Mahasiswa Sipil (HMS) merupakan organisasi kemahasiswaan tingkat program studi di Fakultas Teknik Universitas Siliwangi yang aktif mengembangkan kepemimpinan, kompetensi teknis ketekniksipilan, dan kebersamaan mahasiswa.
                    </p>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        HMS rutin menyelenggarakan seminar rekayasa infrastruktur, kegiatan pengabdian masyarakat, kunjungan ilmiah ke proyek strategis, serta kompetisi rancang jembatan nasional (SCIENCE).
                    </p>
                    <div class="pt-2 flex flex-wrap items-center gap-3">
                        <a href="{{ route('prestasi-mahasiswa') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0070BA] hover:bg-[#005a96] text-white text-xs font-semibold transition shadow-sm">
                            <i class="fa-solid fa-trophy text-[11px] text-amber-300"></i>
                            <span>Lihat Prestasi Mahasiswa</span>
                        </a>
                        <a href="{{ $setting->instagramUrl() }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition border border-slate-200">
                            <i class="fa-brands fa-instagram text-pink-600 text-sm"></i>
                            <span>{{ $setting->instagramHandle() }}</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Fokus Kegiatan HMS --}}
            @if ($items->isNotEmpty())
                <div class="reveal">
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-[#0B2A4A] font-heading">Program &amp; Kegiatan Utama</h2>
                        <p class="text-slate-600 text-sm mt-1">
                            Rangkaian agenda tahunan mahasiswa Teknik Sipil Universitas Siliwangi dalam bidang akademik, keprofesian, dan pengabdian.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach ($items as $item)
                            <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm hover-lift flex flex-col justify-between">
                                <div>
                                    <div class="w-11 h-11 rounded-xl {{ $item->badgeClasses() }} flex items-center justify-center text-lg mb-4">
                                        <i class="{{ $item->ikon ?: 'fa-solid fa-star' }}"></i>
                                    </div>
                                    <h3 class="text-base font-bold text-slate-900 font-heading">{{ $item->judul }}</h3>
                                    @if (filled($item->deskripsi))
                                        <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                                            {{ $item->deskripsi }}
                                        </p>
                                    @endif
                                </div>
                                @if (filled($item->tautan_url))
                                    <div class="mt-5 pt-4 border-t border-slate-100">
                                        <a href="{{ $item->tautan_url }}" class="text-xs font-semibold text-[#0070BA] hover:underline inline-flex items-center gap-1.5">
                                            <span>{{ $item->tautan_label ?: 'Selengkapnya' }}</span>
                                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </section>

@endsection
