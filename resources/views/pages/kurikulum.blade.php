@extends('layouts.app')

@section('title', 'Kurikulum | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Profil Lulusan, Tujuan Pendidikan (PEO), Capaian Lulusan (CPL), Syarat Kelulusan, Sebaran Mata Kuliah Semester I–VIII, dan Bidang Keahlian Program Studi S-1 Teknik Sipil FT Universitas Siliwangi.')

@section('content')
@php
    $setting = $setting ?? \App\Models\SiteSetting::current();
    $kurikulum = $setting->resolvedKurikulumDetail();
    $semesters = $kurikulum['semester_list'] ?? [];
    $totalSksWajib = collect($semesters)->sum('total_sks');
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

    {{-- Ringkasan Akademik: Profil Lulusan, PEO, CPL, Ijazah & Syarat Kelulusan --}}
    <section class="py-12 md:py-16 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            {{-- Quick Stats --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Masa Studi Normal</p>
                    <p class="text-2xl font-extrabold text-[#0B2A4A] mt-1 font-heading">8 Semester</p>
                    <p class="text-xs text-slate-600 mt-1">Semester I–VI wajib, VI–VIII peminatan</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Beban Studi Minimal</p>
                    <p class="text-2xl font-extrabold text-[#0070BA] mt-1 font-heading">144 SKS</p>
                    <p class="text-xs text-slate-600 mt-1">{{ $totalSksWajib }} SKS inti + mata kuliah pilihan</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Kualifikasi Nasional</p>
                    <p class="text-2xl font-extrabold text-[#0B2A4A] mt-1 font-heading">KKNI Level 6</p>
                    <p class="text-xs text-slate-600 mt-1">5 Profil Lulusan &amp; 10 Capaian Lulusan</p>
                </div>
                <div class="rounded-2xl border border-amber-200 bg-amber-50/70 p-5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-amber-800">Gelar Lulusan</p>
                    <p class="text-xl sm:text-2xl font-extrabold text-amber-900 mt-1 font-heading">{{ $kurikulum['gelar'] }}</p>
                    <p class="text-xs text-amber-800/90 mt-1">Lulus KKN, Kerja Praktik &amp; Tugas Akhir</p>
                </div>
            </div>

            {{-- A. Profil Lulusan --}}
            <div>
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-[#0070BA]">Bagian A • KKNI Level 6</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B2A4A] font-heading mt-1">Profil Lulusan</h2>
                    </div>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-6">
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/80 p-5 text-sm text-slate-700 leading-relaxed">
                        {{ $kurikulum['profil_intro'] }}
                    </div>
                    <div class="rounded-2xl border border-blue-200/80 bg-blue-50/60 p-5 text-sm text-slate-700 leading-relaxed">
                        {{ $kurikulum['profil_kkni'] }}
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                    @foreach (($kurikulum['profil_lulusan'] ?? []) as $index => $profil)
                        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs hover:border-blue-300 transition">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-[#0B2A4A] text-amber-400 text-xs font-extrabold mb-3">
                                {{ $index + 1 }}
                            </span>
                            <h3 class="text-sm font-bold text-[#0B2A4A] font-heading">{{ $profil['peran'] ?? '' }}</h3>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">{{ $profil['deskripsi'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- B. Tujuan Pendidikan (PEO) & D. Syarat Kelulusan --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-6 sm:p-7">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#0070BA]">Bagian B • PEO</span>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-[#0B2A4A] font-heading mt-1 mb-4">
                        Tujuan Pendidikan (Program Educational Outcomes)
                    </h2>
                    <ol class="space-y-3">
                        @foreach (($kurikulum['peo'] ?? []) as $idx => $poin)
                            <li class="flex items-start gap-3 text-sm text-slate-700 leading-relaxed bg-white rounded-xl p-4 border border-slate-200/80">
                                <span class="w-6 h-6 rounded-full bg-blue-100 text-[#0B2A4A] text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">
                                    {{ $idx + 1 }}
                                </span>
                                <span>{{ $poin }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-6 sm:p-7 flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-[#0070BA]">Bagian D • Kelulusan</span>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-[#0B2A4A] font-heading mt-1 mb-2">
                            Ijazah &amp; Syarat Kelulusan
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 mb-4">
                            Lulusan Program Studi S-1 Teknik Sipil memperoleh gelar <strong class="text-[#0B2A4A]">{{ $kurikulum['gelar'] }}</strong> setelah memenuhi ketentuan berikut:
                        </p>
                        <ul class="space-y-2.5">
                            @foreach (($kurikulum['syarat_kelulusan'] ?? []) as $syarat)
                                <li class="flex items-start gap-2.5 text-sm text-slate-700 bg-white rounded-xl px-4 py-3 border border-slate-200/80">
                                    <i class="fa-solid fa-circle-check text-emerald-600 mt-0.5 shrink-0" aria-hidden="true"></i>
                                    <span>{{ $syarat }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @if (filled($kurikulum['syarat_catatan'] ?? null))
                        <p class="text-xs text-slate-600 mt-4 pt-4 border-t border-slate-200 leading-relaxed">
                            {{ $kurikulum['syarat_catatan'] }}
                        </p>
                    @endif
                </div>
            </div>

            {{-- C. Capaian Pembelajaran Lulusan (CPL) --}}
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-[#0070BA]">Bagian C • Kompetensi Utama</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B2A4A] font-heading mt-1 mb-5">
                    Capaian Lulusan
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                    @foreach (($kurikulum['cpl'] ?? []) as $idx => $cpl)
                        <div class="flex items-start gap-3.5 rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                            <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-lg bg-[#0B2A4A] text-amber-400 text-[11px] font-extrabold shrink-0">
                                CPL {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">{{ $cpl }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- E & F. Struktur Kurikulum & Sebaran Mata Kuliah Semester I-VIII --}}
    <section class="py-12 md:py-16 bg-slate-50 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
                <div class="max-w-3xl">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#0070BA]">Bagian E &amp; F • Struktur 8 Semester</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B2A4A] font-heading mt-1">
                        Struktur Kurikulum &amp; Daftar Mata Kuliah
                    </h2>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                        {{ $kurikulum['kurikulum_ringkas'] }}
                    </p>
                </div>
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-[#0B2A4A] self-start lg:self-auto shrink-0">
                    <i class="fa-solid fa-layer-group text-[#0070BA]" aria-hidden="true"></i>
                    <span>Total Wajib: {{ $totalSksWajib }} SKS (Lulus &ge; 144 SKS)</span>
                </div>
            </div>

            {{-- Filter Tabs Semester --}}
            <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter semester kurikulum">
                <button type="button"
                        onclick="filterKurikulumSemester('all', this)"
                        class="kurikulum-sem-tab px-3.5 py-2 rounded-xl text-xs font-bold bg-[#0B2A4A] text-white transition cursor-pointer">
                    Semua Semester
                </button>
                @foreach ($semesters as $idx => $sem)
                    <button type="button"
                            onclick="filterKurikulumSemester('sem-{{ $idx }}', this)"
                            class="kurikulum-sem-tab px-3.5 py-2 rounded-xl text-xs font-bold bg-white text-slate-700 border border-slate-200 hover:border-[#0070BA] hover:text-[#0070BA] transition cursor-pointer">
                        {{ $sem['semester'] }} ({{ $sem['total_sks'] }} SKS)
                    </button>
                @endforeach
            </div>

            {{-- Tabel Semester --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @foreach ($semesters as $idx => $sem)
                    <div data-semester-card="sem-{{ $idx }}"
                         class="kurikulum-semester-card bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden flex flex-col justify-between {{ $loop->last && count($semesters) % 2 === 1 ? 'lg:col-span-2' : '' }}">
                        <div>
                            <div class="px-5 py-4 bg-[#0B2A4A] text-white flex items-center justify-between gap-3">
                                <h3 class="text-base font-bold font-heading">{{ $sem['semester'] }}</h3>
                                <span class="px-2.5 py-1 rounded-full bg-amber-400 text-[#0B2A4A] text-[11px] font-extrabold">
                                    {{ $sem['total_sks'] }} SKS
                                </span>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-xs">
                                    <thead class="bg-slate-50 text-slate-600 uppercase text-[10px] tracking-wider border-b border-slate-200">
                                        <tr>
                                            <th scope="col" class="px-4 py-2.5 w-12 text-center">No</th>
                                            <th scope="col" class="px-4 py-2.5">Mata Kuliah</th>
                                            <th scope="col" class="px-4 py-2.5 w-20 text-center">SKS</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach (($sem['mata_kuliah'] ?? []) as $mkIdx => $mk)
                                            <tr class="hover:bg-blue-50/40 transition">
                                                <td class="px-4 py-2.5 text-center font-semibold text-slate-500 tabular-nums">{{ $mkIdx + 1 }}</td>
                                                <td class="px-4 py-2.5 font-medium text-slate-800">{{ $mk['nama'] }}</td>
                                                <td class="px-4 py-2.5 text-center font-bold text-[#0B2A4A] tabular-nums">{{ $mk['sks'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-between text-xs font-bold text-[#0B2A4A]">
                            <span>Jumlah SKS {{ $sem['semester'] }}</span>
                            <span>{{ $sem['total_sks'] }} SKS</span>
                        </div>
                    </div>
                @endforeach
            </div>

            @if (filled($kurikulum['keterangan_kode'] ?? null))
                <p class="text-xs text-slate-600 bg-white rounded-xl border border-slate-200 px-4 py-3">
                    {{ $kurikulum['keterangan_kode'] }}
                </p>
            @endif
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

    <script>
        function filterKurikulumSemester(key, button) {
            document.querySelectorAll('.kurikulum-semester-card').forEach(function (card) {
                card.style.display = (key === 'all' || card.dataset.semesterCard === key) ? '' : 'none';
            });

            document.querySelectorAll('.kurikulum-sem-tab').forEach(function (tab) {
                const active = tab === button;
                tab.classList.toggle('bg-[#0B2A4A]', active);
                tab.classList.toggle('text-white', active);
                tab.classList.toggle('bg-white', !active);
                tab.classList.toggle('text-slate-700', !active);
                tab.classList.toggle('border', !active);
                tab.classList.toggle('border-slate-200', !active);
            });
        }
    </script>
@endsection
