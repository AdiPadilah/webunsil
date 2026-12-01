@extends('layouts.app')

@section('title', 'Dokumentasi Kerja Praktik | Program Studi S-1 Teknik Sipil FT UNSIL')
@section('meta_description', 'Galeri dokumentasi kegiatan Kerja Praktik mahasiswa Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi.')

@section('content')
    @php
        $photos = \App\Models\FacilityPhoto::galleryFor('dokumentasi-kerja-praktik');
        $totalPhotos = $photos->count();
        $angkatanGroups = $photos
            ->filter(fn ($photo): bool => filled($photo->angkatan))
            ->groupBy(fn ($photo): string => trim((string) $photo->angkatan))
            ->sortKeysDesc();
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
                <span class="text-blue-700 font-bold uppercase text-xs tracking-wider">Galeri Kegiatan</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-2 font-heading">Galeri Kerja Praktik</h2>
                <div class="w-14 h-1 bg-amber-500 mx-auto mt-3.5 rounded-full"></div>
            </div>

            @if ($photos->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                    Belum ada foto dokumentasi kerja praktik yang ditayangkan.
                </div>
            @else
                {{-- Filter Angkatan & Pencarian --}}
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-4 sm:p-5 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                        <div class="md:col-span-8 relative">
                            <i class="fa-solid fa-magnifying-glass text-xs text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            <input type="search"
                                   id="kpPhotoSearchInput"
                                   oninput="applyKpPhotoFilters()"
                                   placeholder="Cari keterangan foto atau angkatan..."
                                   class="w-full pl-9 pr-3.5 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:border-[#0070BA] focus:ring-2 focus:ring-blue-100 outline-none transition">
                        </div>
                        <div class="md:col-span-4 flex items-center justify-start md:justify-end text-xs text-slate-500">
                            <span>Menampilkan <strong id="visibleKpPhotoCount" class="text-[#0B2A4A]">{{ $totalPhotos }}</strong> dari {{ $totalPhotos }} foto</span>
                        </div>
                    </div>

                    @if ($angkatanGroups->isNotEmpty())
                        <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-slate-100" role="tablist" aria-label="Filter angkatan dokumentasi kerja praktik">
                            <button type="button" data-angkatan="all" onclick="setKpPhotoAngkatan('all', this)" class="kp-photo-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-[#0B2A4A] text-white transition">
                                Semua Angkatan ({{ $totalPhotos }})
                            </button>
                            @foreach ($angkatanGroups as $angkatan => $group)
                                <button type="button" data-angkatan="{{ $angkatan }}" onclick="setKpPhotoAngkatan('{{ $angkatan }}', this)" class="kp-photo-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
                                    Angkatan {{ $angkatan }} ({{ $group->count() }})
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Grid 3 Kolom (Layout seperti Galeri Laboratorium) --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" id="kp-photo-grid">
                    @foreach ($photos as $photo)
                        @php
                            $angkatanValue = trim((string) ($photo->angkatan ?? ''));
                        @endphp
                        <div class="kp-photo-card group bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-lg transition duration-300"
                             data-angkatan="{{ $angkatanValue }}"
                             data-search="{{ mb_strtolower(trim($photo->title . ' ' . $photo->caption . ' ' . $angkatanValue)) }}">
                            <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                                <img loading="lazy" src="{{ $photo->image_url }}"
                                     alt="{{ $photo->title ?: ('Dokumentasi Kerja Praktik ' . $loop->iteration) }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                     decoding="async">
                            </div>
                            @if (filled($photo->caption) || filled($angkatanValue))
                                <div class="px-4 py-3 border-t border-slate-100 flex items-center justify-between gap-2">
                                    <p class="text-xs text-slate-600 line-clamp-2">{{ $photo->caption ?: $photo->title }}</p>
                                    @if (filled($angkatanValue))
                                        <span class="shrink-0 text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-50 text-[#0B2A4A] border border-blue-200/80">
                                            Angkatan {{ $angkatanValue }}
                                        </span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div id="kpPhotoEmptyState" class="hidden bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                    Tidak ada foto dokumentasi yang cocok dengan filter angkatan atau pencarian tersebut.
                </div>
            @endif
        </div>
    </section>

    @if ($photos->isNotEmpty())
        <script>
            let activeKpAngkatan = 'all';

            function setKpPhotoAngkatan(angkatan, btn) {
                activeKpAngkatan = angkatan;
                document.querySelectorAll('.kp-photo-filter-btn').forEach(function (el) {
                    el.classList.remove('bg-[#0B2A4A]', 'text-white');
                    el.classList.add('bg-slate-100', 'text-slate-700');
                });
                btn.classList.remove('bg-slate-100', 'text-slate-700');
                btn.classList.add('bg-[#0B2A4A]', 'text-white');
                applyKpPhotoFilters();
            }

            function applyKpPhotoFilters() {
                const query = (document.getElementById('kpPhotoSearchInput')?.value || '').trim().toLowerCase();
                let visibleCount = 0;

                document.querySelectorAll('.kp-photo-card').forEach(function (card) {
                    const matchAngkatan = activeKpAngkatan === 'all' || card.dataset.angkatan === activeKpAngkatan;
                    const matchQuery = query === '' || (card.dataset.search || '').includes(query);
                    const visible = matchAngkatan && matchQuery;

                    card.style.display = visible ? '' : 'none';
                    if (visible) {
                        visibleCount++;
                    }
                });

                const countEl = document.getElementById('visibleKpPhotoCount');
                if (countEl) {
                    countEl.textContent = visibleCount;
                }
                const emptyEl = document.getElementById('kpPhotoEmptyState');
                if (emptyEl) {
                    emptyEl.classList.toggle('hidden', visibleCount > 0);
                }
            }
        </script>
    @endif
@endsection
