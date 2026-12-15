@extends('layouts.app')

@section('title', $pageTitle . ' | Administrasi | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', $metaDescription)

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
                <a href="{{ route('administrasi') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Administrasi</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">{{ $pageTitle }}</span>
            </nav>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white">
                {{ $pageTitle }}
            </h1>
            <p class="mt-3 max-w-3xl text-sm sm:text-base text-slate-300 leading-relaxed">
                {{ $pageSubtitle }}
            </p>
        </div>
    </section>

    <section class="py-8 md:py-12 bg-slate-50 min-h-[65vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            {{-- Navigasi Turunan Administrasi --}}
            <div class="flex flex-wrap items-center justify-between gap-3">
                <nav class="flex flex-wrap gap-2" aria-label="Turunan Administrasi">
                    <a href="{{ route('administrasi.surat-masuk-keluar') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border text-xs sm:text-sm font-bold transition {{ $section === 'masuk-keluar' ? 'bg-[#0B2A4A] text-white border-[#0B2A4A] shadow-xs' : 'bg-white text-[#0B2A4A] border-slate-200 hover:border-[#0070BA]' }}">
                        <i class="fa-solid fa-inbox"></i>
                        <span>Surat Masuk &amp; Keluar</span>
                    </a>
                    <a href="{{ route('administrasi.surat-tugas') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border text-xs sm:text-sm font-bold transition {{ $section === 'tugas' ? 'bg-[#0B2A4A] text-white border-[#0B2A4A] shadow-xs' : 'bg-white text-[#0B2A4A] border-slate-200 hover:border-[#0070BA]' }}">
                        <i class="fa-solid fa-file-signature"></i>
                        <span>Surat Tugas</span>
                    </a>
                    <a href="{{ route('administrasi.surat-keputusan') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border text-xs sm:text-sm font-bold transition {{ $section === 'keputusan' ? 'bg-[#0B2A4A] text-white border-[#0B2A4A] shadow-xs' : 'bg-white text-[#0B2A4A] border-slate-200 hover:border-[#0070BA]' }}">
                        <i class="fa-solid fa-scale-balanced"></i>
                        <span>Surat Keputusan</span>
                    </a>
                </nav>
                <a href="{{ route('administrasi') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-xs font-semibold text-slate-700 transition">
                    <i class="fa-solid fa-sliders text-[#0070BA]"></i>
                    <span>Portal Administrasi Prodi</span>
                </a>
            </div>

            {{-- Kartu Ringkasan --}}
            @if ($section === 'masuk-keluar')
                @php
                    $doneCount = $records->filter(fn ($r) => in_array($r->status, ['Selesai', 'Diterima'], true))->count();
                    $processCount = $records->filter(fn ($r) => in_array($r->status, ['Diajukan', 'Ditunda', 'Dikembalikan'], true))->count();
                @endphp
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
                        <span class="block text-xs text-slate-500 font-medium mb-1">Selesai / Diterima</span>
                        <strong class="text-2xl sm:text-3xl font-extrabold text-emerald-700">{{ $doneCount }}</strong>
                    </div>
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
                        <span class="block text-xs text-slate-500 font-medium mb-1">Diajukan / Ditunda / Kembali</span>
                        <strong class="text-2xl sm:text-3xl font-extrabold text-amber-600">{{ $processCount }}</strong>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
                        <span class="block text-xs text-slate-500 font-medium mb-1">Total {{ $pageTitle }}</span>
                        <strong class="text-2xl sm:text-3xl font-extrabold text-[#0B2A4A]">{{ $dokumenSurats->count() }}</strong>
                    </div>
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
                        <span class="block text-xs text-slate-500 font-medium mb-1">Status Selesai</span>
                        <strong class="text-2xl sm:text-3xl font-extrabold text-emerald-700">{{ $dokumenSurats->where('status', 'Selesai')->count() }}</strong>
                    </div>
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
                        <span class="block text-xs text-slate-500 font-medium mb-1">Tercatat Dokumen</span>
                        <strong class="text-2xl sm:text-3xl font-extrabold text-[#0070BA]">{{ $dokumenSurats->filter(fn ($r) => filled($r->nama_dokumen) || filled($r->file_dokumen))->count() }}</strong>
                    </div>
                </div>
            @endif

            {{-- Filter Bar --}}
            <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs space-y-3">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                    @if ($section === 'masuk-keluar')
                        <div class="flex flex-wrap gap-1.5" role="tablist" aria-label="Filter Kategori Surat">
                            <button type="button" data-arsip-view="all" class="arsip-view-btn px-3 py-1.5 rounded-lg text-xs font-bold bg-[#0B2A4A] text-white transition">Semua ({{ $records->count() }})</button>
                            <button type="button" data-arsip-view="masuk" class="arsip-view-btn px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition">Surat Masuk ({{ $masukSurats->count() }})</button>
                            <button type="button" data-arsip-view="keluar" class="arsip-view-btn px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition">Surat Keluar ({{ $keluarSurats->count() }})</button>
                        </div>
                    @else
                        <div class="text-xs font-bold text-[#0B2A4A] uppercase tracking-wider">
                            Daftar {{ $pageTitle }} Teknik Sipil 2026
                        </div>
                    @endif

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-3 top-1/2 -translate-y-1/2"></i>
                            <input id="arsipSearchInput" type="search" autocomplete="off"
                                   placeholder="Cari nomor surat, perihal, tujuan..."
                                   class="w-full sm:w-72 pl-8 pr-3 py-2 text-xs rounded-xl border border-slate-300 bg-white outline-none focus:border-[#0070BA]">
                        </div>
                        @php($availableStatuses = $records->pluck('status')->filter()->unique()->values())
                        @if ($availableStatuses->count() > 1)
                            <select id="arsipStatusSelect" aria-label="Filter Status Surat"
                                    class="px-3 py-2 text-xs font-semibold rounded-xl border border-slate-300 bg-white text-slate-700 outline-none focus:border-[#0070BA]">
                                <option value="">Semua Status</option>
                                @foreach ($availableStatuses as $statusLabel)
                                    <option value="{{ mb_strtolower($statusLabel) }}">{{ $statusLabel }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                </div>
            </div>

            @if ($section === 'masuk-keluar')
                {{-- Tabel Daftar Surat Masuk --}}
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
                                        data-kategori="masuk"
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
                                            @if (filled($item->file_dokumen))
                                                <a href="{{ $item->dokumen_url }}" target="_blank" rel="noopener noreferrer"
                                                   class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 text-[11px] font-bold transition">
                                                    <i class="fa-solid fa-file-pdf"></i>
                                                    <span>Lihat PDF</span>
                                                </a>
                                            @elseif (filled($item->nama_dokumen))
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 border border-slate-200 text-slate-700 text-[11px] font-medium" title="Arsip file: {{ $item->nama_dokumen }}">
                                                    <i class="fa-regular fa-file-pdf text-rose-500"></i>
                                                    <span>{{ $item->nama_dokumen }}</span>
                                                </span>
                                            @else
                                                <span class="text-slate-400">-</span>
                                            @endif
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

                {{-- Tabel Daftar Surat Keluar --}}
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
                                        data-kategori="keluar"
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
            @else
                {{-- Tabel Surat Tugas / Surat Keputusan --}}
                <div class="bg-white border border-slate-200 rounded-2xl shadow-xs overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2 bg-slate-50/70">
                        <div>
                            <h2 class="text-base font-bold text-[#0B2A4A] font-heading">Daftar {{ $pageTitle }} Teknik Sipil 2026</h2>
                            <p class="text-xs text-slate-500">{{ $pageSubtitle }}</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold">{{ $dokumenSurats->count() }} Dokumen</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[760px]">
                            <thead>
                                <tr class="bg-[#eaf1f8] text-[#0B2A4A] text-xs font-bold border-b border-slate-200">
                                    <th class="px-4 py-3 w-12">No</th>
                                    <th class="px-4 py-3 whitespace-nowrap">Tanggal Surat</th>
                                    <th class="px-4 py-3">Nomor Surat</th>
                                    <th class="px-4 py-3">Perihal</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3">Dokumen</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @forelse ($dokumenSurats as $item)
                                    <tr class="arsip-row hover:bg-slate-50/80 transition"
                                        data-kategori="{{ $item->kategori }}"
                                        data-status="{{ mb_strtolower((string) $item->status) }}"
                                        data-search="{{ mb_strtolower(implode(' ', array_filter([$item->nomor_surat, $item->perihal, $item->nama_dokumen, $item->status]))) }}">
                                        <td class="px-4 py-3 font-semibold text-slate-500">{{ $item->nomor_urut ?? $loop->iteration }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-slate-600">{{ $item->tanggal_surat?->translatedFormat('d M Y') ?? '-' }}</td>
                                        <td class="px-4 py-3 font-mono text-[11px] text-[#0B2A4A] font-semibold">{{ $item->nomor_surat ?: '-' }}</td>
                                        <td class="px-4 py-3 font-semibold text-slate-800">{{ $item->perihal }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            @if (filled($item->status))
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-bold {{ $item->statusBadgeClass() }}">{{ $item->status }}</span>
                                            @else
                                                <span class="text-slate-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            @if (filled($item->file_dokumen))
                                                <a href="{{ $item->dokumen_url }}" target="_blank" rel="noopener noreferrer"
                                                   class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 text-[11px] font-bold transition">
                                                    <i class="fa-solid fa-file-pdf"></i>
                                                    <span>Lihat PDF</span>
                                                </a>
                                            @elseif (filled($item->nama_dokumen))
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 border border-slate-200 text-slate-700 text-[11px] font-medium" title="Arsip file: {{ $item->nama_dokumen }}">
                                                    <i class="fa-regular fa-file-pdf text-rose-500"></i>
                                                    <span>{{ $item->nama_dokumen }}</span>
                                                </span>
                                            @else
                                                <span class="text-slate-400">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-8 text-center text-xs text-slate-500">Belum ada data {{ strtolower($pageTitle) }}.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        const searchInput = document.getElementById('arsipSearchInput');
        const statusSelect = document.getElementById('arsipStatusSelect');
        const viewButtons = document.querySelectorAll('.arsip-view-btn');
        const panelMasuk = document.getElementById('panelMasuk');
        const panelKeluar = document.getElementById('panelKeluar');
        let currentView = 'all';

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
                panelMasuk.classList.toggle('hidden', currentView === 'keluar');
                panelKeluar.classList.toggle('hidden', currentView === 'masuk');
            }
        }

        viewButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                currentView = btn.getAttribute('data-arsip-view') || 'all';
                viewButtons.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('bg-[#0B2A4A]', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('bg-slate-100', !active);
                    b.classList.toggle('text-slate-700', !active);
                });
                applyFilters();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyFilters);
        }
        if (statusSelect) {
            statusSelect.addEventListener('change', applyFilters);
        }
    })();
</script>
@endpush
