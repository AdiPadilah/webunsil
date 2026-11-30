@extends('layouts.app')

@section('title', 'Kolaborasi & Kemitraan | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Kemitraan strategis Program Studi S-1 Teknik Sipil FT UNSIL dengan BUMN Karya, Kementerian PUPR, asosiasi profesi PII, dan universitas internasional.')

@section('content')
@php
    $mitras = $mitras ?? \App\Models\Mitra::published()->orderBy('urutan')->orderBy('id')->get();
@endphp
    {{-- Hero Section --}}
    <section class="bg-[#0B2A4A] text-white py-12 md:py-16 border-b border-blue-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition">
                    <i class="fa-solid fa-house text-[10px]"></i> Beranda
                </a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('riset') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Riset & Kolaborasi</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">Kolaborasi</span>
            </nav>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white mt-1">
                Kolaborasi Industri &amp; Instansi
            </h1>
        </div>
    </section>

    @if ($mitras->isNotEmpty())
        <section class="py-12 md:py-16 bg-slate-50 min-h-[45vh]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($mitras as $mitra)
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col justify-between hover:shadow-md transition">
                            <div>
                                <div class="flex items-start justify-between gap-4 mb-4">
                                    @if ($mitra->logo_url)
                                        <div class="w-14 h-14 rounded-xl bg-slate-50 border border-slate-200 p-1.5 flex items-center justify-center shrink-0 overflow-hidden">
                                            <img loading="lazy" src="{{ $mitra->logo_url }}" alt="{{ $mitra->nama }}" class="max-w-full max-h-full object-contain">
                                        </div>
                                    @else
                                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-[#0070BA] flex items-center justify-center text-lg shrink-0">
                                            <i class="fa-solid fa-handshake"></i>
                                        </div>
                                    @endif

                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-blue-50 text-[#0B2A4A]">
                                        {{ $mitra->kategori_label }}
                                    </span>
                                </div>

                                <h2 class="text-lg font-bold text-slate-900 font-heading leading-snug">
                                    {{ $mitra->nama }}
                                </h2>

                                @if (filled($mitra->periode))
                                    <p class="text-xs font-medium text-amber-700 mt-1">
                                        Periode: {{ $mitra->periode }}
                                    </p>
                                @endif

                                @if (filled($mitra->deskripsi))
                                    <p class="text-xs sm:text-sm text-slate-600 mt-3 leading-relaxed">
                                        {{ $mitra->deskripsi }}
                                    </p>
                                @endif
                            </div>

                            @if (filled($mitra->tautan_url))
                                <div class="mt-5 pt-4 border-t border-slate-100">
                                    <a href="{{ $mitra->tautan_url }}" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#0070BA] hover:underline">
                                        <span>Informasi Kemitraan</span>
                                        <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @else
        <section class="py-12 md:py-16 bg-slate-50 min-h-[45vh]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500 text-sm">
                    <i class="fa-solid fa-handshake text-2xl text-slate-300 mb-2 block" aria-hidden="true"></i>
                    Belum ada data mitra kolaborasi yang ditampilkan saat ini.
                </div>
            </div>
        </section>
    @endif
@endsection
