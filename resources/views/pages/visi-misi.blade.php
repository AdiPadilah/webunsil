@extends('layouts.app')

@section('title', 'Visi & Misi | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Visi 2030 dan Misi Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi (UNSIL) Tasikmalaya.')

@section('content')
@php
    $setting = $setting ?? \App\Models\SiteSetting::current();
    $misiList = $setting->misiItems();
@endphp
    
    <section class="bg-[#0B2A4A] text-white py-12 md:py-16 border-b border-blue-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition">
                    <i class="fa-solid fa-house text-[10px]"></i> Beranda
                </a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">Visi &amp; Misi</span>
            </nav>
            <p class="text-[#0070BA] font-medium text-xs">
                Identitas &amp; Pedoman Akademik
            </p>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white mt-1">
                Visi &amp; Misi
            </h1>
        </div>
    </section>

    
    <section class="py-14 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch mb-12">
                
                
                <div class="bg-white rounded-xl p-8 sm:p-10 shadow-sm border border-slate-200 flex flex-col justify-between">
                    <div>
                        <div class="mb-5">
                            <span class="text-amber-600 font-semibold uppercase text-xs tracking-wider block">Pedoman Masa Depan</span>
                            <h2 class="text-2xl font-bold text-slate-900 font-heading mt-1">Visi 2030</h2>
                        </div>

                        <blockquote class="text-slate-800 text-base sm:text-lg leading-relaxed italic bg-amber-50/70 p-5 rounded-lg border-l-4 border-amber-500 my-4">
                            {{ $setting->visiTeks() }}
                        </blockquote>

                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mt-4">
                            {{ $setting->visiDeskripsi() }}
                        </p>
                    </div>
                </div>

                
                <div class="bg-white rounded-xl p-8 sm:p-10 shadow-sm border border-slate-200 flex flex-col justify-between">
                    <div>
                        <div class="mb-5">
                            <span class="text-[#0070BA] font-semibold uppercase text-xs tracking-wider block">Pelaksanaan Tri Dharma</span>
                            <h2 class="text-2xl font-bold text-slate-900 font-heading mt-1">Misi Program Studi</h2>
                        </div>

                        <ol class="space-y-4">
                            @foreach($misiList as $index => $misi)
                                <li class="flex items-start space-x-3.5">
                                    <span class="flex-shrink-0 w-6 h-6 rounded bg-[#0B2A4A] text-white text-xs font-bold flex items-center justify-center mt-0.5">{{ $index + 1 }}</span>
                                    <div>
                                        <h4 class="text-sm font-semibold text-slate-900">{{ $misi['judul'] ?? '' }}</h4>
                                        <p class="text-xs text-slate-600 leading-relaxed mt-0.5">{{ $misi['deskripsi'] ?? '' }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection

