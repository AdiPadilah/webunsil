@extends('layouts.app')

@section('title', 'Cantilever | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Halaman Cantilever Himpunan Mahasiswa Sipil (HMS) Fakultas Teknik Universitas Siliwangi.')

@section('content')
@php
    $items = $items ?? \App\Models\CantileverItem::published()
        ->orderBy('urutan')
        ->orderBy('id')
        ->get();
@endphp

    {{-- Hero Banner --}}
    <section class="bg-[#0B2A4A] text-white py-12 md:py-16 border-b border-blue-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium flex-wrap">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition">
                    <i class="fa-solid fa-house text-[10px]"></i> Beranda
                </a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('mahasiswa-alumni') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Mahasiswa dan Alumni</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('himpunan-mahasiswa') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Himpunan Mahasiswa Sipil (HMS)</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">Cantilever</span>
            </nav>
            <p class="text-amber-400 font-semibold text-xs">
                Himpunan Mahasiswa Sipil (HMS)
            </p>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white mt-1">
                Cantilever
            </h1>
        </div>
    </section>

    {{-- Konten Utama --}}
    <section class="py-12 md:py-16 bg-slate-50" style="min-height: 55vh;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($items->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($items as $item)
                        <article class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden flex flex-col justify-between hover:shadow-md transition">
                            <div>
                                @if ($item->gambar_url)
                                    <div class="aspect-video overflow-hidden bg-slate-100 border-b border-slate-100">
                                        <img loading="lazy" src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" class="w-full h-full object-cover">
                                    </div>
                                @endif
                                <div class="p-6 space-y-3">
                                    <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold">
                                        <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-[#0070BA] border border-blue-200">
                                            {{ $item->kategori_label }}
                                        </span>
                                        @if (filled($item->tag))
                                            <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200">
                                                {{ $item->tag }}
                                            </span>
                                        @endif
                                        @if (filled($item->tanggal_label))
                                            <span class="text-slate-500 font-medium">{{ $item->tanggal_label }}</span>
                                        @endif
                                    </div>

                                    <h2 class="text-lg font-bold text-[#0B2A4A] font-heading leading-snug">
                                        {{ $item->judul }}
                                    </h2>

                                    @if (filled($item->ringkasan))
                                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                            {{ $item->ringkasan }}
                                        </p>
                                    @endif

                                    @if (filled($item->konten))
                                        <div class="text-xs text-slate-600 leading-relaxed whitespace-pre-line pt-1">
                                            {{ $item->konten }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            @if ($item->lampiran_url || filled($item->tautan_url))
                                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex flex-wrap items-center gap-2">
                                    @if ($item->lampiran_url)
                                        <a href="{{ $item->lampiran_url }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 text-xs font-bold transition">
                                            <i class="fa-solid fa-file-pdf"></i>
                                            <span>Unduh PDF</span>
                                        </a>
                                    @endif
                                    @if (filled($item->tautan_url))
                                        <a href="{{ $item->tautan_url }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#0070BA] hover:bg-[#0B2A4A] text-white text-xs font-bold transition">
                                            <span>{{ $item->tautan_label ?: 'Lihat Selengkapnya' }}</span>
                                            <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center shadow-xs max-w-2xl mx-auto">
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-[#0070BA] flex items-center justify-center mx-auto mb-3 text-xl">
                        <i class="fa-solid fa-book-open"></i>
                    </div>
                    <h2 class="text-lg font-bold text-[#0B2A4A] font-heading">CANTILEVER — Himpunan Mahasiswa Sipil</h2>
                    <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                        Belum ada publikasi atau edisi CANTILEVER yang ditambahkan. Pengurus atau admin dapat menambahkan konten melalui Panel Admin &rarr; Mahasiswa dan Alumni &rarr; CANTILEVER (HMS).
                    </p>
                </div>
            @endif
        </div>
    </section>
@endsection
