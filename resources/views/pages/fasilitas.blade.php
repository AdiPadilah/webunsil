@extends('layouts.app')

@section('title', 'Fasilitas | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Fasilitas lengkap Program Studi S-1 Teknik Sipil FT Universitas Siliwangi Kampus 2 Mugarsari: 6 Laboratorium terpadu, Ruang Kelas ber-AC, Aula Fakultas Teknik, Kantin Sehat, Ruang Seminar, dan Ruang Rapat.')

@section('content')
@php
    $setting = $siteSetting ?? \App\Models\SiteSetting::current();
    $fasilitasItems = $setting->resolvedRepeater('fasilitas_items', 'judul');
@endphp

    {{-- Hero Banner --}}
    <section class="bg-[#0B2A4A] text-white py-12 md:py-16 border-b border-blue-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition"><i class="fa-solid fa-house text-[10px]"></i> Beranda</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">Fasilitas</span>
            </nav>
            <p class="text-[#0070BA] font-semibold text-xs uppercase tracking-wide">
                Sarana &amp; Prasarana
            </p>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white mt-1">
                Fasilitas
            </h1>
        </div>
    </section>

    {{-- Klaster Fasilitas Utama --}}
    <section class="py-12 md:py-16 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-10">
                <h2 class="text-2xl sm:text-3xl font-bold text-[#0B2A4A] font-heading">Sarana Kampus Terpadu</h2>
                <p class="text-slate-600 mt-2 text-sm leading-relaxed max-w-2xl">
                    Seluruh sarana penunjang akademik, laboratorium pengujian keinsinyuran, hingga ruang komunal mahasiswa Program Studi S-1 Teknik Sipil UNSIL.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8 reveal">
                @foreach ($fasilitasItems as $item)
                    @php
                        $facilityKey = trim((string) ($item['key'] ?? ''));
                        $anchor = trim((string) ($item['anchor'] ?? $facilityKey));
                        $routeName = trim((string) ($item['route_name'] ?? ''));
                        $itemHref = ($routeName !== '' && Route::has($routeName))
                            ? route($routeName)
                            : $setting->resolvedUrlPath('/' . ltrim($anchor, '/'));
                        $coverUrl = $facilityKey !== ''
                            ? \App\Models\FacilityPhoto::galleryFor($facilityKey)->first()?->image_url
                            : null;
                        $fallback = trim((string) ($item['fallback'] ?? ''));
                        $displayImg = $coverUrl ?? ($fallback !== '' ? asset($fallback) : null);
                    @endphp
                    <div id="{{ $anchor }}" class="bg-white rounded-xl overflow-hidden border border-slate-200 shadow-sm group hover:shadow-md transition-shadow hover-lift">
                        <a href="{{ $itemHref }}" class="block h-48 overflow-hidden bg-slate-100">
                            @if ($displayImg)
                                <img loading="lazy" src="{{ $displayImg }}" alt="{{ $item['judul'] }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-[#0B2A4A] to-[#133E6C]">
                                    <i class="fa-solid fa-chalkboard-user text-5xl text-amber-400/70" aria-hidden="true"></i>
                                </div>
                            @endif
                        </a>

                        <div class="p-6">
                            <h3 class="text-lg font-bold text-slate-900 leading-tight group-hover:text-[#0070BA] transition">
                                <a href="{{ $itemHref }}">{{ $item['judul'] }}</a>
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mt-2">
                                {{ $item['deskripsi'] ?? '' }}
                            </p>
                            <a href="{{ $itemHref }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#0070BA] hover:underline mt-4">
                                <span>{{ $item['tautan_label'] ?? ('Lihat Detail ' . $item['judul']) }}</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

@endsection
