@extends('layouts.app')

@section('title', 'Ikatan Alumni Teknik Sipil (IKATSI) | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Jejaring Ikatan Alumni Teknik Sipil (IKATSI) Universitas Siliwangi, tracer study lulusan, mentoring karier, dan kontribusi alumni di industri konstruksi nasional.')

@section('content')
@php
    $setting = $siteSetting ?? \App\Models\SiteSetting::current();
    $items = $items ?? \App\Models\KemahasiswaanItem::itemsFor('alumni');
@endphp

    {{-- Hero Banner --}}
    <section class="bg-[#0B2A4A] text-white py-12 md:py-16 border-b border-blue-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium flex-wrap">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition">
                    <i class="fa-solid fa-house text-[10px]"></i> Beranda
                </a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('mahasiswa-alumni') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Mahasiswa &amp; Alumni</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">Ikatan Alumni</span>
            </nav>
            <p class="text-[#0070BA] font-medium text-xs">
                Jejaring Lulusan Sarjana Teknik Sipil UNSIL
            </p>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white mt-1">
                Ikatan Alumni Teknik Sipil
            </h1>
        </div>
    </section>

    {{-- Konten Utama --}}
    <section class="py-12 md:py-16 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

            {{-- Profil Utama IKATSI --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm reveal">
                <div class="lg:col-span-5">
                    <div class="rounded-xl overflow-hidden bg-slate-100 border border-slate-200 aspect-[4/3]">
                        <img loading="lazy" src="{{ asset('images/wisuda-unsil.jpg') }}"
                             alt="Ikatan Alumni Teknik Sipil (IKATSI) Universitas Siliwangi"
                             class="w-full h-full object-cover"
                             onerror="this.src='{{ asset('images/gedung-rektorat-unsil.jpg') }}'">
                    </div>
                </div>
                <div class="lg:col-span-7 space-y-4">
                    <span class="text-xs text-[#0070BA] font-semibold uppercase tracking-wider block">
                        IKATSI Universitas Siliwangi
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#0B2A4A] font-heading">
                        Menghubungkan Lulusan di Industri Konstruksi &amp; Pemerintahan
                    </h2>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Ikatan Alumni Teknik Sipil (IKATSI) UNSIL mewadahi jejaring lulusan Sarjana Teknik (S.T.) yang berkarier di BUMN konstruksi nasional (Wika, PT PP, Adhi Karya, Waskita, Hutama Karya), instansi pemerintah dan Kementerian PUPR, konsultan perencana maupun pengawas, perbankan, serta kontraktor mandiri.
                    </p>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Sinergi antara alumni dan Program Studi berperan aktif dalam pembekalan karier lulusan baru serta penyelarasan kompetensi akademik dengan kebutuhan industri jasa konstruksi.
                    </p>
                    <div class="pt-2 flex flex-wrap items-center gap-3">
                        <a href="{{ route('berita.wisuda-sarjana') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0070BA] hover:bg-[#005a96] text-white text-xs font-semibold transition shadow-sm">
                            <i class="fa-solid fa-graduation-cap text-[11px] text-amber-300"></i>
                            <span>Berita Pelepasan Wisudawan</span>
                        </a>
                        <a href="mailto:{{ $setting->kontak_email }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition border border-slate-200">
                            <i class="fa-solid fa-envelope text-[#0070BA] text-xs"></i>
                            <span>Hubungi Sekretariat Prodi</span>
                        </a>
                        @if (filled($setting->alumni_tracer_url))
                            <a href="{{ $setting->alumni_tracer_url }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-900 text-xs font-semibold transition border border-amber-200">
                                <i class="fa-solid fa-clipboard-list text-amber-600 text-xs"></i>
                                <span>Isi Tracer Study Alumni</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Program Jejaring Alumni --}}
            @if ($items->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 reveal">
                    @foreach ($items as $item)
                        <div class="bg-white rounded-xl p-6 sm:p-8 border border-slate-200 shadow-sm hover-lift flex flex-col justify-between">
                            <div>
                                <div class="w-11 h-11 rounded-xl {{ $item->badgeClasses() }} flex items-center justify-center text-lg mb-4">
                                    <i class="{{ $item->ikon ?: 'fa-solid fa-star' }}"></i>
                                </div>
                                <h3 class="text-lg font-bold text-slate-900 font-heading">{{ $item->judul }}</h3>
                                @if (filled($item->deskripsi))
                                    <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                                        {{ $item->deskripsi }}
                                    </p>
                                @endif
                            </div>
                            @if (filled($item->tautan_url))
                                <div class="mt-5 pt-4 border-t border-slate-100">
                                    <a href="{{ $item->tautan_url }}" class="text-xs font-semibold text-[#0070BA] hover:underline inline-flex items-center gap-1.5">
                                        <span>{{ $item->tautan_label ?: 'Selengkapnya' }}</span>
                                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </section>

@endsection
