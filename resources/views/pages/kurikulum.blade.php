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

    {{-- Konten Dokumen Kurikulum (Layout Berurutan A–F seperti Referensi, Tema UNSIL) --}}
    <section class="py-12 md:py-16 bg-slate-50 border-b border-slate-200">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 md:p-10 space-y-8 text-slate-800 text-sm leading-relaxed">

                {{-- A. PROFIL LULUSAN --}}
                <div class="space-y-3">
                    <h2 class="text-sm sm:text-base font-extrabold text-[#0B2A4A] tracking-wide uppercase flex items-center gap-2">
                        <span class="w-1.5 h-5 rounded-full bg-amber-500 inline-block" aria-hidden="true"></span>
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
                <div class="space-y-3 pt-2 border-t border-slate-100">
                    <h2 class="text-sm sm:text-base font-extrabold text-[#0B2A4A] tracking-wide uppercase flex items-center gap-2">
                        <span class="w-1.5 h-5 rounded-full bg-amber-500 inline-block" aria-hidden="true"></span>
                        <span>B. <span class="sr-only">Tujuan Pendidikan (Program Educational Outcomes)</span>TUJUAN PENDIDIKAN (Program Educational Outcomes, PEO)</span>
                    </h2>
                    <p class="text-slate-700">
                        Tujuan Pendidikan Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi adalah agar lulusan:
                    </p>
                    <ol class="space-y-1.5 pl-4 text-slate-700 text-justify">
                        @foreach (($kurikulum['peo'] ?? []) as $idx => $poin)
                            <li class="flex items-start gap-2.5">
                                <span class="font-bold text-[#0B2A4A] min-w-[22px]">{{ $romanNumerals[$idx] ?? ($idx + 1) }}.</span>
                                <span>{{ $poin }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>

                {{-- C. CAPAIAN LULUSAN --}}
                <div class="space-y-3 pt-2 border-t border-slate-100">
                    <h2 class="text-sm sm:text-base font-extrabold text-[#0B2A4A] tracking-wide uppercase flex items-center gap-2">
                        <span class="w-1.5 h-5 rounded-full bg-amber-500 inline-block" aria-hidden="true"></span>
                        C. Capaian Lulusan
                    </h2>
                    <p class="text-slate-700">
                        Capaian lulusan Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi sebagai berikut:
                    </p>
                    <ol class="list-decimal pl-6 space-y-1.5 text-slate-700 text-justify">
                        @foreach (($kurikulum['cpl'] ?? []) as $cpl)
                            <li>{{ $cpl }}</li>
                        @endforeach
                    </ol>
                </div>

                {{-- D. IJAZAH DAN SYARAT KELULUSAN --}}
                <div class="space-y-3 pt-2 border-t border-slate-100">
                    <h2 class="text-sm sm:text-base font-extrabold text-[#0B2A4A] tracking-wide uppercase flex items-center gap-2">
                        <span class="w-1.5 h-5 rounded-full bg-amber-500 inline-block" aria-hidden="true"></span>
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
                <div class="space-y-3 pt-2 border-t border-slate-100">
                    <h2 class="text-sm sm:text-base font-extrabold text-[#0B2A4A] tracking-wide uppercase flex items-center gap-2">
                        <span class="w-1.5 h-5 rounded-full bg-amber-500 inline-block" aria-hidden="true"></span>
                        E. Kurikulum
                    </h2>
                    <p class="text-justify text-slate-700">
                        {{ $kurikulum['kurikulum_ringkas'] }}
                    </p>
                </div>

                {{-- F. MATA KULIAH --}}
                <div class="space-y-4 pt-2 border-t border-slate-100">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <h2 class="text-sm sm:text-base font-extrabold text-[#0B2A4A] tracking-wide uppercase flex items-center gap-2">
                            <span class="w-1.5 h-5 rounded-full bg-amber-500 inline-block" aria-hidden="true"></span>
                            F. Mata Kuliah
                        </h2>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-[#0B2A4A] border border-blue-200 self-start sm:self-auto">
                            Total Wajib {{ collect($semesters)->sum('total_sks') }} SKS &bull; Lulus &ge; 144 SKS
                        </span>
                    </div>

                    <div class="space-y-6">
                        @foreach ($semesters as $sem)
                            <div class="overflow-hidden rounded-xl border border-slate-200 shadow-xs bg-white">
                                <div class="px-4 py-2.5 flex items-center justify-between gap-3"
                                     style="background: linear-gradient(90deg, #0070BA 0%, #0e355c 100%); color: #ffffff;">
                                    <h3 class="text-xs sm:text-sm font-extrabold uppercase tracking-wider inline-flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-amber-400 inline-block" aria-hidden="true"></span>
                                        <span>{{ $sem['semester'] }}</span>
                                    </h3>
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold"
                                          style="background-color: rgba(251, 191, 36, 0.18); color: #fcd34d; border: 1px solid rgba(251, 191, 36, 0.4);">
                                        {{ $sem['total_sks'] }} SKS
                                    </span>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left text-xs sm:text-sm border-collapse">
                                        <thead>
                                            <tr style="background-color: #0B2A4A; color: #ffffff; border-top: 1px solid rgba(255,255,255,0.14);">
                                                <th scope="col" class="px-4 py-3 w-14 text-center font-bold uppercase tracking-wider text-[11px]" style="border-right: 1px solid rgba(255,255,255,0.12);">No</th>
                                                <th scope="col" class="px-4 py-3 font-bold uppercase tracking-wider text-[11px]" style="border-right: 1px solid rgba(255,255,255,0.12);">Mata Kuliah</th>
                                                <th scope="col" class="px-4 py-3 w-40 text-center font-bold uppercase tracking-wider text-[11px] whitespace-nowrap" style="border-right: 1px solid rgba(255,255,255,0.12);">Kode Mata Kuliah</th>
                                                <th scope="col" class="px-4 py-3 w-32 text-center font-bold uppercase tracking-wider text-[11px] whitespace-nowrap">Jumlah SKS</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach (($sem['mata_kuliah'] ?? []) as $mkIdx => $mk)
                                                <tr style="background-color: {{ $mkIdx % 2 === 1 ? '#f8fafc' : '#ffffff' }}; border-bottom: 1px solid #e2e8f0;">
                                                    <td class="px-4 py-2.5 text-center font-semibold text-slate-600 tabular-nums" style="border-right: 1px solid #e2e8f0;">{{ $mkIdx + 1 }}</td>
                                                    <td class="px-4 py-2.5 font-medium text-slate-800" style="border-right: 1px solid #e2e8f0;">{{ $mk['nama'] }}</td>
                                                    <td class="px-4 py-2.5 text-center font-mono text-xs text-slate-600 whitespace-nowrap" style="border-right: 1px solid #e2e8f0;">{{ filled($mk['kode'] ?? null) ? $mk['kode'] : '-' }}</td>
                                                    <td class="px-4 py-2.5 text-center font-bold text-[#0B2A4A] tabular-nums">{{ $mk['sks'] }}</td>
                                                </tr>
                                            @endforeach
                                            <tr style="background-color: #eff6ff; border-top: 1px solid #bfdbfe;">
                                                <td colspan="3" class="px-4 py-2.5 text-right font-extrabold text-[#0B2A4A]" style="border-right: 1px solid #bfdbfe;">
                                                    Jumlah SKS {{ $sem['semester'] }}
                                                </td>
                                                <td class="px-4 py-2.5 text-center font-extrabold text-[#0070BA] tabular-nums">{{ $sem['total_sks'] }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if (filled($kurikulum['keterangan_kode'] ?? null))
                        <p class="text-xs text-slate-600 bg-slate-50 border border-slate-200 rounded-xl px-4 py-3">
                            {{ $kurikulum['keterangan_kode'] }}
                        </p>
                    @endif
                </div>

            </div>
        </div>
    </section>
@endsection
