@extends('layouts.app')

@section('title', 'Kurikulum | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Profil Lulusan, Tujuan Pendidikan (PEO), Capaian Lulusan (CPL), Syarat Kelulusan, Sebaran Mata Kuliah Semester I–VIII, dan Bidang Keahlian Program Studi S-1 Teknik Sipil FT Universitas Siliwangi.')

@section('content')
@php
    $setting = $setting ?? \App\Models\SiteSetting::current();
    $kurikulum = $setting->resolvedKurikulumDetail();
    $semesters = $kurikulum['semester_list'] ?? [];
    $romanNumerals = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];
@endphp

    {{-- Hero Header --}}
    <section class="bg-gradient-to-r from-[#0B2A4A] via-[#0e355c] to-[#133E6C] text-white py-12 md:py-16 relative overflow-hidden border-b border-blue-950">
        <div class="absolute inset-0 opacity-10 bg-repeat pointer-events-none mix-blend-screen"
             style="background-image: url('{{ asset('images/corak-busur-white.png') }}'); background-size: 200px auto;"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition"><i class="fa-solid fa-house text-[10px]"></i> Beranda</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('akademik') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Akademik</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">Kurikulum</span>
            </nav>
            <p class="text-[#0070BA] font-medium text-xs">
                Pendidikan Sarjana (S-1) • Program Studi Teknik Sipil UNSIL
            </p>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black font-heading tracking-tight text-white mt-1">
                Kurikulum
            </h1>
        </div>
    </section>

    {{-- Konten Dokumen Kurikulum (Layout Berurutan A–F seperti Referensi) --}}
    <section class="py-12 md:py-16 bg-white border-b border-slate-200">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 text-slate-800 text-sm leading-relaxed">

            {{-- A. PROFIL LULUSAN --}}
            <div class="space-y-3">
                <h2 class="text-sm sm:text-base font-extrabold text-slate-900 tracking-wide uppercase">
                    A. Profil Lulusan
                </h2>
                <p class="text-justify text-slate-700">
                    {{ $kurikulum['profil_intro'] }}
                    @if (! empty($kurikulum['profil_lulusan']))
                        Terdapat {{ count($kurikulum['profil_lulusan']) }} profil lulusan yang ditetapkan yaitu perannya sebagai
                        {{ collect($kurikulum['profil_lulusan'])->pluck('peran')->implode(', ') }} bangunan dan infrastruktur teknik sipil.
                    @endif
                </p>
                <p class="text-justify text-slate-700">
                    {{ $kurikulum['profil_kkni'] }}
                </p>
            </div>

            {{-- B. TUJUAN PENDIDIKAN (PEO) --}}
            <div class="space-y-3">
                <h2 class="text-sm sm:text-base font-extrabold text-slate-900 tracking-wide uppercase">
                    B. <span class="sr-only">Tujuan Pendidikan (Program Educational Outcomes)</span>TUJUAN PENDIDIKAN (Program Educational Outcomes, PEO)
                </h2>
                <p class="text-slate-700">
                    Tujuan Pendidikan Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi adalah agar lulusan:
                </p>
                <ol class="space-y-1.5 pl-6 text-slate-700 text-justify">
                    @foreach (($kurikulum['peo'] ?? []) as $idx => $poin)
                        <li class="flex items-start gap-2.5">
                            <span class="font-semibold text-slate-800 min-w-[22px]">{{ $romanNumerals[$idx] ?? ($idx + 1) }}.</span>
                            <span>{{ $poin }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>

            {{-- C. CAPAIAN LULUSAN --}}
            <div class="space-y-3">
                <h2 class="text-sm sm:text-base font-extrabold text-slate-900 tracking-wide uppercase">
                    C. Capaian Lulusan
                </h2>
                <p class="text-slate-700">
                    Capaian lulusan Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi sebagai berikut:
                </p>
                <ol class="list-decimal pl-6 space-y-1 text-slate-700 text-justify">
                    @foreach (($kurikulum['cpl'] ?? []) as $cpl)
                        <li>{{ $cpl }}</li>
                    @endforeach
                </ol>
            </div>

            {{-- D. IJAZAH DAN SYARAT KELULUSAN --}}
            <div class="space-y-3">
                <h2 class="text-sm sm:text-base font-extrabold text-slate-900 tracking-wide uppercase">
                    D. Ijazah &amp; Syarat Kelulusan
                </h2>
                <p class="text-justify text-slate-700">
                    Mahasiswa yang telah menyelesaikan periode studinya akan menerima gelar <strong>{{ $kurikulum['gelar'] }}</strong> atau yang setara dengan gelar <em>Bachelor of Engineering (B.Eng.)</em>. Untuk dapat meraih gelar tersebut, mahasiswa diwajibkan memenuhi syarat kelulusan di bawah ini:
                </p>
                <ul class="list-disc pl-6 space-y-1 text-slate-700">
                    @foreach (($kurikulum['syarat_kelulusan'] ?? []) as $syarat)
                        <li>{{ $syarat }}</li>
                    @endforeach
                </ul>
                @if (filled($kurikulum['syarat_catatan'] ?? null))
                    <p class="text-justify text-slate-700">
                        {{ $kurikulum['syarat_catatan'] }}
                    </p>
                @endif
            </div>

            {{-- E. KURIKULUM --}}
            <div class="space-y-3">
                <h2 class="text-sm sm:text-base font-extrabold text-slate-900 tracking-wide uppercase">
                    E. Kurikulum
                </h2>
                <p class="text-justify text-slate-700">
                    {{ $kurikulum['kurikulum_ringkas'] }}
                </p>
            </div>

            {{-- F. MATA KULIAH --}}
            <div class="space-y-4">
                <h2 class="text-sm sm:text-base font-extrabold text-slate-900 tracking-wide uppercase">
                    F. Mata Kuliah
                </h2>

                <div class="overflow-x-auto border border-slate-200 rounded-lg">
                    <table class="w-full max-w-2xl text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-slate-900 font-bold border-b border-slate-200">
                                <th scope="col" class="px-3 py-2 w-12 text-center border-r border-slate-200">No</th>
                                <th scope="col" class="px-3 py-2 border-r border-slate-200 uppercase">Mata Kuliah</th>
                                <th scope="col" class="px-3 py-2 w-28 text-center uppercase whitespace-nowrap">Jumlah SKS</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($semesters as $sem)
                                <tr>
                                    <th colspan="3" scope="colgroup" class="px-3 py-2 bg-[#00C4CC] text-slate-900 font-extrabold text-xs uppercase tracking-wide">
                                        {{ $sem['semester'] }}
                                    </th>
                                </tr>
                                @foreach (($sem['mata_kuliah'] ?? []) as $mkIdx => $mk)
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="px-3 py-1.5 text-center text-slate-700 tabular-nums border-r border-slate-200">{{ $mkIdx + 1 }}</td>
                                        <td class="px-3 py-1.5 text-slate-800 border-r border-slate-200">{{ $mk['nama'] }}</td>
                                        <td class="px-3 py-1.5 text-center text-slate-800 tabular-nums">{{ $mk['sks'] }}</td>
                                    </tr>
                                @endforeach
                                <tr class="bg-slate-50/80 font-bold text-slate-900">
                                    <td colspan="2" class="px-3 py-2 text-center border-r border-slate-200">
                                        Jumlah SKS {{ $sem['semester'] }}
                                    </td>
                                    <td class="px-3 py-2 text-center tabular-nums">{{ $sem['total_sks'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if (filled($kurikulum['keterangan_kode'] ?? null))
                    <p class="text-xs text-slate-600">
                        {{ $kurikulum['keterangan_kode'] }}
                    </p>
                @endif
            </div>

        </div>
    </section>

    {{-- Bidang Keahlian Akademik (KurikulumItem CRUD) --}}
    <section class="py-14 bg-slate-100 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <span class="text-blue-700 font-bold uppercase text-xs tracking-wider">Bidang Peminatan &amp; Riset</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-2 font-heading">Bidang Keahlian Akademik</h2>
                <div class="w-16 h-1 bg-amber-500 mx-auto mt-4 rounded-full"></div>
                <p class="text-slate-600 mt-4 leading-relaxed text-sm">
                    Kurikulum didistribusikan ke dalam bidang keahlian utama rekayasa sipil yang memadukan teori fundamental, praktikum laboratorium, dan studi perancangan nyata.
                </p>
            </div>

            @if(($kurikulumItems ?? collect())->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-5">
                    @foreach($kurikulumItems as $item)
                        @php $theme = $item->themeClasses(); @endphp
                        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 hover:shadow-md transition flex flex-col justify-between">
                            <div>
                                <div class="w-12 h-12 rounded-xl {{ $theme['badge'] }} flex items-center justify-center text-xl mb-4">
                                    <i class="{{ $item->ikon ?: 'fa-solid fa-building' }}"></i>
                                </div>
                                <h3 class="text-base font-bold text-slate-900 mb-2">{{ $item->judul }}</h3>
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    {{ $item->deskripsi }}
                                </p>
                            </div>
                            <div class="mt-4 pt-3 border-t border-slate-100 space-y-2">
                                @if(filled($item->keahlian_ringkas))
                                    <div class="text-[11px] {{ $theme['accent'] }} font-semibold flex items-center gap-1">
                                        <i class="fa-solid fa-check text-[10px]"></i> {{ $item->keahlian_ringkas }}
                                    </div>
                                @endif
                                @if($item->lampiran_url)
                                    <a href="{{ $item->lampiran_url }}" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-slate-700 hover:text-blue-700 transition">
                                        <i class="fa-solid fa-file-pdf text-rose-600"></i> Unduh Silabus / RPS
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-2xl p-8 text-center text-sm text-slate-500 border border-slate-200">
                    Belum ada bidang keahlian kurikulum yang ditampilkan saat ini.
                </div>
            @endif
        </div>
    </section>
@endsection
