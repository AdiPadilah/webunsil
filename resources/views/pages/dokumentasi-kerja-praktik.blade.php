@extends('layouts.app')

@section('title', 'Dokumentasi Kerja Praktik | Program Studi S-1 Teknik Sipil FT UNSIL')
@section('meta_description', 'Dokumentasi kegiatan Kerja Praktik mahasiswa Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi.')

@push('head')
<style>
    .kp-video-player:fullscreen,
    .kp-video-player:-webkit-full-screen {
        object-fit: contain !important;
        object-position: center center !important;
        width: 100% !important;
        height: 100% !important;
        background-color: #020617 !important;
    }
</style>
@endpush

@section('content')
    @php
        $items = \App\Models\DokumentasiKerjaPraktik::published()
            ->orderByDesc('angkatan')
            ->orderByDesc('id')
            ->get();
        $photos = $items->where('media_type', '!=', 'video')->values();
        $videos = $items->where('media_type', 'video')->values();
        $landscapeVideos = $videos->filter(fn ($video): bool => $video->isLandscapeVideo())->values();
        $portraitVideos = $videos->reject(fn ($video): bool => $video->isLandscapeVideo())->values();
        $videoGroups = collect([
            [
                'key' => 'landscape',
                'label' => 'Video Format Landscape',
                'badge' => '16:9',
                'icon' => 'fa-solid fa-desktop',
                'items' => $landscapeVideos,
            ],
            [
                'key' => 'portrait',
                'label' => 'Video Format Potret',
                'badge' => '9:16',
                'icon' => 'fa-solid fa-mobile-screen',
                'items' => $portraitVideos,
            ],
        ])->filter(fn (array $group): bool => $group['items']->isNotEmpty())->values();
        $totalItems = $items->count();

        $countsByAngkatan = $items
            ->filter(fn ($item): bool => filled($item->angkatan))
            ->groupBy(fn ($item): string => trim((string) $item->angkatan))
            ->map->count();

        $defaultAngkatans = collect(range(2023, max(2026, (int) now()->year)))
            ->map(fn (int $year): string => (string) $year);

        $angkatanList = $defaultAngkatans
            ->merge($countsByAngkatan->keys())
            ->unique()
            ->sort()
            ->values();
    @endphp

    <section class="bg-[#0B2A4A] text-white py-12 md:py-16 border-b border-blue-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition"><i class="fa-solid fa-house text-[10px]"></i> Beranda</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('akademik') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Akademik</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-300">Kerja Praktik</span>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">Dokumentasi Kerja Praktik</span>
            </nav>
            <p class="text-[#0070BA] font-medium text-xs">
                Akademik
            </p>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white mt-1">
                Dokumentasi Kerja Praktik
            </h1>
        </div>
    </section>

    <section class="py-12 md:py-16 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="text-center max-w-xl mx-auto">
                <span class="text-blue-700 font-bold uppercase text-xs tracking-wider">Dokumentasi Kegiatan</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-2 font-heading">Dokumentasi Kerja Praktik</h2>
                <div class="w-14 h-1 bg-amber-500 mx-auto mt-3.5 rounded-full"></div>
            </div>

            {{-- Toolbar Filter Angkatan, Format & Pencarian --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-4 sm:p-5 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                    <div class="md:col-span-5 relative">
                        <i class="fa-solid fa-magnifying-glass text-xs text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input type="search"
                               id="kpMediaSearchInput"
                               oninput="applyKpMediaFilters()"
                               placeholder="Cari judul, keterangan foto/video, atau angkatan..."
                               class="w-full pl-9 pr-3.5 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:border-[#0070BA] focus:ring-2 focus:ring-blue-100 outline-none transition">
                    </div>

                    <div class="md:col-span-4">
                        <select id="kpAngkatanFilter"
                                onchange="setKpMediaAngkatan(this.value)"
                                aria-label="Filter berdasarkan angkatan"
                                class="w-full px-3.5 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:border-[#0070BA] focus:ring-2 focus:ring-blue-100 outline-none transition text-slate-700 font-medium">
                            <option value="all">Semua Angkatan ({{ $totalItems }})</option>
                            @foreach ($angkatanList as $angkatan)
                                <option value="{{ $angkatan }}">Angkatan {{ $angkatan }} ({{ $countsByAngkatan->get($angkatan, 0) }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-3 flex items-center justify-start md:justify-end text-xs text-slate-500">
                        <span>Menampilkan <strong id="visibleKpMediaCount" class="text-[#0B2A4A]">{{ $totalItems }}</strong> dari {{ $totalItems }} dokumentasi</span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-slate-100" role="tablist" aria-label="Filter format dokumentasi kerja praktik">
                    <button type="button" data-format="all" onclick="setKpMediaFormat('all', this)" class="kp-format-filter-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-[#0B2A4A] text-white transition">
                        Semua ({{ $totalItems }})
                    </button>
                    @if ($photos->isNotEmpty())
                        <button type="button" data-format="foto" onclick="setKpMediaFormat('foto', this)" class="kp-format-filter-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
                            Foto ({{ $photos->count() }})
                        </button>
                    @endif
                    @if ($landscapeVideos->isNotEmpty())
                        <button type="button" data-format="landscape" onclick="setKpMediaFormat('landscape', this)" class="kp-format-filter-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
                            Video Landscape ({{ $landscapeVideos->count() }})
                        </button>
                    @endif
                    @if ($portraitVideos->isNotEmpty())
                        <button type="button" data-format="portrait" onclick="setKpMediaFormat('portrait', this)" class="kp-format-filter-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
                            Video Potret ({{ $portraitVideos->count() }})
                        </button>
                    @endif
                </div>
            </div>

            {{-- Foto Dokumentasi (Grid 3 Kolom seperti Galeri Laboratorium) --}}
            @if ($photos->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" id="kp-photo-grid">
                    @foreach ($photos as $photo)
                        @php
                            $angkatanValue = trim((string) ($photo->angkatan ?? ''));
                        @endphp
                        <div class="kp-media-card kp-photo-card group bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-lg transition duration-300"
                             data-angkatan="{{ $angkatanValue }}"
                             data-format="foto"
                             data-search="{{ mb_strtolower(trim($photo->judul . ' ' . $photo->caption . ' ' . $angkatanValue)) }}">
                            <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                                <img loading="lazy" src="{{ $photo->media_url }}"
                                     alt="{{ $photo->judul ?: ('Dokumentasi Kerja Praktik ' . $loop->iteration) }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                     decoding="async">
                            </div>
                            @if (filled($photo->judul) || filled($photo->caption) || filled($angkatanValue))
                                <div class="px-4 py-3.5 border-t border-slate-100 space-y-1.5">
                                    @if (filled($photo->judul) || filled($angkatanValue))
                                        <div class="flex items-start justify-between gap-2">
                                            @if (filled($photo->judul))
                                                <p class="text-xs font-bold text-slate-800 leading-snug break-words">{{ $photo->judul }}</p>
                                            @endif
                                            @if (filled($angkatanValue))
                                                <span class="shrink-0 text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-50 text-[#0B2A4A] border border-blue-200/80 ml-auto">
                                                    Angkatan {{ $angkatanValue }}
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                    @if (filled($photo->caption))
                                        <p class="text-xs text-slate-600 leading-relaxed whitespace-pre-line break-words">{{ $photo->caption }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Video Dokumentasi Kerja Praktik --}}
            @if ($videos->isNotEmpty())
                <div id="kpVideoSection" class="{{ $photos->isNotEmpty() ? 'pt-8 border-t border-slate-200' : '' }} space-y-6">
                    <div class="max-w-5xl mx-auto space-y-10" id="kp-video-grid">
                        @foreach ($videoGroups as $group)
                            <div class="space-y-4" data-video-group="{{ $group['key'] }}">
                                <div class="max-w-4xl mx-auto flex items-center justify-between gap-3 pb-2.5 border-b border-slate-200/80">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-8 h-8 rounded-lg bg-[#0B2A4A] text-amber-400 flex items-center justify-center text-xs shrink-0">
                                            <i class="{{ $group['icon'] }}" aria-hidden="true"></i>
                                        </span>
                                        <div class="flex items-center gap-2">
                                            <h4 class="text-sm sm:text-base font-bold font-heading text-[#0B2A4A]">
                                                {{ $group['label'] }}
                                            </h4>
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-50 text-[#0070BA] border border-blue-200/80">
                                                {{ $group['badge'] }}
                                            </span>
                                        </div>
                                    </div>
                                    <span class="text-xs font-semibold text-slate-500" data-video-group-count>
                                        {{ $group['items']->count() }} Video
                                    </span>
                                </div>

                                <div class="space-y-5">
                                    @foreach ($group['items'] as $video)
                                        @php
                                            $angkatanValue = trim((string) ($video->angkatan ?? ''));
                                            $embedUrl = $video->youtube_embed_url;
                                            $videoSrc = $video->media_url;
                                            $isLandscape = $group['key'] === 'landscape';
                                            $isPaddedLandscape = $video->isPaddedLandscapeVideo();
                                            $captionParagraphs = collect(preg_split("/\r?\n+/", trim((string) ($video->caption ?? ''))) ?: [])
                                                ->map(static fn (string $line): string => trim($line))
                                                ->filter(static fn (string $line): bool => $line !== '')
                                                ->values();
                                        @endphp
                                        <article class="kp-media-card kp-video-card max-w-4xl mx-auto bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5"
                                                 data-angkatan="{{ $angkatanValue }}"
                                                 data-format="{{ $group['key'] }}"
                                                 data-search="{{ mb_strtolower(trim($video->judul . ' ' . $video->caption . ' ' . $angkatanValue)) }}">
                                            <div class="flex flex-col lg:flex-row gap-5 items-center lg:items-start">
                                                <div class="w-[280px] shrink-0 mx-auto lg:mx-0 flex items-center justify-center">
                                                    <div class="{{ $isLandscape ? 'w-[280px] aspect-[16/9]' : 'w-[225px] aspect-[9/16]' }} rounded-xl overflow-hidden bg-slate-950 border border-slate-200/80 shadow-sm flex items-center justify-center">
                                                        @if ($videoSrc)
                                                            <video controls
                                                                   preload="metadata"
                                                                   playsinline
                                                                   class="kp-video-player w-full h-full {{ ! $isLandscape ? 'object-contain' : ($isPaddedLandscape ? 'object-cover object-center' : 'object-contain') }} bg-slate-950">
                                                                <source src="{{ $videoSrc }}">
                                                            </video>
                                                        @elseif ($embedUrl)
                                                            <iframe src="{{ $embedUrl }}"
                                                                    title="{{ $video->judul ?: 'Video Dokumentasi Kerja Praktik' }}"
                                                                    class="w-full h-full bg-slate-950"
                                                                    allowfullscreen
                                                                    loading="lazy"></iframe>
                                                        @elseif (filled($video->video_url))
                                                            <a href="{{ $video->video_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-amber-400 text-slate-950 text-[11px] font-bold hover:bg-amber-300 transition text-center">
                                                                <i class="fa-solid fa-play"></i> Buka Video
                                                            </a>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="lg:col-span-7 flex-1 flex flex-col justify-center items-start min-w-0">
                                                    <div class="flex flex-wrap items-center gap-2 mb-1">
                                                        <span class="text-[11px] font-semibold uppercase tracking-wider text-[#0070BA]">
                                                            Video Kerja Praktik
                                                        </span>
                                                        @if (filled($angkatanValue))
                                                            <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200/80">
                                                                Angkatan {{ $angkatanValue }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                    @if (filled($video->judul))
                                                        <h4 class="text-base sm:text-lg font-extrabold text-[#0B2A4A] font-heading leading-snug mb-2 break-words">
                                                            {{ $video->judul }}
                                                        </h4>
                                                    @endif
                                                    @if ($captionParagraphs->isNotEmpty())
                                                        <div class="space-y-1 text-xs leading-relaxed text-slate-600 break-words w-full">
                                                            @foreach ($captionParagraphs as $paragraph)
                                                                @if (str_starts_with($paragraph, '#'))
                                                                    <p class="text-[11px] font-medium text-[#0070BA]/85 pt-0.5">{{ $paragraph }}</p>
                                                                @else
                                                                    <p>{{ $paragraph }}</p>
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div id="kpMediaEmptyState" class="{{ $totalItems > 0 ? 'hidden' : '' }} bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                Belum ada foto atau video dokumentasi kerja praktik yang ditayangkan untuk filter tersebut.
            </div>
        </div>
    </section>

    <script>
        let activeKpAngkatan = 'all';
        let activeKpFormat = 'all';

        function setKpMediaAngkatan(angkatan) {
            activeKpAngkatan = angkatan || 'all';
            applyKpMediaFilters();
        }

        function setKpMediaFormat(format, btn) {
            activeKpFormat = format;
            document.querySelectorAll('.kp-format-filter-btn').forEach(function (el) {
                el.classList.remove('bg-[#0B2A4A]', 'text-white');
                el.classList.add('bg-slate-100', 'text-slate-700');
            });
            btn.classList.remove('bg-slate-100', 'text-slate-700');
            btn.classList.add('bg-[#0B2A4A]', 'text-white');
            applyKpMediaFilters();
        }

        function applyKpMediaFilters() {
            const query = (document.getElementById('kpMediaSearchInput')?.value || '').trim().toLowerCase();
            let visibleCount = 0;
            let visibleVideos = 0;

            document.querySelectorAll('.kp-media-card').forEach(function (card) {
                const matchAngkatan = activeKpAngkatan === 'all' || card.dataset.angkatan === activeKpAngkatan;
                const isVideo = card.classList.contains('kp-video-card');
                const matchFormat = activeKpFormat === 'all' || card.dataset.format === activeKpFormat;
                const matchQuery = query === '' || (card.dataset.search || '').includes(query);
                const visible = matchAngkatan && matchFormat && matchQuery;

                card.style.display = visible ? '' : 'none';
                if (!visible) {
                    card.querySelectorAll('video').forEach((v) => {
                        if (!v.paused) v.pause();
                    });
                    card.querySelectorAll('iframe').forEach((frame) => {
                        const currentSrc = frame.getAttribute('src') || '';
                        if (currentSrc && currentSrc !== 'about:blank') {
                            frame.dataset.embedSrc = currentSrc;
                            frame.setAttribute('src', 'about:blank');
                        }
                    });
                } else {
                    card.querySelectorAll('iframe[data-embed-src]').forEach((frame) => {
                        if (frame.getAttribute('src') === 'about:blank' && frame.dataset.embedSrc) {
                            frame.setAttribute('src', frame.dataset.embedSrc);
                        }
                    });
                }
                if (visible) {
                    visibleCount++;
                    if (isVideo) {
                        visibleVideos++;
                    }
                }
            });

            document.querySelectorAll('[data-video-group]').forEach(function (groupEl) {
                const visibleInGroup = Array.from(groupEl.querySelectorAll('.kp-video-card'))
                    .filter((el) => el.style.display !== 'none').length;
                groupEl.classList.toggle('hidden', visibleInGroup === 0);
                const countBadge = groupEl.querySelector('[data-video-group-count]');
                if (countBadge) {
                    countBadge.textContent = visibleInGroup + ' Video';
                }
            });

            const videoSection = document.getElementById('kpVideoSection');
            if (videoSection) {
                videoSection.classList.toggle('hidden', visibleVideos === 0);
            }
            const countEl = document.getElementById('visibleKpMediaCount');
            if (countEl) {
                countEl.textContent = visibleCount;
            }
            const emptyEl = document.getElementById('kpMediaEmptyState');
            if (emptyEl) {
                emptyEl.classList.toggle('hidden', visibleCount > 0);
            }
        }
    </script>
@endsection
