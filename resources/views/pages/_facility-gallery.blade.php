@php
    $photos = $photos ?? \App\Models\FacilityPhoto::galleryFor($facilityKey);
    $columns = $columns ?? 2;
    $centerLastOnOdd = $centerLastOnOdd ?? true;
    $eyebrow = $eyebrow ?? 'Dokumentasi Ruangan';
    $inline = $inline ?? false;
    $variant = $variant ?? 'grid';
    $gridClass = $columns === 3
        ? 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6'
        : 'grid-cols-1 sm:grid-cols-2 gap-6';
    $shouldCenterLast = $centerLastOnOdd && $columns === 2 && ($photos->count() % 2 === 1);
    $initialShowcaseIdx = $photos->count() >= 5 ? 2 : ($photos->count() >= 3 ? 1 : 0);
@endphp

@if (! $inline || $photos->isNotEmpty())
    <section class="{{ $inline ? 'pt-8 pb-4 border-t border-slate-200 mt-12' : 'py-12 md:py-16 bg-slate-50 min-h-screen' }}">
        <div class="{{ $inline ? '' : 'max-w-7xl mx-auto px-4 sm:px-6 lg:px-8' }}">
            <div class="text-center max-w-xl mx-auto {{ $variant === 'showcase' ? 'mb-6 sm:mb-8' : 'mb-12' }}">
                <span class="text-blue-700 font-bold uppercase text-xs tracking-wider">{{ $eyebrow }}</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-2 font-heading">{{ $heading }}</h2>
                <div class="w-14 h-1 bg-amber-500 mx-auto mt-3.5 rounded-full"></div>
            </div>

            @if ($photos->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                    {{ $emptyText ?? 'Belum ada foto dokumentasi yang ditayangkan untuk fasilitas ini.' }}
                </div>
            @elseif ($variant === 'showcase')
                <div data-facility-showcase
                     data-initial-index="{{ $initialShowcaseIdx }}"
                     class="relative">
                    <div class="hidden sm:block absolute inset-y-0 left-0 w-10 lg:w-16 bg-gradient-to-r from-white via-white/55 to-transparent pointer-events-none z-30"></div>
                    <div class="hidden sm:block absolute inset-y-0 right-0 w-10 lg:w-16 bg-gradient-to-l from-white via-white/55 to-transparent pointer-events-none z-30"></div>

                    <div data-gallery-track
                         role="region"
                         tabindex="0"
                         aria-label="{{ $heading }}"
                         class="facility-showcase-track relative z-10 flex items-center gap-3 sm:gap-5 overflow-x-auto no-scrollbar snap-x snap-mandatory cursor-grab active:cursor-grabbing select-none py-8 sm:py-10 focus:outline-none">
                        <div class="shrink-0 w-[18%] sm:w-[30%] lg:w-[36%] pointer-events-none" aria-hidden="true"></div>

                        @foreach ($photos as $photo)
                            @php
                                $photoTitle = $photo->title ?: ($heading . ' ' . $loop->iteration);
                                $isInitial = $loop->index === $initialShowcaseIdx;
                            @endphp
                            <button type="button"
                                    data-gallery-card
                                    data-index="{{ $loop->index }}"
                                    data-src="{{ $photo->image_url }}"
                                    data-title="{{ $photoTitle }}"
                                    data-caption="{{ $photo->caption ?? '' }}"
                                    data-active="{{ $isInitial ? 'true' : 'false' }}"
                                    class="facility-showcase-card shrink-0 w-[220px] sm:w-[260px] lg:w-[290px] snap-center bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0070BA]">
                                <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                                    <img loading="lazy"
                                         decoding="async"
                                         draggable="false"
                                         src="{{ $photo->image_url }}"
                                         alt="{{ $photoTitle }}"
                                         class="w-full h-full object-cover pointer-events-none">
                                </div>
                                @if (filled($photo->caption))
                                    <div class="px-4 py-3 border-t border-slate-100 text-xs text-slate-600">
                                        {{ $photo->caption }}
                                    </div>
                                @endif
                            </button>
                        @endforeach

                        <div class="shrink-0 w-[18%] sm:w-[30%] lg:w-[36%] pointer-events-none" aria-hidden="true"></div>
                    </div>
                </div>

                @once
                    <div id="facility-gallery-modal"
                         class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/90 p-4 sm:p-6 backdrop-blur-xs"
                         role="dialog"
                         aria-modal="true"
                         aria-labelledby="facility-gallery-modal-title">
                        <div class="relative max-w-4xl w-full bg-white rounded-2xl overflow-hidden shadow-2xl border border-slate-200">
                            <div class="flex items-center justify-between gap-3 px-4 sm:px-6 py-3.5 border-b border-slate-100 bg-slate-50">
                                <div class="min-w-0">
                                    <p id="facility-gallery-modal-counter" class="text-[11px] font-bold uppercase tracking-wider text-[#0070BA] truncate"></p>
                                    <h4 id="facility-gallery-modal-title" class="text-sm sm:text-base font-bold text-slate-900 truncate"></h4>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button type="button"
                                            data-gallery-modal-prev
                                            aria-label="Foto sebelumnya"
                                            class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-600 flex items-center justify-center transition">
                                        <i class="fa-solid fa-chevron-left text-xs"></i>
                                    </button>
                                    <button type="button"
                                            data-gallery-modal-next
                                            aria-label="Foto berikutnya"
                                            class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-600 flex items-center justify-center transition">
                                        <i class="fa-solid fa-chevron-right text-xs"></i>
                                    </button>
                                    <button type="button"
                                            data-gallery-modal-close
                                            aria-label="Tutup perbesar foto"
                                            class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-600 flex items-center justify-center transition ml-1">
                                        <i class="fa-solid fa-xmark text-sm"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="bg-slate-900 p-3 sm:p-5 flex flex-col items-center justify-center gap-2">
                                <img id="facility-gallery-modal-img" src="" alt="" class="max-h-[75vh] max-w-full w-auto mx-auto rounded-lg object-contain">
                                <p id="facility-gallery-modal-caption" class="hidden text-xs text-slate-300 text-center max-w-2xl"></p>
                            </div>
                        </div>
                    </div>

                    @push('scripts')
                        <script>
                            (function () {
                                const modal = document.getElementById('facility-gallery-modal');
                                const modalImg = document.getElementById('facility-gallery-modal-img');
                                const modalTitle = document.getElementById('facility-gallery-modal-title');
                                const modalCounter = document.getElementById('facility-gallery-modal-counter');
                                const modalCaption = document.getElementById('facility-gallery-modal-caption');
                                const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
                                let activeModalList = [];
                                let activeModalIdx = -1;

                                function renderModal(idx) {
                                    const card = activeModalList[idx];
                                    if (!modal || !card) return;
                                    activeModalIdx = idx;
                                    modalImg.src = card.dataset.src || '';
                                    modalImg.alt = card.dataset.title || '';
                                    modalTitle.textContent = card.dataset.title || '';
                                    modalCounter.textContent = 'Galeri Foto (' + (idx + 1) + ' / ' + activeModalList.length + ')';
                                    const cap = card.dataset.caption || '';
                                    modalCaption.textContent = cap;
                                    modalCaption.classList.toggle('hidden', cap === '');
                                    modal.classList.remove('hidden');
                                    modal.classList.add('flex');
                                    document.body.style.overflow = 'hidden';
                                }

                                function closeModal() {
                                    if (!modal) return;
                                    modal.classList.add('hidden');
                                    modal.classList.remove('flex');
                                    document.body.style.overflow = '';
                                }

                                modal?.addEventListener('click', (e) => {
                                    if (e.target === modal) closeModal();
                                });
                                modal?.querySelector('[data-gallery-modal-close]')?.addEventListener('click', closeModal);
                                modal?.querySelector('[data-gallery-modal-prev]')?.addEventListener('click', () => {
                                    if (!activeModalList.length) return;
                                    renderModal((activeModalIdx - 1 + activeModalList.length) % activeModalList.length);
                                });
                                modal?.querySelector('[data-gallery-modal-next]')?.addEventListener('click', () => {
                                    if (!activeModalList.length) return;
                                    renderModal((activeModalIdx + 1) % activeModalList.length);
                                });
                                document.addEventListener('keydown', (e) => {
                                    if (!modal || modal.classList.contains('hidden')) return;
                                    if (e.key === 'Escape') closeModal();
                                    else if (e.key === 'ArrowLeft') renderModal((activeModalIdx - 1 + activeModalList.length) % activeModalList.length);
                                    else if (e.key === 'ArrowRight') renderModal((activeModalIdx + 1) % activeModalList.length);
                                });

                                document.querySelectorAll('[data-facility-showcase]').forEach((root) => {
                                    const track = root.querySelector('[data-gallery-track]');
                                    const cards = Array.from(root.querySelectorAll('[data-gallery-card]'));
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

                                    function updateCoverflow() {
                                        const trackCenter = track.scrollLeft + track.clientWidth / 2;
                                        const cardWidth = cards[0].offsetWidth || 280;
                                        const gap = parseFloat(getComputedStyle(track).columnGap || getComputedStyle(track).gap || '20') || 20;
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
                                                    ? 1.18 - 0.32 * Math.pow(t, 0.85)
                                                    : 0.86 - 0.10 * (t - 1);
                                                const opacity = t <= 1
                                                    ? 1 - 0.20 * t
                                                    : 0.80 - 0.24 * (t - 1);
                                                card.style.transform = 'scale(' + scale.toFixed(3) + ')';
                                                card.style.opacity = opacity.toFixed(3);
                                                card.style.zIndex = dist < stride * 0.45 ? '20' : (dist < stride * 1.35 ? '10' : '1');
                                            }
                                        });

                                        if (bestIdx !== activeIdx) {
                                            cards[activeIdx].dataset.active = 'false';
                                            activeIdx = bestIdx;
                                            cards[activeIdx].dataset.active = 'true';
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
                                        updateCoverflow();
                                    }

                                    function pauseAuto(delayMs = 0) {
                                        isPaused = true;
                                        clearTimeout(resumeTimer);
                                        if (delayMs > 0) {
                                            resumeTimer = setTimeout(() => {
                                                isPaused = false;
                                            }, delayMs);
                                        }
                                    }

                                    function startAuto() {
                                        clearInterval(autoTimer);
                                        if (reducedMotion.matches || cards.length < 2) return;
                                        autoTimer = setInterval(() => {
                                            if (isPaused || document.hidden || (modal && !modal.classList.contains('hidden'))) return;
                                            const next = (activeIdx + 1) % cards.length;
                                            centerCard(next, true);
                                        }, 3600);
                                    }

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
                                        if (!root.matches(':hover')) {
                                            pauseAuto(2200);
                                        }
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
                                            pauseAuto(2600);
                                            if (idx !== activeIdx) {
                                                centerCard(idx, true);
                                            } else {
                                                activeModalList = cards;
                                                renderModal(idx);
                                            }
                                        });
                                    });

                                    track.addEventListener('keydown', (e) => {
                                        if (e.key === 'ArrowLeft') {
                                            e.preventDefault();
                                            pauseAuto(2600);
                                            centerCard(Math.max(0, activeIdx - 1), true);
                                        } else if (e.key === 'ArrowRight') {
                                            e.preventDefault();
                                            pauseAuto(2600);
                                            centerCard(Math.min(cards.length - 1, activeIdx + 1), true);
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
                @endonce
            @else
                <div class="grid {{ $gridClass }}">
                    @foreach ($photos as $photo)
                        <div class="group bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-lg transition duration-300 {{ ($shouldCenterLast && $loop->last) ? 'sm:col-span-2 sm:w-[calc(50%-0.75rem)] sm:mx-auto' : '' }}">
                            <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                                <img loading="lazy" src="{{ $photo->image_url }}"
                                     alt="{{ $photo->title ?: ($heading . ' ' . $loop->iteration) }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                     loading="lazy"
                                     decoding="async">
                            </div>
                            @if (filled($photo->caption))
                                <div class="px-4 py-3 border-t border-slate-100 text-xs text-slate-600">
                                    {{ $photo->caption }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif
