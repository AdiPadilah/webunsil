@extends('layouts.app')

@section('title', 'Tenaga Kependidikan | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Profil dan informasi Tenaga Kependidikan Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi Kampus 2 Mugarsari dalam mendukung layanan akademik, laboratorium, dan administrasi kemahasiswaan.')

@section('content')
@php
    $tendiks = $tendiks ?? \App\Models\TenagaKependidikan::published()->orderBy('urutan')->orderBy('id')->get();
    $bidangCounts = $tendiks->countBy('bidang');
@endphp

    {{-- Hero Banner --}}
    <section class="bg-[#0B2A4A] text-white py-12 md:py-16 border-b border-blue-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium flex-wrap">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition"><i class="fa-solid fa-house text-[10px]"></i> Beranda</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('tentang-kami') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Tentang Kami</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">Tenaga Kependidikan</span>
            </nav>
            <p class="text-[#0070BA] font-medium text-xs">
                Layanan Administrasi, Laboratorium &amp; Dukungan Akademik
            </p>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white mt-1">
                Tenaga Kependidikan
            </h1>
        </div>
    </section>

    {{-- Main Content Section (Selaras Layout Halaman Dosen) --}}
    <section class="py-12 sm:py-14 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Tab Filter Bidang Layanan --}}
            <div class="mb-12 overflow-x-auto scrollbar-hide">
                <div class="flex items-center gap-1 p-1.5 bg-slate-100/90 rounded-xl border shadow-inner min-w-max mx-auto w-fit">
                    <button type="button" onclick="filterTendikBidang('all', this)" class="tendik-tab-btn whitespace-nowrap px-2.5 py-1 rounded-lg font-bold text-[11px] uppercase tracking-wide transition-all duration-200 shadow-md bg-[#0B2A4A] text-amber-400 border border-amber-400/40">
                        Semua Tendik ({{ $tendiks->count() }})
                    </button>
                    @foreach(\App\Models\TenagaKependidikan::bidangOptions() as $bidangKey => $bidangName)
                        <button type="button" onclick="filterTendikBidang('{{ $bidangKey }}', this)" class="tendik-tab-btn whitespace-nowrap px-2.5 py-1 rounded-lg font-bold text-[11px] uppercase tracking-wide transition-all duration-200 bg-white hover:bg-blue-50 text-slate-700 hover:text-[#0B2A4A] border">
                            {{ $bidangName }} ({{ $bidangCounts->get($bidangKey, 0) }})
                        </button>
                    @endforeach
                </div>
            </div>

            @if ($tendiks->isNotEmpty())
                <div id="tendik-grid" class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 sm:gap-7 mb-14">
                    @foreach ($tendiks as $tendik)
                        @php
                            $profileUrl = $tendik->profile_url;
                            $fotoUrl = $tendik->foto_url;
                        @endphp
                        <a href="{{ $profileUrl ?? '#' }}"
                           class="tendik-item bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col group cursor-pointer border border-transparent hover:border-[#0070BA]/40 relative"
                           data-bidang="{{ $tendik->bidang }}">
                            <div class="aspect-square overflow-hidden bg-slate-100 relative">
                                @if ($fotoUrl)
                                    <img loading="lazy" src="{{ $fotoUrl }}"
                                         alt="{{ $tendik->nama }}"
                                         class="w-full h-full object-cover object-top pointer-events-none group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-[#0B2A4A]/5 to-[#0070BA]/10 text-[#0B2A4A]/35 group-hover:scale-105 transition-transform duration-300">
                                        <i class="fa-solid fa-user-tie text-5xl"></i>
                                    </div>
                                @endif
                                <span class="absolute top-2 right-2 bg-[#0B2A4A]/80 backdrop-blur-sm text-amber-400 text-[10px] font-semibold px-2 py-0.5 rounded-full flex items-center gap-1 shadow-sm opacity-90 group-hover:opacity-100">
                                    <i class="fa-solid fa-address-card text-[9px]"></i> Profil
                                </span>
                            </div>

                            <div class="p-4 flex-1 flex flex-col items-center text-center justify-between">
                                <div class="w-full">
                                    <span class="inline-block text-[10px] font-medium px-2 py-0.5 rounded-sm mb-2 {{ $tendik->badge_class }} tracking-wide uppercase opacity-90">
                                        {{ $tendik->bidang_label }}
                                    </span>
                                    <h3 class="font-semibold text-slate-800 text-sm leading-snug group-hover:text-[#0070BA] transition line-clamp-2">
                                        {{ $tendik->nama }}
                                    </h3>
                                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">
                                        {{ $tendik->jabatan }}
                                    </p>
                                </div>

                                <div class="mt-3 pt-2.5 border-t border-slate-100 w-full flex items-center justify-center gap-1.5 text-xs font-semibold text-[#0070BA] group-hover:text-[#0B2A4A] transition">
                                    <span>Lihat Biodata Lengkap</span>
                                    <i class="fa-solid fa-arrow-right text-[10px] transform group-hover:translate-x-1 transition-transform"></i>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500 text-sm">
                    <i class="fa-solid fa-user-tie text-2xl text-slate-300 mb-2 block" aria-hidden="true"></i>
                    Belum ada data tenaga kependidikan yang ditampilkan saat ini.
                </div>
            @endif
        </div>
    </section>

    @push('styles')
    <style>
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
    @endpush

    @push('scripts')
    <script>
        function filterTendikBidang(category, btn) {
            document.querySelectorAll('.tendik-tab-btn').forEach(function (b) {
                b.classList.remove('bg-[#0B2A4A]', 'text-amber-400', 'border-amber-400/40', 'shadow-md');
                b.classList.add('bg-white', 'text-slate-700', 'hover:bg-blue-50', 'hover:text-[#0B2A4A]');
            });
            btn.classList.remove('bg-white', 'text-slate-700', 'hover:bg-blue-50', 'hover:text-[#0B2A4A]');
            btn.classList.add('bg-[#0B2A4A]', 'text-amber-400', 'border-amber-400/40', 'shadow-md');

            document.querySelectorAll('.tendik-item').forEach(function (item) {
                const match = category === 'all' || item.dataset.bidang === category;
                item.style.display = match ? '' : 'none';
            });
        }
    </script>
    @endpush
@endsection
