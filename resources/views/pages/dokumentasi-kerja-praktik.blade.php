@extends('layouts.app')

@section('title', 'Dokumentasi Kerja Praktik | Program Studi S-1 Teknik Sipil FT UNSIL')
@section('meta_description', 'Dokumentasi kegiatan Kerja Praktik mahasiswa Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi.')

@section('content')
    @php
        $items = \App\Models\DokumentasiKerjaPraktik::published()
            ->orderByDesc('angkatan')
            ->orderByDesc('id')
            ->get();
        $photos = $items->where('media_type', '!=', 'video')->values();
        $videos = $items->where('media_type', 'video')->values();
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

            {{-- Filter Angkatan & Pencarian --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-4 sm:p-5 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                    <div class="md:col-span-8 relative">
                        <i class="fa-solid fa-magnifying-glass text-xs text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input type="search"
                               id="kpMediaSearchInput"
                               oninput="applyKpMediaFilters()"
                               placeholder="Cari judul, keterangan foto/video, atau angkatan..."
                               class="w-full pl-9 pr-3.5 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:border-[#0070BA] focus:ring-2 focus:ring-blue-100 outline-none transition">
                    </div>
                    <div class="md:col-span-4 flex items-center justify-start md:justify-end text-xs text-slate-500">
                        <span>Menampilkan <strong id="visibleKpMediaCount" class="text-[#0B2A4A]">{{ $totalItems }}</strong> dari {{ $totalItems }} dokumentasi</span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-slate-100" role="tablist" aria-label="Filter angkatan dokumentasi kerja praktik">
                    <button type="button" data-angkatan="all" onclick="setKpMediaAngkatan('all', this)" class="kp-media-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-[#0B2A4A] text-white transition">
                        Semua Angkatan ({{ $totalItems }})
                    </button>
                    @foreach ($angkatanList as $angkatan)
                        <button type="button" data-angkatan="{{ $angkatan }}" onclick="setKpMediaAngkatan('{{ $angkatan }}', this)" class="kp-media-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
                            Angkatan {{ $angkatan }} ({{ $countsByAngkatan->get($angkatan, 0) }})
                        </button>
                    @endforeach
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
                    <div class="text-center max-w-xl mx-auto">
                        <span class="text-blue-700 font-bold uppercase text-xs tracking-wider">Video Kegiatan</span>
                        <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5 font-heading">Video Dokumentasi Kerja Praktik</h3>
                        <div class="w-14 h-1 bg-amber-500 mx-auto mt-3 rounded-full"></div>
                    </div>

                    <div class="max-w-5xl mx-auto space-y-5" id="kp-video-grid">
                        @foreach ($videos as $video)
                            @php
                                $angkatanValue = trim((string) ($video->angkatan ?? ''));
                                $embedUrl = $video->youtube_embed_url;
                                $videoSrc = $video->media_url;
                                $isPaddedLandscape = $video->isPaddedLandscapeVideo();
                                $captionParagraphs = collect(preg_split("/\r?\n+/", trim((string) ($video->caption ?? ''))) ?: [])
                                    ->map(static fn (string $line): string => trim($line))
                                    ->filter(static fn (string $line): bool => $line !== '')
                                    ->values();
                            @endphp
                            <article class="kp-media-card kp-video-card max-w-3xl mx-auto bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5"
                                     data-angkatan="{{ $angkatanValue }}"
                                     data-search="{{ mb_strtolower(trim($video->judul . ' ' . $video->caption . ' ' . $angkatanValue)) }}">
                                <div class="flex flex-col lg:flex-row gap-4 lg:gap-5 items-center">
                                    <div class="kp-video-col w-full sm:w-[300px] lg:w-[320px] shrink-0 mx-auto lg:mx-0 flex items-center justify-center">
                                        <div class="kp-video-box relative w-full aspect-[16/9] rounded-xl overflow-hidden bg-slate-950 border border-slate-200/80 shadow-sm flex items-center justify-center">
                                            @if ($videoSrc)
                                                @if (! $isPaddedLandscape)
                                                    <div class="absolute inset-0 bg-gradient-to-br from-[#0B2A4A] via-slate-900 to-slate-950 pointer-events-none" aria-hidden="true"></div>
                                                    <video muted
                                                           loop
                                                           playsinline
                                                           preload="metadata"
                                                           aria-hidden="true"
                                                           data-kp-backdrop
                                                           class="absolute inset-0 w-full h-full object-cover pointer-events-none select-none opacity-85"
                                                           style="filter: blur(20px); transform: scale(1.2);">
                                                        <source src="{{ $videoSrc }}">
                                                    </video>
                                                @endif
                                                <video controls
                                                       preload="metadata"
                                                       playsinline
                                                       data-kp-main
                                                       class="relative z-10 w-full h-full {{ $isPaddedLandscape ? 'object-cover' : 'object-contain' }}">
                                                    <source src="{{ $videoSrc }}">
                                                </video>
                                            @elseif ($embedUrl)
                                                <iframe src="{{ $embedUrl }}"
                                                        title="{{ $video->judul ?: 'Video Dokumentasi Kerja Praktik' }}"
                                                        class="relative z-10 w-full h-full bg-slate-950"
                                                        allowfullscreen
                                                        loading="lazy"></iframe>
                                            @elseif (filled($video->video_url))
                                                <a href="{{ $video->video_url }}" target="_blank" rel="noopener noreferrer" class="relative z-10 inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-amber-400 text-slate-950 text-[11px] font-bold hover:bg-amber-300 transition text-center">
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
            @endif

            <div id="kpMediaEmptyState" class="{{ $totalItems > 0 ? 'hidden' : '' }} bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                Belum ada foto atau video dokumentasi kerja praktik yang ditayangkan untuk filter tersebut.
            </div>
        </div>
    </section>

    <script>
        document.querySelectorAll('.kp-video-box').forEach((box) => {
            const main = box.querySelector('[data-kp-main]');
            const backdrop = box.querySelector('[data-kp-backdrop]');
            if (!main || !backdrop) {
                return;
            }

            main.addEventListener('play', () => {
                backdrop.currentTime = main.currentTime;
                backdrop.play().catch(() => {});
            });
            main.addEventListener('pause', () => backdrop.pause());
            main.addEventListener('seeked', () => {
                backdrop.currentTime = main.currentTime;
            });
            main.addEventListener('ratechange', () => {
                backdrop.playbackRate = main.playbackRate;
            });
        });

        let activeKpAngkatan = 'all';

        function setKpMediaAngkatan(angkatan, btn) {
            activeKpAngkatan = angkatan;
            document.querySelectorAll('.kp-media-filter-btn').forEach(function (el) {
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
                const matchQuery = query === '' || (card.dataset.search || '').includes(query);
                const visible = matchAngkatan && matchQuery;

                card.style.display = visible ? '' : 'none';
                if (visible) {
                    visibleCount++;
                    if (card.classList.contains('kp-video-card')) {
                        visibleVideos++;
                    }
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
