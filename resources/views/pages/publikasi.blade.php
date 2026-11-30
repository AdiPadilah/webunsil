@extends('layouts.app')

@section('title', 'Publikasi Ilmiah & Jurnal | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Publikasi jurnal ilmiah terakreditasi SINTA 4 (Jurnal Akselerasi), publikasi internasional Scopus dosen dan mahasiswa Teknik Sipil FT UNSIL.')

@section('content')
@php
    $penelitians = $penelitians ?? \App\Models\Penelitian::published()->orderByDesc('tahun')->orderByDesc('id')->get();
    $pengabdians = $pengabdians ?? \App\Models\Pengabdian::published()->orderByDesc('tahun')->orderByDesc('id')->get();
    $books = $books ?? \App\Models\Buku::published()->orderByDesc('tahun')->orderByDesc('id')->get();
@endphp

    <section class="bg-[#0B2A4A] text-white py-12 md:py-16 border-b border-blue-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition"><i class="fa-solid fa-house text-[10px]"></i> Beranda</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('karya-dosen') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Karya Dosen</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">Publikasi</span>
            </nav>
            <p class="text-[#0070BA] font-medium text-xs">
                Luaran Penelitian &amp; Publikasi
            </p>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white mt-1">
                Publikasi Ilmiah &amp; Jurnal Rekayasa
            </h1>
        </div>
    </section>

    <section class="py-12 md:py-16 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

            {{-- Portal Jurnal & Ringkasan Katalog dari Admin --}}
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-5">
                <div class="lg:col-span-2 bg-gradient-to-br from-[#0B2A4A] to-[#133E6C] text-white rounded-2xl p-6 sm:p-7 flex flex-col justify-between shadow-sm">
                    <div>
                        <span class="text-xs font-bold text-amber-400 uppercase tracking-wider">Jurnal Resmi Prodi • SINTA 4</span>
                        <h2 class="text-xl sm:text-2xl font-bold font-heading mt-1">Akselerasi: Jurnal Ilmiah Teknik Sipil</h2>
                        <p class="text-xs sm:text-sm text-slate-300 mt-2 leading-relaxed">
                            Menerbitkan hasil riset bidang struktur, transportasi, geoteknik, sumber daya air, dan manajemen konstruksi secara berkala 3 kali setahun.
                        </p>
                    </div>
                    <div class="mt-5">
                        <a href="https://jurnal.unsil.ac.id" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0070BA] hover:bg-blue-600 text-white text-xs font-semibold transition">
                            <span>Buka Portal OJS</span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                        </a>
                    </div>
                </div>

                <a href="{{ route('penelitian') }}" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-semibold text-[#0070BA] uppercase">Artikel Jurnal &amp; Prosiding</span>
                        <p class="text-3xl font-black text-[#0B2A4A] font-heading mt-2">{{ $penelitians->count() }}</p>
                        <p class="text-xs text-slate-500 mt-1">Publikasi Riset Dosen</p>
                    </div>
                    <span class="text-xs font-semibold text-[#0070BA] mt-4 inline-flex items-center gap-1.5">
                        <span>Lihat Semua Penelitian</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </span>
                </a>

                <a href="{{ route('buku') }}" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-semibold text-emerald-700 uppercase">Buku &amp; PkM Terbit</span>
                        <p class="text-3xl font-black text-[#0B2A4A] font-heading mt-2">{{ $books->count() + $pengabdians->count() }}</p>
                        <p class="text-xs text-slate-500 mt-1">{{ $books->count() }} Buku &bull; {{ $pengabdians->count() }} Jurnal PkM</p>
                    </div>
                    <span class="text-xs font-semibold text-emerald-700 mt-4 inline-flex items-center gap-1.5">
                        <span>Lihat Katalog Buku</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </span>
                </a>
            </div>

            @if ($penelitians->isNotEmpty())
                <div class="space-y-4">
                    <div class="flex items-center justify-between gap-4">
                        <h2 class="text-xl sm:text-2xl font-bold text-[#0B2A4A] font-heading">Publikasi Penelitian Terbaru</h2>
                        <a href="{{ route('penelitian') }}" class="text-xs font-semibold text-[#0070BA] hover:underline">Lihat semua</a>
                    </div>
                    <div class="grid grid-cols-1 gap-4">
                        @foreach ($penelitians->take(6) as $index => $item)
                            @include('pages._publikasi-panel', ['item' => $item, 'nomor' => $index + 1])
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </section>

@endsection
