@extends('layouts.app')

@section('title', 'Laboratorium | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Fasilitas laboratorium kejuruan Program Studi S-1 Teknik Sipil FT Universitas Siliwangi Kampus 2 Mugarsari.')

@section('content')
@php
    $labs = [
        [
            'id' => 'lab-struktur',
            'nama' => 'Laboratorium Rekayasa Struktur dan Bahan',
            'deskripsi' => 'Pusat praktikum mekanika bahan serta pengujian kekuatan beton, baja tulangan, dan agregat sesuai standar SNI di Kampus 2 Mugarsari. Dilengkapi mesin uji UTM VTS, mesin kuat tekan beton, portal Loading Frame KRS, serta overhead crane untuk pengujian beban komponen struktur.',
            'foto' => 'images/laboratorium/lab-struktur-utm-2.jpg',
            'fallback' => 'images/lab-civil.jpg',
            'tools' => [
                ['judul' => 'Mesin Uji UTM VTS', 'gambar' => 'images/laboratorium/alat-utm-vts.jpg'],
                ['judul' => 'Kuat Tekan & Lentur VTS', 'gambar' => 'images/laboratorium/alat-kuat-tekan-vts.jpg'],
                ['judul' => 'Loading Frame KRS & Crane', 'gambar' => 'images/laboratorium/alat-loading-frame-krs.jpg'],
                ['judul' => 'Ultrasonic Cleaner', 'gambar' => 'images/laboratorium/alat-ultrasonic-cleaner.jpg'],
            ],
        ],
        [
            'id' => 'lab-sda',
            'nama' => 'Laboratorium Rekayasa Sumber Daya Air',
            'deskripsi' => 'Fasilitas praktikum hidraulika, hidrologi terapan, dan aliran fluida untuk kajian sistem irigasi, drainase, serta pengendalian banjir di Kampus 2 Mugarsari. Dilengkapi saluran terbuka (flume) Armfield beserta panel kendali aliran dan kontrol gelombang.',
            'foto' => 'images/laboratorium/lab-sda-flume-1.jpg',
            'fallback' => 'images/laboratorium/lab-sda-panel.jpg',
            'tools' => [
                ['judul' => 'Saluran Terbuka (Flume) Armfield', 'gambar' => 'images/laboratorium/alat-flume-armfield.jpg'],
            ],
        ],
        [
            'id' => 'lab-geoteknik',
            'nama' => 'Laboratorium Rekayasa Geoteknik',
            'deskripsi' => 'Ruang pengujian mekanika tanah untuk mengetahui sifat fisis, kuat geser, daya dukung fondasi, serta kestabilan lereng di Kampus 2 Mugarsari. Mendukung praktikum mahasiswa dan penelitian geoteknik terapan melalui pengujian Triaxial, uji sondir, serta penyelidikan karakteristik tanah lapangan.',
            'foto' => 'images/laboratorium/lab-geoteknik-triaxial.jpg',
            'fallback' => 'images/laboratorium/lab-geoteknik-ruang.jpg',
            'tools' => [
                ['judul' => 'Perangkat Uji Triaxial & Panel Kontrol', 'gambar' => 'images/laboratorium/alat-triaxial-geoteknik.jpg'],
                ['judul' => 'Alat Uji Sondir Hidrolik (CPT)', 'gambar' => 'images/laboratorium/alat-sondir-hidrolik.jpg'],
            ],
        ],
        [
            'id' => 'lab-transportasi',
            'nama' => 'Laboratorium Rekayasa Transportasi dan Jalan Raya',
            'deskripsi' => 'Pusat praktikum pengujian bahan perkerasan jalan raya, campuran aspal, dan analisis rekayasa lalu lintas di Kampus 2 Mugarsari. Memfasilitasi pengujian mutu perkerasan seperti Marshall Test, survei lalu lintas, serta kajian kinerja geometrik jalan dan transportasi berkelanjutan.',
            'foto' => 'images/unsil-seminar-jalan-tol.jpeg',
            'fallback' => 'images/gedung-unsil.jpg',
            'tools' => [
                ['judul' => 'Mesin Core Drill Perkerasan Jalan', 'gambar' => 'images/laboratorium/alat-core-drill.jpg'],
            ],
        ],
        [
            'id' => 'lab-mrk',
            'nama' => 'Laboratorium Manajemen Rekayasa Konstruksi',
            'deskripsi' => 'Sarana praktikum manajemen proyek konstruksi, penjadwalan kerja, estimasi anggaran biaya (RAB), dan penerapan K3 konstruksi di Kampus 2 Mugarsari. Terintegrasi dengan studio komputasi berfasilitas smart display untuk perancangan CAD, analisis struktur digital, serta Building Information Modeling (BIM).',
            'foto' => 'images/laboratorium/lab-mrk-bim-kelas.jpg',
            'fallback' => 'images/workshop-obe.jpg',
            'tools' => [],
        ],
        [
            'id' => 'lab-komputasi',
            'nama' => 'Laboratorium Komputasi',
            'deskripsi' => 'Pusat praktikum komputasi teknik sipil dan rekayasa digital yang dilengkapi deretan komputer workstation, layar proyektor, serta ruangan berpenyejuk udara di Kampus 2 Mugarsari. Mendukung pembelajaran pemodelan struktur (SAP2000, ETABS), perancangan CAD dan Building Information Modeling (BIM), serta simulasi numerik ketekniksipilan.',
            'foto' => 'images/laboratorium/lab-komputasi.jpg',
            'fallback' => 'images/laboratorium/lab-mrk-bim-kelas.jpg',
            'tools' => [],
        ],
    ];
@endphp

    {{-- Hero Banner --}}
    <section class="bg-gradient-to-r from-[#0B2A4A] via-[#0e355c] to-[#133E6C] text-white py-12 md:py-16 relative overflow-hidden border-b border-blue-950">
        <div class="absolute inset-0 opacity-10 bg-repeat pointer-events-none mix-blend-screen"
             style="background-image: url('{{ asset('images/corak-busur-white.png') }}'); background-size: 200px auto;"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition"><i class="fa-solid fa-house text-[10px]"></i> Beranda</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('fasilitas') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Fasilitas</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">Laboratorium</span>
            </nav>
            <p class="text-[#0070BA] font-medium text-xs">
                Pusat Pengujian &amp; Komputasi Kejuruan
            </p>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black font-heading tracking-tight text-white mt-1">
                Laboratorium
            </h1>
        </div>
    </section>

    {{-- Section: Laboratorium Kejuruan --}}
    <section class="py-12 md:py-16 bg-white min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header Pengantar --}}
            <div class="max-w-3xl mb-10 sm:mb-12">
                <p class="text-xs font-bold text-[#0070BA] tracking-wider uppercase mb-1.5">
                    Fasilitas Praktikum &amp; Riset Terpadu
                </p>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 font-heading tracking-tight">
                    6 Unit Laboratorium Teknik Sipil UNSIL
                </h2>
                <p class="text-slate-600 text-sm sm:text-base mt-2 leading-relaxed">
                    Setiap laboratorium dikelola oleh dosen pembina dan pranata laboratorium bersertifikat untuk menjamin keselamatan kerja, akurasi data uji, serta kesesuaian dengan standar industri konstruksi nasional.
                </p>
            </div>

            {{-- Daftar Laboratorium: Foto Kiri, Deskripsi & Alat Kanan --}}
            <div class="space-y-10 lg:space-y-14 border-t border-slate-200 pt-10 sm:pt-12">
                @foreach ($labs as $lab)
                    <article id="{{ $lab['id'] }}" class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 items-center">
                        <div class="lg:col-span-5">
                            <div class="relative max-w-[420px] mx-auto lg:mx-0 rounded-2xl overflow-hidden shadow-sm border border-slate-200 aspect-[16/10] bg-slate-900 group">
                                <img loading="lazy" src="{{ asset($lab['foto']) }}"
                                     alt="{{ $lab['nama'] }} FT UNSIL"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                     onerror="this.src='{{ asset($lab['fallback']) }}'">
                            </div>
                        </div>

                        <div class="lg:col-span-7">
                            <h3 class="text-xl sm:text-2xl font-bold font-heading text-slate-900 tracking-tight leading-snug mb-2">
                                {{ $lab['nama'] }}
                            </h3>
                            <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed">
                                {{ $lab['deskripsi'] }}
                            </p>

                            @if (! empty($lab['tools']))
                                <div class="mt-2.5 pt-2.5 border-t border-slate-100">
                                    <p class="text-[9px] font-bold uppercase tracking-wider text-[#0070BA] mb-1.5 flex items-center gap-1.5">
                                        <i class="fa-solid fa-toolbox text-[8px]" aria-hidden="true"></i>
                                        Alat Laboratorium <span class="font-normal normal-case text-slate-400">(klik perbesar)</span>
                                    </p>
                                    <div class="flex flex-wrap items-stretch gap-2">
                                        @foreach ($lab['tools'] as $tool)
                                            @php
                                                $toolFile = public_path($tool['gambar']);
                                                $toolSrc = asset($tool['gambar']) . (is_file($toolFile) ? '?v=' . filemtime($toolFile) : '');
                                            @endphp
                                            <button type="button"
                                                    onclick="openLabToolModal(this)"
                                                    data-lab-tool
                                                    data-src="{{ $toolSrc }}"
                                                    data-title="{{ $tool['judul'] }}"
                                                    data-lab="{{ $lab['nama'] }}"
                                                    aria-label="Perbesar foto {{ $tool['judul'] }}"
                                                    class="w-[88px] sm:w-24 flex flex-col rounded-lg border border-slate-200 bg-white hover:border-[#0070BA]/70 hover:shadow-sm p-1 text-left transition-all duration-200 cursor-zoom-in group focus:outline-none focus:ring-2 focus:ring-[#0070BA]">
                                                <div class="relative h-[70px] sm:h-[76px] w-full rounded overflow-hidden bg-slate-100/75 flex items-center justify-center shrink-0">
                                                    <img loading="lazy" decoding="async"
                                                         src="{{ $toolSrc }}"
                                                         alt="{{ $tool['judul'] }}"
                                                         class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300">
                                                    <span class="absolute bottom-0.5 right-0.5 w-4 h-4 rounded bg-[#0B2A4A]/80 text-white group-hover:text-amber-400 flex items-center justify-center text-[8px] shadow-2xs transition-colors" aria-hidden="true">
                                                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                                                    </span>
                                                </div>
                                                <span class="mt-1 px-0.5 text-[9px] font-semibold text-slate-700 group-hover:text-[#0B2A4A] leading-[1.2] line-clamp-2 block">
                                                    {{ $tool['judul'] }}
                                                </span>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            @include('pages._facility-gallery', [
                'facilityKey' => 'laboratorium',
                'heading' => 'Galeri Laboratorium',
                'columns' => 3,
                'inline' => true,
                'variant' => 'showcase',
            ])

            {{-- Video Dokumentasi Laboratorium --}}
            <div class="pt-10 border-t border-slate-200 mt-10">
                <div class="text-center max-w-xl mx-auto mb-8">
                    <span class="text-blue-700 font-bold uppercase text-xs tracking-wider">Video Praktikum</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2 font-heading">Video Dokumentasi Laboratorium</h2>
                    <div class="w-14 h-1 bg-amber-500 mx-auto mt-3.5 rounded-full"></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm">
                        <video controls preload="metadata" poster="{{ asset('images/laboratorium/lab-struktur-loading-frame-1.jpg') }}" class="w-full aspect-video bg-slate-900 object-cover">
                            <source src="{{ asset('videos/laboratorium/lab-struktur-loading-frame.mp4') }}" type="video/mp4">
                        </video>
                        <div class="px-4 py-3 border-t border-slate-100 text-xs font-semibold text-slate-700">
                            Pengujian Loading Frame KRS di Lab Rekayasa Struktur &amp; Bahan
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm">
                        <video controls preload="metadata" poster="{{ asset('images/laboratorium/lab-struktur-loading-frame-2.jpg') }}" class="w-full aspect-video bg-slate-900 object-cover">
                            <source src="{{ asset('videos/laboratorium/lab-struktur-overhead-crane.mp4') }}" type="video/mp4">
                        </video>
                        <div class="px-4 py-3 border-t border-slate-100 text-xs font-semibold text-slate-700">
                            Pengoperasian Overhead Crane di Lab Rekayasa Struktur &amp; Bahan
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- Modal Lightbox Perbesar Alat Laboratorium --}}
    <div id="lab-tool-modal"
         class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/90 p-4 sm:p-6 backdrop-blur-xs"
         role="dialog"
         aria-modal="true"
         aria-labelledby="lab-tool-modal-title"
         onclick="if (event.target === this) closeLabToolModal()">
        <div class="relative max-w-4xl w-full bg-white rounded-2xl overflow-hidden shadow-2xl border border-slate-200">
            <div class="flex items-center justify-between gap-3 px-4 sm:px-6 py-3.5 border-b border-slate-100 bg-slate-50">
                <div class="min-w-0">
                    <p id="lab-tool-modal-lab" class="text-[11px] font-bold uppercase tracking-wider text-[#0070BA] truncate"></p>
                    <h4 id="lab-tool-modal-title" class="text-sm sm:text-base font-bold text-slate-900 truncate"></h4>
                </div>
                <div class="flex items-center gap-1.5 shrink-0">
                    <button type="button"
                            onclick="stepLabToolModal(-1)"
                            aria-label="Alat sebelumnya"
                            class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-600 flex items-center justify-center transition">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </button>
                    <button type="button"
                            onclick="stepLabToolModal(1)"
                            aria-label="Alat berikutnya"
                            class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-600 flex items-center justify-center transition">
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </button>
                    <button type="button"
                            onclick="closeLabToolModal()"
                            aria-label="Tutup tampilan perbesar"
                            class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-600 flex items-center justify-center transition ml-1">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>
            </div>
            <div class="bg-slate-900 p-3 sm:p-5 flex items-center justify-center">
                <img id="lab-tool-modal-img" src="" alt="" class="max-h-[75vh] max-w-full w-auto mx-auto rounded-lg object-contain">
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        (function () {
            const modal = document.getElementById('lab-tool-modal');
            const imgEl = document.getElementById('lab-tool-modal-img');
            const titleEl = document.getElementById('lab-tool-modal-title');
            const labEl = document.getElementById('lab-tool-modal-lab');
            const triggers = Array.from(document.querySelectorAll('[data-lab-tool]'));
            let activeIndex = -1;

            function renderModal(idx) {
                const btn = triggers[idx];
                if (!modal || !btn) return;
                activeIndex = idx;
                imgEl.src = btn.dataset.src || '';
                imgEl.alt = btn.dataset.title || '';
                titleEl.textContent = btn.dataset.title || '';
                labEl.textContent = btn.dataset.lab || 'Laboratorium Teknik Sipil UNSIL';
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }

            window.openLabToolModal = function (btn) {
                const idx = triggers.indexOf(btn);
                renderModal(idx >= 0 ? idx : 0);
            };

            window.stepLabToolModal = function (delta) {
                if (!triggers.length || activeIndex < 0) return;
                const next = (activeIndex + delta + triggers.length) % triggers.length;
                renderModal(next);
            };

            window.closeLabToolModal = function () {
                if (!modal) return;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.style.overflow = '';
            };

            document.addEventListener('keydown', function (e) {
                if (!modal || modal.classList.contains('hidden')) return;
                if (e.key === 'Escape') {
                    window.closeLabToolModal();
                } else if (e.key === 'ArrowLeft') {
                    window.stepLabToolModal(-1);
                } else if (e.key === 'ArrowRight') {
                    window.stepLabToolModal(1);
                }
            });
        })();
    </script>
    @endpush

@endsection
