@extends('layouts.app')

@section('title', 'Kolaborasi | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Kemitraan strategis Program Studi S-1 Teknik Sipil FT UNSIL dengan BUMN Karya, Kementerian PUPR, asosiasi profesi PII, dan perguruan tinggi.')

@section('content')
@php
    $mitras = $mitras ?? \App\Models\Mitra::published()->orderBy('urutan')->orderBy('id')->get();
    $documentedMitras = $mitras->filter(fn (\App\Models\Mitra $mitra): bool => count($mitra->resolvedGallery()) > 0)->values();
    $partnerCards = $mitras->filter(fn (\App\Models\Mitra $mitra): bool => count($mitra->resolvedGallery()) === 0)->values();
@endphp
    {{-- Hero Section --}}
    <section class="bg-[#0B2A4A] text-white py-12 md:py-16 border-b border-blue-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition">
                    <i class="fa-solid fa-house text-[10px]"></i> Beranda
                </a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('riset') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Riset dan Kolaborasi</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">Kolaborasi</span>
            </nav>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white mt-1">
                Kolaborasi
            </h1>
        </div>
    </section>

    @if ($mitras->isNotEmpty())
        <section class="py-12 md:py-16 bg-slate-50 min-h-[45vh]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                @if ($documentedMitras->isNotEmpty())
                    <div class="space-y-8">
                        @foreach ($documentedMitras as $mitra)
                            @php
                                $gallery = $mitra->resolvedGallery();
                                $galleryGridClass = match (count($gallery)) {
                                    4 => 'grid-cols-2 lg:grid-cols-4',
                                    5 => 'grid-cols-2 sm:grid-cols-3 lg:grid-cols-5',
                                    default => 'grid-cols-2 sm:grid-cols-3 lg:grid-cols-4',
                                };
                            @endphp
                            <article class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-5">
                                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4 border-b border-slate-100 pb-4">
                                    <div class="flex items-start gap-3.5">
                                        @if ($mitra->logo_url)
                                            <div class="w-12 h-12 rounded-xl bg-slate-50 border border-slate-200 p-1.5 flex items-center justify-center shrink-0 overflow-hidden">
                                                <img loading="lazy" src="{{ $mitra->logo_url }}" alt="{{ $mitra->nama }}" class="max-w-full max-h-full object-contain">
                                            </div>
                                        @else
                                            <div class="w-11 h-11 rounded-xl bg-blue-50 text-[#0070BA] flex items-center justify-center text-base shrink-0">
                                                <i class="fa-solid fa-handshake"></i>
                                            </div>
                                        @endif

                                        <div>
                                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-[#0B2A4A]">
                                                    {{ $mitra->kategori_label }}
                                                </span>
                                                @if (filled($mitra->periode))
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-amber-50 text-amber-800 border border-amber-200/80">
                                                        {{ $mitra->periode }}
                                                    </span>
                                                @endif
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-slate-100 text-slate-600">
                                                    {{ count($gallery) }} Foto Dokumentasi
                                                </span>
                                            </div>
                                            <h2 class="text-lg sm:text-xl font-bold text-[#0B2A4A] font-heading leading-snug">
                                                {{ $mitra->nama }}
                                            </h2>
                                            @if (filled($mitra->deskripsi))
                                                <p class="text-xs sm:text-sm text-slate-600 mt-1.5 leading-relaxed max-w-3xl">
                                                    {{ $mitra->deskripsi }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>

                                    @if (filled($mitra->tautan_url))
                                        <div class="shrink-0">
                                            <a href="{{ $mitra->tautan_url }}" target="_blank" rel="noopener noreferrer"
                                               class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#0070BA] hover:underline">
                                                <span>Informasi Kemitraan</span>
                                                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                            </a>
                                        </div>
                                    @endif
                                </div>

                                <div class="grid {{ $galleryGridClass }} gap-3.5">
                                    @foreach ($gallery as $photo)
                                        <button type="button"
                                                onclick="openKolaborasiModal(this)"
                                                data-image="{{ $photo['url'] }}"
                                                data-title="{{ $photo['caption'] }}"
                                                class="group text-left rounded-xl overflow-hidden border border-slate-200 bg-slate-50 shadow-xs hover:shadow-md hover:border-blue-300 transition flex flex-col">
                                            <div class="aspect-[4/3] w-full overflow-hidden bg-slate-100">
                                                <img loading="lazy"
                                                     src="{{ $photo['url'] }}"
                                                     alt="{{ $photo['caption'] }}"
                                                     class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-300"
                                                     decoding="async">
                                            </div>
                                            <div class="px-3 py-2 bg-white border-t border-slate-100 flex-1 flex items-start justify-between gap-2 w-full">
                                                <p class="text-[11px] text-slate-700 leading-snug line-clamp-2">{{ $photo['caption'] }}</p>
                                                <i class="fa-solid fa-magnifying-glass-plus text-[10px] text-slate-400 group-hover:text-[#0070BA] mt-0.5 shrink-0 transition"></i>
                                            </div>
                                        </button>
                                    @endforeach
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif

                @if ($partnerCards->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($partnerCards as $mitra)
                            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col justify-between hover:shadow-md transition">
                                <div>
                                    <div class="flex items-start justify-between gap-4 mb-4">
                                        @if ($mitra->logo_url)
                                            <div class="w-14 h-14 rounded-xl bg-slate-50 border border-slate-200 p-1.5 flex items-center justify-center shrink-0 overflow-hidden">
                                                <img loading="lazy" src="{{ $mitra->logo_url }}" alt="{{ $mitra->nama }}" class="max-w-full max-h-full object-contain">
                                            </div>
                                        @else
                                            <div class="w-12 h-12 rounded-xl bg-blue-50 text-[#0070BA] flex items-center justify-center text-lg shrink-0">
                                                <i class="fa-solid fa-handshake"></i>
                                            </div>
                                        @endif

                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-blue-50 text-[#0B2A4A]">
                                            {{ $mitra->kategori_label }}
                                        </span>
                                    </div>

                                    <h2 class="text-lg font-bold text-slate-900 font-heading leading-snug">
                                        {{ $mitra->nama }}
                                    </h2>

                                    @if (filled($mitra->periode))
                                        <p class="text-xs font-medium text-amber-700 mt-1">
                                            Periode: {{ $mitra->periode }}
                                        </p>
                                    @endif

                                    @if (filled($mitra->deskripsi))
                                        <p class="text-xs sm:text-sm text-slate-600 mt-3 leading-relaxed">
                                            {{ $mitra->deskripsi }}
                                        </p>
                                    @endif
                                </div>

                                @if (filled($mitra->tautan_url))
                                    <div class="mt-5 pt-4 border-t border-slate-100">
                                        <a href="{{ $mitra->tautan_url }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#0070BA] hover:underline">
                                            <span>Informasi Kemitraan</span>
                                            <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- Lightbox Foto Dokumentasi Kolaborasi --}}
        <div id="kolaborasi-photo-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/85 p-4" onclick="closeKolaborasiModal(event)">
            <div class="relative max-w-4xl w-full bg-white rounded-2xl overflow-hidden shadow-2xl border border-slate-200" onclick="event.stopPropagation()">
                <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-100 bg-slate-50">
                    <h3 id="kolaborasi-photo-modal-title" class="text-xs sm:text-sm font-bold text-[#0B2A4A] font-heading pr-4">Dokumentasi Kolaborasi</h3>
                    <button type="button" onclick="closeKolaborasiModal()" aria-label="Tutup pratinjau foto"
                            class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-600 hover:text-slate-900 hover:bg-slate-100 flex items-center justify-center transition shrink-0">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>
                <div class="bg-slate-950 flex items-center justify-center max-h-[78vh] overflow-hidden">
                    <img id="kolaborasi-photo-modal-img" src="" alt="" class="max-h-[78vh] w-auto max-w-full object-contain">
                </div>
            </div>
        </div>
    @else
        <section class="py-12 md:py-16 bg-slate-50 min-h-[45vh]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500 text-sm">
                    <i class="fa-solid fa-handshake text-2xl text-slate-300 mb-2 block" aria-hidden="true"></i>
                    Belum ada data mitra kolaborasi yang ditampilkan saat ini.
                </div>
            </div>
        </section>
    @endif
@endsection

@push('scripts')
<script>
    function openKolaborasiModal(el) {
        const modal = document.getElementById('kolaborasi-photo-modal');
        const img = document.getElementById('kolaborasi-photo-modal-img');
        const title = document.getElementById('kolaborasi-photo-modal-title');
        if (!modal || !img || !title) {
            return;
        }
        const image = el.getAttribute('data-image') || '';
        const text = el.getAttribute('data-title') || 'Dokumentasi Kolaborasi';
        img.src = image;
        img.alt = text;
        title.textContent = text;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeKolaborasiModal(event) {
        if (event && event.target && event.target.id !== 'kolaborasi-photo-modal') {
            return;
        }
        const modal = document.getElementById('kolaborasi-photo-modal');
        const img = document.getElementById('kolaborasi-photo-modal-img');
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

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeKolaborasiModal();
        }
    });
</script>
@endpush
