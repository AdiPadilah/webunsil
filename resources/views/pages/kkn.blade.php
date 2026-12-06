@extends('layouts.app')

@section('title', 'KKN | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Informasi Kuliah Kerja Nyata (KKN) mahasiswa Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi.')

@section('content')
    {{-- Hero Section --}}
    <section class="bg-[#0B2A4A] text-white py-12 md:py-16 border-b border-blue-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition">
                    <i class="fa-solid fa-house text-[10px]"></i> Beranda
                </a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('mahasiswa-alumni') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Mahasiswa dan Alumni</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">KKN</span>
            </nav>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white mt-1">
                KKN
            </h1>
        </div>
    </section>

    <section class="py-12 md:py-16 bg-slate-50 min-h-[45vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl border border-slate-200 p-10 text-center text-slate-500 text-sm">
                <i class="fa-solid fa-people-carry-box text-2xl text-slate-300 mb-2 block" aria-hidden="true"></i>
                Belum ada informasi Kuliah Kerja Nyata (KKN) yang ditampilkan saat ini.
            </div>
        </div>
    </section>
@endsection
