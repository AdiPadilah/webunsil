@extends('layouts.app')

@section('title', 'Ruang Rapat & Diskusi Akademik | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Fasilitas Ruang Rapat Pimpinan dan Diskusi Dosen Program Studi S-1 Teknik Sipil FT Universitas Siliwangi Kampus 2 Mugarsari — dilengkapi smart display, AC, hybrid meeting set, dan WiFi Eduroam.')

@section('content')

    {{-- Hero Banner --}}
    <section class="bg-gradient-to-r from-[#0B2A4A] via-[#0e355c] to-[#133E6C] text-white py-12 md:py-16 relative overflow-hidden border-b border-blue-950">
        <div class="absolute inset-0 opacity-10 bg-repeat pointer-events-none mix-blend-screen"
             style="background-image: url('{{ asset('images/corak-busur-white.png') }}'); background-size: 200px auto;"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition"><i class="fa-solid fa-house text-[10px]"></i> Beranda</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('fasilitas') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Fasilitas</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">Ruang Rapat</span>
            </nav>
            <p class="text-[#0070BA] font-medium text-xs">
                Pusat Koordinasi &amp; Musyawarah Akademik
            </p>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black font-heading tracking-tight text-white mt-1">
                Ruang Rapat <span class="text-amber-400">&amp; Diskusi</span>
            </h1>
        </div>
    </section>

    {{-- Galeri Foto Dokumentasi Ruang Rapat --}}
    @include('pages._facility-gallery', [
        'facilityKey' => 'ruang-rapat',
        'eyebrow' => 'Dokumentasi Ruangan',
        'heading' => 'Galeri Ruang Rapat',
        'columns' => 2,
    ])

@endsection
