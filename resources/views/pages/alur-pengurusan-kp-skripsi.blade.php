@extends('layouts.app')

@section('title', 'Alur Pengurusan Kerja Praktik & Skripsi | Program Studi S-1 Teknik Sipil FT UNSIL')
@section('meta_description', 'Panduan lengkap alur pengurusan Kerja Praktik dan Skripsi Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi.')

@section('content')
    <section class="bg-[#0B2A4A] text-white py-12 md:py-16 border-b border-blue-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition"><i class="fa-solid fa-house text-[10px]"></i> Beranda</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('akademik') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Akademik</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">Alur Pengurusan KP &amp; Skripsi</span>
            </nav>
            <p class="text-[#0070BA] font-medium text-xs">
                Panduan Akademik
            </p>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white mt-1">
                Alur Pengurusan Kerja Praktik &amp; Skripsi
            </h1>
        </div>
    </section>

    <section class="bg-slate-50 pt-8 pb-2 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center gap-2.5">
            <button type="button"
                    data-kp-skripsi-tab="kp"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition bg-[#0B2A4A] text-white shadow-xs">
                Alur Pengurusan Kerja Praktik (13 Tahap)
            </button>
            <button type="button"
                    data-kp-skripsi-tab="skripsi"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition bg-white text-slate-700 border border-slate-200 hover:border-blue-300 hover:text-[#0070BA]">
                Alur Pengurusan Skripsi (21 Tahap)
            </button>
        </div>
    </section>

    <div data-kp-skripsi-panel="kp">
        @include('pages._alur-workflow', ['workflow' => 'kerja_praktik'])
    </div>

    <div data-kp-skripsi-panel="skripsi" class="hidden">
        @include('pages._alur-workflow', ['workflow' => 'skripsi'])
    </div>

    @if (($items ?? collect())->isNotEmpty())
        @include('pages._panduan-list', ['halaman' => 'alur-kp-skripsi'])
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tabButtons = document.querySelectorAll('[data-kp-skripsi-tab]');
            const panels = document.querySelectorAll('[data-kp-skripsi-panel]');

            tabButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const target = btn.getAttribute('data-kp-skripsi-tab');
                    tabButtons.forEach((b) => {
                        const active = b.getAttribute('data-kp-skripsi-tab') === target;
                        b.className = active
                            ? 'px-4 py-2 rounded-xl text-xs font-bold transition bg-[#0B2A4A] text-white shadow-xs'
                            : 'px-4 py-2 rounded-xl text-xs font-bold transition bg-white text-slate-700 border border-slate-200 hover:border-blue-300 hover:text-[#0070BA]';
                    });
                    panels.forEach((panel) => {
                        panel.classList.toggle('hidden', panel.getAttribute('data-kp-skripsi-panel') !== target);
                    });
                });
            });
        });
    </script>
@endsection
