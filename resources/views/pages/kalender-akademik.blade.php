@extends('layouts.app')

@section('title', 'Kalender Akademik | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Unduh dokumen resmi Kalender Akademik Universitas Siliwangi (TA 2016/2017 sampai 2026/2027) dan Peraturan Rektor Nomor 8 Tahun 2026 tentang Pedoman Akademik UNSIL.')

@section('content')
@php
    $calendarDocuments = [
        [
            'tahun' => '2026/2027',
            'judul' => 'Kalender Akademik UNSIL TA 2026/2027',
            'nomor' => 'Keputusan Rektor Nomor 964/UN58/P/2026 (28 April 2026)',
            'pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2026-2027.pdf',
            'poster' => 'documents/kalender-akademik/poster-kalender-akademik-2026-2027.png',
            'active' => true,
        ],
        [
            'tahun' => '2025/2026',
            'judul' => 'Kalender Akademik UNSIL TA 2025/2026',
            'nomor' => 'Keputusan Rektor Nomor 686 Tahun 2025',
            'pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2025-2026.pdf',
            'poster' => 'documents/kalender-akademik/poster-kalender-akademik-2025-2026.png',
            'active' => false,
        ],
        [
            'tahun' => '2024/2025',
            'judul' => 'Kalender Akademik UNSIL TA 2024/2025',
            'nomor' => 'Surat Pengantar & SK Kalender Akademik TA 2024/2025',
            'pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2024-2025.pdf',
            'poster' => null,
            'active' => false,
        ],
        [
            'tahun' => '2023/2024',
            'judul' => 'Kalender Akademik UNSIL TA 2023/2024',
            'nomor' => 'SK Rektor tentang Kalender Akademik TA 2023/2024',
            'pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2023-2024.pdf',
            'poster' => null,
            'active' => false,
        ],
        [
            'tahun' => '2022/2023',
            'judul' => 'Kalender Akademik UNSIL TA 2022/2023',
            'nomor' => 'Dokumen Kalender Akademik TA 2022/2023',
            'pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2022-2023.pdf',
            'poster' => null,
            'active' => false,
        ],
        [
            'tahun' => '2021/2022',
            'judul' => 'Kalender Akademik UNSIL TA 2021/2022',
            'nomor' => 'Dokumen Kalender Akademik TA 2021/2022',
            'pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2021-2022.pdf',
            'poster' => null,
            'active' => false,
        ],
        [
            'tahun' => '2020/2021',
            'judul' => 'Kalender Akademik UNSIL TA 2020/2021',
            'nomor' => 'Dokumen Kalender Akademik TA 2020/2021',
            'pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2020-2021.pdf',
            'poster' => null,
            'active' => false,
        ],
        [
            'tahun' => '2019/2020',
            'judul' => 'Kalender Akademik UNSIL TA 2019/2020',
            'nomor' => 'SK Kalender Akademik TA 2019/2020',
            'pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2019-2020.pdf',
            'poster' => null,
            'active' => false,
        ],
        [
            'tahun' => '2018/2019',
            'judul' => 'Kalender Akademik UNSIL TA 2018/2019',
            'nomor' => 'SK Kalender Akademik TA 2018/2019',
            'pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2018-2019.pdf',
            'poster' => null,
            'active' => false,
        ],
        [
            'tahun' => '2017/2018',
            'judul' => 'Kalender Akademik UNSIL TA 2017/2018',
            'nomor' => 'SK Kalender Akademik TA 2017/2018',
            'pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2017-2018.pdf',
            'poster' => null,
            'active' => false,
        ],
        [
            'tahun' => '2016/2017',
            'judul' => 'Kalender Akademik UNSIL TA 2016/2017',
            'nomor' => 'SK Kalender Akademik TA 2016/2017',
            'pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2016-2017.pdf',
            'poster' => null,
            'active' => false,
        ],
    ];

    $pedomanDocuments = [
        [
            'judul' => 'Peraturan Rektor UNSIL Nomor 8 Tahun 2026 tentang Pedoman Akademik di Universitas Siliwangi',
            'keterangan' => 'Ditetapkan 11 September 2026 (69 halaman, 22 Bab, 140 Pasal). Menggantikan Peraturan Rektor Nomor 7 dan Nomor 8 Tahun 2023.',
            'pdf' => 'documents/pedoman-akademik/peraturan-rektor-8-tahun-2026-pedoman-akademik-unsil.pdf',
            'status' => 'Berlaku',
        ],
    ];
@endphp

    {{-- Header --}}
    <section class="bg-[#0B2A4A] text-white py-12 md:py-16 border-b border-blue-950">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition">
                    <i class="fa-solid fa-house text-[10px]"></i> Beranda
                </a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('akademik') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Akademik</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">Kalender Akademik</span>
            </nav>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white">
                Kalender Akademik
            </h1>
            <p class="text-slate-300 text-sm mt-2.5 max-w-2xl leading-relaxed">
                Dokumen resmi Kalender Akademik dan Pedoman Akademik Universitas Siliwangi yang dapat dibuka atau diunduh langsung dalam format PDF.
            </p>
        </div>
    </section>

    <section class="py-10 md:py-14 bg-slate-50 min-h-[60vh]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                {{-- Konten Utama (9/12) --}}
                <div class="lg:col-span-9 space-y-6">

                    {{-- Panel Kalender Akademik --}}
                    <div id="panel-kalender" class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                        <div class="px-5 sm:px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div>
                                <h2 class="text-base sm:text-lg font-bold text-[#0B2A4A] font-heading">
                                    Dokumen Kalender Akademik
                                </h2>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Tahun akademik aktif di bagian atas, gunakan filter untuk arsip tahun sebelumnya.
                                </p>
                            </div>
                            <div class="shrink-0">
                                <label for="calendar-year-filter" class="sr-only">Filter Tahun Akademik</label>
                                <select id="calendar-year-filter"
                                        onchange="filterCalendarYear(this.value)"
                                        class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-semibold text-[#0B2A4A] focus:outline-none focus:border-[#0070BA] focus:ring-2 focus:ring-blue-100 transition">
                                    <option value="recent" selected>3 Tahun Terbaru (2024 - 2027)</option>
                                    <option value="all">Semua Tahun (2016 - 2027)</option>
                                    @foreach ($calendarDocuments as $doc)
                                        <option value="{{ $doc['tahun'] }}">TA {{ $doc['tahun'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="divide-y divide-slate-200" id="calendar-doc-list">
                            @foreach ($calendarDocuments as $doc)
                                @php
                                    $filePath = public_path($doc['pdf']);
                                    $sizeLabel = is_file($filePath) ? number_format(filesize($filePath) / 1048576, 1) . ' MB' : 'PDF';
                                    $isArchive = $loop->index >= 3;
                                @endphp
                                <div data-tahun="{{ $doc['tahun'] }}"
                                     data-archive="{{ $isArchive ? '1' : '0' }}"
                                     class="calendar-doc-row px-5 sm:px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 {{ $doc['active'] ? 'bg-blue-50/40' : 'hover:bg-slate-50/80' }} {{ $isArchive ? 'hidden' : '' }} transition-colors">
                                    <div class="min-w-0 space-y-0.5">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="text-sm font-bold text-[#0B2A4A] tabular-nums">
                                                {{ $doc['judul'] }}
                                            </span>
                                            @if ($doc['active'])
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-100 text-amber-900">
                                                    Berlaku
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-slate-600">
                                            {{ $doc['nomor'] }} &middot; PDF ({{ $sizeLabel }})
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-2 shrink-0">
                                        @if ($doc['poster'])
                                            <button type="button"
                                                    onclick="openPosterModal('{{ asset($doc['poster']) }}', 'Poster {{ $doc['judul'] }}')"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-slate-700 hover:border-[#0070BA] hover:text-[#0070BA] text-xs font-semibold transition">
                                                <i class="fa-regular fa-image"></i>
                                                <span>Infografis</span>
                                            </button>
                                        @endif
                                        <a href="{{ asset($doc['pdf']) }}"
                                           download
                                           class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg {{ $doc['active'] ? 'bg-[#0B2A4A] text-white hover:bg-[#123d69]' : 'border border-slate-300 bg-white text-[#0B2A4A] hover:bg-[#0B2A4A] hover:text-white hover:border-[#0B2A4A]' }} text-xs font-semibold transition">
                                            <i class="fa-solid fa-download text-[11px]"></i>
                                            <span>Unduh PDF</span>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div id="calendar-archive-toggle-wrap" class="px-5 sm:px-6 py-3 border-t border-slate-200 bg-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <button type="button"
                                    id="calendar-archive-toggle-btn"
                                    onclick="toggleCalendarArchive()"
                                    class="inline-flex items-center gap-2 text-xs font-semibold text-[#0070BA] hover:text-[#0B2A4A] transition">
                                <i class="fa-solid fa-chevron-down text-[10px]"></i>
                                <span>Tampilkan Arsip TA 2016/2017 - 2023/2024 (8 SK)</span>
                            </button>
                            <span class="text-[11px] text-slate-500">
                                *) Konten diperbarui sesuai ketetapan resmi UNSIL.
                            </span>
                        </div>
                    </div>

                    {{-- Panel Pedoman Akademik --}}
                    <div id="panel-pedoman" class="hidden bg-white rounded-xl border border-slate-200 overflow-hidden">
                        <div class="px-5 sm:px-6 py-4 border-b border-slate-200">
                            <h2 class="text-base sm:text-lg font-bold text-[#0B2A4A] font-heading">
                                Dokumen Pedoman Akademik
                            </h2>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Peraturan Rektor Universitas Siliwangi sebagai acuan penyelenggaraan pendidikan.
                            </p>
                        </div>

                        <div class="divide-y divide-slate-200">
                            @foreach ($pedomanDocuments as $pedoman)
                                @php
                                    $pedomanPath = public_path($pedoman['pdf']);
                                    $pedomanSize = is_file($pedomanPath) ? number_format(filesize($pedomanPath) / 1048576, 1) . ' MB' : 'PDF';
                                @endphp
                                <div class="px-5 sm:px-6 py-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-blue-50/40">
                                    <div class="space-y-1 max-w-2xl">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-100 text-amber-900">
                                            {{ $pedoman['status'] }}
                                        </span>
                                        <h3 class="text-sm sm:text-base font-bold text-[#0B2A4A] leading-snug">
                                            {{ $pedoman['judul'] }}
                                        </h3>
                                        <p class="text-xs text-slate-600 leading-relaxed">
                                            {{ $pedoman['keterangan'] }}
                                        </p>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                                        <a href="{{ asset($pedoman['pdf']) }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 hover:border-[#0070BA] hover:text-[#0070BA] text-xs font-semibold transition">
                                            <i class="fa-regular fa-eye"></i>
                                            <span>Lihat PDF</span>
                                        </a>
                                        <a href="{{ asset($pedoman['pdf']) }}"
                                           download
                                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#0B2A4A] text-white hover:bg-[#123d69] text-xs font-semibold transition">
                                            <i class="fa-solid fa-download text-[11px]"></i>
                                            <span>Unduh ({{ $pedomanSize }})</span>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="px-5 sm:px-6 py-3 bg-slate-50 border-t border-slate-200 text-xs text-slate-500">
                            Sumber resmi: Biro Akademik, Kemahasiswaan, Perencanaan dan Kerja Sama (BAKPK) Universitas Siliwangi.
                        </div>
                    </div>
                </div>

                {{-- Sidebar Menu Akademik (3/12) --}}
                <aside class="lg:col-span-3 bg-white rounded-xl border border-slate-200 overflow-hidden lg:sticky lg:top-24">
                    <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/70">
                        <h2 class="text-xs font-bold tracking-wider uppercase text-slate-600">Akademik</h2>
                    </div>
                    <nav class="divide-y divide-slate-100" aria-label="Menu dokumen akademik">
                        <button type="button"
                                id="tab-btn-kalender"
                                onclick="switchAcademicDoc('kalender')"
                                class="w-full px-5 py-3 text-left text-xs sm:text-sm font-semibold text-[#0B2A4A] bg-blue-50/70 border-l-4 border-[#0070BA] flex items-center justify-between transition">
                            <span>Kalender Akademik</span>
                            <i class="fa-solid fa-chevron-right text-[10px] text-[#0070BA]"></i>
                        </button>
                        <button type="button"
                                id="tab-btn-pedoman"
                                onclick="switchAcademicDoc('pedoman')"
                                class="w-full px-5 py-3 text-left text-xs sm:text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-[#0B2A4A] border-l-4 border-transparent flex items-center justify-between transition">
                            <span>Pedoman Akademik</span>
                            <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
                        </button>
                    </nav>
                </aside>

            </div>
        </div>
    </section>

    {{-- Modal Pratinjau Infografis --}}
    <div id="kalender-poster-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/85 p-4" onclick="closePosterModal(event)">
        <div class="relative max-w-3xl w-full bg-white rounded-2xl overflow-hidden shadow-2xl border border-slate-200" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-100 bg-slate-50">
                <h3 id="kalender-poster-modal-title" class="text-xs sm:text-sm font-bold text-[#0B2A4A] font-heading pr-4">Infografis Kalender Akademik</h3>
                <button type="button" onclick="closePosterModal()" aria-label="Tutup pratinjau infografis"
                        class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-600 hover:text-slate-900 hover:bg-slate-100 flex items-center justify-center transition shrink-0">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
            <div class="bg-slate-900 flex items-center justify-center max-h-[82vh] overflow-auto p-2">
                <img id="kalender-poster-modal-img" src="" alt="" class="max-h-[78vh] w-auto max-w-full object-contain rounded">
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function switchAcademicDoc(tab) {
        const panelKalender = document.getElementById('panel-kalender');
        const panelPedoman = document.getElementById('panel-pedoman');
        const btnKalender = document.getElementById('tab-btn-kalender');
        const btnPedoman = document.getElementById('tab-btn-pedoman');
        if (!panelKalender || !panelPedoman || !btnKalender || !btnPedoman) {
            return;
        }

        const isPedoman = tab === 'pedoman';
        panelKalender.classList.toggle('hidden', isPedoman);
        panelPedoman.classList.toggle('hidden', !isPedoman);

        const activeClass = 'w-full px-5 py-3 text-left text-xs sm:text-sm font-semibold text-[#0B2A4A] bg-blue-50/70 border-l-4 border-[#0070BA] flex items-center justify-between transition';
        const idleClass = 'w-full px-5 py-3 text-left text-xs sm:text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-[#0B2A4A] border-l-4 border-transparent flex items-center justify-between transition';

        btnKalender.className = isPedoman ? idleClass : activeClass;
        btnPedoman.className = isPedoman ? activeClass : idleClass;

        if (window.history && window.history.replaceState) {
            window.history.replaceState(null, '', isPedoman ? '#pedoman-akademik' : '#kalender-akademik');
        }
    }

    function filterCalendarYear(value) {
        const rows = document.querySelectorAll('.calendar-doc-row');
        const toggleBtn = document.getElementById('calendar-archive-toggle-btn');

        rows.forEach(function (row) {
            const tahun = row.getAttribute('data-tahun') || '';
            const isArchive = row.getAttribute('data-archive') === '1';
            const show = value === 'all'
                || (value === 'recent' && !isArchive)
                || tahun === value;
            row.classList.toggle('hidden', !show);
        });

        if (toggleBtn) {
            if (value === 'recent') {
                toggleBtn.classList.remove('hidden');
                toggleBtn.innerHTML = '<i class="fa-solid fa-chevron-down text-[10px]"></i><span>Tampilkan Arsip TA 2016/2017 - 2023/2024 (8 SK)</span>';
            } else if (value === 'all') {
                toggleBtn.classList.remove('hidden');
                toggleBtn.innerHTML = '<i class="fa-solid fa-chevron-up text-[10px]"></i><span>Sembunyikan Arsip Lama</span>';
            } else {
                toggleBtn.classList.add('hidden');
            }
        }
    }

    function toggleCalendarArchive() {
        const select = document.getElementById('calendar-year-filter');
        if (!select) {
            return;
        }
        select.value = select.value === 'all' ? 'recent' : 'all';
        filterCalendarYear(select.value);
    }

    function openPosterModal(src, title) {
        const modal = document.getElementById('kalender-poster-modal');
        const img = document.getElementById('kalender-poster-modal-img');
        const titleEl = document.getElementById('kalender-poster-modal-title');
        if (!modal || !img || !titleEl) {
            return;
        }
        img.src = src;
        img.alt = title;
        titleEl.textContent = title;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closePosterModal(event) {
        if (event && event.target && event.target.id !== 'kalender-poster-modal') {
            return;
        }
        const modal = document.getElementById('kalender-poster-modal');
        const img = document.getElementById('kalender-poster-modal-img');
        if (!modal) {
            return;
        }
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
        if (img) {
            img.src = '';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (window.location.hash === '#pedoman-akademik') {
            switchAcademicDoc('pedoman');
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closePosterModal();
        }
    });
</script>
@endpush
