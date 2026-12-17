@extends('layouts.app')

@section('title', 'Administrasi Surat | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Arsip Administrasi Surat Program Studi S-1 Teknik Sipil UNSIL: Surat Masuk, Surat Keluar, Surat Tugas, dan Surat Keputusan.')

@section('content')
    <section class="bg-[#0B2A4A] text-white py-12 md:py-16 border-b border-blue-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex flex-wrap items-center gap-2 text-xs text-amber-400 mb-3 font-medium">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition">
                    <i class="fa-solid fa-house text-[10px]"></i> Beranda
                </a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('akademik') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Akademik</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('administrasi') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Administrasi Prodi</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">Administrasi Surat</span>
            </nav>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white">
                Administrasi Surat
            </h1>
            <p class="mt-3 max-w-3xl text-sm sm:text-base text-slate-300 leading-relaxed">
                Rekapitulasi terpadu arsip Surat Masuk, Surat Keluar, Surat Tugas, dan Surat Keputusan Program Studi S-1 Teknik Sipil Universitas Siliwangi.
            </p>
        </div>
    </section>

    <section class="py-8 md:py-12 bg-slate-50 min-h-[65vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            {{-- Tab Utama Administrasi Surat --}}
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap gap-2" role="tablist" aria-label="Kategori Administrasi Surat">
                    <button type="button" data-main-tab="masuk-keluar"
                            class="arsip-main-tab inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border text-xs sm:text-sm font-bold transition {{ $activeTab === 'masuk-keluar' ? 'bg-[#0B2A4A] text-white border-[#0B2A4A] shadow-xs' : 'bg-white text-[#0B2A4A] border-slate-200 hover:border-[#0070BA]' }}">
                        <i class="fa-solid fa-inbox"></i>
                        <span>Surat Masuk &amp; Keluar</span>
                    </button>
                    <button type="button" data-main-tab="tugas"
                            class="arsip-main-tab inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border text-xs sm:text-sm font-bold transition {{ $activeTab === 'tugas' ? 'bg-[#0B2A4A] text-white border-[#0B2A4A] shadow-xs' : 'bg-white text-[#0B2A4A] border-slate-200 hover:border-[#0070BA]' }}">
                        <i class="fa-solid fa-file-signature"></i>
                        <span>Surat Tugas</span>
                    </button>
                    <button type="button" data-main-tab="keputusan"
                            class="arsip-main-tab inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border text-xs sm:text-sm font-bold transition {{ $activeTab === 'keputusan' ? 'bg-[#0B2A4A] text-white border-[#0B2A4A] shadow-xs' : 'bg-white text-[#0B2A4A] border-slate-200 hover:border-[#0070BA]' }}">
                        <i class="fa-solid fa-scale-balanced"></i>
                        <span>Surat Keputusan</span>
                    </button>
                </div>
                <a href="{{ route('administrasi') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-xs font-semibold text-slate-700 transition">
                    <i class="fa-solid fa-sliders text-[#0070BA]"></i>
                    <span>Portal Administrasi Prodi</span>
                </a>
            </div>

            {{-- Ringkasan 4 Kategori --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
                    <span class="block text-xs text-slate-500 font-medium mb-1">Surat Masuk (2026)</span>
                    <strong class="text-2xl sm:text-3xl font-extrabold text-[#0070BA]">{{ $masukSurats->count() }}</strong>
                </div>
                <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
                    <span class="block text-xs text-slate-500 font-medium mb-1">Surat Keluar (2026)</span>
                    <strong class="text-2xl sm:text-3xl font-extrabold text-[#0B2A4A]">{{ $keluarSurats->count() }}</strong>
                </div>
                <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
                    <span class="block text-xs text-slate-500 font-medium mb-1">Surat Tugas (2026)</span>
                    <strong class="text-2xl sm:text-3xl font-extrabold text-amber-600">{{ $tugasSurats->count() }}</strong>
                </div>
                <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
                    <span class="block text-xs text-slate-500 font-medium mb-1">Surat Keputusan (2026)</span>
                    <strong class="text-2xl sm:text-3xl font-extrabold text-emerald-700">{{ $keputusanSurats->count() }}</strong>
                </div>
            </div>

            {{-- Filter & Search Bar --}}
            <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div id="subViewControls" class="flex flex-wrap gap-1.5 {{ $activeTab === 'masuk-keluar' ? '' : 'hidden' }}" aria-label="Filter Surat Masuk dan Keluar">
                        <button type="button" data-sub-view="all" class="arsip-sub-btn px-3 py-1.5 rounded-lg text-xs font-bold bg-[#0B2A4A] text-white transition">Semua ({{ $masukSurats->count() + $keluarSurats->count() }})</button>
                        <button type="button" data-sub-view="masuk" class="arsip-sub-btn px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition">Surat Masuk ({{ $masukSurats->count() }})</button>
                        <button type="button" data-sub-view="keluar" class="arsip-sub-btn px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition">Surat Keluar ({{ $keluarSurats->count() }})</button>
                    </div>
                    <div id="subDocHeading" class="text-xs font-bold text-[#0B2A4A] uppercase tracking-wider {{ $activeTab === 'masuk-keluar' ? 'hidden' : '' }}">
                        Arsip Resmi Teknik Sipil 2026
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-3 top-1/2 -translate-y-1/2"></i>
                            <input id="arsipSearchInput" type="search" autocomplete="off"
                                   placeholder="Cari nomor surat, perihal, tujuan..."
                                   class="w-full sm:w-72 pl-8 pr-3 py-2 text-xs rounded-xl border border-slate-300 bg-white outline-none focus:border-[#0070BA]">
                        </div>
                        @php($availableStatuses = $records->pluck('status')->filter()->unique()->values())
                        <select id="arsipStatusSelect" aria-label="Filter Status Surat"
                                class="px-3 py-2 text-xs font-semibold rounded-xl border border-slate-300 bg-white text-slate-700 outline-none focus:border-[#0070BA]">
                            <option value="">Semua Status</option>
                            @foreach ($availableStatuses as $statusLabel)
                                <option value="{{ mb_strtolower($statusLabel) }}">{{ $statusLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- TAB 1: Surat Masuk & Surat Keluar --}}
            <div id="tabMasukKeluar" class="space-y-6 {{ $activeTab === 'masuk-keluar' ? '' : 'hidden' }}">
                {{-- Daftar Surat Masuk --}}
                <div id="panelMasuk" class="bg-white border border-slate-200 rounded-2xl shadow-xs overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2 bg-slate-50/70">
                        <div>
                            <h2 class="text-base font-bold text-[#0B2A4A] font-heading">Daftar Surat Masuk Teknik Sipil 2026</h2>
                            <p class="text-xs text-slate-500">Surat undangan, peminjaman, dan korespondensi yang diterima Program Studi.</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-blue-50 border border-blue-200 text-[#0070BA] text-xs font-bold">{{ $masukSurats->count() }} Surat</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[780px]">
                            <thead>
                                <tr class="bg-[#eaf1f8] text-[#0B2A4A] text-xs font-bold border-b border-slate-200">
                                    <th class="px-4 py-3 w-12">No</th>
                                    <th class="px-4 py-3 whitespace-nowrap">Tanggal</th>
                                    <th class="px-4 py-3">Nomor Surat</th>
                                    <th class="px-4 py-3">Perihal</th>
                                    <th class="px-4 py-3">Tujuan</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3">Dokumen</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @forelse ($masukSurats as $item)
                                    <tr class="arsip-row hover:bg-slate-50/80 transition"
                                        data-status="{{ mb_strtolower((string) $item->status) }}"
                                        data-search="{{ mb_strtolower(implode(' ', array_filter([$item->nomor_surat, $item->perihal, $item->tujuan, $item->nama_dokumen, $item->status]))) }}">
                                        <td class="px-4 py-3 font-semibold text-slate-500">{{ $item->nomor_urut ?? $loop->iteration }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-slate-600">{{ $item->tanggal_surat?->translatedFormat('d M Y') ?? '-' }}</td>
                                        <td class="px-4 py-3 font-mono text-[11px] text-[#0B2A4A] font-semibold">{{ $item->nomor_surat ?: '-' }}</td>
                                        <td class="px-4 py-3 font-semibold text-slate-800">{{ $item->perihal }}</td>
                                        <td class="px-4 py-3 text-slate-600">{{ $item->tujuan ?: '-' }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            @if (filled($item->status))
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-bold {{ $item->statusBadgeClass() }}">{{ $item->status }}</span>
                                            @else
                                                <span class="text-slate-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            @include('pages.partials.arsip-dokumen-cell', ['item' => $item])
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-4 py-8 text-center text-xs text-slate-500">Belum ada data surat masuk.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Daftar Surat Keluar --}}
                <div id="panelKeluar" class="bg-white border border-slate-200 rounded-2xl shadow-xs overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2 bg-slate-50/70">
                        <div>
                            <h2 class="text-base font-bold text-[#0B2A4A] font-heading">Daftar Surat Keluar Teknik Sipil 2026</h2>
                            <p class="text-xs text-slate-500">Rekap penomoran, perihal, atas nama, tujuan, status, dan keterangan surat keluar resmi jurusan.</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-slate-100 border border-slate-200 text-[#0B2A4A] text-xs font-bold">{{ $keluarSurats->count() }} Surat</span>
                    </div>
                    <div class="overflow-x-auto max-h-[680px]">
                        <table class="w-full text-left border-collapse min-w-[960px]">
                            <thead>
                                <tr class="bg-[#eaf1f8] text-[#0B2A4A] text-xs font-bold border-b border-slate-200 sticky top-0 z-10">
                                    <th class="px-4 py-3 w-12">No</th>
                                    <th class="px-4 py-3 whitespace-nowrap">Tanggal</th>
                                    <th class="px-4 py-3">Nomor Surat</th>
                                    <th class="px-4 py-3">Perihal</th>
                                    <th class="px-4 py-3">Atas Nama</th>
                                    <th class="px-4 py-3">Tujuan</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @forelse ($keluarSurats as $item)
                                    <tr class="arsip-row hover:bg-slate-50/80 transition"
                                        data-status="{{ mb_strtolower((string) $item->status) }}"
                                        data-search="{{ mb_strtolower(implode(' ', array_filter([$item->nomor_surat, $item->perihal, $item->atas_nama, $item->tujuan, $item->status, $item->keterangan]))) }}">
                                        <td class="px-4 py-3 font-semibold text-slate-500">{{ $item->nomor_urut ?? $loop->iteration }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-slate-600">{{ $item->tanggal_surat?->translatedFormat('d M Y') ?? '-' }}</td>
                                        <td class="px-4 py-3 font-mono text-[11px] text-[#0B2A4A] font-semibold whitespace-nowrap">{{ $item->nomor_surat ?: '-' }}</td>
                                        <td class="px-4 py-3 font-semibold text-slate-800">{{ $item->perihal }}</td>
                                        <td class="px-4 py-3 text-slate-600">{{ $item->atas_nama ?: '-' }}</td>
                                        <td class="px-4 py-3 text-slate-600">{{ $item->tujuan ?: '-' }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            @if (filled($item->status))
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-bold {{ $item->statusBadgeClass() }}">{{ $item->status }}</span>
                                            @else
                                                <span class="text-slate-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-slate-600">{{ $item->keterangan ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-4 py-8 text-center text-xs text-slate-500">Belum ada data surat keluar.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- TAB 2: Surat Tugas --}}
            <div id="tabTugas" class="{{ $activeTab === 'tugas' ? '' : 'hidden' }}">
                @include('pages.partials.arsip-dokumen-table', [
                    'heading' => 'Daftar Surat Tugas Teknik Sipil 2026',
                    'subheading' => 'Arsip penerbitan Surat Tugas kegiatan akademik, akreditasi, dan penugasan tenaga administrasi.',
                    'items' => $tugasSurats,
                ])
            </div>

            {{-- TAB 3: Surat Keputusan --}}
            <div id="tabKeputusan" class="{{ $activeTab === 'keputusan' ? '' : 'hidden' }}">
                @include('pages.partials.arsip-dokumen-table', [
                    'heading' => 'Daftar Surat Keputusan Teknik Sipil 2026',
                    'subheading' => 'Arsip Surat Keputusan (SK) tim penyusun akreditasi dan pendirian program studi.',
                    'items' => $keputusanSurats,
                ])
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        const searchInput = document.getElementById('arsipSearchInput');
        const statusSelect = document.getElementById('arsipStatusSelect');
        const mainTabs = document.querySelectorAll('.arsip-main-tab');
        const subButtons = document.querySelectorAll('.arsip-sub-btn');
        const subViewControls = document.getElementById('subViewControls');
        const subDocHeading = document.getElementById('subDocHeading');
        const panels = {
            'masuk-keluar': document.getElementById('tabMasukKeluar'),
            tugas: document.getElementById('tabTugas'),
            keputusan: document.getElementById('tabKeputusan'),
        };
        const panelMasuk = document.getElementById('panelMasuk');
        const panelKeluar = document.getElementById('panelKeluar');

        let activeTab = @json($activeTab);
        let currentSubView = 'all';

        function switchMainTab(tab) {
            activeTab = panels[tab] ? tab : 'masuk-keluar';
            Object.entries(panels).forEach(([key, el]) => {
                if (el) el.classList.toggle('hidden', key !== activeTab);
            });
            mainTabs.forEach((btn) => {
                const isActive = btn.getAttribute('data-main-tab') === activeTab;
                btn.classList.toggle('bg-[#0B2A4A]', isActive);
                btn.classList.toggle('text-white', isActive);
                btn.classList.toggle('border-[#0B2A4A]', isActive);
                btn.classList.toggle('shadow-xs', isActive);
                btn.classList.toggle('bg-white', !isActive);
                btn.classList.toggle('text-[#0B2A4A]', !isActive);
                btn.classList.toggle('border-slate-200', !isActive);
            });
            if (subViewControls) subViewControls.classList.toggle('hidden', activeTab !== 'masuk-keluar');
            if (subDocHeading) subDocHeading.classList.toggle('hidden', activeTab === 'masuk-keluar');

            const url = new URL(window.location.href);
            url.searchParams.set('tab', activeTab);
            window.history.replaceState({}, '', url);
        }

        function applyFilters() {
            const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
            const status = (statusSelect ? statusSelect.value : '').trim().toLowerCase();

            document.querySelectorAll('.arsip-row').forEach((row) => {
                const hay = row.getAttribute('data-search') || '';
                const rowStatus = row.getAttribute('data-status') || '';
                const matchText = !query || hay.includes(query);
                const matchStatus = !status || rowStatus === status;
                row.classList.toggle('hidden', !(matchText && matchStatus));
            });

            if (panelMasuk && panelKeluar) {
                panelMasuk.classList.toggle('hidden', currentSubView === 'keluar');
                panelKeluar.classList.toggle('hidden', currentSubView === 'masuk');
            }
        }

        mainTabs.forEach((btn) => {
            btn.addEventListener('click', () => {
                switchMainTab(btn.getAttribute('data-main-tab'));
                applyFilters();
            });
        });

        subButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                currentSubView = btn.getAttribute('data-sub-view') || 'all';
                subButtons.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('bg-[#0B2A4A]', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('bg-slate-100', !active);
                    b.classList.toggle('text-slate-700', !active);
                });
                applyFilters();
            });
        });

        if (searchInput) searchInput.addEventListener('input', applyFilters);
        if (statusSelect) statusSelect.addEventListener('change', applyFilters);
    })();
</script>
@endpush
