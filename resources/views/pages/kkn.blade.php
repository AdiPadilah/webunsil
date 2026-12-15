@extends('layouts.app')

@section('title', 'Kuliah Kerja Nyata (KKN) | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Informasi dan dokumentasi Peluncuran Kuliah Kerja Nyata (KKN) UNSIL Periode I Tahun Akademik 2026/2027 mahasiswa Program Studi S-1 Teknik Sipil.')

@section('content')
@php
    $kknActivities = \App\Models\KknActivity::published()
        ->orderBy('urutan')
        ->orderBy('id')
        ->get();
@endphp

    {{-- Hero Section --}}
    <section class="bg-gradient-to-r from-[#0B2A4A] via-[#0e355c] to-[#133E6C] text-white py-12 md:py-16 relative overflow-hidden border-b border-blue-950">
        <div class="absolute inset-0 opacity-10 bg-repeat pointer-events-none mix-blend-screen"
             style="background-image: url('{{ asset('images/corak-busur-white.png') }}'); background-size: 200px auto;"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition">
                    <i class="fa-solid fa-house text-[10px]"></i> Beranda
                </a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('mahasiswa-alumni') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Mahasiswa dan Alumni</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">Kuliah Kerja Nyata (KKN)</span>
            </nav>
            <p class="text-[#0070BA] font-medium text-xs">
                Pengabdian Mahasiswa kepada Masyarakat
            </p>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white mt-1">
                Kuliah Kerja Nyata (KKN)
            </h1>
        </div>
    </section>

    @forelse ($kknActivities as $kkn)
        @php
            $photos = $kkn->resolvedPhotos();
            $videos = $kkn->resolvedVideos();
            $articleUrl = $kkn->resolvedArticleUrl();
            $featuredPhoto = $photos[0] ?? null;
            $galleryPhotos = count($photos) > 1 ? array_slice($photos, 1) : [];
            $initialSlideIdx = count($galleryPhotos) >= 5 ? 2 : (count($galleryPhotos) >= 3 ? 1 : 0);
            $modalGroup = 'kkn-group-' . $kkn->id;
        @endphp

        {{-- Blok Program KKN: Poster Kiri, Deskripsi Kanan --}}
        <section class="py-12 md:py-16 bg-white border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                    @if ($featuredPhoto)
                        @php
                            $featuredIsPoster = str_contains($featuredPhoto['url'], 'kkn-2026/poster');
                        @endphp
                        <div class="lg:col-span-5">
                            <button type="button"
                                    data-kkn-modal-item
                                    data-group="{{ $modalGroup }}"
                                    data-index="0"
                                    data-image="{{ $featuredPhoto['url'] }}"
                                    data-title="{{ $featuredPhoto['alt'] }}"
                                    data-periode="{{ $kkn->periode }}"
                                    aria-label="Perbesar {{ $featuredPhoto['alt'] }}"
                                    class="group relative block w-full rounded-2xl overflow-hidden border border-slate-200 bg-white shadow-md hover:shadow-xl hover:border-blue-300 transition-all duration-300 cursor-zoom-in focus:outline-none"
                                    @if ($featuredIsPoster) style="max-width: 440px; margin-left: auto; margin-right: auto;" @endif>
                                <div class="w-full overflow-hidden bg-slate-50" style="aspect-ratio: {{ $featuredIsPoster ? '1 / 1' : '4 / 3' }};">
                                    <img loading="eager"
                                         decoding="async"
                                         src="{{ $featuredPhoto['url'] }}"
                                         alt="{{ $featuredPhoto['alt'] }}"
                                         class="w-full h-full {{ $featuredIsPoster ? 'object-contain' : 'object-' . $featuredPhoto['fit'] }} group-hover:scale-105 transition-transform duration-500"
                                         @if (!empty($featuredPhoto['position'])) style="object-position: {{ $featuredPhoto['position'] }};" @endif>
                                </div>
                                <span class="absolute bg-[#0B2A4A]/80 text-white text-[11px] font-semibold inline-flex items-center gap-1.5 rounded-lg opacity-90 group-hover:opacity-100 transition shadow-sm"
                                      style="bottom: 0.75rem; right: 0.75rem; padding: 0.25rem 0.625rem;">
                                    <i class="fa-solid fa-magnifying-glass-plus text-amber-400 text-[10px]"></i>
                                    Perbesar
                                </span>
                            </button>
                        </div>
                    @endif

                    <div class="{{ $featuredPhoto ? 'lg:col-span-7' : 'lg:col-span-12' }} space-y-4">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900">
                                {{ $kkn->periode }}
                            </span>
                            @if (filled($kkn->meta_info))
                                <span class="text-xs font-medium text-slate-500">{{ $kkn->meta_info }}</span>
                            @endif
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B2A4A] font-heading leading-snug tracking-tight">
                            {{ $kkn->judul }}
                        </h2>
                        <div class="text-sm text-slate-600 leading-relaxed prose prose-sm max-w-none">
                            {!! $kkn->ringkasan !!}
                        </div>

                        @if ($articleUrl)
                            <div class="pt-2">
                                <a href="{{ $articleUrl }}"
                                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0B2A4A] text-white hover:bg-[#123d69] text-xs sm:text-sm font-semibold transition shadow-sm">
                                    <i class="fa-solid fa-newspaper text-amber-400"></i>
                                    <span>{{ $kkn->berita_label ?: 'Baca Berita Lengkap' }}</span>
                                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- Slider Geser Besar Dokumentasi Foto (ala /laboratorium, ukuran lebih besar) --}}
        @if (count($galleryPhotos) > 0)
            <section class="py-12 md:py-14 bg-slate-50 border-b border-slate-200 overflow-hidden">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-xl mx-auto mb-4 sm:mb-6">
                        <span class="text-blue-700 font-bold uppercase text-xs tracking-wider">Dokumentasi Kegiatan</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5 font-heading">Galeri Foto KKN</h2>
                        <div class="w-14 h-1 bg-amber-500 mx-auto mt-3 rounded-full"></div>
                    </div>
                </div>

                <div data-kkn-showcase
                     data-initial-index="{{ $initialSlideIdx }}"
                     class="relative max-w-7xl mx-auto px-2 sm:px-6">
                    <button type="button"
                            data-kkn-prev
                            aria-label="Geser foto sebelumnya"
                            class="kkn-showcase-nav hidden sm:flex items-center justify-center left-4">
                        <i class="fa-solid fa-chevron-left text-sm"></i>
                    </button>

                    <div data-kkn-track
                         role="region"
                         tabindex="0"
                         aria-label="Galeri Foto KKN {{ $kkn->periode }}"
                         class="kkn-showcase-track relative z-10 flex items-center gap-4 sm:gap-6 overflow-x-auto no-scrollbar snap-x snap-mandatory cursor-grab active:cursor-grabbing select-none focus:outline-none">
                        <div class="kkn-showcase-spacer shrink-0 pointer-events-none" aria-hidden="true"></div>

                        @foreach ($galleryPhotos as $photo)
                            @php
                                $modalIndex = $loop->index + 1;
                                $isInitial = $loop->index === $initialSlideIdx;
                            @endphp
                            <button type="button"
                                    data-kkn-card
                                    data-kkn-modal-item
                                    data-group="{{ $modalGroup }}"
                                    data-index="{{ $modalIndex }}"
                                    data-slide-index="{{ $loop->index }}"
                                    data-image="{{ $photo['url'] }}"
                                    data-title="{{ $photo['alt'] }}"
                                    data-periode="{{ $kkn->periode }}"
                                    data-active="{{ $isInitial ? 'true' : 'false' }}"
                                    aria-label="{{ $photo['alt'] }}"
                                    class="kkn-showcase-card shrink-0 snap-center bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0070BA]">
                                <div class="aspect-[4/3] w-full overflow-hidden bg-slate-100 relative">
                                    <img loading="lazy"
                                         decoding="async"
                                         draggable="false"
                                         src="{{ $photo['url'] }}"
                                         alt="{{ $photo['alt'] }}"
                                         class="w-full h-full object-{{ $photo['fit'] }} pointer-events-none"
                                         @if (!empty($photo['position'])) style="object-position: {{ $photo['position'] }};" @endif>
                                </div>
                            </button>
                        @endforeach

                        <div class="kkn-showcase-spacer shrink-0 pointer-events-none" aria-hidden="true"></div>
                    </div>

                    <button type="button"
                            data-kkn-next
                            aria-label="Geser foto berikutnya"
                            class="kkn-showcase-nav hidden sm:flex items-center justify-center right-4">
                        <i class="fa-solid fa-chevron-right text-sm"></i>
                    </button>

                    <div class="mt-2 px-4 text-center space-y-1">
                        <p data-kkn-caption class="text-xs sm:text-sm font-medium text-slate-700 max-w-2xl mx-auto">
                            {{ $galleryPhotos[$initialSlideIdx]['alt'] ?? '' }}
                        </p>
                        <p class="text-[11px] font-bold text-[#0070BA] tracking-wider uppercase">
                            <span data-kkn-counter>{{ $initialSlideIdx + 1 }} / {{ count($galleryPhotos) }}</span>
                            <span class="text-slate-400 font-normal normal-case tracking-normal ml-1.5">&bull; Geser atau klik foto tengah untuk memperbesar</span>
                        </p>
                    </div>
                </div>
            </section>
        @endif

        {{-- Video Dokumentasi --}}
        @if (count($videos) > 0)
            <section class="py-12 md:py-16 bg-white border-b border-slate-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-xl mx-auto mb-8">
                        <span class="text-blue-700 font-bold uppercase text-xs tracking-wider">Rekaman Kegiatan</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5 font-heading">Video Dokumentasi</h2>
                        <div class="w-14 h-1 bg-amber-500 mx-auto mt-3 rounded-full"></div>
                    </div>
                    <div class="grid grid-cols-1 {{ count($videos) === 1 ? 'max-w-3xl mx-auto' : 'md:grid-cols-2' }} gap-6">
                        @foreach ($videos as $videoUrl)
                            <div class="bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm">
                                <div class="bg-slate-950 aspect-video">
                                    <video controls preload="metadata" playsinline class="w-full h-full object-contain">
                                        <source src="{{ $videoUrl }}" type="video/mp4">
                                    </video>
                                </div>
                                <div class="px-4 py-3 border-t border-slate-100 text-xs font-semibold text-slate-700">
                                    Video Dokumentasi KKN {{ $kkn->periode }}{{ count($videos) > 1 ? ' — Sesi ' . $loop->iteration : '' }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    @empty
        <section class="py-16 bg-slate-50" style="min-height: 50vh;">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                    Belum ada dokumentasi program KKN yang ditayangkan.
                </div>
            </div>
        </section>
    @endforelse

    {{-- Modal Lightbox Foto KKN (Prev/Next + Counter + Caption) --}}
    <div id="kkn-photo-modal"
         class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/90 p-4 sm:p-6"
         role="dialog"
         aria-modal="true"
         aria-labelledby="kkn-photo-modal-title">
        <div class="relative max-w-5xl w-full bg-white rounded-2xl overflow-hidden shadow-2xl border border-slate-200">
            <div class="flex items-center justify-between gap-3 px-4 sm:px-6 py-3.5 border-b border-slate-100 bg-slate-50">
                <div class="min-w-0">
                    <p id="kkn-photo-modal-counter" class="text-[11px] font-bold uppercase tracking-wider text-[#0070BA] truncate"></p>
                    <h3 id="kkn-photo-modal-title" class="text-xs sm:text-sm font-bold text-slate-900 truncate">Dokumentasi KKN UNSIL</h3>
                </div>
                <div class="flex items-center gap-1.5 shrink-0">
                    <button type="button"
                            data-kkn-modal-prev
                            aria-label="Foto sebelumnya"
                            class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-600 flex items-center justify-center transition">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </button>
                    <button type="button"
                            data-kkn-modal-next
                            aria-label="Foto berikutnya"
                            class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-600 flex items-center justify-center transition">
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </button>
                    <button type="button"
                            data-kkn-modal-close
                            aria-label="Tutup pratinjau foto"
                            class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-600 flex items-center justify-center transition ml-1">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>
            </div>
            <div class="bg-slate-950 p-3 sm:p-5 flex items-center justify-center">
                <img id="kkn-photo-modal-img" src="" alt="" class="max-h-[78vh] max-w-full w-auto mx-auto rounded-lg object-contain">
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .kkn-showcase-track {
        scroll-behavior: auto;
        padding-top: 2.5rem;
        padding-bottom: 2.75rem;
    }
    @media (min-width: 640px) {
        .kkn-showcase-track {
            padding-top: 3rem;
            padding-bottom: 3.5rem;
        }
    }
    @media (prefers-reduced-motion: no-preference) {
        .kkn-showcase-track[data-smooth="true"] {
            scroll-behavior: smooth;
        }
    }
    .kkn-showcase-spacer {
        width: 14%;
    }
    @media (min-width: 640px) {
        .kkn-showcase-spacer {
            width: 24%;
        }
    }
    @media (min-width: 1024px) {
        .kkn-showcase-spacer {
            width: 32%;
        }
    }
    .kkn-showcase-card {
        width: 280px;
        will-change: transform, opacity;
        transition: box-shadow 0.28s ease, border-color 0.28s ease;
    }
    @media (min-width: 640px) {
        .kkn-showcase-card {
            width: 370px;
        }
    }
    @media (min-width: 1024px) {
        .kkn-showcase-card {
            width: 440px;
        }
    }
    .kkn-showcase-card[data-active="true"] {
        border-color: rgba(0, 112, 186, 0.4);
        box-shadow: 0 20px 40px -10px rgba(11, 42, 74, 0.22), 0 8px 18px -6px rgba(15, 23, 42, 0.1);
        cursor: zoom-in;
    }
    .kkn-showcase-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 30;
        width: 2.75rem;
        height: 2.75rem;
        border-radius: 9999px;
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid #cbd5e1;
        color: #0B2A4A;
        box-shadow: 0 10px 24px -6px rgba(11, 42, 74, 0.22);
        transition: background-color 0.18s ease, color 0.18s ease, transform 0.18s ease;
    }
    .kkn-showcase-nav:hover {
        background: #0B2A4A;
        color: #ffffff;
        border-color: #0B2A4A;
    }
    @media (prefers-reduced-motion: reduce) {
        .kkn-showcase-card {
            transform: none !important;
            opacity: 1 !important;
            transition: none !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    (function () {
        const modal = document.getElementById('kkn-photo-modal');
        const modalImg = document.getElementById('kkn-photo-modal-img');
        const modalTitle = document.getElementById('kkn-photo-modal-title');
        const modalCounter = document.getElementById('kkn-photo-modal-counter');
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
        let activeList = [];
        let activeModalIdx = 0;

        function renderModal(idx) {
            const item = activeList[idx];
            if (!modal || !item) return;
            activeModalIdx = idx;
            modalImg.src = item.dataset.image || '';
            modalImg.alt = item.dataset.title || 'Dokumentasi KKN UNSIL';
            modalTitle.textContent = item.dataset.title || 'Dokumentasi KKN UNSIL';
            modalCounter.textContent = (item.dataset.periode || 'Dokumentasi KKN') + ' (' + (idx + 1) + ' / ' + activeList.length + ')';
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
            if (modalImg) modalImg.src = '';
        }

        function openGroupModal(groupName, targetIdx) {
            activeList = Array.from(document.querySelectorAll('[data-kkn-modal-item][data-group="' + groupName + '"]'))
                .sort((a, b) => parseInt(a.dataset.index || '0', 10) - parseInt(b.dataset.index || '0', 10));
            const found = activeList.findIndex((el) => parseInt(el.dataset.index || '0', 10) === targetIdx);
            renderModal(found >= 0 ? found : 0);
        }

        modal?.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
        modal?.querySelector('[data-kkn-modal-close]')?.addEventListener('click', closeModal);
        modal?.querySelector('[data-kkn-modal-prev]')?.addEventListener('click', () => {
            if (!activeList.length) return;
            renderModal((activeModalIdx - 1 + activeList.length) % activeList.length);
        });
        modal?.querySelector('[data-kkn-modal-next]')?.addEventListener('click', () => {
            if (!activeList.length) return;
            renderModal((activeModalIdx + 1) % activeList.length);
        });
        document.addEventListener('keydown', (e) => {
            if (!modal || modal.classList.contains('hidden')) return;
            if (e.key === 'Escape') closeModal();
            else if (e.key === 'ArrowLeft') renderModal((activeModalIdx - 1 + activeList.length) % activeList.length);
            else if (e.key === 'ArrowRight') renderModal((activeModalIdx + 1) % activeList.length);
        });

        document.querySelectorAll('[data-kkn-modal-item]:not([data-kkn-card])').forEach((btn) => {
            btn.addEventListener('click', () => {
                openGroupModal(btn.dataset.group || '', parseInt(btn.dataset.index || '0', 10));
            });
        });

        document.querySelectorAll('[data-kkn-showcase]').forEach((root) => {
            const track = root.querySelector('[data-kkn-track]');
            const cards = Array.from(root.querySelectorAll('[data-kkn-card]'));
            const prevBtn = root.querySelector('[data-kkn-prev]');
            const nextBtn = root.querySelector('[data-kkn-next]');
            const captionEl = root.querySelector('[data-kkn-caption]');
            const counterEl = root.querySelector('[data-kkn-counter]');
            if (!track || !cards.length) return;

            let activeIdx = Math.min(Math.max(parseInt(root.dataset.initialIndex || '0', 10), 0), cards.length - 1);
            let rafId = null;
            let autoTimer = null;
            let resumeTimer = null;
            let isPaused = false;
            let isDown = false;
            let hasDragged = false;
            let startX = 0;
            let startScrollLeft = 0;
            let suppressClickUntil = 0;

            function syncMeta() {
                if (captionEl) captionEl.textContent = cards[activeIdx]?.dataset.title || '';
                if (counterEl) counterEl.textContent = (activeIdx + 1) + ' / ' + cards.length;
            }

            function updateCoverflow() {
                const trackCenter = track.scrollLeft + track.clientWidth / 2;
                const cardWidth = cards[0].offsetWidth || 380;
                const gap = parseFloat(getComputedStyle(track).columnGap || getComputedStyle(track).gap || '24') || 24;
                const stride = cardWidth + gap;

                let bestIdx = activeIdx;
                let bestDist = Infinity;

                cards.forEach((card, i) => {
                    const cardCenter = card.offsetLeft + card.offsetWidth / 2;
                    const dist = Math.abs(cardCenter - trackCenter);
                    if (dist < bestDist) {
                        bestDist = dist;
                        bestIdx = i;
                    }

                    if (!reducedMotion.matches) {
                        const t = Math.min(dist / stride, 2);
                        const scale = t <= 1
                            ? 1.14 - 0.28 * Math.pow(t, 0.85)
                            : 0.86 - 0.08 * (t - 1);
                        const opacity = t <= 1
                            ? 1 - 0.14 * t
                            : 0.86 - 0.12 * (t - 1);
                        card.style.transform = 'scale(' + scale.toFixed(3) + ')';
                        card.style.opacity = opacity.toFixed(3);
                        card.style.zIndex = dist < stride * 0.45 ? '20' : (dist < stride * 1.35 ? '10' : '1');
                    }
                });

                if (bestIdx !== activeIdx) {
                    cards[activeIdx].dataset.active = 'false';
                    activeIdx = bestIdx;
                    cards[activeIdx].dataset.active = 'true';
                    syncMeta();
                }
            }

            function centerCard(idx, smooth = true) {
                const card = cards[idx];
                if (!card) return;
                track.dataset.smooth = smooth ? 'true' : 'false';
                track.scrollLeft = card.offsetLeft - (track.clientWidth - card.offsetWidth) / 2;
                cards[activeIdx].dataset.active = 'false';
                activeIdx = idx;
                cards[activeIdx].dataset.active = 'true';
                syncMeta();
                updateCoverflow();
            }

            function pauseAuto(delayMs = 0) {
                isPaused = true;
                clearTimeout(resumeTimer);
                if (delayMs > 0) {
                    resumeTimer = setTimeout(() => { isPaused = false; }, delayMs);
                }
            }

            function startAuto() {
                clearInterval(autoTimer);
                if (reducedMotion.matches || cards.length < 2) return;
                autoTimer = setInterval(() => {
                    if (isPaused || document.hidden || (modal && !modal.classList.contains('hidden'))) return;
                    centerCard((activeIdx + 1) % cards.length, true);
                }, 4200);
            }

            prevBtn?.addEventListener('click', () => {
                pauseAuto(3000);
                centerCard((activeIdx - 1 + cards.length) % cards.length, true);
            });
            nextBtn?.addEventListener('click', () => {
                pauseAuto(3000);
                centerCard((activeIdx + 1) % cards.length, true);
            });

            track.addEventListener('scroll', () => {
                if (rafId) cancelAnimationFrame(rafId);
                rafId = requestAnimationFrame(updateCoverflow);
            }, { passive: true });

            root.addEventListener('mouseenter', () => pauseAuto(0));
            root.addEventListener('mouseleave', () => pauseAuto(1200));
            root.addEventListener('focusin', () => pauseAuto(0));
            root.addEventListener('focusout', () => pauseAuto(1500));

            track.addEventListener('pointerdown', (e) => {
                pauseAuto(0);
                if (e.button !== 0 || e.pointerType === 'touch') return;
                isDown = true;
                hasDragged = false;
                startX = e.clientX;
                startScrollLeft = track.scrollLeft;
            });

            window.addEventListener('pointermove', (e) => {
                if (!isDown) return;
                const dx = e.clientX - startX;
                if (!hasDragged && Math.abs(dx) > 6) {
                    hasDragged = true;
                    track.dataset.smooth = 'false';
                    track.style.scrollSnapType = 'none';
                }
                if (hasDragged) {
                    track.scrollLeft = startScrollLeft - dx;
                    updateCoverflow();
                }
            });

            function endDrag() {
                if (!isDown) return;
                isDown = false;
                if (!root.matches(':hover')) pauseAuto(2200);
                if (hasDragged) {
                    suppressClickUntil = Date.now() + 80;
                    track.style.scrollSnapType = '';
                    updateCoverflow();
                    centerCard(activeIdx, true);
                }
            }

            window.addEventListener('pointerup', endDrag);
            window.addEventListener('pointercancel', endDrag);

            cards.forEach((card, idx) => {
                card.addEventListener('click', (e) => {
                    if (Date.now() < suppressClickUntil) {
                        e.preventDefault();
                        return;
                    }
                    pauseAuto(2800);
                    if (idx !== activeIdx) {
                        centerCard(idx, true);
                    } else {
                        openGroupModal(card.dataset.group || '', parseInt(card.dataset.index || '0', 10));
                    }
                });
            });

            track.addEventListener('keydown', (e) => {
                if (e.key === 'ArrowLeft') {
                    e.preventDefault();
                    pauseAuto(2800);
                    centerCard((activeIdx - 1 + cards.length) % cards.length, true);
                } else if (e.key === 'ArrowRight') {
                    e.preventDefault();
                    pauseAuto(2800);
                    centerCard((activeIdx + 1) % cards.length, true);
                }
            });

            window.addEventListener('resize', () => centerCard(activeIdx, false));
            requestAnimationFrame(() => {
                centerCard(activeIdx, false);
                startAuto();
            });
        });
    })();
</script>
@endpush
