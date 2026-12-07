@extends('layouts.app')

@section('title', 'Akademik | Program Studi S-1 Teknik Sipil FT Universitas Siliwangi')
@section('meta_description', 'Pusat informasi akademik Program Studi S-1 Teknik Sipil FT Universitas Siliwangi.')

@section('content')
@php
    $setting = $siteSetting ?? \App\Models\SiteSetting::current();
    $menuCards = collect($setting->resolvedRepeater('akademik_menu_cards', 'judul'))->values();
    $primaryMenu = $menuCards->first();
    $secondaryMenus = $menuCards->slice(1);
    $bidangCards = collect($setting->resolvedRepeater('akademik_bidang_cards', 'judul'))->values();
    $hoverTextClass = static fn (string $color): string => match ($color) {
        'cyan' => 'group-hover:text-cyan-300',
        'emerald' => 'group-hover:text-emerald-300',
        default => 'group-hover:text-amber-300',
    };
@endphp
    
    {{-- Hero Header --}}
    <section class="bg-[#0B2A4A] text-white py-10 md:py-14 border-b border-blue-950">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition">
                    <i class="fa-solid fa-house text-[11px]"></i> Beranda
                </a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">Akademik</span>
            </nav>

            <p class="text-[#0070BA] font-medium text-xs">
                Pendidikan &amp; Kurikulum
            </p>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white mt-1">
                Akademik
            </h1>
        </div>
    </section>

    {{-- Main Content Section: Persis Bento Grid UNPAD --}}
    <section class="py-12 sm:py-16 lg:py-20 bg-white min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Layout Bento Grid Persis Gambar Pertama (1 Kartu Tinggi Kiri, 2 Kartu Ditumpuk Kanan) --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-7 items-stretch reveal">

                @if ($primaryMenu)
                    @php
                        $primaryImg = \App\Models\SiteSetting::resolvePublicUrl($primaryMenu['foto'] ?? null) ?? asset($primaryMenu['fallback'] ?? 'images/lab-civil.jpg');
                    @endphp
                    <a href="{{ $setting->resolvedUrlPath($primaryMenu['tautan_url'] ?? '/kurikulum') }}" class="group relative rounded-3xl overflow-hidden block min-h-[380px] sm:min-h-[460px] lg:min-h-[500px] shadow-sm hover:shadow-xl transition-all duration-300 bg-slate-900 flex flex-col justify-end hover-lift">
                        <img loading="lazy" src="{{ $primaryImg }}" alt="{{ $primaryMenu['judul'] }}" class="absolute inset-0 w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500" onerror="this.src='{{ asset($primaryMenu['fallback'] ?? 'images/gedung-rektorat-unsil.jpg') }}'">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 via-50% to-transparent"></div>
                        <div class="relative z-10 p-6 sm:p-8">
                            <h3 class="text-2xl sm:text-3xl font-bold text-white font-heading leading-tight group-hover:text-amber-300 transition-colors">
                                {{ $primaryMenu['judul'] }}
                            </h3>
                            <div class="mt-4">
                                <span class="inline-flex items-center justify-center px-5 py-2 rounded-full bg-[#EAA315] hover:bg-[#d4910b] text-slate-950 font-bold text-xs sm:text-sm shadow transition-all duration-200">
                                    Lihat semua
                                </span>
                            </div>
                        </div>
                    </a>
                @endif

                <div class="grid grid-rows-2 gap-6 sm:gap-7">
                    @foreach ($secondaryMenus as $menuCard)
                        @php
                            $menuImg = \App\Models\SiteSetting::resolvePublicUrl($menuCard['foto'] ?? null) ?? asset($menuCard['fallback'] ?? 'images/tugu-fakultas-teknik-unsil.jpg');
                        @endphp
                        <a href="{{ $setting->resolvedUrlPath($menuCard['tautan_url'] ?? '/layanan') }}" class="group relative rounded-3xl overflow-hidden block min-h-[220px] sm:min-h-[238px] shadow-sm hover:shadow-xl transition-all duration-300 bg-slate-900 flex flex-col justify-end hover-lift">
                            <img loading="lazy" src="{{ $menuImg }}" alt="{{ $menuCard['judul'] }}" class="absolute inset-0 w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 via-50% to-transparent"></div>
                            <div class="relative z-10 p-5 sm:p-6">
                                <h3 class="text-xl sm:text-2xl font-bold text-white font-heading leading-tight group-hover:text-amber-300 transition-colors">
                                    {{ $menuCard['judul'] }}
                                </h3>
                                <div class="mt-3">
                                    <span class="inline-flex items-center justify-center px-5 py-2 rounded-full bg-[#EAA315] hover:bg-[#d4910b] text-slate-950 font-bold text-xs sm:text-sm shadow transition-all duration-200">
                                        Lihat semua
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

            </div>

            {{-- Seksi 5 Bidang Keahlian / Konsentrasi Sipil UNSIL (Bento Grid) --}}
            <div class="mt-16 sm:mt-20 pt-12 border-t border-slate-200">
                <div class="mb-8 sm:mb-10 max-w-3xl reveal">
                    <p class="text-xs font-bold text-[#0070BA] tracking-wide uppercase mb-1">
                        Disiplin Ilmu &amp; Peminatan
                    </p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 font-heading tracking-tight">
                        {{ $bidangCards->count() }} Bidang Keahlian Teknik Sipil UNSIL
                    </h2>
                    <p class="text-slate-600 text-sm sm:text-base mt-2 leading-relaxed">
                        {{ $setting->resolvedText('akademik_bidang_intro') }}
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-7 items-stretch reveal">
                    @if ($bidangCards->get(0))
                        @php $p1 = $bidangCards->get(0); @endphp
                        <div class="group relative rounded-3xl overflow-hidden min-h-[380px] sm:min-h-[460px] lg:min-h-[500px] shadow-sm hover:shadow-xl transition-all duration-300 bg-slate-900 flex flex-col justify-end p-6 sm:p-8 hover-lift">
                            <img loading="lazy" src="{{ \App\Models\SiteSetting::resolvePublicUrl($p1['foto'] ?? null) ?? asset($p1['fallback'] ?? 'images/unsil-final-bridge-competition.jpeg') }}" alt="{{ $p1['judul'] }}" class="absolute inset-0 w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 via-50% to-transparent"></div>
                            <div class="relative z-10">
                                <h3 class="text-2xl sm:text-3xl font-bold text-white font-heading leading-tight {{ $hoverTextClass((string) ($p1['hover_color'] ?? 'amber')) }} transition-colors">
                                    {{ $p1['judul'] }}
                                </h3>
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-rows-2 gap-6 sm:gap-7">
                        @foreach ($bidangCards->slice(1, 2) as $pStack)
                            <div class="group relative rounded-3xl overflow-hidden min-h-[220px] sm:min-h-[238px] shadow-sm hover:shadow-xl transition-all duration-300 bg-slate-900 flex flex-col justify-end p-5 sm:p-6 hover-lift">
                                <img loading="lazy" src="{{ \App\Models\SiteSetting::resolvePublicUrl($pStack['foto'] ?? null) ?? asset($pStack['fallback'] ?? 'images/tugu-fakultas-teknik-unsil.jpg') }}" alt="{{ $pStack['judul'] }}" class="absolute inset-0 w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 via-50% to-transparent"></div>
                                <div class="relative z-10">
                                    <h3 class="text-xl sm:text-2xl font-bold text-white font-heading leading-tight {{ $hoverTextClass((string) ($pStack['hover_color'] ?? 'amber')) }} transition-colors">
                                        {{ $pStack['judul'] }}
                                    </h3>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if ($bidangCards->slice(3)->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-7 mt-6 sm:mt-7">
                        @foreach ($bidangCards->slice(3) as $pBottom)
                            <div class="group relative rounded-3xl overflow-hidden min-h-[220px] sm:min-h-[240px] shadow-sm hover:shadow-xl transition-all duration-300 bg-slate-900 flex flex-col justify-end p-6 hover-lift">
                                <img loading="lazy" src="{{ \App\Models\SiteSetting::resolvePublicUrl($pBottom['foto'] ?? null) ?? asset($pBottom['fallback'] ?? 'images/gedung-rektorat-unsil.jpg') }}" alt="{{ $pBottom['judul'] }}" class="absolute inset-0 w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500" onerror="this.src='{{ asset('images/gedung-unsil.jpg') }}'">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 via-50% to-transparent"></div>
                                <div class="relative z-10">
                                    <h3 class="text-xl sm:text-2xl font-bold text-white font-heading leading-tight {{ $hoverTextClass((string) ($pBottom['hover_color'] ?? 'amber')) }} transition-colors">
                                        {{ $pBottom['judul'] }}
                                    </h3>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </section>
@endsection
