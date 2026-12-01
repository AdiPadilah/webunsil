@extends('layouts.app')

@section('title', 'Konsentrasi Bidang Keahlian (KBK) | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Fasilitas Konsentrasi Bidang Keahlian (KBK) Program Studi S-1 Teknik Sipil FT Universitas Siliwangi Kampus 2 Mugarsari sebagai pusat riset, diskusi kelompok keilmuan dosen, dan bimbingan skripsi.')

@section('content')

    {{-- Hero Banner --}}
    <section class="bg-gradient-to-r from-[#0B2A4A] via-[#0e355c] to-[#133E6C] text-white py-12 md:py-16 relative overflow-hidden border-b border-blue-950">
        <div class="absolute inset-0 opacity-10 bg-repeat pointer-events-none mix-blend-screen"
             style="background-image: url('{{ asset('images/corak-busur-white.png') }}'); background-size: 200px auto;"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium flex-wrap">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition"><i class="fa-solid fa-house text-[10px]"></i> Beranda</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('fasilitas') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Fasilitas</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">Konsentrasi Bidang Keahlian (KBK)</span>
            </nav>
            <p class="text-[#0070BA] font-medium text-xs">
                Pusat Riset Kelompok Bidang Keahlian &amp; Bimbingan Akademik
            </p>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black font-heading tracking-tight text-white mt-1">
                Konsentrasi Bidang <span class="text-amber-400">Keahlian (KBK)</span>
            </h1>
        </div>
    </section>

    {{-- Galeri Foto Dokumentasi Ruang KBK --}}
    @include('pages._facility-gallery', [
        'facilityKey' => 'ruang-kbk',
        'eyebrow' => 'Dokumentasi Ruangan',
        'heading' => 'Galeri Konsentrasi Bidang Keahlian (KBK)',
        'columns' => 2,
    ])

@endsection
