@extends('layouts.app')

@php
    /** @var \App\Models\TenagaKependidikan $tendik */
    $namaTendik = $tendik->nama;
    $bidangLabel = $tendik->bidang_label;
    $jabatan = $tendik->jabatan ?: 'Tenaga Kependidikan';
    $homebase = $tendik->homebase ?: 'Program Studi S-1 Teknik Sipil • Fakultas Teknik Universitas Siliwangi';
    $fotoUrl = $tendik->foto_url;

    $biografiParagraphs = filled($tendik->biografi)
        ? array_values(array_filter(array_map('trim', preg_split('/\R\s*\R/', (string) $tendik->biografi) ?: [])))
        : [];
    $keahlianList = $tendik->cleanList($tendik->keahlian);
    $pendidikanList = $tendik->cleanList($tendik->pendidikan);
    $pengalamanList = $tendik->cleanList($tendik->pengalaman_kerja);

    $bidangThemes = [
        'laboratorium' => ['hero' => 'bg-cyan-500/20 text-cyan-200 border-cyan-400/20', 'side' => 'text-cyan-800 bg-cyan-50 border-cyan-100', 'icon' => 'fa-solid fa-flask text-cyan-600'],
        'administrasi' => ['hero' => 'bg-blue-500/20 text-blue-200 border-blue-400/25', 'side' => 'text-blue-800 bg-blue-50 border-blue-100', 'icon' => 'fa-solid fa-folder-open text-blue-600'],
        'umum' => ['hero' => 'bg-emerald-500/20 text-emerald-200 border-emerald-400/25', 'side' => 'text-emerald-800 bg-emerald-50 border-emerald-100', 'icon' => 'fa-solid fa-building-shield text-emerald-600'],
    ];
    $bidangTheme = $bidangThemes[$tendik->bidang] ?? $bidangThemes['administrasi'];
@endphp

@section('title', $namaTendik . ' | Profil Tenaga Kependidikan Teknik Sipil FT UNSIL')
@section('meta_description', 'Biodata dan profil ' . $namaTendik . ' - ' . $jabatan . ' Program Studi S-1 Teknik Sipil FT Universitas Siliwangi.')

@section('content')

    {{-- Hero Section --}}
    <section class="bg-gradient-to-r from-[#0B2A4A] via-[#0e355c] to-[#133E6C] text-white py-12 md:py-16 relative overflow-hidden border-b border-blue-950">
        <div class="absolute inset-0 opacity-10 bg-repeat pointer-events-none mix-blend-screen"
             style="background-image: url('{{ asset('images/corak-busur-white.png') }}'); background-size: 200px auto;"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium flex-wrap">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition">
                    <i class="fa-solid fa-house text-[10px]"></i> Beranda
                </a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('tentang-kami') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Tentang Kami</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('tenaga-kependidikan') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Tenaga Kependidikan</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">{{ $namaTendik }}</span>
            </nav>

            <div class="flex items-center gap-2 flex-wrap">
                <span class="bg-[#0070BA]/80 text-white text-[11px] font-semibold px-2.5 py-0.5 rounded-full border border-blue-400/30 uppercase tracking-wider">
                    Tenaga Kependidikan
                </span>
                <span class="text-[11px] font-medium px-2.5 py-0.5 rounded-full border {{ $bidangTheme['hero'] }}">
                    {{ $bidangLabel }}
                </span>
            </div>

            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold font-heading tracking-tight text-white mt-2 leading-tight">
                {{ $namaTendik }}
            </h1>
        </div>
    </section>

    {{-- Main Content Section (Selaras Profil Dosen) --}}
    <section class="py-10 lg:py-14 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                {{-- Sidebar Kiri: Identitas, Kontak, Ringkasan --}}
                <div class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">

                    <div class="bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm p-6 text-center">
                        <div class="relative w-48 sm:w-56 mx-auto aspect-square rounded-2xl overflow-hidden shadow-md border-2 border-slate-100 bg-slate-100 mb-5 flex items-center justify-center">
                            @if($fotoUrl)
                                <img loading="lazy" src="{{ $fotoUrl }}"
                                     alt="{{ $namaTendik }}"
                                     class="w-full h-full object-cover object-top">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-[#0B2A4A]/5 to-[#0070BA]/10 text-[#0B2A4A]/35">
                                    <i class="fa-solid fa-user-tie text-6xl"></i>
                                </div>
                            @endif
                        </div>

                        <h2 class="text-lg font-bold text-[#0B2A4A] font-heading leading-snug">
                            {{ $namaTendik }}
                        </h2>
                        <p class="text-xs font-semibold text-[#0070BA] mt-1">
                            {{ $jabatan }}
                        </p>
                        <p class="text-xs text-slate-500 mt-0.5">
                            {{ $homebase }}
                        </p>

                        <div class="mt-4 pt-4 border-t border-slate-100 flex flex-wrap gap-2 justify-center">
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-medium px-2.5 py-1 rounded-md border {{ $bidangTheme['side'] }}">
                                <i class="{{ $bidangTheme['icon'] }}"></i> {{ $bidangLabel }}
                            </span>
                            @if(filled($tendik->nip))
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-mono font-semibold text-slate-700 bg-slate-100 px-2.5 py-1 rounded-md border border-slate-200">
                                    NIP: {{ $tendik->nip }}
                                </span>
                            @endif
                        </div>

                        @if(filled($tendik->email) || filled($tendik->telepon))
                            <div class="mt-5 pt-4 border-t border-slate-100 space-y-2.5 text-left text-xs">
                                @if(filled($tendik->email))
                                    <a href="mailto:{{ $tendik->email }}"
                                       class="flex items-center gap-3 p-2.5 rounded-lg hover:bg-slate-50 text-slate-700 hover:text-[#0070BA] transition border border-transparent hover:border-slate-200 group">
                                        <div class="w-8 h-8 rounded-lg bg-blue-50 text-[#0070BA] flex items-center justify-center shrink-0 group-hover:bg-[#0070BA] group-hover:text-white transition">
                                            <i class="fa-solid fa-envelope"></i>
                                        </div>
                                        <div class="truncate">
                                            <span class="block text-[10px] text-slate-400 uppercase tracking-wider font-semibold">Email</span>
                                            <span class="font-medium truncate block">{{ $tendik->email }}</span>
                                        </div>
                                    </a>
                                @endif

                                @if(filled($tendik->telepon))
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $tendik->telepon) }}"
                                       class="flex items-center gap-3 p-2.5 rounded-lg hover:bg-slate-50 text-slate-700 hover:text-emerald-700 transition border border-transparent hover:border-slate-200 group">
                                        <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 group-hover:bg-emerald-600 group-hover:text-white transition">
                                            <i class="fa-solid fa-phone"></i>
                                        </div>
                                        <div class="truncate">
                                            <span class="block text-[10px] text-slate-400 uppercase tracking-wider font-semibold">Telepon</span>
                                            <span class="font-medium truncate block font-mono">{{ $tendik->telepon }}</span>
                                        </div>
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                        <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-chart-simple text-[#0070BA]"></i> Ringkasan Rekam Jejak
                        </h3>
                        <div class="grid grid-cols-2 gap-2.5 text-center">
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                                <span class="text-2xl font-black block text-[#0070BA]">{{ count($pendidikanList) }}</span>
                                <span class="text-[11px] text-slate-500 font-medium leading-tight block mt-0.5">Pendidikan Formal</span>
                            </div>
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                                <span class="text-2xl font-black block text-amber-600">{{ count($pengalamanList) }}</span>
                                <span class="text-[11px] text-slate-500 font-medium leading-tight block mt-0.5">Pengalaman &amp; Proyek</span>
                            </div>
                        </div>

                        <div class="mt-5 pt-4 border-t border-slate-100">
                            <a href="{{ route('tenaga-kependidikan') }}" class="inline-flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-[#0B2A4A] hover:text-white text-slate-700 text-xs font-semibold transition duration-200">
                                <i class="fa-solid fa-arrow-left text-[11px]"></i> Kembali ke Semua Tendik
                            </a>
                        </div>
                    </div>

                </div>

                {{-- Konten Utama Kanan --}}
                <div class="lg:col-span-8 space-y-8">

                    {{-- 1. PROFIL & BIOGRAFI --}}
                    @if(! empty($biografiParagraphs) || ! empty($keahlianList))
                        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8 hover:shadow-md transition-shadow duration-300">
                            <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
                                <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#0070BA] border border-blue-100/80 flex items-center justify-center font-bold text-base shadow-sm">
                                    <i class="fa-solid fa-user-tie"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg sm:text-xl font-bold text-[#0B2A4A] font-heading tracking-tight">
                                        Profil &amp; Biografi Singkat
                                    </h3>
                                    <p class="text-xs text-slate-400 font-medium">Identitas Instansi &amp; Fokus Layanan</p>
                                </div>
                            </div>

                            @if(! empty($biografiParagraphs))
                                <div class="space-y-3.5 text-sm text-slate-600 leading-relaxed">
                                    @foreach($biografiParagraphs as $paragraph)
                                        <p>{!! nl2br(e($paragraph)) !!}</p>
                                    @endforeach
                                </div>
                            @endif

                            @if(! empty($keahlianList))
                                <div class="mt-5 pt-5 border-t border-slate-100 flex flex-wrap gap-2">
                                    @foreach($keahlianList as $skill)
                                        <span class="text-xs font-semibold px-3 py-1 rounded-lg border text-blue-900 bg-blue-50 border-blue-200/70">
                                            {{ $skill }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- 2. RIWAYAT PENDIDIKAN FORMAL --}}
                    @if(! empty($pendidikanList))
                        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8 hover:shadow-md transition-shadow duration-300">
                            <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100">
                                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 border border-amber-100/80 flex items-center justify-center font-bold text-base shadow-sm">
                                    <i class="fa-solid fa-graduation-cap"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg sm:text-xl font-bold text-[#0B2A4A] font-heading tracking-tight">
                                        Riwayat Pendidikan Formal
                                    </h3>
                                    <p class="text-xs text-slate-400 font-medium">Latar Belakang Akademik &amp; Tugas Akhir</p>
                                </div>
                            </div>

                            <div class="border-l-2 border-[#0070BA]/25 pl-4 sm:pl-6 space-y-6 ml-2.5 my-2">
                                @foreach($pendidikanList as $eduIndex => $edu)
                                    @php
                                        $taLines = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) ($edu['tugas_akhir'] ?? '')) ?: [])));
                                    @endphp
                                    <div class="relative group">
                                        <div class="absolute -left-[23px] sm:-left-[31px] top-1.5 w-3.5 h-3.5 rounded-full {{ $eduIndex === 0 ? 'bg-[#0070BA] ring-4 ring-blue-100' : 'bg-slate-400 ring-4 ring-slate-100' }}"></div>
                                        <div class="flex items-center gap-2 flex-wrap">
                                            @if(filled($edu['jenjang'] ?? null))
                                                <span class="inline-block text-[11px] font-bold px-2.5 py-0.5 rounded-md border {{ $eduIndex === 0 ? 'text-[#0070BA] bg-blue-50 border-blue-100' : 'text-slate-700 bg-slate-100 border-slate-200/60' }}">
                                                    {{ $edu['jenjang'] }}
                                                </span>
                                            @endif
                                            @if(filled($edu['periode'] ?? null))
                                                <span class="text-xs font-semibold text-slate-400 font-mono">{{ $edu['periode'] }}</span>
                                            @endif
                                        </div>
                                        @if(filled($edu['institusi'] ?? null))
                                            <h4 class="text-sm sm:text-base font-bold text-slate-900 mt-1.5">{{ $edu['institusi'] }}</h4>
                                        @endif
                                        @if(filled($edu['prodi'] ?? null))
                                            <p class="text-xs text-slate-600 mt-0.5">{{ $edu['prodi'] }}</p>
                                        @endif
                                        @if(! empty($taLines))
                                            <div class="mt-2.5 p-3 rounded-xl bg-slate-50 border border-slate-100 text-xs text-slate-600 space-y-1">
                                                <span class="font-bold text-slate-700 block">Judul Skripsi / Tugas Akhir:</span>
                                                @foreach($taLines as $taLine)
                                                    <p class="leading-relaxed">{{ $taLine }}</p>
                                                @endforeach
                                            </div>
                                        @endif
                                        @if(filled($edu['pembimbing'] ?? null))
                                            <p class="text-xs text-slate-500 mt-2">
                                                <strong class="text-slate-700">Pembimbing / Penguji:</strong> {{ $edu['pembimbing'] }}
                                            </p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- 3. PENGALAMAN PENELITIAN & PEKERJAAN --}}
                    @if(! empty($pengalamanList))
                        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8 hover:shadow-md transition-shadow duration-300">
                            <div class="flex items-center justify-between gap-3 mb-6 pb-4 border-b border-slate-100 flex-wrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100/80 flex items-center justify-center font-bold text-base shadow-sm">
                                        <i class="fa-solid fa-briefcase"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg sm:text-xl font-bold text-[#0B2A4A] font-heading tracking-tight">
                                            Pengalaman Penelitian &amp; Pekerjaan
                                        </h3>
                                        <p class="text-xs text-slate-400 font-medium">Rekam Jejak Proyek, Teknis, dan Laboratorium</p>
                                    </div>
                                </div>
                                <span class="text-xs font-bold px-3 py-1 rounded-full bg-slate-100 text-slate-700 border border-slate-200">
                                    {{ count($pengalamanList) }} Kegiatan
                                </span>
                            </div>

                            <div class="space-y-3.5">
                                @foreach($pengalamanList as $exp)
                                    <div class="p-4 sm:p-5 rounded-xl bg-slate-50/80 border border-slate-200/80 hover:border-blue-300 hover:bg-white transition-all duration-200">
                                        <div class="flex items-start justify-between gap-3 flex-wrap">
                                            <div class="min-w-0 flex-1">
                                                @if(filled($exp['tag'] ?? null))
                                                    <span class="inline-block text-[10px] font-bold text-[#0070BA] bg-blue-50 px-2.5 py-0.5 rounded-md border border-blue-200/70 uppercase tracking-wider">
                                                        {{ $exp['tag'] }}
                                                    </span>
                                                @endif
                                                @if(filled($exp['instansi'] ?? null))
                                                    <h4 class="text-sm sm:text-base font-bold text-slate-900 mt-1.5">{{ $exp['instansi'] }}</h4>
                                                @endif
                                                @if(filled($exp['jabatan'] ?? null))
                                                    <p class="text-xs font-semibold text-slate-700 mt-0.5">{{ $exp['jabatan'] }}</p>
                                                @endif
                                            </div>
                                            @if(filled($exp['periode'] ?? null))
                                                <span class="text-[11px] font-bold text-slate-600 bg-white px-2.5 py-1 rounded-md border border-slate-200/80 font-mono shrink-0">
                                                    {{ $exp['periode'] }}
                                                </span>
                                            @endif
                                        </div>
                                        @if(filled($exp['deskripsi'] ?? null))
                                            <p class="text-xs text-slate-600 mt-2.5 leading-relaxed">{{ $exp['deskripsi'] }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </section>

@endsection
