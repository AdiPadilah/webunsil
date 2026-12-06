@extends('layouts.app')

@section('title', 'KKN | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Informasi dan dokumentasi Peluncuran Kuliah Kerja Nyata (KKN) UNSIL Periode I Tahun Akademik 2026/2027 mahasiswa Program Studi S-1 Teknik Sipil.')

@section('content')
@php
    $photos = [
        [
            'url' => asset('images/kkn-2026/zoom-pimpinan-daerah.jpg'),
            'caption' => 'Rektor UNSIL Prof. Dr. Eng. Ir. Aripin, IPU., ASEAN Eng. bersama dr. Uus Supangat, M.KM. (Pemkot Tasikmalaya) dan Agianto Ahmad Tahir, S.STP., M.Si. (Pemkab Tasikmalaya).',
            'fit' => 'cover object-center',
        ],
        [
            'url' => asset('images/kkn-2026/banner-tema.jpg'),
            'caption' => 'Tema Pelepasan KKN Periode I T.A. 2026/2027: Pemberdayaan Masyarakat Desa Melalui KKN Tematik di Era Industri 4.0 untuk SDGs.',
            'fit' => 'contain bg-white',
        ],
        [
            'url' => asset('images/kkn-2026/zoom-pelepasan.jpg'),
            'caption' => 'Suasana Zoom Meeting pelepasan peserta KKN Periode 1 T.A. 2026/2027 bersama kelompok mahasiswa di desa binaan.',
            'fit' => 'cover object-center',
        ],
        [
            'url' => asset('images/kkn-2026/zoom-peserta-1.jpg'),
            'caption' => 'Peserta KKN UNSIL dari berbagai desa dan kelurahan mengikuti prosesi pelepasan secara daring.',
            'fit' => 'cover object-center',
        ],
        [
            'url' => asset('images/kkn-2026/zoom-peserta-2.jpg'),
            'caption' => 'Kelompok mahasiswa peserta KKN Periode 1 T.A. 2026/2027 siap melaksanakan pengabdian di lokasi penugasan.',
            'fit' => 'cover object-center',
        ],
        [
            'url' => asset('images/kkn-2026/zoom-sambutan-lppm.jpg'),
            'caption' => 'Sambutan jajaran LPPM UNSIL terkait etika pengabdian, strategi program kerja, dan pencapaian SDGs desa.',
            'fit' => 'cover object-center',
        ],
        [
            'url' => asset('images/kkn-2026/zoom-sambutan-irani.jpg'),
            'caption' => 'Pemandu acara Pelepasan Peserta KKN Periode 1 T.A. 2026/2027 Universitas Siliwangi via Zoom Workplace.',
            'fit' => 'cover object-center',
        ],
        [
            'url' => asset('images/kkn-2026/zoom-lppm-mc.jpg'),
            'caption' => 'Perwakilan tim LPPM UNSIL pada rangkaian prosesi pelepasan peserta KKN Periode 1 T.A. 2026/2027.',
            'fit' => 'cover object-center',
        ],
        [
            'url' => asset('images/kkn-2026/poster.jpg'),
            'caption' => 'Poster Peluncuran KKN UNSIL Gelombang ke-1 Tahun Akademik 2026/2027 (5 Desember 2026).',
            'fit' => 'contain bg-white',
        ],
        [
            'url' => asset('images/kkn-2026/foto-bimbingan-1.jpg'),
            'caption' => 'Foto bersama DPL Teknik Sipil UNSIL dan mahasiswa kelompok peserta KKN Periode I.',
            'fit' => 'cover object-bottom',
        ],
        [
            'url' => asset('images/kkn-2026/foto-bimbingan-2.jpg'),
            'caption' => 'Pembekalan kelompok KKN bersama Dosen Pembimbing Lapangan Andhy Romdani, S.T., M.Eng., Ph.D.',
            'fit' => 'cover object-center',
        ],
    ];

    $videos = [
        [
            'url' => asset('videos/kkn-2026/pelepasan-kkn-1.mp4'),
            'title' => 'Rekaman Pelepasan KKN Periode 1 (Sesi Daring)',
            'caption' => 'Suasana sapaan peserta kelompok KKN UNSIL di lokasi pengabdian pada pelepasan Periode 1 T.A. 2026/2027.',
        ],
        [
            'url' => asset('videos/kkn-2026/pelepasan-kkn-2.mp4'),
            'title' => 'Rekaman Antusiasme Kelompok KKN UNSIL',
            'caption' => 'Kebersamaan kelompok mahasiswa peserta KKN Periode 1 T.A. 2026/2027 bersama masyarakat desa binaan.',
        ],
    ];
@endphp

    {{-- Hero Section --}}
    <section class="bg-[#0B2A4A] text-white py-12 md:py-16 border-b border-blue-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition">
                    <i class="fa-solid fa-house text-[10px]"></i> Beranda
                </a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('mahasiswa-alumni') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Mahasiswa dan Alumni</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">KKN</span>
            </nav>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white mt-1">
                KKN
            </h1>
        </div>
    </section>

    <section class="py-12 md:py-16 bg-slate-50 min-h-[55vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- Blok Utama Pelepasan KKN Periode 1 T.A. 2026/2027 --}}
            <article class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 border-b border-slate-100 pb-5">
                    <div class="space-y-2.5 max-w-3xl">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-[11px] font-semibold bg-amber-100 text-amber-900">
                                Periode 1 T.A. 2026/2027
                            </span>
                            <span class="text-xs text-slate-500">Tasikmalaya, 5 Desember 2026 · Daring via Zoom Meeting</span>
                        </div>
                        <h2 class="text-xl sm:text-2xl font-bold text-[#0B2A4A] font-heading leading-snug">
                            UNSIL Lepas Peserta KKN Periode 1 T.A. 2026/2027 Secara Daring, Usung Tema Pemberdayaan Masyarakat Desa di Era Industri 4.0
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Rektor Universitas Siliwangi <strong>Prof. Dr. Eng. Ir. Aripin, IPU., ASEAN Eng.</strong> melalui LPPM UNSIL secara resmi melepas ribuan peserta KKN Periode 1 T.A. 2026/2027 kepada Pemerintah Kabupaten Tasikmalaya (diwakili Kabag Tapem Setda <strong>Agianto Ahmad Tahir, S.STP., M.Si.</strong>) dan Pemerintah Kota Tasikmalaya (diwakili Staf Ahli Bidang Kemasyarakatan <strong>dr. Uus Supangat, M.KM.</strong>). Mengusung tema <em>&ldquo;Pemberdayaan Masyarakat Desa Melalui KKN Tematik di Era Industri 4.0 untuk Mendukung Pencapaian Tujuan Pembangunan Berkelanjutan (SDGs)&rdquo;</em>.
                        </p>
                    </div>

                    <div class="shrink-0">
                        <a href="{{ route('berita.show', 'peluncuran-kkn-unsil-periode-1-tahun-akademik-2026-2027') }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0B2A4A] text-white hover:bg-[#123d69] text-xs font-semibold transition">
                            <i class="fa-solid fa-newspaper text-amber-400"></i>
                            <span>Baca Berita Lengkap</span>
                        </a>
                    </div>
                </div>

                {{-- Ringkasan Info Utama --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5 text-xs">
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Penyelenggara</p>
                        <p class="font-semibold text-[#0B2A4A] mt-1">LPPM Universitas Siliwangi</p>
                        <p class="text-slate-600 mt-0.5">Ribuan peserta lintas desa &amp; kelurahan bersama DPL</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Wilayah Penyerahan</p>
                        <p class="font-semibold text-[#0B2A4A] mt-1">Kab. Tasikmalaya &amp; Kota Tasikmalaya</p>
                        <p class="text-slate-600 mt-0.5">Sinergi perguruan tinggi &amp; pemerintah daerah</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Fokus Program Kerja</p>
                        <p class="font-semibold text-[#0B2A4A] mt-1">Pendidikan, Ekonomi, Kesehatan, Lingkungan &amp; Digital</p>
                        <p class="text-slate-600 mt-0.5">Berorientasi pencapaian SDGs desa</p>
                    </div>
                </div>

                {{-- Galeri 11 Foto --}}
                <div class="space-y-3">
                    <h3 class="text-sm font-bold text-[#0B2A4A] font-heading">Dokumentasi Foto Pelepasan &amp; Pembekalan</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3.5">
                        @foreach ($photos as $photo)
                            <button type="button"
                                    onclick="openKknModal(this)"
                                    data-image="{{ $photo['url'] }}"
                                    data-title="{{ $photo['caption'] }}"
                                    class="group text-left rounded-xl overflow-hidden border border-slate-200 bg-slate-50 hover:shadow-md hover:border-blue-300 transition flex flex-col">
                                <div class="aspect-[4/3] w-full overflow-hidden bg-slate-100">
                                    <img loading="lazy"
                                         src="{{ $photo['url'] }}"
                                         alt="{{ $photo['caption'] }}"
                                         class="w-full h-full object-{{ $photo['fit'] }} group-hover:scale-105 transition-transform duration-300"
                                         decoding="async">
                                </div>
                                <div class="px-3 py-2 bg-white border-t border-slate-100 flex-1 flex items-start justify-between gap-2 w-full">
                                    <p class="text-[11px] text-slate-700 leading-snug line-clamp-2">{{ $photo['caption'] }}</p>
                                    <i class="fa-solid fa-magnifying-glass-plus text-[10px] text-slate-400 group-hover:text-[#0070BA] mt-0.5 shrink-0 transition"></i>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Video Dokumentasi --}}
                <div class="pt-5 border-t border-slate-100 space-y-3">
                    <h3 class="text-sm font-bold text-[#0B2A4A] font-heading">Video Dokumentasi Pelepasan KKN</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach ($videos as $video)
                            <div class="rounded-xl overflow-hidden border border-slate-200 bg-white">
                                <div class="aspect-video bg-slate-950">
                                    <video controls preload="metadata" playsinline class="w-full h-full object-contain">
                                        <source src="{{ $video['url'] }}" type="video/mp4">
                                    </video>
                                </div>
                                <div class="px-4 py-3 border-t border-slate-100">
                                    <p class="text-xs font-bold text-[#0B2A4A]">{{ $video['title'] }}</p>
                                    <p class="text-[11px] text-slate-600 mt-0.5 leading-relaxed">{{ $video['caption'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </article>

        </div>
    </section>

    {{-- Modal Lightbox Foto KKN --}}
    <div id="kkn-photo-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/85 p-4" onclick="closeKknModal(event)">
        <div class="relative max-w-4xl w-full bg-white rounded-2xl overflow-hidden shadow-2xl border border-slate-200" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-100 bg-slate-50">
                <h3 id="kkn-photo-modal-title" class="text-xs sm:text-sm font-bold text-[#0B2A4A] font-heading pr-4">Dokumentasi KKN UNSIL</h3>
                <button type="button" onclick="closeKknModal()" aria-label="Tutup pratinjau foto"
                        class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-600 hover:text-slate-900 hover:bg-slate-100 flex items-center justify-center transition shrink-0">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
            <div class="bg-slate-950 flex items-center justify-center max-h-[80vh] overflow-hidden">
                <img id="kkn-photo-modal-img" src="" alt="" class="max-h-[80vh] w-auto max-w-full object-contain">
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openKknModal(el) {
        const modal = document.getElementById('kkn-photo-modal');
        const img = document.getElementById('kkn-photo-modal-img');
        const title = document.getElementById('kkn-photo-modal-title');
        if (!modal || !img || !title) {
            return;
        }
        img.src = el.getAttribute('data-image') || '';
        img.alt = el.getAttribute('data-title') || 'Dokumentasi KKN UNSIL';
        title.textContent = el.getAttribute('data-title') || 'Dokumentasi KKN UNSIL';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeKknModal(event) {
        if (event && event.target && event.target.id !== 'kkn-photo-modal') {
            return;
        }
        const modal = document.getElementById('kkn-photo-modal');
        const img = document.getElementById('kkn-photo-modal-img');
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
            closeKknModal();
        }
    });
</script>
@endpush
