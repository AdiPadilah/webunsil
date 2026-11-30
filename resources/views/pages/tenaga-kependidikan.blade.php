@extends('layouts.app')

@section('title', 'Tenaga Kependidikan | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Profil dan informasi Tenaga Kependidikan Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi Kampus 2 Mugarsari dalam mendukung layanan akademik, laboratorium, dan administrasi kemahasiswaan.')

@section('content')
@php
    $tendiks = $tendiks ?? \App\Models\TenagaKependidikan::published()->orderBy('urutan')->orderBy('id')->get();
@endphp

    {{-- Hero Banner --}}
    <section class="bg-gradient-to-r from-[#0B2A4A] via-[#0e355c] to-[#133E6C] text-white py-12 md:py-16 relative overflow-hidden border-b border-blue-950">
        <div class="absolute inset-0 opacity-10 bg-repeat pointer-events-none mix-blend-screen"
             style="background-image: url('{{ asset('images/corak-busur-white.png') }}'); background-size: 200px auto;"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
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
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black font-heading tracking-tight text-white mt-1">
                Tenaga <span class="text-amber-400">Kependidikan</span>
            </h1>
        </div>
    </section>

    <section class="py-16 md:py-24 bg-slate-50 min-h-[45vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($tendiks->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 sm:gap-7">
                    @foreach ($tendiks as $tendik)
                        <div class="bg-white rounded-xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col">
                            <div class="aspect-square overflow-hidden bg-slate-100 flex items-center justify-center">
                                @if ($tendik->foto_url)
                                    <img loading="lazy" src="{{ $tendik->foto_url }}"
                                         alt="{{ $tendik->nama }}"
                                         class="w-full h-full object-cover object-top"
                                         loading="lazy">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-[#0B2A4A]/5 to-[#0070BA]/10 text-[#0B2A4A]/30">
                                        <i class="fa-solid fa-user-tie text-5xl"></i>
                                    </div>
                                @endif
                            </div>

                            <div class="p-4 flex-1 flex flex-col items-center text-center justify-between">
                                <div class="w-full">
                                    <span class="inline-block text-[10px] font-semibold px-2.5 py-0.5 rounded-full bg-blue-50 text-[#0B2A4A] mb-2 uppercase tracking-wide">
                                        {{ $tendik->bidang_label }}
                                    </span>
                                    <h3 class="font-bold text-slate-900 text-sm leading-snug">
                                        {{ $tendik->nama }}
                                    </h3>
                                    <p class="text-xs text-slate-600 mt-1">
                                        {{ $tendik->jabatan }}
                                    </p>
                                    @if (filled($tendik->nip))
                                        <p class="text-[11px] text-slate-400 font-mono mt-1.5">
                                            NIP/NITK: {{ $tendik->nip }}
                                        </p>
                                    @endif
                                </div>

                                @if (filled($tendik->email) || filled($tendik->telepon))
                                    <div class="mt-3 pt-2.5 border-t border-slate-100 w-full space-y-1 text-[11px] text-slate-500">
                                        @if (filled($tendik->email))
                                            <a href="mailto:{{ $tendik->email }}" class="block hover:text-[#0070BA] truncate">
                                                <i class="fa-regular fa-envelope mr-1"></i>{{ $tendik->email }}
                                            </a>
                                        @endif
                                        @if (filled($tendik->telepon))
                                            <p class="truncate">
                                                <i class="fa-solid fa-phone mr-1"></i>{{ $tendik->telepon }}
                                            </p>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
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

@endsection
