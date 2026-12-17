@extends('layouts.app')

@section('title', 'Prestasi Mahasiswa | Program Studi S-1 Teknik Sipil FT Universitas Siliwangi')
@section('meta_description', 'Prestasi mahasiswa Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi: juara kompetisi nasional, publikasi jurnal Scopus, dan kegiatan ilmiah.')

@section('content')
    @php
        $prestasis = $prestasis ?? \App\Models\Prestasi::published()->orderByDesc('tahun')->orderByDesc('id')->get();
        $delegasiList = collect(config('prestasi_kompetisi.items', []));
        $delegasiPeriode = (string) config('prestasi_kompetisi.periode', 'Januari - Sekarang');
        $delegasiCabangCounts = $delegasiList->countBy('cabang');
    @endphp

    {{-- Hero --}}
    <section class="bg-[#0B2A4A] text-white py-12 md:py-16 border-b border-blue-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-slate-300 mb-3 font-medium">
                <a href="{{ route('home') }}" class="hover:text-white transition flex items-center gap-1.5">
                    <i class="fa-solid fa-house text-[10px]"></i> Beranda
                </a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-500"></i>
                <a href="{{ route('mahasiswa-alumni') }}" class="hover:text-white transition">Mahasiswa dan Alumni</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-500"></i>
                <span class="text-white">Prestasi Mahasiswa</span>
            </nav>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white mt-1">
                Prestasi Mahasiswa
            </h1>
        </div>
    </section>

    {{-- Konten Utama Tema UNSIL (Clean White Canvas, Aksen Navy #0B2A4A & Biru UNSIL #0070BA) --}}
    <section class="py-12 lg:py-16 bg-white min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Filter Kategori --}}
            <div class="flex flex-wrap items-center gap-2 mb-10 pb-6 border-b border-slate-100">
                <span class="text-xs font-semibold text-slate-500 mr-1">Filter:</span>
                <button type="button" onclick="filterPrestasi('all')" class="filter-btn active-filter px-4 py-2 rounded-full text-xs font-semibold transition shadow-sm bg-[#0070BA] text-white" data-cat="all">
                    Semua
                </button>
                <button type="button" onclick="filterPrestasi('lomba')" class="filter-btn px-4 py-2 rounded-full text-xs font-medium transition bg-slate-50 text-slate-600 hover:bg-slate-100 border border-slate-200" data-cat="lomba">
                    Kompetisi
                </button>
                <button type="button" onclick="filterPrestasi('publikasi')" class="filter-btn px-4 py-2 rounded-full text-xs font-medium transition bg-slate-50 text-slate-600 hover:bg-slate-100 border border-slate-200" data-cat="publikasi">
                    Publikasi &amp; Riset
                </button>
                @if($prestasis->where('kategori', 'jembatan')->isNotEmpty())
                    <button type="button" onclick="filterPrestasi('jembatan')" class="filter-btn px-4 py-2 rounded-full text-xs font-medium transition bg-slate-50 text-slate-600 hover:bg-slate-100 border border-slate-200" data-cat="jembatan">
                        Rancang Jembatan
                    </button>
                @endif
            </div>

            @if($prestasis->isNotEmpty())
                <div class="divide-y divide-slate-200/80">
                    @foreach($prestasis as $item)
                        @php
                            $metaText = $item->label_meta ?: collect([$item->tingkat, $item->tahun])->filter()->implode(' • ');
                            $fotoUrl = $item->foto_url;
                            if (!empty($fotoUrl)) {
                                $fotoRelPath = ltrim((string) parse_url($fotoUrl, PHP_URL_PATH), '/');
                                if ($fotoRelPath !== '' && is_file(public_path($fotoRelPath))) {
                                    $fotoUrl .= '?v=' . filemtime(public_path($fotoRelPath));
                                }
                            }
                            $isExternalLink = !empty($item->link_url) && str_starts_with((string) $item->link_url, 'http');
                            $sourceHost = $isExternalLink ? preg_replace('/^www\./', '', (string) parse_url($item->link_url, PHP_URL_HOST)) : null;
                            $sourceName = match (true) {
                                str_contains((string) $sourceHost, 'radartasik.id') => 'Radar Tasik',
                                str_contains((string) $sourceHost, 'kabartasikmalaya.pikiran-rakyat.com') => 'Kabar Tasikmalaya',
                                str_contains((string) $sourceHost, 'unsil.ac.id') => 'Website UNSIL',
                                str_contains((string) $sourceHost, 'instagram.com') => 'Instagram @sipilunsil',
                                default => $sourceHost,
                            };
                            $isPosterFoto = str_contains((string) $item->foto, 'kaleidoskop');
                        @endphp
                        <article class="prestasi-card py-12 lg:py-16 first:pt-0 reveal group" data-category="{{ $item->kategori }}">
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-start">
                                <div class="lg:col-span-7 flex flex-col items-start">
                                    @if(!empty($metaText))
                                        <span class="text-xs font-semibold uppercase tracking-wider text-[#0070BA] mb-2">
                                            {{ $metaText }}
                                        </span>
                                    @endif
                                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 font-heading leading-tight mb-4">
                                        {{ $item->judul }}
                                    </h2>
                                    @if(!empty($item->mahasiswa) || !empty($item->penyelenggara))
                                        <p class="text-xs sm:text-sm font-medium text-slate-500 {{ !empty($item->deskripsi) ? 'mb-3' : 'mb-6' }}">
                                            {{ collect([$item->mahasiswa, $item->penyelenggara])->filter()->implode(' • ') }}
                                        </p>
                                    @endif
                                    @if(!empty($item->deskripsi))
                                        <p class="text-slate-600 text-sm sm:text-base leading-relaxed mb-6 text-justify sm:text-left">
                                            {{ $item->deskripsi }}
                                        </p>
                                    @endif
                                    @if(!empty($item->link_url))
                                        <div class="flex flex-wrap sm:flex-nowrap items-center gap-2.5 sm:gap-3 w-full">
                                            <a href="{{ $item->link_url }}"
                                               @if($isExternalLink) target="_blank" rel="noopener noreferrer" @endif
                                               class="inline-flex items-center justify-center gap-2 bg-[#0070BA] hover:bg-[#005a96] text-white font-semibold px-6 py-3 rounded-full text-sm shadow-sm hover:shadow transition shrink-0 whitespace-nowrap">
                                                <span>{{ $isExternalLink && !empty($sourceName) ? 'Baca di ' . $sourceName : 'Selengkapnya' }}</span>
                                                @if($isExternalLink)
                                                    <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                                                @endif
                                            </a>
                                            @if($isExternalLink && !empty($sourceName))
                                                <a href="{{ $item->link_url }}" target="_blank" rel="noopener noreferrer"
                                                   class="inline-flex items-center gap-1.5 min-w-0 max-w-full text-xs font-medium text-slate-600 hover:text-[#0070BA] bg-slate-100 hover:bg-blue-50 px-3.5 py-2 rounded-full border border-slate-200 transition">
                                                    <i class="fa-solid fa-newspaper text-[#0070BA] shrink-0"></i>
                                                    <span class="truncate" title="Sumber: {{ $sourceName }} ({{ $sourceHost }})">Sumber: <strong class="text-slate-800">{{ $sourceName }}</strong> ({{ $sourceHost }})</span>
                                                </a>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                                <div class="lg:col-span-5 order-first lg:order-last">
                                    <div class="w-full {{ $isPosterFoto ? '' : 'aspect-[4/3] bg-slate-100' }} rounded-[28px] overflow-hidden shadow-sm">
                                        @if(!empty($fotoUrl))
                                            <img loading="lazy" src="{{ $fotoUrl }}" alt="{{ $item->judul }}" class="{{ $isPosterFoto ? 'w-full h-auto block group-hover:scale-[1.02]' : 'w-full h-full object-cover object-[center_65%] group-hover:scale-105' }} transition-transform duration-500">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-[#0B2A4A] to-[#133E6C]">
                                                <i class="fa-solid fa-trophy text-5xl text-amber-400/50" aria-hidden="true"></i>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="bg-slate-50 rounded-2xl border border-slate-200 p-10 text-center text-slate-500 text-sm">
                    <i class="fa-solid fa-trophy text-2xl text-slate-300 mb-2 block" aria-hidden="true"></i>
                    Belum ada data prestasi mahasiswa yang ditampilkan.
                </div>
            @endif

            @if($delegasiList->isNotEmpty())
                <div id="delegasi-kompetisi-section" class="prestasi-card mt-14 pt-12 border-t border-slate-200" data-category="lomba">
                    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-6">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-[#0070BA]">
                                Partisipasi &amp; Delegasi Kompetisi • {{ $delegasiPeriode }}
                            </span>
                            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B2A4A] font-heading mt-1">
                                Daftar Delegasi Lomba Mahasiswa
                            </h2>
                        </div>

                        <div class="w-full lg:w-80">
                            <label for="delegasi-search" class="sr-only">Cari nama mahasiswa, NPM, tim, atau penyelenggara</label>
                            <div class="relative">
                                <i class="fa-solid fa-magnifying-glass text-xs text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                                <input id="delegasi-search"
                                       type="search"
                                       placeholder="Cari nama, NPM, tim, penyelenggara..."
                                       class="w-full rounded-xl border border-slate-200 bg-slate-50 pl-9 pr-4 py-2 text-xs text-slate-700 placeholder:text-slate-400 focus:bg-white focus:border-[#0070BA] focus:outline-none">
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 mb-6">
                        <button type="button"
                                onclick="filterDelegasi('all')"
                                data-delegasi-cat="all"
                                class="delegasi-filter-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#0B2A4A] text-white transition">
                            Semua ({{ $delegasiList->count() }})
                        </button>
                        @foreach($delegasiCabangCounts as $cabang => $total)
                            <button type="button"
                                    onclick="filterDelegasi('{{ $cabang }}')"
                                    data-delegasi-cat="{{ $cabang }}"
                                    class="delegasi-filter-btn px-3.5 py-1.5 rounded-full text-xs font-medium bg-slate-50 text-slate-600 hover:bg-slate-100 border border-slate-200 transition">
                                {{ $cabang }} ({{ $total }})
                            </button>
                        @endforeach
                    </div>

                    <div class="rounded-2xl border border-slate-200 overflow-hidden bg-white shadow-sm">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200 text-xs sm:text-[13px]">
                                <thead class="bg-[#0B2A4A] text-white">
                                    <tr>
                                        <th scope="col" class="px-4 py-3 text-center font-semibold w-12">No</th>
                                        <th scope="col" class="px-4 py-3 text-left font-semibold whitespace-nowrap">Cabang Lomba</th>
                                        <th scope="col" class="px-4 py-3 text-left font-semibold min-w-[280px]">Anggota &amp; NPM</th>
                                        <th scope="col" class="px-4 py-3 text-left font-semibold whitespace-nowrap">Nama Tim</th>
                                        <th scope="col" class="px-4 py-3 text-left font-semibold min-w-[200px]">Penyelenggara</th>
                                        <th scope="col" class="px-4 py-3 text-center font-semibold whitespace-nowrap">Skala</th>
                                    </tr>
                                </thead>
                                <tbody id="delegasi-table-body" class="divide-y divide-slate-100">
                                    @foreach($delegasiList as $row)
                                        @php
                                            $searchBlob = mb_strtolower(
                                                $row['cabang'] . ' '
                                                . $row['tim'] . ' '
                                                . $row['penyelenggara'] . ' '
                                                . $row['skala'] . ' '
                                                . collect($row['anggota'])->map(fn (array $a): string => $a['nama'] . ' ' . $a['npm'])->implode(' ')
                                            );
                                            $isNasional = mb_strtolower($row['skala']) === 'nasional';
                                        @endphp
                                        <tr class="delegasi-row hover:bg-slate-50/80 transition align-top"
                                            data-cabang="{{ $row['cabang'] }}"
                                            data-search="{{ $searchBlob }}">
                                            <td class="px-4 py-3 text-center font-semibold text-slate-500 tabular-nums">{{ $row['no'] }}</td>
                                            <td class="px-4 py-3 font-semibold text-[#0B2A4A] whitespace-nowrap">{{ $row['cabang'] }}</td>
                                            <td class="px-4 py-3">
                                                <ul class="space-y-1">
                                                    @foreach($row['anggota'] as $member)
                                                        <li class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-0.5">
                                                            <span class="font-medium text-slate-800">{{ $member['nama'] }}</span>
                                                            <span class="text-[11px] font-mono text-slate-500 tabular-nums">{{ $member['npm'] }}</span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </td>
                                            <td class="px-4 py-3 font-medium text-slate-700 whitespace-nowrap">{{ $row['tim'] }}</td>
                                            <td class="px-4 py-3 text-slate-600">{{ $row['penyelenggara'] }}</td>
                                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $isNasional ? 'bg-blue-50 text-[#0070BA]' : 'bg-amber-50 text-amber-800' }}">
                                                    {{ $row['skala'] }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div id="delegasi-empty" class="hidden px-6 py-8 text-center text-xs text-slate-500 bg-slate-50 border-t border-slate-100">
                            Tidak ada delegasi lomba yang cocok dengan pencarian Anda.
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    @push('scripts')
    <script>
        let activeDelegasiCabang = 'all';

        function applyDelegasiFilters() {
            const rows = document.querySelectorAll('.delegasi-row');
            const emptyState = document.getElementById('delegasi-empty');
            const query = (document.getElementById('delegasi-search')?.value || '').trim().toLowerCase();
            let visibleCount = 0;

            rows.forEach(row => {
                const matchCabang = activeDelegasiCabang === 'all' || row.getAttribute('data-cabang') === activeDelegasiCabang;
                const matchSearch = query === '' || (row.getAttribute('data-search') || '').includes(query);
                const visible = matchCabang && matchSearch;
                row.classList.toggle('hidden', !visible);
                if (visible) {
                    visibleCount++;
                }
            });

            if (emptyState) {
                emptyState.classList.toggle('hidden', visibleCount > 0);
            }
        }

        function filterDelegasi(cabang) {
            activeDelegasiCabang = cabang;
            document.querySelectorAll('.delegasi-filter-btn').forEach(btn => {
                if (btn.getAttribute('data-delegasi-cat') === cabang) {
                    btn.className = 'delegasi-filter-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#0B2A4A] text-white transition';
                } else {
                    btn.className = 'delegasi-filter-btn px-3.5 py-1.5 rounded-full text-xs font-medium bg-slate-50 text-slate-600 hover:bg-slate-100 border border-slate-200 transition';
                }
            });
            applyDelegasiFilters();
        }

        document.getElementById('delegasi-search')?.addEventListener('input', applyDelegasiFilters);

        function filterPrestasi(category) {
            const cards = document.querySelectorAll('.prestasi-card');
            const buttons = document.querySelectorAll('.filter-btn');

            buttons.forEach(btn => {
                if (btn.getAttribute('data-cat') === category) {
                    btn.className = 'filter-btn active-filter px-4 py-2 rounded-full text-xs font-semibold transition shadow-sm bg-[#0070BA] text-white';
                } else {
                    btn.className = 'filter-btn px-4 py-2 rounded-full text-xs font-medium transition bg-slate-50 text-slate-600 hover:bg-slate-100 border border-slate-200';
                }
            });

            cards.forEach(card => {
                if (category === 'all' || card.getAttribute('data-category') === category) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });
        }
    </script>
    @endpush
@endsection
