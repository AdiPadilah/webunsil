@extends('layouts.app')

@section('title', 'Sejarah Program Studi | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Sejarah dan rekam jejak perjalanan Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi sejak berdiri tahun 1984 hingga penegerian PTN tahun 2014 dan era Kampus 2 Mugarsari.')

@section('content')
@php
    $setting = $setting ?? \App\Models\SiteSetting::current();
    $sejarahStats = $setting->sejarahStats();
    $sejarahParagraphs = $setting->sejarahNarasiParagraphs();
    $sejarahTonggak = $setting->sejarahTonggak();

    $tonggakStyles = [
        'navy' => [
            'pill' => 'text-amber-600 bg-amber-50 border-amber-200',
            'circle' => 'w-12 h-12 bg-amber-400 text-[#0B2A4A] text-base',
            'line' => 'h-5 bg-slate-300',
            'card' => 'bg-gradient-to-br from-[#0B2A4A] to-[#123861] text-white shadow-xl border border-blue-900',
            'fase' => 'text-slate-300',
            'title' => 'text-white font-bold',
            'desc' => 'text-slate-300',
        ],
        'blue' => [
            'pill' => 'text-blue-600 bg-blue-50 border-blue-200',
            'circle' => 'w-12 h-12 bg-blue-600 text-white text-base',
            'line' => 'h-5 bg-slate-300',
            'card' => 'bg-white border border-slate-200 shadow-lg hover:shadow-xl',
            'fase' => 'text-slate-500',
            'title' => 'text-[#0B2A4A] font-bold',
            'desc' => 'text-slate-600',
        ],
        'emerald' => [
            'pill' => 'text-emerald-700 bg-emerald-50 border-emerald-200',
            'circle' => 'w-12 h-12 bg-emerald-500 text-white text-base',
            'line' => 'h-5 bg-slate-300',
            'card' => 'bg-white border border-slate-200 shadow-lg hover:shadow-xl',
            'fase' => 'text-slate-500',
            'title' => 'text-[#0B2A4A] font-bold',
            'desc' => 'text-slate-600',
        ],
        'amber' => [
            'pill' => 'text-amber-700 bg-amber-100 border-amber-400',
            'circle' => 'w-14 h-14 bg-amber-400 text-[#0B2A4A] text-xl shadow-2xl -mt-1 animate-pulse',
            'line' => 'h-4 bg-amber-300',
            'card' => 'bg-gradient-to-br from-[#0B2A4A] via-[#0d345c] to-[#124275] text-white shadow-2xl border-2 border-amber-400/50',
            'fase' => 'text-amber-300 font-bold',
            'title' => 'text-white font-black',
            'desc' => 'text-slate-200',
        ],
        'indigo' => [
            'pill' => 'text-indigo-700 bg-indigo-50 border-indigo-200',
            'circle' => 'w-12 h-12 bg-indigo-600 text-white text-base',
            'line' => 'h-5 bg-slate-300',
            'card' => 'bg-white border border-slate-200 shadow-lg hover:shadow-xl',
            'fase' => 'text-slate-500',
            'title' => 'text-[#0B2A4A] font-bold',
            'desc' => 'text-slate-600',
        ],
        'gold' => [
            'pill' => 'text-[#0B2A4A] bg-amber-100 border-amber-400',
            'circle' => 'w-12 h-12 bg-[#0B2A4A] border-amber-400 shadow-xl text-amber-400 text-base',
            'line' => 'h-5 bg-amber-300',
            'card' => 'bg-gradient-to-br from-white to-amber-50/50 border border-amber-300 shadow-xl',
            'fase' => 'text-amber-700 font-bold',
            'title' => 'text-[#0B2A4A] font-bold',
            'desc' => 'text-slate-700',
        ],
    ];
@endphp
    <!-- Hero Header -->
    <section class="bg-[#0B2A4A] text-white py-12 md:py-16 border-b border-blue-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition"><i class="fa-solid fa-house text-[10px]"></i> Beranda</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('tentang-kami') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Tentang Kami</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">Sejarah Program Studi</span>
            </nav>
            <p class="text-[#0070BA] font-semibold text-xs uppercase tracking-wide">
                Rekam Jejak
            </p>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white mt-1 leading-tight">
                Sejarah Program Studi
            </h1>

        </div>
    </section>

    <!-- Ringkasan Angka & Tonggak Penting -->
    <section class="relative z-20 -mt-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4">
            @foreach($sejarahStats as $idx => $stat)
                <div class="bg-white rounded-xl p-4 sm:p-5 shadow-sm border border-slate-200">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">{{ $stat['label'] ?? '' }}</span>
                    <div class="text-2xl sm:text-3xl font-bold {{ $idx === 0 ? 'text-[#0B2A4A]' : ($idx === 1 ? 'text-[#0070BA]' : 'text-slate-800') }} mt-1 font-heading">{{ $stat['nilai'] ?? '' }}</div>
                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $stat['keterangan'] ?? '' }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Section 1: Narasi Sejarah Komprehensif (Editorial 2 Kolom) -->
    <section class="py-16 sm:py-20 bg-slate-50 relative overflow-hidden">
        <div class="absolute inset-0 opacity-[0.05] bg-repeat pointer-events-none"
             style="background-image: url('{{ asset('images/corak-busur-gold.png') }}'); background-size: 260px auto;"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
                
                <!-- Kolom Kiri: Narasi Sejarah Mendalam (7 Kolom) -->
                <div class="lg:col-span-7">
                    <span class="text-amber-600 font-bold uppercase text-xs tracking-widest block mb-2">
                        Rekam Jejak Historis
                    </span>
                    <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-[#0B2A4A] font-heading leading-tight">
                        Jejak Langkah Teknik Sipil di Tanah Siliwangi
                    </h2>
                    <div class="w-20 h-1.5 bg-gradient-to-r from-amber-400 to-[#0B2A4A] mt-3 mb-6 rounded-full"></div>

                    <div class="space-y-5 text-slate-700 text-sm sm:text-base leading-relaxed text-justify">
                        @if(isset($sejarahParagraphs[0]))
                            <p>{{ $sejarahParagraphs[0] }}</p>
                        @endif

                        <div class="bg-blue-50/80 border-l-4 border-[#0B2A4A] p-4 sm:p-5 rounded-r-xl">
                            <p class="font-medium text-[#0B2A4A] text-sm sm:text-base italic">
                                {{ $setting->sejarahKutipan() }}
                            </p>
                        </div>

                        @foreach(array_slice($sejarahParagraphs, 1) as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </div>

                <!-- Kolom Kanan: Visual Showcase & Dasar Hukum (5 Kolom) -->
                <div class="lg:col-span-5 space-y-6">
                    
                    <!-- Foto Tugu & Gedung Kebanggaan -->
                    <div class="bg-white rounded-3xl overflow-hidden shadow-lg border border-slate-200 group">
                        <div class="relative h-80 sm:h-96 overflow-hidden">
                            <img loading="lazy" src="{{ $setting->sejarahFotoUrl() }}"
                                 alt="Arsip Historis Persiapan Universitas Siliwangi 1984 — UPT Kearsipan UNSIL"
                                 class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0B2A4A]/80 via-transparent to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4 text-white">
                                <h4 class="font-bold text-base sm:text-lg leading-snug">Arsip Historis — Persiapan Universitas Siliwangi</h4>
                                <p class="text-xs text-slate-300 mt-0.5">Sumber: UPT Kearsipan UNSIL</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- Section 2: Garis Waktu Perjalanan (Milestone Timeline Modern & Proporsional) -->
    <section class="py-16 sm:py-24 bg-white relative overflow-hidden border-t border-slate-200">
        <div class="absolute inset-0 opacity-[0.06] bg-repeat pointer-events-none"
             style="background-image: url('{{ asset('images/corak-busur-gold.png') }}'); background-size: 260px auto;"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <div class="max-w-3xl mx-auto text-center mb-16 sm:mb-20">
                <span class="text-amber-600 font-bold uppercase text-xs tracking-widest block">Garis Waktu Historis</span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-[#0B2A4A] mt-2 font-heading">
                    Tonggak Perjalanan &amp; Prestasi (1984 &mdash; Kini)
                </h2>
                <div class="w-20 h-1.5 bg-amber-400 mx-auto mt-3 mb-4 rounded-full"></div>
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                    Setiap babak menandai konsistensi dan dedikasi civitas akademika Teknik Sipil UNSIL dalam memajukan ilmu keteknikan dan mengabdi untuk bangsa.
                </p>
            </div>

            <!-- Timeline Container: Horizontal Scrollable -->
            <div class="overflow-x-auto pb-8 -mx-4 px-4">
                <div class="flex items-start gap-0 relative" style="min-width: max-content;">

                    <!-- Garis Horizontal -->
                    <div class="absolute left-0 right-0 h-1 bg-gradient-to-r from-amber-400 via-blue-400 to-[#0B2A4A] rounded-full z-0" style="top: 3.75rem;"></div>

                    @foreach($sejarahTonggak as $milestone)
                        @php $style = $tonggakStyles[$milestone['gaya'] ?? 'blue'] ?? $tonggakStyles['blue']; @endphp
                        <div class="flex flex-col items-center w-56 sm:w-64 relative px-3">
                            <div class="text-[11px] font-black mb-2 text-center whitespace-nowrap border rounded-full px-2 py-0.5 {{ $style['pill'] }}">{{ $milestone['periode'] ?? '' }}</div>
                            <div class="rounded-full border-4 border-white shadow-lg flex items-center justify-center z-10 font-bold relative {{ $style['circle'] }}">
                                <i class="{{ $milestone['ikon'] ?? 'fa-solid fa-flag' }}"></i>
                            </div>
                            <div class="w-0.5 my-1 {{ $style['line'] }}"></div>
                            <div class="rounded-2xl p-4 w-full hover:-translate-y-1 transition-all duration-300 {{ $style['card'] }}">
                                <div class="text-[10px] font-semibold mb-1 uppercase tracking-wider {{ $style['fase'] }}">{{ $milestone['fase'] ?? '' }}</div>
                                <h3 class="text-sm mb-2 font-heading leading-snug {{ $style['title'] }}">{{ $milestone['judul'] ?? '' }}</h3>
                                <p class="text-[11px] leading-relaxed mb-3 {{ $style['desc'] }}">{{ $milestone['deskripsi'] ?? '' }}</p>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>

        </div>
    </section>

@endsection
