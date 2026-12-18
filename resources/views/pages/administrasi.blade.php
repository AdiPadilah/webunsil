@extends('layouts.app')

@section('title', 'Administrasi Prodi | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Aplikasi Terpadu Program Studi S-1 Teknik Sipil UNSIL: Monitoring Skripsi, Generator Surat Prodi Teknik Sipil, dan Generator Surat Undangan Seminar/Sidang.')

@push('head')
<style>
    .adm-app {
        --adm-navy: #0B2A4A;
        --adm-blue: #0070BA;
        --adm-line: #dbe3ec;
        --adm-muted: #64748b;
    }
    .adm-nav-btn.active {
        background: #0B2A4A;
        color: #ffffff;
        border-color: #0B2A4A;
    }
    .adm-sub-btn.active {
        background: #0070BA;
        color: #ffffff;
        border-color: #0070BA;
    }
    .adm-tablewrap {
        overflow: auto;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
    }
    .adm-table {
        border-collapse: collapse;
        width: 100%;
        min-width: 960px;
        background: #ffffff;
    }
    .adm-table th,
    .adm-table td {
        padding: 0.6rem 0.7rem;
        border-bottom: 1px solid #e7edf3;
        text-align: left;
        vertical-align: top;
        font-size: 0.78rem;
    }
    .adm-table th {
        background: #eaf1f8;
        color: #0B2A4A;
        font-weight: 700;
        position: sticky;
        top: 0;
        z-index: 1;
    }
    .adm-status {
        display: inline-block;
        background: #edf2f7;
        color: #1e293b;
        padding: 0.25rem 0.6rem;
        border-radius: 9999px;
        font-size: 0.7rem;
        font-weight: 600;
        white-space: nowrap;
    }
    .adm-status.done {
        background: #dcfce7;
        color: #166534;
    }
    .adm-status.warn {
        background: #fef3c7;
        color: #92400e;
    }
    .adm-barrow {
        display: grid;
        grid-template-columns: minmax(120px, 180px) 1fr 40px;
        gap: 0.5rem;
        align-items: center;
        margin: 0.5rem 0;
        font-size: 0.78rem;
    }
    .adm-barbg {
        height: 0.75rem;
        background: #edf2f7;
        border-radius: 9999px;
        overflow: hidden;
    }
    .adm-bar {
        height: 100%;
        background: #0070BA;
        border-radius: 9999px;
    }
    .adm-chart-row {
        display: grid;
        grid-template-columns: minmax(110px, 200px) 1fr 34px;
        gap: 0.5rem;
        align-items: center;
        margin: 0.55rem 0;
        font-size: 0.78rem;
    }
    .adm-chart-track {
        height: 1rem;
        background: #edf2f7;
        border-radius: 0.35rem;
        overflow: hidden;
        display: flex;
    }
    .adm-chart-bimbingan { background: #3276b8; height: 100%; }
    .adm-chart-ujian { background: #e69a3a; height: 100%; }
    .letter-preview-desk {
        background: #e9eef5;
        border: 1px solid #d7e0ea;
        border-radius: 0.9rem;
        padding: 24px 16px;
        overflow-x: auto;
    }
    .letter-page {
        background: #ffffff;
        color: #111111;
        width: 210mm;
        min-width: 210mm;
        max-width: none;
        min-height: 255mm;
        box-sizing: border-box;
        margin: 0 auto 1.5rem;
        padding: 13mm 19mm 16mm 19mm;
        border: 1px solid #cbd5e1;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.12);
        font: 11.5pt/1.36 "Times New Roman", Times, serif;
    }
    .letter-page:last-child {
        margin-bottom: 0;
    }
    .letter-page .letterhead-image {
        display: block;
        width: 100%;
        height: auto;
        max-height: 165px;
        object-fit: contain;
        image-rendering: -webkit-optimize-contrast;
        margin: 0 auto 10px;
    }
    .letter-page .letter-meta {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 18px;
        margin: 4px 0 12px;
    }
    .letter-page .letter-meta-table {
        width: auto !important;
        border-collapse: collapse;
    }
    .letter-page .letter-meta-table td {
        padding: 1px 0;
        vertical-align: top;
    }
    .letter-page .letter-meta-table td.meta-label {
        width: 1%;
        white-space: nowrap;
        padding-right: 12px;
    }
    .letter-page .letter-meta-table td.meta-colon {
        width: 1%;
        white-space: nowrap;
        padding-right: 6px;
        text-align: left;
    }
    .letter-page .letter-date {
        white-space: nowrap;
        text-align: right;
        padding-top: 1px;
    }
    .letter-page table {
        width: 100%;
        border-collapse: collapse;
        font: inherit;
    }
    .letter-page td {
        font: inherit;
        border: 0;
        padding: 1px 4px 1px 0;
        vertical-align: top;
    }
    .letter-page .letter-detail-table {
        width: calc(100% - 34px) !important;
        margin: 4px 0 9px 34px;
    }
    .letter-page .letter-detail-table td {
        padding: 1px 4px 1px 0;
    }
    .letter-page .letter-detail-table td.detail-label {
        width: 112px;
        min-width: 112px;
        white-space: nowrap;
        padding-right: 10px;
    }
    .letter-page .letter-detail-table td.detail-colon {
        width: 1%;
        white-space: nowrap;
        padding-right: 6px;
        text-align: left;
    }
    .letter-page .letter-recipient-block {
        margin: 0 0 10px;
        line-height: 1.38;
    }
    .letter-page .letter-recipient-list {
        margin: 2px 0 2px 18px;
        padding-left: 16px;
        list-style: decimal;
    }
    .letter-page .letter-recipient-list li {
        margin: 1px 0;
        padding-left: 4px;
    }
    .letter-page p.letter-para {
        margin: 0 0 7px;
        text-align: justify;
        text-align-last: left;
        text-indent: 0;
        line-height: 1.36;
    }
    .letter-page p.letter-para-indent {
        text-indent: 0 !important;
    }
    .letter-page .sign {
        width: 265px;
        margin: 18px 0 0 auto;
        text-align: left;
        line-height: 1.35;
        page-break-inside: avoid;
        break-inside: avoid;
    }
    .letter-page .sign-space {
        height: 24mm;
    }
    .letter-page .letter-catatan {
        margin-top: 18px;
        font-size: 10pt;
        line-height: 1.38;
    }
    .letter-page .letter-catatan-table {
        width: auto !important;
        margin-top: 2px;
        border-collapse: collapse;
    }
    .letter-page .letter-catatan-table td {
        padding: 1px 6px 1px 0;
        white-space: nowrap;
    }
    .adm-toast {
        position: fixed;
        bottom: 1.25rem;
        right: 1.25rem;
        background: #0B2A4A;
        color: #ffffff;
        padding: 0.7rem 1rem;
        border-radius: 0.65rem;
        font-size: 0.8rem;
        font-weight: 600;
        box-shadow: 0 10px 25px rgba(11, 42, 74, 0.25);
        z-index: 60;
    }
    @media print {
        .ambient-blobs,
        header,
        footer,
        .adm-hero,
        #mainNav,
        #subNav,
        #monitoringYearBar,
        #dashboard,
        #data,
        #rekap,
        #referensi,
        #kp,
        #surat .no-print,
        #suratumum .no-print,
        .adm-toast,
        .no-print {
            display: none !important;
        }
        body[data-print-target="academic"] #generalPreviewCard {
            display: none !important;
        }
        body[data-print-target="general"] #surat {
            display: none !important;
        }
        body {
            background: #ffffff !important;
        }
        #admSection {
            padding: 0 !important;
            background: #ffffff !important;
        }
        .adm-wrap {
            max-width: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        #surat,
        #suratumum {
            display: block !important;
        }
        .print-panel {
            border: 0 !important;
            box-shadow: none !important;
            padding: 0 !important;
            background: #ffffff !important;
        }
        .letter-preview-desk {
            background: transparent !important;
            border: 0 !important;
            padding: 0 !important;
            overflow: visible !important;
        }
        .letter-page {
            width: auto;
            max-width: none;
            min-height: 0;
            margin: 0;
            padding: 4mm 6mm;
            border: 0;
            box-shadow: none;
            page-break-after: always;
            break-after: page;
        }
        .letter-page:last-child {
            page-break-after: auto;
            break-after: auto;
        }
        @page {
            size: A4;
            margin: 14mm 16mm;
        }
    }
</style>
@endpush

@section('content')
    <section class="adm-hero bg-[#0B2A4A] text-white py-12 md:py-16 border-b border-blue-950 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium">
                    <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition">
                        <i class="fa-solid fa-house text-[10px]"></i> Beranda
                    </a>
                    <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                    <a href="{{ route('akademik') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Akademik</a>
                    <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                    <span class="text-slate-200">Administrasi Prodi</span>
                </nav>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white">
                    Administrasi Prodi
                </h1>
            </div>
            @php($admUser = Auth::guard('web')->user())
            @if ($admUser)
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white/10 border border-white/15 text-slate-100 font-semibold">
                        <i class="fa-solid fa-user-shield text-amber-400"></i>
                        <span>{{ $admUser->name }}</span>
                        <span class="px-1.5 py-0.5 rounded bg-amber-400/20 text-amber-300 text-[10px] font-bold">{{ $admUser->role_label }}</span>
                    </span>
                    <a href="{{ url('/admin') }}" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 text-white font-semibold transition">
                        Panel Admin
                    </a>
                    <form action="{{ route('administrasi.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-500/20 hover:bg-rose-500/35 border border-rose-300/30 text-rose-100 font-semibold transition">
                            Keluar
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </section>

    <section id="admSection" class="adm-app py-8 md:py-12 bg-slate-50 min-h-[65vh]">
        <div class="adm-wrap max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            {{-- Navigasi Utama Modul --}}
            <nav id="mainNav" class="no-print flex flex-wrap gap-2" aria-label="Modul Administrasi Prodi">
                <button type="button" class="adm-nav-btn active px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-[#0B2A4A] text-xs sm:text-sm font-bold shadow-xs hover:border-[#0070BA] transition" data-module="monitor">
                    <i class="fa-solid fa-chart-column mr-1.5"></i> Monitoring Skripsi
                </button>
                <button type="button" class="adm-nav-btn px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-[#0B2A4A] text-xs sm:text-sm font-bold shadow-xs hover:border-[#0070BA] transition" data-module="kp">
                    <i class="fa-solid fa-briefcase mr-1.5"></i> Daftar Kerja Praktik
                </button>
                <button type="button" class="adm-nav-btn px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-[#0B2A4A] text-xs sm:text-sm font-bold shadow-xs hover:border-[#0070BA] transition" data-module="prodi">
                    <i class="fa-solid fa-file-lines mr-1.5"></i> Surat Prodi Teknik Sipil
                </button>
                <a href="{{ route('administrasi.surat') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-[#0B2A4A] text-xs sm:text-sm font-bold shadow-xs hover:border-[#0070BA] transition inline-flex items-center">
                    <i class="fa-solid fa-folder-open mr-1.5 text-[#0070BA]"></i> Arsip Surat
                </a>
            </nav>

            {{-- Sub Navigasi Monitoring Skripsi --}}
            <nav id="subNav" class="no-print flex flex-wrap gap-2" aria-label="Tab Monitoring Skripsi">
                <button type="button" class="adm-sub-btn active px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-[#0B2A4A] text-xs font-bold transition" data-tab="dashboard">Dashboard</button>
                <button type="button" class="adm-sub-btn px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-[#0B2A4A] text-xs font-bold transition" data-tab="data">Data Mahasiswa</button>
                <button type="button" class="adm-sub-btn px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-[#0B2A4A] text-xs font-bold transition" data-tab="rekap">Rekap Dosen</button>
                <button type="button" class="adm-sub-btn px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-[#0B2A4A] text-xs font-bold transition" data-tab="referensi">Referensi</button>
            </nav>

            {{-- Pemilih Tahun Monitoring Skripsi --}}
            <div id="monitoringYearBar" class="no-print bg-white border border-slate-200 rounded-2xl px-4 py-3 shadow-xs space-y-2.5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs font-bold text-[#0B2A4A]"><i class="fa-regular fa-calendar mr-1 text-[#0070BA]"></i>Tahun:</span>
                        <select id="monitoringYearSelect" aria-label="Pilih Filter Tahun Monitoring" class="px-2.5 py-1.5 text-xs font-bold rounded-lg border border-slate-300 bg-white text-[#0B2A4A] outline-none"></select>
                        <div id="yearFilterPills" class="flex flex-wrap gap-1.5"></div>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <input id="newYearInput" type="number" min="2000" max="2100" placeholder="Tahun (mis. 2025)" class="w-32 px-2.5 py-1.5 text-xs rounded-lg border border-slate-300 outline-none focus:border-[#0070BA]">
                        <button type="button" id="addYearBtn" class="px-3 py-1.5 rounded-lg bg-[#0B2A4A] hover:bg-[#0070BA] text-white text-xs font-bold transition whitespace-nowrap">+ Tambah Tahun</button>
                    </div>
                </div>
                <div id="activeYearLabel" class="text-[11px] font-semibold text-slate-500">Menampilkan Rekap: Seluruh Tahun</div>
            </div>

            {{-- 1. Dashboard --}}
            <section id="dashboard" class="space-y-4">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
                        <small class="block text-xs text-slate-500 font-medium mb-1">Total mahasiswa</small>
                        <strong id="mTotal" class="text-2xl sm:text-3xl font-extrabold text-[#0B2A4A]">0</strong>
                    </div>
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
                        <small class="block text-xs text-slate-500 font-medium mb-1">Total penugasan bimbingan</small>
                        <strong id="mBimbingan" class="text-2xl sm:text-3xl font-extrabold text-[#0B2A4A]">0</strong>
                    </div>
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
                        <small class="block text-xs text-slate-500 font-medium mb-1">Total penugasan pengujian</small>
                        <strong id="mUjian" class="text-2xl sm:text-3xl font-extrabold text-[#0B2A4A]">0</strong>
                    </div>
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
                        <small class="block text-xs text-slate-500 font-medium mb-1">Validasi kelulusan</small>
                        <strong id="mLulus" class="text-2xl sm:text-3xl font-extrabold text-emerald-700">0</strong>
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-base font-bold text-[#0B2A4A] font-heading">Rekap Monitoring per Tahun &amp; Seluruh Tahun</h2>
                        <span class="text-[11px] text-slate-500">Klik baris tahun untuk memfilter Dashboard, Data Mahasiswa, dan Rekap Dosen</span>
                    </div>
                    <div class="overflow-x-auto border border-slate-200 rounded-xl">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-[#0B2A4A] text-xs font-bold border-b border-slate-200">
                                    <th class="px-3 py-2.5">Tahun</th>
                                    <th class="px-3 py-2.5 text-right">Mahasiswa</th>
                                    <th class="px-3 py-2.5 text-right">Penugasan Bimbingan</th>
                                    <th class="px-3 py-2.5 text-right">Penugasan Pengujian</th>
                                    <th class="px-3 py-2.5 text-right">Validasi Kelulusan</th>
                                </tr>
                            </thead>
                            <tbody id="dashboardYearSummary" class="divide-y divide-slate-100 text-xs"></tbody>
                            <tfoot id="dashboardYearTotal" class="bg-[#eaf1f8] text-[#0B2A4A] text-xs font-bold border-t border-slate-200"></tfoot>
                        </table>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
                        <h2 class="text-base font-bold text-[#0B2A4A] font-heading mb-3">Jumlah Mahasiswa per Tahap Skripsi <span id="dashStatusPeriod" class="text-xs font-semibold text-[#0070BA]"></span></h2>
                        <div id="statusChart"></div>
                    </div>
                    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
                        <h2 class="text-base font-bold text-[#0B2A4A] font-heading mb-3">Ringkasan Beban Dosen <span id="dashLecturerPeriod" class="text-xs font-semibold text-[#0070BA]"></span></h2>
                        <div id="lecturerChart"></div>
                        <p class="text-xs text-slate-500 mt-3">Grafik menampilkan total bimbingan dan pengujian per dosen.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
                        <h2 class="text-base font-bold text-[#0B2A4A] font-heading mb-3">Distribusi Status Skripsi</h2>
                        <div class="adm-tablewrap">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 text-[#0B2A4A] text-xs font-bold border-b border-slate-200">
                                        <th class="px-3 py-2.5">Status</th>
                                        <th class="px-3 py-2.5 text-right">Jumlah Mahasiswa</th>
                                    </tr>
                                </thead>
                                <tbody id="statusSummary" class="divide-y divide-slate-100 text-xs"></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
                        <h2 class="text-base font-bold text-[#0B2A4A] font-heading mb-3">Jumlah Mahasiswa per Angkatan</h2>
                        <div class="adm-tablewrap">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 text-[#0B2A4A] text-xs font-bold border-b border-slate-200">
                                        <th class="px-3 py-2.5">Angkatan</th>
                                        <th class="px-3 py-2.5 text-right">Jumlah Mahasiswa</th>
                                    </tr>
                                </thead>
                                <tbody id="angkatanSummary" class="divide-y divide-slate-100 text-xs"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            {{-- 2. Data Mahasiswa --}}
            <section id="data" class="hidden space-y-4">
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs space-y-4">
                    <h2 id="formTitle" class="text-base font-bold text-[#0B2A4A] font-heading">Tambah Data Mahasiswa</h2>
                    <input id="editId" type="hidden">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        <div>
                            <label for="nama" class="block text-xs font-semibold text-slate-600 mb-1">Nama Mahasiswa *</label>
                            <input id="nama" placeholder="Nama lengkap" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 focus:border-[#0070BA] focus:ring-2 focus:ring-blue-100 outline-none">
                        </div>
                        <div>
                            <label for="npm" class="block text-xs font-semibold text-slate-600 mb-1">NPM *</label>
                            <input id="npm" placeholder="Nomor Pokok Mahasiswa" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 focus:border-[#0070BA] focus:ring-2 focus:ring-blue-100 outline-none">
                        </div>
                        <div>
                            <label for="angkatan" class="block text-xs font-semibold text-slate-600 mb-1">Angkatan *</label>
                            <select id="angkatan" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-white focus:border-[#0070BA] outline-none"></select>
                        </div>
                        <div>
                            <label for="tahun" class="block text-xs font-semibold text-slate-600 mb-1">Tahun Monitoring *</label>
                            <input id="tahun" type="number" min="2000" max="2100" value="{{ now()->format('Y') }}" placeholder="Contoh: {{ now()->format('Y') }}" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 focus:border-[#0070BA] focus:ring-2 focus:ring-blue-100 outline-none">
                        </div>
                        <div>
                            <label for="konsentrasi" class="block text-xs font-semibold text-slate-600 mb-1">Konsentrasi</label>
                            <select id="konsentrasi" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-white focus:border-[#0070BA] outline-none"></select>
                        </div>
                        <div class="sm:col-span-2 lg:col-span-3">
                            <label for="judul" class="block text-xs font-semibold text-slate-600 mb-1">Judul Skripsi</label>
                            <textarea id="judul" rows="2" placeholder="Judul skripsi" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 focus:border-[#0070BA] outline-none"></textarea>
                        </div>
                        <div>
                            <label for="p1" class="block text-xs font-semibold text-slate-600 mb-1">Dosen Pembimbing 1</label>
                            <select id="p1" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-white focus:border-[#0070BA] outline-none"></select>
                        </div>
                        <div>
                            <label for="p2" class="block text-xs font-semibold text-slate-600 mb-1">Dosen Pembimbing 2</label>
                            <select id="p2" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-white focus:border-[#0070BA] outline-none"></select>
                        </div>
                        <div>
                            <label for="u1" class="block text-xs font-semibold text-slate-600 mb-1">Dosen Penguji 1</label>
                            <select id="u1" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-white focus:border-[#0070BA] outline-none"></select>
                        </div>
                        <div>
                            <label for="u2" class="block text-xs font-semibold text-slate-600 mb-1">Dosen Penguji 2</label>
                            <select id="u2" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-white focus:border-[#0070BA] outline-none"></select>
                        </div>
                        <div>
                            <label for="status" class="block text-xs font-semibold text-slate-600 mb-1">Status Skripsi</label>
                            <select id="status" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-white focus:border-[#0070BA] outline-none"></select>
                        </div>
                        <div class="sm:col-span-2 lg:col-span-3">
                            <label for="catatan" class="block text-xs font-semibold text-slate-600 mb-1">Catatan</label>
                            <textarea id="catatan" rows="2" placeholder="Catatan perkembangan mahasiswa" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 focus:border-[#0070BA] outline-none"></textarea>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" id="save" class="px-4 py-2 rounded-xl bg-[#0B2A4A] hover:bg-[#0070BA] text-white text-xs font-bold transition">Simpan Data</button>
                        <button type="button" id="clear" class="px-4 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition">Bersihkan Form</button>
                    </div>
                    <p class="text-xs text-slate-500">Kolom bertanda * wajib diisi. Data yang disimpan terhubung langsung dengan Panel Admin Prodi.</p>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs space-y-4">
                    <h2 class="text-base font-bold text-[#0B2A4A] font-heading">Daftar Mahasiswa</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
                        <div class="sm:col-span-2 lg:col-span-3">
                            <label for="search" class="block text-xs font-semibold text-slate-600 mb-1">Cari nama, NPM, atau judul</label>
                            <input id="search" placeholder="Ketik untuk mencari..." class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 focus:border-[#0070BA] outline-none">
                        </div>
                        <div class="lg:col-span-2">
                            <label for="filterTahun" class="block text-xs font-semibold text-slate-600 mb-1">Tahun Monitoring</label>
                            <select id="filterTahun" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-white outline-none"></select>
                        </div>
                        <div class="lg:col-span-2">
                            <label for="filterStatus" class="block text-xs font-semibold text-slate-600 mb-1">Filter status</label>
                            <select id="filterStatus" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-white outline-none"></select>
                        </div>
                        <div class="lg:col-span-2">
                            <label for="filterConc" class="block text-xs font-semibold text-slate-600 mb-1">Filter konsentrasi</label>
                            <select id="filterConc" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-white outline-none"></select>
                        </div>
                        <div class="sm:col-span-2 lg:col-span-3 grid grid-cols-[minmax(0,1fr)_minmax(118px,1.35fr)] gap-2">
                            <div>
                                <label for="filterAngkatan" class="block text-xs font-semibold text-slate-600 mb-1">Angkatan</label>
                                <select id="filterAngkatan" class="w-full px-2.5 py-2 text-xs rounded-xl border border-slate-300 bg-white outline-none"></select>
                            </div>
                            <div>
                                <label for="sortAngkatan" class="block text-xs font-semibold text-slate-600 mb-1">Urutkan</label>
                                <select id="sortAngkatan" class="w-full px-2.5 py-2 text-xs rounded-xl border border-slate-300 bg-white outline-none">
                                    <option value="default">Urutan Asli</option>
                                    <option value="desc">Terbaru</option>
                                    <option value="asc">Terlama</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="adm-tablewrap">
                        <table class="adm-table">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Mahasiswa</th>
                                    <th>NPM</th>
                                    <th>Angkatan</th>
                                    <th>Tahun</th>
                                    <th>Judul Skripsi</th>
                                    <th>Konsentrasi</th>
                                    <th>Pembimbing 1</th>
                                    <th>Pembimbing 2</th>
                                    <th>Penguji 1</th>
                                    <th>Penguji 2</th>
                                    <th>Status</th>
                                    <th>Catatan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="studentRows"></tbody>
                        </table>
                    </div>

                    <div id="studentPagination" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-1"></div>

                    <div class="flex flex-wrap gap-2">
                        <button type="button" id="exportCsv" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-[#0B2A4A] text-xs font-bold transition">Ekspor CSV</button>
                        <button type="button" id="backup" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-[#0B2A4A] text-xs font-bold transition">Cadangkan Data (JSON)</button>
                        <label class="inline-flex items-center px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-[#0B2A4A] text-xs font-bold transition cursor-pointer">
                            Pulihkan Data JSON
                            <input id="restore" type="file" accept=".json,application/json" hidden>
                        </label>
                    </div>
                </div>
            </section>

            {{-- 3. Rekap Dosen --}}
            <section id="rekap" class="hidden space-y-4">
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="text-base font-bold text-[#0B2A4A] font-heading">Rekap Monitoring Masing-Masing Tahun &amp; Seluruh Tahun</h2>
                            <p class="text-xs text-slate-500">Klik kartu tahun atau pilih filter di bawah untuk melihat rekap bimbingan &amp; pengujian per tahun maupun gabungan seluruh tahun.</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <select id="rekapYearSelect" aria-label="Filter Tahun Rekap Dosen" class="px-3 py-1.5 text-xs font-bold rounded-lg border border-slate-300 bg-white text-[#0B2A4A] outline-none"></select>
                            <button type="button" id="exportRekapCsv" class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-[#0B2A4A] text-xs font-bold transition">Ekspor Rekap CSV</button>
                        </div>
                    </div>
                    <div id="rekapYearCards" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3"></div>
                </div>
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs space-y-3">
                    <h2 class="text-base font-bold text-[#0B2A4A] font-heading">Grafik Beban Bimbingan dan Pengujian Dosen <span id="rekapChartPeriod" class="text-xs font-semibold text-[#0070BA]"></span></h2>
                    <p class="text-xs text-slate-500">Grafik membandingkan jumlah bimbingan dan pengujian untuk setiap dosen. Biru = bimbingan; oranye = pengujian.</p>
                    <div class="flex flex-wrap gap-4 text-xs text-slate-600">
                        <span class="inline-flex items-center gap-1.5"><i class="inline-block w-2.5 h-2.5 rounded-xs" style="background:#3276b8"></i>Bimbingan</span>
                        <span class="inline-flex items-center gap-1.5"><i class="inline-block w-2.5 h-2.5 rounded-xs" style="background:#e69a3a"></i>Pengujian</span>
                    </div>
                    <div id="lecturerWorkloadChart" aria-label="Grafik beban bimbingan dan pengujian dosen"></div>
                </div>
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs space-y-3">
                    <h2 class="text-base font-bold text-[#0B2A4A] font-heading">Rekapitulasi Bimbingan dan Pengujian Dosen <span id="rekapTablePeriod" class="text-xs font-semibold text-[#0070BA]"></span></h2>
                    <p class="text-xs text-slate-500">Perhitungan otomatis berdasarkan penugasan pada periode terpilih. Pembimbing 1/2 dan Penguji 1/2 dihitung terpisah.</p>
                    <div class="adm-tablewrap">
                        <table class="adm-table">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Dosen</th>
                                    <th>Pembimbing 1</th>
                                    <th>Pembimbing 2</th>
                                    <th>Total Bimbingan</th>
                                    <th>Penguji 1</th>
                                    <th>Penguji 2</th>
                                    <th>Total Ujian</th>
                                    <th>Total Penugasan</th>
                                </tr>
                            </thead>
                            <tbody id="lecturerRows"></tbody>
                        </table>
                    </div>
                </div>
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs space-y-3">
                    <h2 class="text-base font-bold text-[#0B2A4A] font-heading">Rekap Monitoring Skripsi per Tahun &amp; Seluruh Tahun</h2>
                    <p class="text-xs text-slate-500">Ringkasan jumlah mahasiswa dan penugasan bimbingan/pengujian pada masing-masing tahun serta akumulasi seluruh tahun.</p>
                    <div class="adm-tablewrap">
                        <table class="adm-table">
                            <thead>
                                <tr>
                                    <th>Tahun Monitoring</th>
                                    <th>Jumlah Mahasiswa</th>
                                    <th>Pembimbing 1</th>
                                    <th>Pembimbing 2</th>
                                    <th>Total Bimbingan</th>
                                    <th>Penguji 1</th>
                                    <th>Penguji 2</th>
                                    <th>Total Ujian</th>
                                    <th>Validasi Kelulusan</th>
                                </tr>
                            </thead>
                            <tbody id="rekapYearSummaryRows"></tbody>
                            <tfoot id="rekapYearTotalRow" class="bg-[#eaf1f8] text-[#0B2A4A] font-bold"></tfoot>
                        </table>
                    </div>
                </div>
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs space-y-3">
                    <h2 class="text-base font-bold text-[#0B2A4A] font-heading">Perbandingan Beban Dosen per Tahun &amp; Rekap Seluruh Tahun</h2>
                    <p class="text-xs text-slate-500">Rekap total penugasan masing-masing dosen di setiap tahun (B = Bimbingan, U = Pengujian, Tot = Total) beserta total seluruh tahun.</p>
                    <div id="rekapDosenPerTahunContainer" class="adm-tablewrap"></div>
                </div>
            </section>

            {{-- 4. Referensi --}}
            <section id="referensi" class="hidden space-y-4">
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs space-y-3">
                    <h2 class="text-base font-bold text-[#0B2A4A] font-heading">Daftar Dosen</h2>
                    <p class="text-xs text-slate-500">Masukkan nama dosen satu per baris. Secara bawaan daftar ini terhubung ke direktori dosen aktif Prodi Teknik Sipil UNSIL.</p>
                    <textarea id="lecturers" rows="7" placeholder="Nama dosen 1&#10;Nama dosen 2" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 focus:border-[#0070BA] outline-none"></textarea>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" onclick="sortReference('lecturers','asc')" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-xs font-bold text-[#0B2A4A] transition">Urutkan A–Z</button>
                        <button type="button" onclick="sortReference('lecturers','desc')" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-xs font-bold text-[#0B2A4A] transition">Urutkan Z–A</button>
                        <button type="button" id="saveLecturers" class="px-4 py-2 rounded-xl bg-[#0B2A4A] hover:bg-[#0070BA] text-white text-xs font-bold transition">Simpan Daftar Dosen</button>
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs space-y-3">
                    <h2 class="text-base font-bold text-[#0B2A4A] font-heading">Daftar Konsentrasi</h2>
                    <textarea id="concentrations" rows="5" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 focus:border-[#0070BA] outline-none"></textarea>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" onclick="sortReference('concentrations','asc')" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-xs font-bold text-[#0B2A4A] transition">Urutkan A–Z</button>
                        <button type="button" onclick="sortReference('concentrations','desc')" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-xs font-bold text-[#0B2A4A] transition">Urutkan Z–A</button>
                        <button type="button" id="saveConcentrations" class="px-4 py-2 rounded-xl bg-[#0B2A4A] hover:bg-[#0070BA] text-white text-xs font-bold transition">Simpan Konsentrasi</button>
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs space-y-2">
                    <h2 class="text-base font-bold text-[#0B2A4A] font-heading">Status Proses Skripsi</h2>
                    <p class="text-xs text-slate-500">Tujuh tahapan sesuai pengaturan Program Studi.</p>
                    <div id="statusList" class="text-xs sm:text-sm text-slate-700 space-y-1 pt-1"></div>
                </div>
            </section>

            {{-- 4b. Daftar Kerja Praktik --}}
            <section id="kp" class="hidden space-y-4">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
                        <small class="block text-xs text-slate-500 font-medium mb-1">Total Peserta KP</small>
                        <strong id="kpTotal" class="text-2xl sm:text-3xl font-extrabold text-[#0B2A4A]">0</strong>
                    </div>
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
                        <small class="block text-xs text-slate-500 font-medium mb-1">Terjadwal</small>
                        <strong id="kpTerjadwal" class="text-2xl sm:text-3xl font-extrabold text-[#0070BA]">0</strong>
                    </div>
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
                        <small class="block text-xs text-slate-500 font-medium mb-1">Berlangsung</small>
                        <strong id="kpBerlangsung" class="text-2xl sm:text-3xl font-extrabold text-amber-600">0</strong>
                    </div>
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs">
                        <small class="block text-xs text-slate-500 font-medium mb-1">Selesai</small>
                        <strong id="kpSelesai" class="text-2xl sm:text-3xl font-extrabold text-emerald-700">0</strong>
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs space-y-4">
                    <h2 id="kpFormTitle" class="text-base font-bold text-[#0B2A4A] font-heading">Tambah Peserta Kerja Praktik</h2>
                    <input id="kpEditId" type="hidden">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        <div>
                            <label for="kpNama" class="block text-xs font-semibold text-slate-600 mb-1">Nama Mahasiswa *</label>
                            <input id="kpNama" placeholder="Nama lengkap" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 focus:border-[#0070BA] focus:ring-2 focus:ring-blue-100 outline-none">
                        </div>
                        <div>
                            <label for="kpNpm" class="block text-xs font-semibold text-slate-600 mb-1">NPM *</label>
                            <input id="kpNpm" placeholder="Nomor Pokok Mahasiswa" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 focus:border-[#0070BA] focus:ring-2 focus:ring-blue-100 outline-none">
                        </div>
                        <div>
                            <label for="kpAngkatan" class="block text-xs font-semibold text-slate-600 mb-1">Angkatan *</label>
                            <select id="kpAngkatan" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-white focus:border-[#0070BA] outline-none"></select>
                        </div>
                        <div>
                            <label for="kpStatus" class="block text-xs font-semibold text-slate-600 mb-1">Status *</label>
                            <select id="kpStatus" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-white focus:border-[#0070BA] outline-none"></select>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="kpPerusahaan" class="block text-xs font-semibold text-slate-600 mb-1">Nama Perusahaan / Instansi *</label>
                            <input id="kpPerusahaan" placeholder="Contoh: PT Wijaya Karya (Persero) Tbk" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 focus:border-[#0070BA] outline-none">
                        </div>
                        <div>
                            <label for="kpDosenWali" class="block text-xs font-semibold text-slate-600 mb-1">Dosen Wali *</label>
                            <select id="kpDosenWali" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-white focus:border-[#0070BA] outline-none"></select>
                        </div>
                        <div>
                            <label for="kpDosenPenguji" class="block text-xs font-semibold text-slate-600 mb-1">Dosen Penguji *</label>
                            <select id="kpDosenPenguji" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-white focus:border-[#0070BA] outline-none"></select>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="kpDosenPembimbingLapangan" class="block text-xs font-semibold text-slate-600 mb-1">Dosen Pembimbing Lapangan</label>
                            <input id="kpDosenPembimbingLapangan" placeholder="Nama pembimbing lapangan" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 focus:border-[#0070BA] outline-none">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="kpWaktu" class="block text-xs font-semibold text-slate-600 mb-1">Waktu Pelaksanaan *</label>
                            <input id="kpWaktu" placeholder="Contoh: 1 Juli – 31 Agustus 2026" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 focus:border-[#0070BA] outline-none">
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" id="kpSave" class="px-4 py-2 rounded-xl bg-[#0B2A4A] hover:bg-[#0070BA] text-white text-xs font-bold transition">Simpan Peserta KP</button>
                        <button type="button" id="kpClear" class="px-4 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition">Bersihkan Form</button>
                    </div>
                    <p class="text-xs text-slate-500">Data peserta Kerja Praktik tersimpan ke database dan tersinkron langsung dengan Panel Admin Prodi.</p>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-base font-bold text-[#0B2A4A] font-heading">Daftar Mahasiswa Kerja Praktik</h2>
                        <button type="button" id="kpExportCsv" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-[#0B2A4A] text-xs font-bold transition">Ekspor CSV KP</button>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        <div class="sm:col-span-2">
                            <label for="kpSearch" class="block text-xs font-semibold text-slate-600 mb-1">Cari nama, NPM, perusahaan, atau dosen</label>
                            <input id="kpSearch" placeholder="Ketik untuk mencari peserta KP..." class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 focus:border-[#0070BA] outline-none">
                        </div>
                        <div>
                            <label for="kpFilterStatus" class="block text-xs font-semibold text-slate-600 mb-1">Filter status</label>
                            <select id="kpFilterStatus" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-white outline-none"></select>
                        </div>
                        <div>
                            <label for="kpFilterAngkatan" class="block text-xs font-semibold text-slate-600 mb-1">Filter angkatan</label>
                            <select id="kpFilterAngkatan" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-white outline-none"></select>
                        </div>
                    </div>

                    <div class="adm-tablewrap">
                        <table class="adm-table">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Mahasiswa</th>
                                    <th>NPM</th>
                                    <th>Angkatan</th>
                                    <th>Nama Perusahaan</th>
                                    <th>Dosen Wali</th>
                                    <th>Dosen Penguji</th>
                                    <th>Dosen Pembimbing Lapangan</th>
                                    <th>Waktu Pelaksanaan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="kpRows"></tbody>
                        </table>
                    </div>
                </div>
            </section>

            {{-- 5. Surat Prodi Teknik Sipil (Terintegrasi Template Cepat) --}}
            <section id="suratumum" class="hidden space-y-4">
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs space-y-4 no-print">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                        <div>
                            <h2 class="text-base font-bold text-[#0B2A4A] font-heading">Generator Surat Prodi Teknik Sipil</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Untuk undangan rapat/kegiatan, izin survei penelitian, surat undangan seminar/sidang, dan administrasi Program Studi Teknik Sipil.</p>
                        </div>
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 shrink-0">
                            <select id="generalTemplateSelect" class="w-full sm:w-72 px-3 py-2 text-xs rounded-xl border border-blue-200 bg-blue-50/50 text-[#0B2A4A] font-medium outline-none">
                                <option value="">Gunakan Contoh Format Resmi...</option>
                                <option value="undangan">Contoh: Undangan Kegiatan / Lokakarya</option>
                                <option value="izin_survei">Contoh: Permohonan Izin Survei / Penelitian</option>
                                <option value="seminar_sidang">Contoh: Surat Undangan Seminar dan Sidang</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-[11px] font-semibold text-slate-500">Template Cepat:</span>
                        <button type="button" data-general-preset="undangan" class="px-2.5 py-1 rounded-lg border border-blue-200 bg-blue-50 hover:bg-blue-100 text-[11px] font-semibold text-[#0B2A4A] transition">Undangan Rapat / Lokakarya</button>
                        <button type="button" data-general-preset="izin_survei" class="px-2.5 py-1 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-[11px] font-semibold text-slate-700 transition">Izin Survei Penelitian</button>
                        <button type="button" data-general-preset="seminar_sidang" class="px-2.5 py-1 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-[11px] font-semibold text-slate-700 transition">Surat Undangan Seminar dan Sidang</button>
                    </div>

                    <div id="generalFormFields" class="space-y-4">

                    <div class="p-3.5 rounded-xl border border-blue-200 bg-blue-50/40 space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                            <p class="text-xs font-bold text-[#0B2A4A]">Isi identitas</p>
                            <span class="text-[11px] text-slate-500">Isi surat &amp; pratinjau langsung terbentuk otomatis.</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                            <div class="sm:col-span-2">
                                <label for="qStudent" class="block text-[11px] font-semibold text-slate-600 mb-1">Data mahasiswa</label>
                                <select id="qStudent" class="w-full px-2.5 py-1.5 text-xs sm:text-sm rounded-lg border border-slate-300 bg-white outline-none"></select>
                            </div>
                            <div class="sm:col-span-2">
                                <label for="qPurpose" class="block text-[11px] font-semibold text-slate-600 mb-1">Kepentingan / Acara</label>
                                <input id="qPurpose" autocomplete="off" placeholder="Lokakarya / Survei Penelitian" class="w-full px-2.5 py-1.5 text-xs sm:text-sm rounded-lg border border-slate-300 bg-white outline-none">
                            </div>
                            <div>
                                <label for="qIdentityName" class="block text-[11px] font-semibold text-slate-600 mb-1">Nama Mahasiswa / Pemohon</label>
                                <input id="qIdentityName" autocomplete="off" placeholder="Didan Ramdani" class="w-full px-2.5 py-1.5 text-xs sm:text-sm rounded-lg border border-slate-300 bg-white outline-none">
                            </div>
                            <div>
                                <label for="qIdentityNim" class="block text-[11px] font-semibold text-slate-600 mb-1">NPM</label>
                                <input id="qIdentityNim" autocomplete="off" placeholder="227011077" class="w-full px-2.5 py-1.5 text-xs sm:text-sm rounded-lg border border-slate-300 bg-white outline-none">
                            </div>
                            <div>
                                <label for="qDate" class="block text-[11px] font-semibold text-slate-600 mb-1">Hari / Tanggal Kegiatan</label>
                                <input id="qDate" autocomplete="off" type="date" value="2026-12-08" class="w-full px-2.5 py-1.5 text-xs sm:text-sm rounded-lg border border-slate-300 bg-white outline-none">
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label for="qTime" class="block text-[11px] font-semibold text-slate-600 mb-1">Waktu</label>
                                    <input id="qTime" autocomplete="off" placeholder="09:00 WIB" class="w-full px-2.5 py-1.5 text-xs sm:text-sm rounded-lg border border-slate-300 bg-white outline-none">
                                </div>
                                <div>
                                    <label for="qPlace" class="block text-[11px] font-semibold text-slate-600 mb-1">Tempat / Tujuan</label>
                                    <input id="qPlace" autocomplete="off" placeholder="Ruang Rapat / Lokasi" class="w-full px-2.5 py-1.5 text-xs sm:text-sm rounded-lg border border-slate-300 bg-white outline-none">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        <div>
                            <label for="generalNumber" class="block text-xs font-semibold text-slate-600 mb-1">Nomor Surat</label>
                            <input id="generalNumber" autocomplete="off" placeholder="Contoh: 3569/UN.58.13/OK.01.00/2026" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 outline-none">
                        </div>
                        <div>
                            <label for="generalAttachment" class="block text-xs font-semibold text-slate-600 mb-1">Lampiran</label>
                            <input id="generalAttachment" autocomplete="off" placeholder="- / 1 berkas" value="-" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 outline-none">
                        </div>
                        <div>
                            <label for="generalDate" class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Surat</label>
                            <input id="generalDate" autocomplete="off" type="date" value="{{ now()->format('Y-m-d') }}" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 outline-none">
                        </div>
                        <div>
                            <label for="generalCity" class="block text-xs font-semibold text-slate-600 mb-1">Kota Penerbitan</label>
                            <input id="generalCity" autocomplete="off" value="Tasikmalaya" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 outline-none">
                        </div>
                        <div class="sm:col-span-2 lg:col-span-4">
                            <label for="generalSubject" class="block text-xs font-semibold text-slate-600 mb-1">Hal / Perihal</label>
                            <input id="generalSubject" autocomplete="off" placeholder="Terisi otomatis dari Kepentingan/Acara" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 outline-none">
                        </div>
                        <div>
                            <label for="generalSigner" class="block text-xs font-semibold text-slate-600 mb-1">Nama Penandatangan</label>
                            <input id="generalSigner" autocomplete="off" value="{{ $defaultSigner }}" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 outline-none">
                        </div>
                        <div>
                            <label for="generalNip" class="block text-xs font-semibold text-slate-600 mb-1">NIP Penandatangan</label>
                            <input id="generalNip" autocomplete="off" value="198008032015041003" placeholder="Masukkan NIP Penandatangan" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 outline-none">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="generalPosition" class="block text-xs font-semibold text-slate-600 mb-1">Jabatan Penandatangan</label>
                            <input id="generalPosition" autocomplete="off" value="Ketua Program Studi Teknik Sipil" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 outline-none">
                        </div>
                        <details class="sm:col-span-2 lg:col-span-4 rounded-xl border border-slate-200 bg-slate-50/70 p-3">
                            <summary class="cursor-pointer text-xs font-bold text-[#0B2A4A] select-none">Penyesuaian</summary>
                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-3 mt-3">
                                <div>
                                    <label for="generalTo" class="block text-xs font-semibold text-slate-600 mb-1">Kepada (Yth.)</label>
                                    <textarea id="generalTo" autocomplete="off" rows="7" placeholder="Yth. Bapak/Ibu:&#10;1. ...&#10;di tempat" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white outline-none"></textarea>
                                </div>
                                <div class="lg:col-span-2">
                                    <label for="generalBody" class="block text-xs font-semibold text-slate-600 mb-1">Isi Teks Surat</label>
                                    <textarea id="generalBody" autocomplete="off" rows="7" placeholder="Dengan hormat,&#10;&#10;Tuliskan isi pokok surat..." class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-white outline-none"></textarea>
                                </div>
                            </div>
                        </details>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <button type="button" id="generalPreview" class="px-4 py-2 rounded-xl bg-[#0B2A4A] hover:bg-[#0070BA] text-white text-xs font-bold transition">Tampilkan / Perbarui Pratinjau</button>
                        <button type="button" id="generalPrint" class="px-4 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-[#0B2A4A] text-xs font-bold transition">Cetak / Simpan sebagai PDF</button>
                        <button type="button" id="generalDownloadDocx" class="px-4 py-2 rounded-xl border border-blue-200 bg-blue-50 hover:bg-blue-100 text-[#0B2A4A] text-xs font-bold transition inline-flex items-center gap-1.5"><i class="fa-solid fa-file-word text-[#0070BA]"></i>Unduh Word (.docx)</button>
                        <button type="button" id="generalClear" class="px-4 py-2 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition">Kosongkan Formulir</button>
                    </div>
                    <p class="text-xs text-slate-500">Draft pratinjau tidak disimpan ke Arsip Surat. Data otomatis tercatat ke Panel Admin saat Anda klik Cetak / Simpan sebagai PDF atau Unduh Word (.docx).</p>
                    </div>
                </div>

                <div id="generalPreviewCard" class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs print-panel">
                    <h2 class="text-base font-bold text-[#0B2A4A] font-heading mb-4 no-print">Pratinjau Surat Umum — Kertas A4</h2>
                    <div id="generalLetterPreview" class="letter-preview-desk"><p class="text-xs text-slate-500 text-center py-6">Isi formulir dan tekan Tampilkan / Perbarui Pratinjau.</p></div>
                </div>

                {{-- Template Cepat: Surat Undangan Seminar dan Sidang --}}
                <div id="surat" class="hidden space-y-4">
                    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs space-y-4 no-print">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <h2 class="text-base font-bold text-[#0B2A4A] font-heading">Surat Undangan Seminar dan Sidang</h2>
                                <p class="text-xs text-slate-500 mt-0.5">Pilih mahasiswa untuk mengambil majelis pembimbing dan penguji dari data monitoring. Format bawaan menghasilkan 1 surat kolektif resmi UNSIL.</p>
                            </div>
                            @if ($canManageDb)
                                <div class="w-full sm:w-72">
                                    <select id="inviteArchiveSelect" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 bg-slate-50 outline-none">
                                        <option value="">Muat dari Arsip Surat Undangan...</option>
                                    </select>
                                </div>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                            <div class="sm:col-span-2">
                                <label for="letterStudent" class="block text-xs font-semibold text-slate-600 mb-1">Mahasiswa *</label>
                                <select id="letterStudent" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-white outline-none"></select>
                            </div>
                            <div>
                                <label for="letterType" class="block text-xs font-semibold text-slate-600 mb-1">Jenis kegiatan *</label>
                                <select id="letterType" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-white outline-none">
                                    <option value="Ujian Proposal Penelitian">Ujian Proposal Penelitian</option>
                                    <option value="Ujian Hasil Penelitian">Ujian Hasil Penelitian</option>
                                    <option value="Ujian Sidang Skripsi">Ujian Sidang Skripsi</option>
                                    <option value="Seminar Proposal">Seminar Proposal</option>
                                    <option value="Seminar Hasil">Seminar Hasil</option>
                                    <option value="Sidang Akhir">Sidang Akhir</option>
                                </select>
                            </div>
                            <div>
                                <label for="letterNumber" class="block text-xs font-semibold text-slate-600 mb-1">Nomor surat</label>
                                <input id="letterNumber" placeholder="289/UN.58.13.02/UN/2026" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 outline-none">
                            </div>
                            <div>
                                <label for="letterAttachment" class="block text-xs font-semibold text-slate-600 mb-1">Lampiran</label>
                                <input id="letterAttachment" value="-" placeholder="-" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 outline-none">
                            </div>
                            <div>
                                <label for="letterDate" class="block text-xs font-semibold text-slate-600 mb-1">Hari/Tanggal kegiatan *</label>
                                <input id="letterDate" type="date" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 outline-none">
                            </div>
                            <div>
                                <label for="letterTime" class="block text-xs font-semibold text-slate-600 mb-1">Waktu *</label>
                                <input id="letterTime" placeholder="09:00 WIB" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 outline-none">
                            </div>
                            <div>
                                <label for="letterPlace" class="block text-xs font-semibold text-slate-600 mb-1">Tempat *</label>
                                <input id="letterPlace" placeholder="Ruang Seminar FT3-1E" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 outline-none">
                            </div>
                            <div>
                                <label for="letterIssueDate" class="block text-xs font-semibold text-slate-600 mb-1">Tanggal surat</label>
                                <input id="letterIssueDate" type="date" value="{{ now()->format('Y-m-d') }}" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 outline-none">
                            </div>
                            <div>
                                <label for="letterIssuePlace" class="block text-xs font-semibold text-slate-600 mb-1">Lokasi penerbitan surat</label>
                                <input id="letterIssuePlace" value="Tasikmalaya" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 outline-none">
                            </div>
                            <div class="sm:col-span-2">
                                <label for="letterHeaderAddress" class="block text-xs font-semibold text-slate-600 mb-1">Alamat/kontak resmi pada kop surat (opsional)</label>
                                <input id="letterHeaderAddress" placeholder="Isi alamat, telepon, email, atau website resmi fakultas" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 outline-none">
                            </div>
                            <div>
                                <label for="letterSigner" class="block text-xs font-semibold text-slate-600 mb-1">Nama penandatangan</label>
                                <input id="letterSigner" value="{{ $defaultSigner }}" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 outline-none">
                            </div>
                            <div>
                                <label for="letterNip" class="block text-xs font-semibold text-slate-600 mb-1">NIP penandatangan</label>
                                <input id="letterNip" value="198008032015041003" placeholder="NIP Ketua Program Studi" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 outline-none">
                            </div>
                            <div>
                                <label for="letterPosition" class="block text-xs font-semibold text-slate-600 mb-1">Jabatan penandatangan</label>
                                <input id="letterPosition" value="Ketua Program Studi Teknik Sipil" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 outline-none">
                            </div>
                            <div>
                                <label for="letterOutputMode" class="block text-xs font-semibold text-slate-600 mb-1">Format undangan</label>
                                <select id="letterOutputMode" class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-white outline-none">
                                    <option value="collective">Kolektif Majelis (Format Resmi UNSIL)</option>
                                    <option value="individual">Terpisah per Dosen</option>
                                </select>
                            </div>
                            <div class="sm:col-span-2 lg:col-span-4">
                                <label for="letterNotes" class="block text-xs font-semibold text-slate-600 mb-1">Catatan tambahan (opsional)</label>
                                <textarea id="letterNotes" rows="2" placeholder="Contoh: Dimohon hadir 15 menit sebelum kegiatan dimulai." class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 outline-none"></textarea>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/70 space-y-3">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-1.5" id="letterRoleFilter">
                                    <span class="text-[11px] font-bold text-[#0B2A4A] uppercase tracking-wider mr-1">Filter Yth.:</span>
                                    <button type="button" data-role-filter="all" class="px-2.5 py-1 rounded-lg bg-[#0B2A4A] text-white text-[11px] font-bold transition">Semua Majelis</button>
                                    <button type="button" data-role-filter="penguji" class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white text-[#0B2A4A] text-[11px] font-bold transition">Penguji Saja</button>
                                    <button type="button" data-role-filter="penguji_utama" class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white text-[#0B2A4A] text-[11px] font-bold transition">Penguji Utama</button>
                                    <button type="button" data-role-filter="pembimbing" class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white text-[#0B2A4A] text-[11px] font-bold transition">Pembimbing Saja</button>
                                </div>
                                <div class="flex items-center gap-2">
                                    <input id="letterRecipientSearch" autocomplete="off" placeholder="Filter nama dosen..." class="w-full sm:w-48 px-2.5 py-1.5 text-xs rounded-lg border border-slate-300 bg-white outline-none">
                                    <button type="button" id="loadRecipients" class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-[11px] font-bold text-[#0B2A4A] whitespace-nowrap transition">Muat Ulang</button>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                <div>
                                    <label for="extraPengujiUtama" class="block text-[11px] font-semibold text-slate-600 mb-1">Filter / Pilih Penguji Utama (Yth.)</label>
                                    <select id="extraPengujiUtama" class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-slate-300 bg-white outline-none"></select>
                                </div>
                                <div>
                                    <label for="extraPenguji" class="block text-[11px] font-semibold text-slate-600 mb-1">Filter / Pilih Penguji Pendamping (Yth.)</label>
                                    <select id="extraPenguji" class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-slate-300 bg-white outline-none"></select>
                                </div>
                            </div>

                            <div>
                                <h3 class="text-xs font-bold text-[#0B2A4A] uppercase tracking-wider mb-2">Pilih dosen penerima undangan (Yth.)</h3>
                                <div id="letterRecipients" class="grid grid-cols-1 md:grid-cols-2 gap-2.5 text-xs">
                                    <p class="text-slate-500">Pilih mahasiswa terlebih dahulu.</p>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <button type="button" id="generateLetters" class="px-4 py-2 rounded-xl bg-[#0B2A4A] hover:bg-[#0070BA] text-white text-xs font-bold transition">Buat Surat Undangan</button>
                            <button type="button" id="printLetters" class="px-4 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-[#0B2A4A] text-xs font-bold transition">Cetak / Simpan PDF</button>
                            <button type="button" id="downloadLettersDocx" class="px-4 py-2 rounded-xl border border-blue-200 bg-blue-50 hover:bg-blue-100 text-[#0B2A4A] text-xs font-bold transition inline-flex items-center gap-1.5"><i class="fa-solid fa-file-word text-[#0070BA]"></i>Unduh Word (.docx)</button>
                        </div>
                        <p class="text-xs text-slate-500">Draft pratinjau tidak disimpan ke Arsip Surat. Data otomatis tercatat ke Panel Admin saat Anda klik Cetak / Simpan PDF atau Unduh Word (.docx).</p>
                    </div>

                    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs print-panel">
                        <h2 class="text-base font-bold text-[#0B2A4A] font-heading mb-4 no-print">Pratinjau Surat</h2>
                        <div id="letterPreview" class="letter-preview-desk"><p class="text-xs text-slate-500 text-center py-6">Surat yang dibuat akan tampil di sini dalam format A4 resmi UNSIL.</p></div>
                    </div>
                </div>
            </section>
        </div>
    </section>

    <div id="admToast" class="adm-toast hidden" role="status" aria-live="polite"></div>

    <script>
        (function () {
            const KOP_URL = @json(asset('images/kop-surat-unsil.png') . '?v=' . filemtime(public_path('images/kop-surat-unsil.png')));
            const CAN_MANAGE_DB = @json($canManageDb);
            const CSRF_TOKEN = @json(csrf_token());
            const DEFAULT_STATUS = @json($statuses);
            const DEFAULT_CONC = @json($concentrations);
            const CURRENT_YEAR = @json(now()->format('Y'));
            let DEFAULT_SIGNER = @json($defaultSigner);
            let activeMonitoringYear = 'ALL';
            let activeSubTab = 'dashboard';
            const STUDENTS_PER_PAGE = 10;
            let currentStudentPage = 1;
            const ENDPOINTS = {
                studentStore: @json(route('administrasi.students.store')),
                studentDeleteBase: @json(url('/administrasi/students')),
                kpStore: @json(route('administrasi.kp.store')),
                kpDeleteBase: @json(url('/administrasi/kp')),
                referensiSave: @json(route('administrasi.referensi.save')),
                restoreBackup: @json(route('administrasi.restore')),
                letterStore: @json(route('administrasi.letters.store')),
                letterDocx: @json(route('administrasi.letters.docx')),
            };

            let db = {
                students: @json($students),
                kpParticipants: @json($kpParticipants),
                kpStatuses: @json($kpStatuses),
                lecturers: @json($lecturers),
                concentrations: @json($concentrations),
                years: @json($years),
                statuses: @json($statuses),
            };
            let savedSurats = @json($savedSurats);
            const initialSurat = @json($initialSurat);
            const initialModule = @json($initialModule);
            const initialProdiTemplate = @json($initialProdiTemplate ?? 'undangan');

            function toast(msg) {
                const el = document.getElementById('admToast');
                el.textContent = msg;
                el.classList.remove('hidden');
                clearTimeout(window.__admToastTimer);
                window.__admToastTimer = setTimeout(() => el.classList.add('hidden'), 2600);
            }

            function esc(s) {
                return String(s ?? '').replace(/[&<>"']/g, (c) => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#39;',
                }[c]));
            }

            function val(id) {
                const el = document.getElementById(id);
                return el ? el.value.trim() : '';
            }

            async function apiRequest(url, method, payload) {
                const res = await fetch(url, {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                    },
                    body: payload ? JSON.stringify(payload) : null,
                });
                if (!res.ok) {
                    const data = await res.json().catch(() => ({}));
                    throw new Error(data.message || `Gagal menyimpan (${res.status})`);
                }
                return res.json();
            }

            function requireAdminNotice() {
                toast('Login Admin Prodi (/admin/login) untuk menyimpan ke database pusat.');
            }

            function options(el, arr, placeholder = '— Pilih —', preserveValue = '') {
                if (!el) return;
                const list = preserveValue && !arr.includes(preserveValue) ? [...arr, preserveValue] : arr;
                el.innerHTML = `<option value="">${placeholder}</option>` + list.map((x) => `<option value="${esc(x)}">${esc(x)}</option>`).join('');
            }

            function studentTahun(x) {
                return String(x?.tahun || CURRENT_YEAR).trim() || CURRENT_YEAR;
            }

            function availableYears() {
                return [...new Set([
                    CURRENT_YEAR,
                    ...(Array.isArray(db.years) ? db.years : []),
                    ...db.students.map((x) => studentTahun(x)),
                ].map((y) => String(y).trim()))].filter((y) => /^\d{4}$/.test(y)).sort((a, b) => b.localeCompare(a, 'id', { numeric: true }));
            }

            function monitoringStudents(year = activeMonitoringYear) {
                return year === 'ALL'
                    ? db.students
                    : db.students.filter((x) => studentTahun(x) === String(year));
            }

            function periodLabel(year = activeMonitoringYear) {
                return year === 'ALL' ? 'Seluruh Tahun' : `Tahun ${year}`;
            }

            function computeYearRecap(rows) {
                const p1 = rows.filter((x) => Boolean(x.p1)).length;
                const p2 = rows.filter((x) => Boolean(x.p2)).length;
                const u1 = rows.filter((x) => Boolean(x.u1)).length;
                const u2 = rows.filter((x) => Boolean(x.u2)).length;
                return {
                    total: rows.length,
                    p1,
                    p2,
                    b: p1 + p2,
                    u1,
                    u2,
                    u: u1 + u2,
                    lulus: rows.filter((x) => x.status === 'Validasi Kelulusan').length,
                };
            }

            function renderYearBar() {
                const years = availableYears();
                if (activeMonitoringYear !== 'ALL' && !years.includes(activeMonitoringYear)) {
                    activeMonitoringYear = 'ALL';
                }
                const pills = [
                    { key: 'ALL', label: `Seluruh Tahun (${db.students.length})` },
                    ...years.map((y) => ({ key: y, label: `Tahun ${y} (${db.students.filter((s) => studentTahun(s) === y).length})` })),
                ];
                document.getElementById('yearFilterPills').innerHTML = pills.map((p) => {
                    const active = activeMonitoringYear === p.key;
                    return `<button type="button" onclick="setMonitoringYear('${esc(p.key)}')" class="px-3 py-1.5 rounded-lg border text-xs font-bold transition ${active ? 'bg-[#0070BA] text-white border-[#0070BA] shadow-xs' : 'bg-slate-50 text-[#0B2A4A] border-slate-200 hover:border-[#0070BA]'}">${esc(p.label)}</button>`;
                }).join('');

                ['monitoringYearSelect', 'rekapYearSelect'].forEach((id) => {
                    const sel = document.getElementById(id);
                    if (!sel) return;
                    sel.innerHTML = `<option value="ALL">Seluruh Tahun (${db.students.length})</option>` + years.map((y) => `<option value="${esc(y)}">Tahun ${esc(y)} (${db.students.filter((s) => studentTahun(s) === y).length})</option>`).join('');
                    sel.value = activeMonitoringYear;
                });

                const labelEl = document.getElementById('activeYearLabel');
                if (labelEl) {
                    labelEl.textContent = `Menampilkan Rekap: ${periodLabel()}`;
                }
            }

            window.setMonitoringYear = function (year) {
                activeMonitoringYear = year || 'ALL';
                currentStudentPage = 1;
                const ft = document.getElementById('filterTahun');
                if (ft) ft.value = activeMonitoringYear === 'ALL' ? '' : activeMonitoringYear;
                if (!val('editId')) {
                    const tahunInput = document.getElementById('tahun');
                    if (tahunInput) {
                        tahunInput.value = activeMonitoringYear !== 'ALL' ? activeMonitoringYear : CURRENT_YEAR;
                    }
                }
                renderYearBar();
                renderStudents();
                renderLecturers();
                renderDashboard();
            };

            function availableAngkatanYears(rows = []) {
                const maxYear = Math.max(Number(CURRENT_YEAR) || 2026, 2026);
                const defaults = Array.from({ length: maxYear - 2015 }, (_, idx) => String(maxYear - idx));
                return [...new Set([
                    ...defaults,
                    ...rows.map((x) => String(x?.angkatan || '').trim()).filter(Boolean),
                ])].sort((a, b) => b.localeCompare(a, 'id', { numeric: true }));
            }

            function angkatanFromNpm(npm) {
                const match = String(npm || '').trim().match(/^(\d{2})/);
                if (!match) return '';
                const year = `20${match[1]}`;
                const num = Number(year);
                const maxYear = Math.max(Number(CURRENT_YEAR) || 2026, 2026);
                return (num >= 2010 && num <= maxYear) ? year : '';
            }

            function setupRefs() {
                const lecturerOptions = [...db.lecturers];
                const concOptions = [...db.concentrations];
                const yearOptions = availableYears();
                const angkatanOptions = [...new Set(db.students.map((x) => String(x.angkatan || '').trim()).filter(Boolean))].sort((a, b) => b.localeCompare(a, 'id', { numeric: true }));
                const studentAngkatanFormOptions = availableAngkatanYears(db.students);
                const kpAngkatanFormOptions = availableAngkatanYears(db.kpParticipants);

                ['p1', 'p2', 'u1', 'u2'].forEach((id) => {
                    const el = document.getElementById(id);
                    const cur = el.value;
                    options(el, lecturerOptions, '— Pilih —', cur);
                    el.value = cur;
                });
                ['extraPengujiUtama', 'extraPenguji'].forEach((id) => {
                    const el = document.getElementById(id);
                    if (!el) return;
                    const cur = el.value;
                    options(el, lecturerOptions, '— Sesuai data mahasiswa / Pilih Penguji —');
                    el.value = lecturerOptions.includes(cur) ? cur : '';
                });

                {
                    const el = document.getElementById('konsentrasi');
                    const cur = el.value;
                    options(el, concOptions, '— Pilih —', cur);
                    el.value = cur;
                }
                {
                    const el = document.getElementById('status');
                    const cur = el.value;
                    options(el, db.statuses);
                    if (cur) el.value = cur;
                }
                {
                    const el = document.getElementById('filterTahun');
                    options(el, yearOptions, 'Seluruh Tahun');
                    el.value = activeMonitoringYear !== 'ALL' && yearOptions.includes(activeMonitoringYear) ? activeMonitoringYear : '';
                }
                {
                    const el = document.getElementById('filterStatus');
                    const cur = el.value;
                    options(el, db.statuses, 'Semua status');
                    el.value = cur;
                }
                {
                    const el = document.getElementById('filterConc');
                    const cur = el.value;
                    options(el, concOptions, 'Semua konsentrasi');
                    el.value = concOptions.includes(cur) ? cur : '';
                }
                {
                    const el = document.getElementById('filterAngkatan');
                    const cur = el.value;
                    options(el, angkatanOptions, 'Semua');
                    el.value = cur;
                }
                {
                    const el = document.getElementById('angkatan');
                    const cur = el?.value || '';
                    options(el, studentAngkatanFormOptions, '— Pilih Tahun —', cur);
                    if (el) el.value = cur;
                }
                {
                    const el = document.getElementById('kpAngkatan');
                    const cur = el?.value || '';
                    options(el, kpAngkatanFormOptions, '— Pilih Tahun —', cur);
                    if (el) el.value = cur;
                }
                const kpAngkatanOptions = [...new Set(db.kpParticipants.map((x) => String(x.angkatan || '').trim()).filter(Boolean))].sort((a, b) => b.localeCompare(a, 'id', { numeric: true }));
                ['kpDosenWali', 'kpDosenPenguji'].forEach((id) => {
                    const el = document.getElementById(id);
                    if (!el) return;
                    const cur = el.value;
                    options(el, lecturerOptions, '— Pilih —', cur);
                    el.value = cur;
                });
                {
                    const el = document.getElementById('kpStatus');
                    const cur = el?.value || 'Terjadwal';
                    options(el, db.kpStatuses);
                    if (el) el.value = db.kpStatuses.includes(cur) ? cur : (db.kpStatuses[0] || 'Terjadwal');
                }
                {
                    const el = document.getElementById('kpFilterStatus');
                    const cur = el?.value || '';
                    options(el, db.kpStatuses, 'Semua status');
                    if (el) el.value = cur;
                }
                {
                    const el = document.getElementById('kpFilterAngkatan');
                    const cur = el?.value || '';
                    options(el, kpAngkatanOptions, 'Semua angkatan');
                    if (el) el.value = cur;
                }

                document.getElementById('lecturers').value = db.lecturers.join('\n');
                document.getElementById('concentrations').value = db.concentrations.join('\n');
                document.getElementById('statusList').innerHTML = db.statuses.map((s, i) => `<p>${i + 1}. ${esc(s)}</p>`).join('');
                renderYearBar();
            }

            window.sortReference = function (id, direction) {
                const el = document.getElementById(id);
                const values = [...new Set(el.value.split(/\r?\n/).map((x) => x.trim()).filter(Boolean))];
                values.sort((a, b) => a.localeCompare(b, 'id', { sensitivity: 'base' }) * (direction === 'desc' ? -1 : 1));
                el.value = values.join('\n');
                toast(direction === 'asc' ? 'Daftar diurutkan A–Z.' : 'Daftar diurutkan Z–A.');
            };

            function clearForm() {
                ['editId', 'nama', 'npm', 'angkatan', 'judul', 'catatan', 'p1', 'p2', 'u1', 'u2', 'konsentrasi', 'status'].forEach((id) => {
                    const el = document.getElementById(id);
                    if (el) el.value = '';
                });
                const tahunInput = document.getElementById('tahun');
                if (tahunInput) {
                    tahunInput.value = activeMonitoringYear !== 'ALL' ? activeMonitoringYear : CURRENT_YEAR;
                }
                document.getElementById('formTitle').textContent = 'Tambah Data Mahasiswa';
            }

            async function saveStudent() {
                if (!CAN_MANAGE_DB) {
                    requireAdminNotice();
                    return;
                }
                const nama = val('nama');
                const npm = val('npm');
                const angkatan = val('angkatan');
                const tahun = val('tahun') || (activeMonitoringYear !== 'ALL' ? activeMonitoringYear : CURRENT_YEAR);
                if (!nama || !npm) { alert('Nama mahasiswa dan NPM wajib diisi.'); return; }
                if (!angkatan) { alert('Angkatan wajib diisi.'); return; }

                const payload = {
                    id: val('editId') ? Number(val('editId')) : null,
                    nama,
                    npm,
                    angkatan,
                    tahun,
                    judul: val('judul'),
                    konsentrasi: val('konsentrasi'),
                    p1: val('p1'),
                    p2: val('p2'),
                    u1: val('u1'),
                    u2: val('u2'),
                    status: val('status') || DEFAULT_STATUS[0],
                    catatan: val('catatan'),
                };

                try {
                    const res = await apiRequest(ENDPOINTS.studentStore, 'POST', payload);
                    const idx = db.students.findIndex((x) => Number(x.id) === Number(res.student.id));
                    if (idx >= 0) db.students[idx] = res.student;
                    else {
                        db.students.push(res.student);
                        currentStudentPage = val('sortAngkatan') === 'desc'
                            ? 1
                            : Math.max(1, Math.ceil(monitoringStudents().length / STUDENTS_PER_PAGE));
                    }
                    clearForm();
                    renderAll();
                    toast('Data mahasiswa tersimpan ke database.');
                } catch (e) {
                    alert(e.message);
                }
            }

            window.editStudent = function (id) {
                const x = db.students.find((s) => Number(s.id) === Number(id));
                if (!x) return;
                document.getElementById('editId').value = x.id;
                setupRefs();
                ['nama', 'npm', 'angkatan', 'tahun', 'judul', 'konsentrasi', 'p1', 'p2', 'u1', 'u2', 'status', 'catatan'].forEach((k) => {
                    const el = document.getElementById(k);
                    if (el) el.value = x[k] || '';
                });
                document.getElementById('formTitle').textContent = 'Edit Data Mahasiswa';
                window.scrollTo({ top: document.getElementById('data').offsetTop - 90, behavior: 'smooth' });
            };

            window.deleteStudent = async function (id) {
                if (!CAN_MANAGE_DB) {
                    requireAdminNotice();
                    return;
                }
                if (!confirm('Hapus data mahasiswa ini dari database?')) return;
                try {
                    await apiRequest(`${ENDPOINTS.studentDeleteBase}/${id}`, 'DELETE');
                    db.students = db.students.filter((x) => Number(x.id) !== Number(id));
                    renderAll();
                    toast('Data mahasiswa dihapus.');
                } catch (e) {
                    alert(e.message);
                }
            };

            function renderStudents() {
                const q = val('search').toLowerCase();
                const fs = val('filterStatus');
                const fc = val('filterConc');
                const fa = val('filterAngkatan');
                const sortDir = val('sortAngkatan');

                let rows = monitoringStudents().filter((x) =>
                    (!q || [x.nama, x.npm, x.judul].join(' ').toLowerCase().includes(q))
                    && (!fs || x.status === fs)
                    && (!fc || x.konsentrasi === fc)
                    && (!fa || String(x.angkatan || '') === fa)
                );

                function createdOrderCompare(a, b) {
                    const ta = Date.parse(a?.created_at || '') || 0;
                    const tb = Date.parse(b?.created_at || '') || 0;
                    if (ta !== tb) return ta - tb;
                    return (Number(a?.id) || 0) - (Number(b?.id) || 0);
                }

                if (sortDir === 'desc') rows = rows.slice().sort((a, b) => createdOrderCompare(b, a));
                if (sortDir === 'asc') rows = rows.slice().sort((a, b) => createdOrderCompare(a, b));

                const totalRows = rows.length;
                const totalPages = Math.max(1, Math.ceil(totalRows / STUDENTS_PER_PAGE));
                if (currentStudentPage > totalPages) currentStudentPage = totalPages;
                if (currentStudentPage < 1) currentStudentPage = 1;

                const startIdx = (currentStudentPage - 1) * STUDENTS_PER_PAGE;
                const pagedRows = rows.slice(startIdx, startIdx + STUDENTS_PER_PAGE);

                document.getElementById('studentRows').innerHTML = pagedRows.map((x, i) => `
                    <tr>
                        <td>${startIdx + i + 1}</td>
                        <td class="font-semibold text-slate-900">${esc(x.nama)}</td>
                        <td>${esc(x.npm)}</td>
                        <td>${esc(x.angkatan || '—')}</td>
                        <td><span class="adm-status">${esc(studentTahun(x))}</span></td>
                        <td>${esc(x.judul || '—')}</td>
                        <td>${esc(x.konsentrasi || '—')}</td>
                        <td>${esc(x.p1 || '—')}</td>
                        <td>${esc(x.p2 || '—')}</td>
                        <td>${esc(x.u1 || '—')}</td>
                        <td>${esc(x.u2 || '—')}</td>
                        <td><span class="adm-status ${x.status === 'Validasi Kelulusan' ? 'done' : (x.status === 'Revisi' ? 'warn' : '')}">${esc(x.status)}</span></td>
                        <td>${esc(x.catatan || '—')}</td>
                        <td class="whitespace-nowrap">
                            ${CAN_MANAGE_DB
                                ? `<button type="button" class="px-2 py-1 text-[11px] font-semibold border border-slate-200 rounded-md hover:bg-slate-50 mr-1" onclick="editStudent(${Number(x.id)})">Edit</button><button type="button" class="px-2 py-1 text-[11px] font-semibold border border-rose-200 text-rose-700 rounded-md hover:bg-rose-50" onclick="deleteStudent(${Number(x.id)})">Hapus</button>`
                                : `<span class="text-[11px] text-slate-400">Admin only</span>`}
                        </td>
                    </tr>
                `).join('') || '<tr><td colspan="14" class="text-center py-6 text-slate-500">Belum ada data mahasiswa pada periode ini.</td></tr>';

                renderStudentPagination(totalRows, startIdx, Math.min(startIdx + pagedRows.length, totalRows), totalPages);
            }

            function buildPaginationTokens(current, total) {
                if (total <= 7) {
                    return Array.from({ length: total }, (_, idx) => idx + 1);
                }
                const tokens = [1];
                const left = Math.max(2, current - 1);
                const right = Math.min(total - 1, current + 1);
                if (left > 2) tokens.push('...');
                for (let p = left; p <= right; p++) tokens.push(p);
                if (right < total - 1) tokens.push('...');
                tokens.push(total);
                return tokens;
            }

            window.goToStudentPage = function (page) {
                currentStudentPage = Number(page) || 1;
                renderStudents();
                const tableWrap = document.getElementById('studentPagination')?.previousElementSibling;
                if (tableWrap) {
                    const rect = tableWrap.getBoundingClientRect();
                    if (rect.top < 0) {
                        window.scrollTo({ top: window.scrollY + rect.top - 90, behavior: 'smooth' });
                    }
                }
            };

            function renderStudentPagination(totalRows, startIdx, endIdx, totalPages) {
                const container = document.getElementById('studentPagination');
                if (!container) return;

                const summaryText = totalRows === 0
                    ? 'Menampilkan 0 data mahasiswa'
                    : `Menampilkan ${startIdx + 1}–${endIdx} dari ${totalRows} data mahasiswa (Halaman ${currentStudentPage} dari ${totalPages})`;

                if (totalPages <= 1) {
                    container.innerHTML = `<p class="text-xs text-slate-500">${summaryText}</p>`;
                    return;
                }

                const tokens = buildPaginationTokens(currentStudentPage, totalPages);
                const navBtnClass = (disabled) => `px-2.5 py-1.5 rounded-lg text-xs font-semibold border transition ${disabled ? 'bg-slate-100 text-slate-400 border-slate-200 cursor-not-allowed' : 'bg-white text-[#0B2A4A] border-slate-300 hover:bg-slate-50'}`;
                const pageBtnClass = (active) => `min-w-8 h-8 px-2 rounded-lg text-xs font-bold border transition ${active ? 'bg-[#0B2A4A] text-white border-[#0B2A4A]' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50'}`;

                const buttonsHtml = [
                    `<button type="button" class="${navBtnClass(currentStudentPage === 1)}" ${currentStudentPage === 1 ? 'disabled' : `onclick="goToStudentPage(${currentStudentPage - 1})"`} aria-label="Halaman sebelumnya">&larr; Sebelumnya</button>`,
                    ...tokens.map((t) => t === '...'
                        ? '<span class="px-1.5 text-xs font-semibold text-slate-400">...</span>'
                        : `<button type="button" class="${pageBtnClass(t === currentStudentPage)}" onclick="goToStudentPage(${t})" aria-label="Halaman ${t}" ${t === currentStudentPage ? 'aria-current="page"' : ''}>${t}</button>`),
                    `<button type="button" class="${navBtnClass(currentStudentPage === totalPages)}" ${currentStudentPage === totalPages ? 'disabled' : `onclick="goToStudentPage(${currentStudentPage + 1})"`} aria-label="Halaman berikutnya">Berikutnya &rarr;</button>`,
                ].join('');

                container.innerHTML = `
                    <p class="text-xs text-slate-500">${summaryText}</p>
                    <nav aria-label="Navigasi halaman daftar mahasiswa" class="flex flex-wrap items-center gap-1.5">${buttonsHtml}</nav>
                `;
            }

            function lecturerStats(name, studentsList = monitoringStudents()) {
                const a = studentsList;
                const p1 = a.filter((x) => x.p1 === name).length;
                const p2 = a.filter((x) => x.p2 === name).length;
                const u1 = a.filter((x) => x.u1 === name).length;
                const u2 = a.filter((x) => x.u2 === name).length;
                return { p1, p2, b: p1 + p2, u1, u2, u: u1 + u2, total: p1 + p2 + u1 + u2 };
            }

            function renderLecturers() {
                const scopedStudents = monitoringStudents();
                const period = `(${periodLabel()})`;
                const cp = document.getElementById('rekapChartPeriod');
                const tp = document.getElementById('rekapTablePeriod');
                if (cp) cp.textContent = period;
                if (tp) tp.textContent = period;

                const stats = db.lecturers.map((n) => ({ name: n, ...lecturerStats(n, scopedStudents) })).sort((a, b) => b.total - a.total);
                const max = Math.max(1, ...stats.map((s) => s.b + s.u));
                document.getElementById('lecturerWorkloadChart').innerHTML = stats.length
                    ? stats.map((s) => {
                        const bp = (s.b / max) * 100;
                        const up = (s.u / max) * 100;
                        return `<div class="adm-chart-row"><span class="break-words">${esc(s.name)}</span><div class="adm-chart-track" title="Bimbingan: ${s.b}; Pengujian: ${s.u}"><div class="adm-chart-bimbingan" style="width:${bp}%"></div><div class="adm-chart-ujian" style="width:${up}%"></div></div><b>${s.total}</b></div>`;
                    }).join('')
                    : '<p class="text-xs text-slate-500">Tambahkan daftar dosen pada menu Referensi untuk menampilkan grafik.</p>';

                document.getElementById('lecturerRows').innerHTML = stats.map((s, i) => `
                    <tr>
                        <td>${i + 1}</td>
                        <td class="font-semibold text-slate-900">${esc(s.name)}</td>
                        <td>${s.p1}</td>
                        <td>${s.p2}</td>
                        <td><b>${s.b}</b></td>
                        <td>${s.u1}</td>
                        <td>${s.u2}</td>
                        <td><b>${s.u}</b></td>
                        <td><b>${s.total}</b></td>
                    </tr>
                `).join('') || '<tr><td colspan="9" class="text-center py-4 text-slate-500">Tambahkan daftar dosen pada menu Referensi.</td></tr>';

                const years = availableYears();
                const yearSummaries = years.map((y) => ({ year: y, ...computeYearRecap(monitoringStudents(y)) }));
                const allSummary = computeYearRecap(db.students);

                const yearCardsEl = document.getElementById('rekapYearCards');
                if (yearCardsEl) {
                    yearCardsEl.innerHTML = [
                        `<button type="button" onclick="setMonitoringYear('ALL')" class="text-left rounded-xl p-3.5 border transition ${activeMonitoringYear === 'ALL' ? 'bg-[#0B2A4A] text-white border-[#0B2A4A] shadow-sm' : 'bg-slate-50 text-[#0B2A4A] border-slate-200 hover:border-[#0070BA]'}">
                            <div class="flex items-center justify-between"><span class="text-xs font-bold">Seluruh Tahun</span><span class="text-[11px] font-bold px-2 py-0.5 rounded-full ${activeMonitoringYear === 'ALL' ? 'bg-amber-400 text-[#0B2A4A]' : 'bg-white text-[#0B2A4A]'}">${allSummary.total} Mhs</span></div>
                            <div class="text-[11px] mt-2 ${activeMonitoringYear === 'ALL' ? 'text-slate-200' : 'text-slate-600'}">Bimbingan: <b>${allSummary.b}</b> &bull; Ujian: <b>${allSummary.u}</b> &bull; Lulus: <b>${allSummary.lulus}</b></div>
                        </button>`,
                        ...yearSummaries.map((r) => `<button type="button" onclick="setMonitoringYear('${esc(r.year)}')" class="text-left rounded-xl p-3.5 border transition ${activeMonitoringYear === r.year ? 'bg-[#0070BA] text-white border-[#0070BA] shadow-sm' : 'bg-white text-[#0B2A4A] border-slate-200 hover:border-[#0070BA]'}">
                            <div class="flex items-center justify-between"><span class="text-xs font-bold">Tahun ${esc(r.year)}</span><span class="text-[11px] font-bold px-2 py-0.5 rounded-full ${activeMonitoringYear === r.year ? 'bg-white/20 text-white' : 'bg-slate-100 text-[#0B2A4A]'}">${r.total} Mhs</span></div>
                            <div class="text-[11px] mt-2 ${activeMonitoringYear === r.year ? 'text-blue-50' : 'text-slate-600'}">Bimbingan: <b>${r.b}</b> &bull; Ujian: <b>${r.u}</b> &bull; Lulus: <b>${r.lulus}</b></div>
                        </button>`),
                    ].join('');
                }

                const yearSummaryEl = document.getElementById('rekapYearSummaryRows');
                if (yearSummaryEl) {
                    yearSummaryEl.innerHTML = yearSummaries.map((r) => `
                        <tr class="cursor-pointer hover:bg-slate-50 ${activeMonitoringYear === r.year ? 'bg-blue-50/70' : ''}" onclick="setMonitoringYear('${esc(r.year)}')">
                            <td class="font-semibold text-[#0B2A4A]">${esc(r.year)}</td>
                            <td>${r.total}</td>
                            <td>${r.p1}</td>
                            <td>${r.p2}</td>
                            <td><b>${r.b}</b></td>
                            <td>${r.u1}</td>
                            <td>${r.u2}</td>
                            <td><b>${r.u}</b></td>
                            <td>${r.lulus}</td>
                        </tr>
                    `).join('');
                }
                const yearTotalEl = document.getElementById('rekapYearTotalRow');
                if (yearTotalEl) {
                    yearTotalEl.innerHTML = `
                        <tr class="cursor-pointer" onclick="setMonitoringYear('ALL')">
                            <td>Seluruh Tahun</td>
                            <td>${allSummary.total}</td>
                            <td>${allSummary.p1}</td>
                            <td>${allSummary.p2}</td>
                            <td>${allSummary.b}</td>
                            <td>${allSummary.u1}</td>
                            <td>${allSummary.u2}</td>
                            <td>${allSummary.u}</td>
                            <td>${allSummary.lulus}</td>
                        </tr>
                    `;
                }

                const matrixEl = document.getElementById('rekapDosenPerTahunContainer');
                if (matrixEl) {
                    if (!db.lecturers.length) {
                        matrixEl.innerHTML = '<p class="text-xs text-slate-500 p-4">Tambahkan daftar dosen pada menu Referensi.</p>';
                    } else {
                        const yearMap = Object.fromEntries(years.map((y) => [y, monitoringStudents(y)]));
                        const sortedLecturers = db.lecturers
                            .map((name) => ({
                                name,
                                all: lecturerStats(name, db.students),
                                byYear: Object.fromEntries(years.map((y) => [y, lecturerStats(name, yearMap[y])])),
                            }))
                            .sort((a, b) => b.all.total - a.all.total);

                        matrixEl.innerHTML = `
                            <table class="adm-table">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama Dosen</th>
                                        ${years.map((y) => `<th>Tahun ${esc(y)} (B / U / Tot)</th>`).join('')}
                                        <th>Seluruh Tahun (B / U / Tot)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${sortedLecturers.map((row, idx) => `
                                        <tr>
                                            <td>${idx + 1}</td>
                                            <td class="font-semibold text-slate-900">${esc(row.name)}</td>
                                            ${years.map((y) => {
                                                const st = row.byYear[y];
                                                return `<td>${st.b} / ${st.u} / <b>${st.total}</b></td>`;
                                            }).join('')}
                                            <td class="bg-[#eaf1f8]/60 font-semibold text-[#0B2A4A]">${row.all.b} / ${row.all.u} / <b>${row.all.total}</b></td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        `;
                    }
                }
            }

            function bars(items, max) {
                return items.map(([name, n]) => `
                    <div class="adm-barrow">
                        <span>${esc(name)}</span>
                        <div class="adm-barbg"><div class="adm-bar" style="width:${max ? Math.max(0, (n / max) * 100) : 0}%"></div></div>
                        <b class="text-right">${n}</b>
                    </div>
                `).join('');
            }

            function renderDashboard() {
                const a = monitoringStudents();
                const summary = computeYearRecap(a);
                const period = `(${periodLabel()})`;
                const dsp = document.getElementById('dashStatusPeriod');
                const dlp = document.getElementById('dashLecturerPeriod');
                if (dsp) dsp.textContent = period;
                if (dlp) dlp.textContent = period;

                document.getElementById('mTotal').textContent = summary.total;
                document.getElementById('mBimbingan').textContent = summary.b;
                document.getElementById('mUjian').textContent = summary.u;
                document.getElementById('mLulus').textContent = summary.lulus;

                const counts = db.statuses.map((s) => [s, a.filter((x) => x.status === s).length]);
                const mx = Math.max(1, ...counts.map((x) => x[1]));
                document.getElementById('statusChart').innerHTML = bars(counts, mx);
                document.getElementById('statusSummary').innerHTML = counts.map(([s, n]) => `<tr><td class="px-3 py-2">${esc(s)}</td><td class="px-3 py-2 text-right font-semibold">${n}</td></tr>`).join('');

                const angkatanMap = {};
                a.forEach((x) => {
                    const k = String(x.angkatan || '—');
                    angkatanMap[k] = (angkatanMap[k] || 0) + 1;
                });
                const angkatanRows = Object.entries(angkatanMap).sort((x, y) => y[0].localeCompare(x[0], 'id', { numeric: true }));
                document.getElementById('angkatanSummary').innerHTML = angkatanRows.length
                    ? angkatanRows.map(([k, n]) => `<tr><td class="px-3 py-2">${esc(k)}</td><td class="px-3 py-2 text-right font-semibold">${n}</td></tr>`).join('')
                    : '<tr><td colspan="2" class="px-3 py-4 text-center text-slate-500">Belum ada data mahasiswa pada periode ini.</td></tr>';

                const ls = db.lecturers.map((n) => [n, lecturerStats(n, a).total]).sort((x, y) => y[1] - x[1]);
                const lm = Math.max(1, ...ls.map((x) => x[1]));
                document.getElementById('lecturerChart').innerHTML = ls.length
                    ? bars(ls, lm)
                    : '<p class="text-xs text-slate-500">Tambahkan nama dosen pada Referensi.</p>';

                const years = availableYears();
                const allRecap = computeYearRecap(db.students);
                const dyBody = document.getElementById('dashboardYearSummary');
                if (dyBody) {
                    dyBody.innerHTML = years.map((y) => {
                        const r = computeYearRecap(monitoringStudents(y));
                        return `<tr class="cursor-pointer hover:bg-slate-50 ${activeMonitoringYear === y ? 'bg-blue-50/70 font-semibold' : ''}" onclick="setMonitoringYear('${esc(y)}')">
                            <td class="px-3 py-2 font-semibold text-[#0B2A4A]">${esc(y)}</td>
                            <td class="px-3 py-2 text-right">${r.total}</td>
                            <td class="px-3 py-2 text-right">${r.b}</td>
                            <td class="px-3 py-2 text-right">${r.u}</td>
                            <td class="px-3 py-2 text-right font-semibold text-emerald-700">${r.lulus}</td>
                        </tr>`;
                    }).join('');
                }
                const dyTotal = document.getElementById('dashboardYearTotal');
                if (dyTotal) {
                    dyTotal.innerHTML = `<tr class="cursor-pointer" onclick="setMonitoringYear('ALL')">
                        <td class="px-3 py-2.5">Seluruh Tahun</td>
                        <td class="px-3 py-2.5 text-right">${allRecap.total}</td>
                        <td class="px-3 py-2.5 text-right">${allRecap.b}</td>
                        <td class="px-3 py-2.5 text-right">${allRecap.u}</td>
                        <td class="px-3 py-2.5 text-right">${allRecap.lulus}</td>
                    </tr>`;
                }
            }

            function formatDateID(value) {
                if (!value) return '........................................';
                const d = new Date(`${value}T00:00:00`);
                return Number.isNaN(d.getTime())
                    ? value
                    : d.toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
            }

            function formatDayDateID(value) {
                if (!value) return '........................................................';
                const d = new Date(`${value}T00:00:00`);
                return Number.isNaN(d.getTime())
                    ? value
                    : d.toLocaleDateString('id-ID', { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' });
            }

            function selectedLetterStudent() {
                const sid = val('letterStudent');
                return db.students.find((x) => String(x.id) === sid);
            }

            let currentLetterRoleFilter = 'all';
            let currentGeneralPreset = 'undangan';

            function loadLetterStudentOptions() {
                const sortedOptions = '<option value="">— Pilih mahasiswa —</option>' + db.students.slice()
                    .sort((a, b) => a.nama.localeCompare(b.nama, 'id'))
                    .map((x) => `<option value="${esc(x.id)}">${esc(x.nama)} · ${esc(x.npm)}</option>`)
                    .join('');
                ['letterStudent', 'qStudent'].forEach((id) => {
                    const el = document.getElementById(id);
                    if (!el) return;
                    const cur = el.value;
                    el.innerHTML = sortedOptions;
                    if (db.students.some((x) => String(x.id) === cur)) el.value = cur;
                });
            }

            function filterMajelisByRole(list, roleFilter = 'all') {
                if (roleFilter === 'penguji') {
                    return list.filter((r) => r.roles.some((x) => x.toLowerCase().includes('penguji')));
                }
                if (roleFilter === 'penguji_utama') {
                    return list.filter((r) => r.roles.some((x) => x.toLowerCase().includes('penguji utama')));
                }
                if (roleFilter === 'pembimbing') {
                    return list.filter((r) => r.roles.some((x) => x.toLowerCase().includes('pembimbing')));
                }
                return list;
            }

            function getStudentMajelis(student, roleFilter = 'all', overrides = {}) {
                if (!student && !overrides.u1 && !overrides.u2) return [];
                const roles = [['u1', 'Penguji Utama'], ['u2', 'Penguji'], ['p1', 'Pembimbing 1'], ['p2', 'Pembimbing 2']];
                const grouped = new Map();
                roles.forEach(([field, role]) => {
                    const rawName = (overrides[field] !== undefined && overrides[field] !== '')
                        ? overrides[field]
                        : (student?.[field] || '');
                    const name = String(rawName).trim();
                    if (!name) return;
                    if (!grouped.has(name)) grouped.set(name, []);
                    if (!grouped.get(name).includes(role)) grouped.get(name).push(role);
                });
                return filterMajelisByRole([...grouped.entries()].map(([name, roleList]) => ({ name, roles: roleList })), roleFilter);
            }

            function getLetterRecipients() {
                return getStudentMajelis(selectedLetterStudent(), 'all', {
                    u1: val('extraPengujiUtama') || undefined,
                    u2: val('extraPenguji') || undefined,
                });
            }

            function applyLetterRecipientFilters(updateChecked = true) {
                const query = val('letterRecipientSearch').toLowerCase();
                document.querySelectorAll('#letterRecipients label[data-roles]').forEach((card) => {
                    const rolesText = card.dataset.roles || '';
                    const nameText = card.dataset.name || '';
                    const matchesRole = currentLetterRoleFilter === 'all'
                        || (currentLetterRoleFilter === 'penguji' && rolesText.includes('penguji'))
                        || (currentLetterRoleFilter === 'penguji_utama' && rolesText.includes('penguji utama'))
                        || (currentLetterRoleFilter === 'pembimbing' && rolesText.includes('pembimbing'));
                    const matchesSearch = !query || nameText.includes(query) || rolesText.includes(query);
                    const cb = card.querySelector('.letter-recipient-check');
                    if (cb && updateChecked) {
                        cb.checked = matchesRole;
                    }
                    card.classList.toggle('hidden', query ? (!matchesSearch || (currentLetterRoleFilter !== 'all' && !matchesRole)) : (currentLetterRoleFilter !== 'all' && !matchesRole));
                });
                document.querySelectorAll('#letterRoleFilter [data-role-filter]').forEach((btn) => {
                    const active = btn.dataset.roleFilter === currentLetterRoleFilter;
                    btn.classList.toggle('bg-[#0B2A4A]', active);
                    btn.classList.toggle('text-white', active);
                    btn.classList.toggle('bg-white', !active);
                    btn.classList.toggle('text-[#0B2A4A]', !active);
                    btn.classList.toggle('border', !active);
                    btn.classList.toggle('border-slate-300', !active);
                });
            }

            function renderLetterRecipients(overrideRecipients = null) {
                const target = document.getElementById('letterRecipients');
                const recipients = overrideRecipients || getLetterRecipients();
                if (!overrideRecipients && !selectedLetterStudent()) {
                    target.innerHTML = '<p class="text-slate-500">Pilih mahasiswa terlebih dahulu.</p>';
                    return;
                }
                if (!recipients.length) {
                    target.innerHTML = '<p class="text-slate-500">Belum ada dosen pembimbing atau penguji pada data mahasiswa ini.</p>';
                    return;
                }
                target.innerHTML = recipients.map((r) => `
                    <label data-name="${esc((r.name || '').toLowerCase())}" data-roles="${esc((r.roles || []).join(', ').toLowerCase())}" class="flex items-start gap-2.5 p-2.5 border border-slate-200 rounded-xl bg-white">
                        <input type="checkbox" class="letter-recipient-check mt-0.5" value="${esc(r.name)}" checked>
                        <span><b>${esc(r.name)}</b><br><span class="text-slate-500">${esc((r.roles || []).join(', '))}</span></span>
                    </label>
                `).join('');
                applyLetterRecipientFilters(true);
            }

            function resolvePanelFromRecipients(student, recipients = []) {
                const panel = {
                    p1: (student?.p1 || '').trim(),
                    p2: (student?.p2 || '').trim(),
                    u1: (student?.u1 || '').trim(),
                    u2: (student?.u2 || '').trim(),
                };
                const roleMap = {
                    'Pembimbing 1': 'p1',
                    'Pembimbing 2': 'p2',
                    'Penguji Utama': 'u1',
                    'Penguji': 'u2',
                    'Penguji 1': 'u1',
                    'Penguji 2': 'u2',
                };
                (recipients || []).forEach((r) => {
                    (r.roles || []).forEach((role) => {
                        const field = roleMap[role];
                        if (field && !panel[field] && r.name) {
                            panel[field] = r.name;
                        }
                    });
                });
                return panel;
            }

            function formatInlineLetterMarkup(raw) {
                return esc(raw).replace(/\*\*([^\n*]+?)\*\*/g, '<b>$1</b>');
            }

            function renderLetterMetaHeader(number, attachment, subjectLabel, subjectValue, city, dateText) {
                return `<div class="letter-meta">
                    <table class="letter-meta-table">
                        <tr>
                            <td class="meta-label">Nomor</td>
                            <td class="meta-colon">:</td>
                            <td>${esc(number || '........................................')}</td>
                        </tr>
                        <tr>
                            <td class="meta-label">${esc(subjectLabel)}</td>
                            <td class="meta-colon">:</td>
                            <td>${esc(subjectValue)}</td>
                        </tr>
                        <tr>
                            <td class="meta-label">Lamp.</td>
                            <td class="meta-colon">:</td>
                            <td>${esc(attachment || '-')}</td>
                        </tr>
                    </table>
                    <div class="letter-date">${esc(city)}, ${esc(dateText)}</div>
                </div>`;
            }

            function renderLetterSign(position, signer, nip, nipFallback = '') {
                const roleLine = esc(position).replace(/,\s*$/, '');
                const resolvedNip = nip || (String(signer).toLowerCase().includes('andhy romdani') ? '198008032015041003' : nipFallback);
                const nipLine = resolvedNip ? `<br>NIP. ${esc(resolvedNip)}` : '';

                return `<div class="sign">
                    ${roleLine}
                    <div class="sign-space"></div>
                    <b><u>${esc(signer)}</u></b>${nipLine}
                </div>`;
            }

            function formatLetterRecipientBlock(rawTo) {
                const lines = String(rawTo ?? '').replace(/\r\n/g, '\n').split('\n').map((l) => l.trimEnd());
                const chunks = [];
                let listItems = [];

                const flushList = () => {
                    if (listItems.length) {
                        chunks.push(`<ol class="letter-recipient-list">${listItems.map((item) => `<li>${formatInlineLetterMarkup(item)}</li>`).join('')}</ol>`);
                        listItems = [];
                    }
                };

                lines.forEach((line) => {
                    const trimmed = line.trim();
                    if (!trimmed) return;
                    const listMatch = trimmed.match(/^\d+\.\s+(.+)$/);
                    if (listMatch) {
                        listItems.push(listMatch[1].trim());
                    } else {
                        flushList();
                        chunks.push(`<div>${formatInlineLetterMarkup(trimmed)}</div>`);
                    }
                });
                flushList();
                return chunks.join('');
            }

            function formatGeneralLetterBody(rawBody) {
                const normalized = String(rawBody ?? '').replace(/\r\n/g, '\n').trim();
                if (!normalized) return { bodyHtml: '', catatanHtml: '' };

                const catatanMatch = normalized.match(/\n?catatan\s*:?\s*\n([\s\S]+)$/i);
                const mainText = catatanMatch ? normalized.slice(0, catatanMatch.index).trim() : normalized;
                const catatanRaw = catatanMatch ? catatanMatch[1].trim() : '';

                const DETAIL_LABEL_RE = /^(hari\s*[\/,]\s*ta[ng]{1,2}gal|hari|tanggal|waktu|pukul|tempat|lokasi|acara|kegiatan|agenda|nama|npm|nim|program\s*studi|prodi|jurusan|fakultas|judul(?:\s+(?:skripsi|penelitian))?|rencana\s*waktu|lokasi\s*survei|asal(?:\s+\w+)?|alamat)$/i;
                const STANDALONE_PARA_RE = /^(dengan hormat|ass?alamu|wa'?alaikum|wassalamu|salam sejahtera|di\s+tempat|yth\.?|hormat kami)/i;
                const PARA_STARTER_RE = /^(mengundang dengan|sehubungan dengan|mengingat|menindaklanjuti|bersama ini|dengan ini|adapun|besar harapan|demikian|atas perhatian|selanjutnya|mengharap|berdasarkan|untuk itu|pada kesempatan)\b/i;

                const parseInlineKv = (line) => {
                    const m = line.match(/^([A-Za-z][A-Za-z0-9.,\/&\s-]{1,34}?)\s*:\s*(.+)$/);
                    if (!m) return null;
                    const key = m[1].trim();
                    const value = m[2].trim().replace(/^:\s*/, '');
                    const hasColonSpace = /^[^:]+:\s+/.test(line) || /\s:\s*/.test(line);
                    if (!hasColonSpace && !DETAIL_LABEL_RE.test(key)) return null;
                    return [key, value];
                };

                const parseStandaloneLabel = (line) => {
                    const clean = line.trim().replace(/\s*:+\s*$/, '').trim();
                    if (!clean || parseInlineKv(line)) return null;
                    return DETAIL_LABEL_RE.test(clean) ? clean : null;
                };

                const lines = mainText.split('\n').map((l) => l.trimEnd());
                const html = [];
                let i = 0;

                while (i < lines.length) {
                    const trimmed = lines[i].trim();
                    if (!trimmed) { i++; continue; }

                    const listMatch = trimmed.match(/^\d+\.\s+(.+)$/);
                    if (listMatch) {
                        const items = [];
                        while (i < lines.length) {
                            const m = lines[i].trim().match(/^\d+\.\s+(.+)$/);
                            if (!m) break;
                            items.push(m[1].trim());
                            i++;
                        }
                        html.push(`<ol class="letter-recipient-list" style="margin-bottom:8px;margin-left:48px">${items.map((x) => `<li>${formatInlineLetterMarkup(x)}</li>`).join('')}</ol>`);
                        continue;
                    }

                    const inlineKv = parseInlineKv(trimmed);
                    const standaloneLbl = parseStandaloneLabel(trimmed);
                    const nextLine = (i + 1 < lines.length) ? lines[i + 1].trim() : '';
                    const isInlineTableStart = inlineKv && (
                        DETAIL_LABEL_RE.test(inlineKv[0])
                        || Boolean(parseInlineKv(nextLine))
                        || Boolean(parseStandaloneLabel(nextLine))
                    );

                    if (standaloneLbl || isInlineTableStart) {
                        const kvRows = [];
                        while (i < lines.length) {
                            const cur = lines[i].trim();
                            if (!cur) break;
                            const kv = parseInlineKv(cur);
                            if (kv) {
                                kvRows.push(kv);
                                i++;
                                continue;
                            }
                            const pendingLabels = [];
                            while (i < lines.length) {
                                const lbl = parseStandaloneLabel(lines[i].trim());
                                if (!lbl) break;
                                pendingLabels.push(lbl);
                                i++;
                            }
                            if (!pendingLabels.length) break;

                            const valueLines = [];
                            while (i < lines.length) {
                                const vCur = lines[i].trim();
                                if (!vCur || parseStandaloneLabel(vCur) || parseInlineKv(vCur) || PARA_STARTER_RE.test(vCur) || STANDALONE_PARA_RE.test(vCur)) {
                                    break;
                                }
                                valueLines.push(vCur.replace(/^:\s*/, '').trim());
                                i++;
                            }

                            const mergedValues = [];
                            valueLines.forEach((vLine) => {
                                if (mergedValues.length > 0 && valueLines.length > pendingLabels.length) {
                                    const prev = mergedValues[mergedValues.length - 1];
                                    const endsContinuation = /(?:di|ke|dari|dan|atau|serta|untuk|yang|pada|tentang|oleh|dalam|atas|terhadap|melalui|kepada|,|-)\s*$/i.test(prev)
                                        || /^[a-z(]/.test(vLine);
                                    if (endsContinuation) {
                                        mergedValues[mergedValues.length - 1] = `${prev} ${vLine}`;
                                        return;
                                    }
                                }
                                mergedValues.push(vLine);
                            });

                            if (pendingLabels.length === 1 && mergedValues.length > 1) {
                                kvRows.push([pendingLabels[0], mergedValues.join(' ')]);
                            } else {
                                pendingLabels.forEach((lbl, idx) => {
                                    kvRows.push([lbl, mergedValues[idx] || '-']);
                                });
                            }
                        }

                        if (kvRows.length) {
                            html.push(`<table class="letter-detail-table">${kvRows.map(([k, v]) =>
                                `<tr><td class="detail-label">${esc(k)}</td><td class="detail-colon">:</td><td>${formatInlineLetterMarkup(v)}</td></tr>`
                            ).join('')}</table>`);
                            continue;
                        }
                    }

                    if (STANDALONE_PARA_RE.test(trimmed) && trimmed.length <= 64) {
                        html.push(`<p class="letter-para">${formatInlineLetterMarkup(trimmed)}</p>`);
                        i++;
                        continue;
                    }

                    const paraLines = [];
                    while (i < lines.length) {
                        const cur = lines[i].trim();
                        if (!cur) break;
                        if (parseStandaloneLabel(cur) || /^\d+\.\s+/.test(cur)) break;
                        const kvCheck = parseInlineKv(cur);
                        const nextCheck = (i + 1 < lines.length) ? lines[i + 1].trim() : '';
                        if (kvCheck && (DETAIL_LABEL_RE.test(kvCheck[0]) || parseInlineKv(nextCheck) || parseStandaloneLabel(nextCheck))) break;
                        if (STANDALONE_PARA_RE.test(cur) && cur.length <= 64) break;
                        if (paraLines.length > 0 && PARA_STARTER_RE.test(cur)) break;
                        if (paraLines.length > 0 && /[.!?]["')\]]*$/.test(paraLines[paraLines.length - 1]) && /^[A-Z]/.test(cur)) break;
                        paraLines.push(cur);
                        i++;
                        if (cur.endsWith(':')) break;
                    }
                    if (paraLines.length) {
                        const joined = paraLines.join(' ').replace(/\s+/g, ' ').trim();
                        const paraClass = (STANDALONE_PARA_RE.test(joined) && joined.length <= 64)
                            ? 'letter-para'
                            : 'letter-para letter-para-indent';
                        html.push(`<p class="${paraClass}">${formatInlineLetterMarkup(joined)}</p>`);
                    }
                }

                let catatanHtml = '';
                if (catatanRaw) {
                    const cLines = catatanRaw.split('\n').map((l) => l.trim()).filter(Boolean);
                    const cRows = [];
                    const cOther = [];
                    cLines.forEach((cl) => {
                        const mFull = cl.match(/^-\s*([^:]+?)\s*:\s*([^:]+?)\s*:\s*(.+)$/);
                        const mCont = cl.match(/^(Wanita|Pria)\s*:\s*(.+)$/i);
                        if (mFull) {
                            cRows.push(`<tr><td>-</td><td>${esc(mFull[1].trim())}</td><td>:</td><td>${esc(mFull[2].trim())}</td><td>: ${esc(mFull[3].trim())}</td></tr>`);
                        } else if (mCont && cRows.length) {
                            cRows.push(`<tr><td></td><td></td><td></td><td>${esc(mCont[1].trim())}</td><td>: ${esc(mCont[2].trim())}</td></tr>`);
                        } else {
                            cOther.push(`<p style="margin:2px 0">${formatInlineLetterMarkup(cl)}</p>`);
                        }
                    });
                    catatanHtml = `<div class="letter-catatan">
                        <div><b><i><u>CATATAN:</u></i></b></div>
                        ${cRows.length ? `<table class="letter-catatan-table">${cRows.join('')}</table>` : ''}
                        ${cOther.join('')}
                    </div>`;
                }

                return { bodyHtml: html.join(''), catatanHtml };
            }

            function makeCollectiveLetterPage(recipients, student, type, details) {
                const subject = `Undangan ${type}`;
                const headerAddr = details.headerAddress ? `<p style="text-align:center;font-size:10.5pt;margin:-8px 0 10px;color:#333">${esc(details.headerAddress)}</p>` : '';
                const issueDateText = formatDateID(details.issueDate);
                const recipientListHtml = recipients.map((r) => {
                    const roleSuffix = (r.roles && r.roles.length) ? ` (${esc(r.roles.join(' / '))})` : '';
                    return `<li>${esc(r.name || 'Dosen')}${roleSuffix}</li>`;
                }).join('');
                const studentRows = [
                    ['Nama', student.nama || '........................................................'],
                    ['NPM', student.npm || '........................................................'],
                ];
                const eventRows = [
                    ['Hari/Tanggal', formatDayDateID(details.date)],
                    ['Waktu', details.time || '........................................................'],
                    ['Tempat', details.place || '........................................................'],
                    ['Acara', type],
                ];
                const extraNotesHtml = details.notes
                    ? `<p style="margin:6px 0 0;white-space:pre-line">${esc(details.notes)}</p>`
                    : '';

                return `<article class="letter-page">
                    <img class="letterhead-image" src="${KOP_URL}" alt="Kop surat resmi Fakultas Teknik Universitas Siliwangi">
                    ${headerAddr}
                    ${renderLetterMetaHeader(details.number, details.attachment, 'Hal', subject, details.issuePlace || 'Tasikmalaya', issueDateText)}
                    <div class="letter-recipient-block">
                        Yth. Bapak/Ibu:
                        <ol class="letter-recipient-list">${recipientListHtml}</ol>
                        di tempat
                    </div>
                    <p class="letter-para">Dengan hormat,</p>
                    <p class="letter-para letter-para-indent">Sehubungan dengan pelaksanaan ${esc(type)} mahasiswa Program Studi Teknik Sipil Fakultas Teknik Universitas Siliwangi tersebut di bawah ini:</p>
                    <table class="letter-detail-table">${studentRows.map(([k, v]) => `<tr><td class="detail-label">${esc(k)}</td><td class="detail-colon">:</td><td>${esc(v)}</td></tr>`).join('')}</table>
                    <p class="letter-para letter-para-indent">mengharap kesediaan Bapak/Ibu untuk hadir dan melaksanakan tugas sesuai kedudukan dalam Majelis Penguji/Pembimbing pada kegiatan yang akan dilaksanakan pada:</p>
                    <table class="letter-detail-table">${eventRows.map(([k, v]) => `<tr><td class="detail-label">${esc(k)}</td><td class="detail-colon">:</td><td>${esc(v)}</td></tr>`).join('')}</table>
                    <p class="letter-para letter-para-indent">Demikian undangan ini kami sampaikan. Atas perhatian, kesediaan, dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.</p>
                    ${renderLetterSign(details.position, details.signer, details.nip, '198008032015041003')}
                    <div class="letter-catatan">
                        <div><b><i><u>CATATAN:</u></i></b></div>
                        <table class="letter-catatan-table">
                            <tr><td>-</td><td>Mhs.</td><td>:</td><td>Pria</td><td>: Jas berdasi</td></tr>
                            <tr><td></td><td></td><td></td><td>Wanita</td><td>: Blazer</td></tr>
                            <tr><td>-</td><td>Tim Penguji</td><td>:</td><td>Pria</td><td>: Jas berdasi</td></tr>
                            <tr><td></td><td></td><td></td><td>Wanita</td><td>: Blazer</td></tr>
                        </table>
                        ${extraNotesHtml}
                    </div>
                </article>`;
            }

            function makeIndividualLetterPage(recipient, student, type, details, panel = {}) {
                const subject = `Undangan ${type}`;
                const rows = [
                    ['Nama', student.nama || '........................................................'],
                    ['NPM', student.npm || '........................................................'],
                    ['Judul Skripsi', student.judul || '........................................................'],
                    ['Hari/Tanggal', formatDayDateID(details.date)],
                    ['Waktu', details.time || '........................................................'],
                    ['Tempat', details.place || '........................................................'],
                ];
                const committee = [
                    ['1.', 'Dosen Pembimbing I', panel.p1 || student.p1 || '........................................................'],
                    ['2.', 'Dosen Pembimbing II', panel.p2 || student.p2 || '-'],
                    ['3.', 'Dosen Penguji I', panel.u1 || student.u1 || '........................................................'],
                    ['4.', 'Dosen Penguji II', panel.u2 || student.u2 || '-'],
                ];
                const notes = details.notes ? `<p class="letter-para">${esc(details.notes)}</p>` : '';
                const headerAddr = details.headerAddress ? `<p style="text-align:center;font-size:10.5pt;margin:-8px 0 10px;color:#333">${esc(details.headerAddress)}</p>` : '';
                const issueDateText = formatDateID(details.issueDate);

                return `<article class="letter-page">
                    <img class="letterhead-image" src="${KOP_URL}" alt="Kop surat resmi Fakultas Teknik Universitas Siliwangi">
                    ${headerAddr}
                    ${renderLetterMetaHeader(details.number, details.attachment, 'Hal', subject, details.issuePlace || 'Tasikmalaya', issueDateText)}
                    <div class="letter-recipient-block">
                        Yth. Bapak/Ibu <b>${esc(recipient.name || 'Dosen')}</b><br>
                        Program Studi Teknik Sipil, Fakultas Teknik Universitas Siliwangi<br>
                        di tempat
                    </div>
                    <p class="letter-para">Dengan hormat,</p>
                    <p class="letter-para letter-para-indent">Sehubungan dengan pelaksanaan ${esc(type)} mahasiswa Program Studi Teknik Sipil Fakultas Teknik Universitas Siliwangi, mengharap kesediaan Bapak/Ibu untuk hadir dan melaksanakan tugas pada kegiatan berikut:</p>
                    <table class="letter-detail-table">${rows.map(([k, v]) => `<tr><td class="detail-label">${esc(k)}</td><td class="detail-colon">:</td><td>${esc(v)}</td></tr>`).join('')}</table>
                    <p class="letter-para letter-para-indent" style="margin-bottom:6px">Adapun susunan Majelis Penguji/Pembimbing adalah sebagai berikut:</p>
                    <table class="letter-detail-table">${committee.map(([no, role, name]) => `<tr><td style="width:20px">${no}</td><td style="width:165px">${esc(role)}</td><td class="detail-colon">:</td><td>${esc(name)}</td></tr>`).join('')}</table>
                    <p class="letter-para letter-para-indent">Demikian undangan ini kami sampaikan. Atas perhatian, kesediaan, dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.</p>
                    ${notes}
                    ${renderLetterSign(details.position, details.signer, details.nip, '198008032015041003')}
                </article>`;
            }

            function generateLetters(overrideStudent = null, overrideRecipients = null, silent = false) {
                const student = overrideStudent || selectedLetterStudent();
                if (!student) { if (!silent) alert('Pilih mahasiswa terlebih dahulu.'); return false; }
                const date = val('letterDate');
                const time = val('letterTime');
                const place = val('letterPlace');
                if (!date || !time || !place) { if (!silent) alert('Lengkapi tanggal, waktu, dan tempat kegiatan.'); return false; }

                const recipientsPool = overrideRecipients || getLetterRecipients();
                const selected = [...document.querySelectorAll('.letter-recipient-check:checked')].map((x) => x.value);
                const recipients = overrideRecipients
                    ? recipientsPool
                    : recipientsPool.filter((x) => selected.includes(x.name));
                if (!recipients.length) { if (!silent) alert('Pilih minimal satu dosen penerima undangan.'); return false; }

                const details = {
                    number: val('letterNumber'),
                    attachment: val('letterAttachment') || '-',
                    date,
                    time,
                    place,
                    issueDate: val('letterIssueDate'),
                    issuePlace: val('letterIssuePlace') || 'Tasikmalaya',
                    signer: val('letterSigner') || DEFAULT_SIGNER,
                    nip: val('letterNip'),
                    position: val('letterPosition') || 'Ketua Program Studi Teknik Sipil',
                    notes: val('letterNotes'),
                    headerAddress: val('letterHeaderAddress'),
                };
                const type = val('letterType');
                const outputMode = val('letterOutputMode') || 'collective';
                const panel = resolvePanelFromRecipients(student, recipientsPool);
                document.getElementById('letterPreview').innerHTML = outputMode === 'individual'
                    ? recipients.map((r) => makeIndividualLetterPage(r, student, type, details, panel)).join('')
                    : makeCollectiveLetterPage(recipients, student, type, details);
                if (!silent) {
                    toast(outputMode === 'individual'
                        ? `${recipients.length} surat undangan individual berhasil dibuat.`
                        : 'Surat undangan kolektif berhasil dibuat.');
                }
                return { student, type, details, recipients };
            }

            function escapeLetterText(value) {
                return esc(value).replace(/\r?\n/g, '<br>');
            }

            function generateGeneralLetterPreview(silent = false) {
                const number = val('generalNumber');
                const attachment = val('generalAttachment') || '-';
                const date = val('generalDate');
                const subject = val('generalSubject');
                const to = val('generalTo');
                const body = val('generalBody');
                const signer = val('generalSigner') || DEFAULT_SIGNER;
                const nip = val('generalNip');
                const position = val('generalPosition') || 'Ketua Program Studi Teknik Sipil';
                const city = val('generalCity') || 'Tasikmalaya';
                if (!subject || !to || !body || !signer) {
                    if (!silent) {
                        alert('Lengkapi minimal Hal/Perihal, Kepada, Isi Teks Surat, dan Nama Penandatangan.');
                    }
                    return false;
                }
                const dateText = formatDateID(date);
                const parsedBody = formatGeneralLetterBody(body);
                document.getElementById('generalLetterPreview').innerHTML = `<article class="letter-page">
                    <img class="letterhead-image" src="${KOP_URL}" alt="Kop surat resmi Fakultas Teknik Universitas Siliwangi">
                    ${renderLetterMetaHeader(number, attachment, 'Hal', subject, city, dateText)}
                    <div class="letter-recipient-block">${formatLetterRecipientBlock(to)}</div>
                    <div>${parsedBody.bodyHtml}</div>
                    ${renderLetterSign(position, signer, nip, '198008032015041003')}
                    ${parsedBody.catatanHtml}
                </article>`;
                return { number, attachment, date, subject, to, body, signer, nip, position, city };
            }

            function populateArchiveDropdowns() {
                if (!CAN_MANAGE_DB) return;
                const inviteEl = document.getElementById('inviteArchiveSelect');
                if (inviteEl) {
                    const invites = savedSurats.filter((s) => s.jenis === 'undangan');
                    inviteEl.innerHTML = '<option value="">Muat dari Arsip Surat Undangan...</option>' + invites.map((s) => `<option value="${s.id}">${esc(s.nomor_surat || 'Tanpa No.')} — ${esc(s.nama_mahasiswa || 'Undangan')}</option>`).join('');
                }
            }

            function loadSuratIntoForm(s) {
                if (!s) return;
                if (s.jenis === 'umum') {
                    applyGeneralTemplate('undangan');
                    currentGeneralLetterId = s.id || null;
                    lastGeneralSavedSig = '';
                    document.getElementById('generalNumber').value = s.nomor_surat || '';
                    document.getElementById('generalAttachment').value = s.lampiran || '-';
                    document.getElementById('generalDate').value = s.tanggal_surat || '';
                    document.getElementById('generalCity').value = s.kota_terbit || 'Tasikmalaya';
                    document.getElementById('generalSubject').value = s.perihal || '';
                    document.getElementById('generalTo').value = s.kepada || '';
                    document.getElementById('generalBody').value = s.isi_surat || '';
                    document.getElementById('generalSigner').value = s.penandatangan_nama || DEFAULT_SIGNER;
                    document.getElementById('generalNip').value = s.penandatangan_nip || '';
                    document.getElementById('generalPosition').value = s.penandatangan_jabatan || '';
                    if (s.perihal && s.kepada && s.isi_surat) generateGeneralLetterPreview();
                } else {
                    applyGeneralTemplate('seminar_sidang');
                    currentInviteLetterId = s.id || null;
                    lastInviteSavedSig = '';
                    if (s.skripsi_monitoring_id) document.getElementById('letterStudent').value = String(s.skripsi_monitoring_id);
                    document.getElementById('letterType').value = s.jenis_kegiatan || 'Seminar Proposal';
                    document.getElementById('letterNumber').value = s.nomor_surat || '';
                    document.getElementById('letterAttachment').value = s.lampiran || '-';
                    document.getElementById('letterDate').value = s.tanggal_kegiatan || '';
                    document.getElementById('letterTime').value = s.waktu_kegiatan || '';
                    document.getElementById('letterPlace').value = s.tempat_kegiatan || '';
                    document.getElementById('letterIssueDate').value = s.tanggal_surat || '';
                    document.getElementById('letterIssuePlace').value = s.kota_terbit || 'Tasikmalaya';
                    document.getElementById('letterHeaderAddress').value = s.alamat_kop || '';
                    document.getElementById('letterSigner').value = s.penandatangan_nama || DEFAULT_SIGNER;
                    document.getElementById('letterNip').value = s.penandatangan_nip || '';
                    document.getElementById('letterPosition').value = s.penandatangan_jabatan || '';
                    document.getElementById('letterNotes').value = s.catatan || '';
                    const recs = Array.isArray(s.penerima_dosen) && s.penerima_dosen.length ? s.penerima_dosen : null;
                    renderLetterRecipients(recs);
                    const matchedStudent = db.students.find((x) => String(x.id) === String(s.skripsi_monitoring_id));
                    if (s.tanggal_kegiatan && s.waktu_kegiatan && s.tempat_kegiatan && s.nama_mahasiswa) {
                        generateLetters(
                            matchedStudent || { nama: s.nama_mahasiswa, npm: s.npm, angkatan: s.angkatan, judul: s.judul_skripsi },
                            recs || []
                        );
                    }
                }
            }

            function showAppSection(section) {
                if (['dashboard', 'data', 'rekap', 'referensi'].includes(section)) {
                    activeSubTab = section;
                }
                ['dashboard', 'data', 'rekap', 'referensi', 'kp', 'suratumum'].forEach((id) => {
                    document.getElementById(id).classList.toggle('hidden', id !== section);
                });
                const yearBar = document.getElementById('monitoringYearBar');
                if (yearBar) {
                    yearBar.classList.toggle('hidden', !['dashboard', 'data', 'rekap'].includes(section));
                }
            }

            function switchModule(moduleName) {
                const resolvedModule = moduleName === 'invite' ? 'prodi' : moduleName;
                document.querySelectorAll('#mainNav button').forEach((x) => x.classList.toggle('active', x.dataset.module === resolvedModule));
                document.getElementById('subNav').classList.toggle('hidden', resolvedModule !== 'monitor');
                if (resolvedModule === 'monitor') {
                    document.querySelectorAll('#subNav button').forEach((x) => x.classList.toggle('active', x.dataset.tab === activeSubTab));
                    showAppSection(activeSubTab);
                } else if (resolvedModule === 'kp') {
                    showAppSection('kp');
                } else if (resolvedModule === 'prodi') {
                    showAppSection('suratumum');
                    if (currentGeneralPreset === 'seminar_sidang') {
                        toggleProdiTemplateWorkspace('seminar_sidang');
                    } else if (!document.querySelector('#generalLetterPreview .letter-page')) {
                        if (!val('generalSubject') && !val('generalTo') && !val('generalBody')) {
                            applyGeneralTemplate('undangan');
                        } else {
                            generateGeneralLetterPreview(true);
                        }
                    }
                }
            }

            function clearKpForm() {
                ['kpEditId', 'kpNama', 'kpNpm', 'kpAngkatan', 'kpPerusahaan', 'kpDosenWali', 'kpDosenPenguji', 'kpDosenPembimbingLapangan', 'kpWaktu'].forEach((id) => {
                    const el = document.getElementById(id);
                    if (el) el.value = '';
                });
                const statusEl = document.getElementById('kpStatus');
                if (statusEl) statusEl.value = db.kpStatuses[0] || 'Terjadwal';
                const titleEl = document.getElementById('kpFormTitle');
                if (titleEl) titleEl.textContent = 'Tambah Peserta Kerja Praktik';
            }

            async function saveKpParticipant() {
                if (!CAN_MANAGE_DB) { requireAdminNotice(); return; }
                const nama = val('kpNama');
                const npm = val('kpNpm');
                const angkatan = val('kpAngkatan');
                const perusahaan = val('kpPerusahaan');
                const dosenWali = val('kpDosenWali');
                const dosenPenguji = val('kpDosenPenguji');
                const dosenPembimbingLapangan = val('kpDosenPembimbingLapangan');
                const waktu = val('kpWaktu');
                if (!nama || !npm || !angkatan || !perusahaan || !dosenWali || !dosenPenguji || !waktu) {
                    alert('Lengkapi seluruh kolom bertanda * pada data Kerja Praktik.');
                    return;
                }
                const payload = {
                    id: val('kpEditId') ? Number(val('kpEditId')) : null,
                    nama,
                    npm,
                    angkatan,
                    perusahaan,
                    dosen_wali: dosenWali,
                    dosen_penguji: dosenPenguji,
                    dosen_pembimbing_lapangan: dosenPembimbingLapangan,
                    waktu,
                    status: val('kpStatus') || 'Terjadwal',
                };
                try {
                    const res = await apiRequest(ENDPOINTS.kpStore, 'POST', payload);
                    const idx = db.kpParticipants.findIndex((x) => Number(x.id) === Number(res.participant.id));
                    if (idx >= 0) db.kpParticipants[idx] = res.participant;
                    else db.kpParticipants.push(res.participant);
                    clearKpForm();
                    renderAll();
                    toast('Data peserta Kerja Praktik tersimpan ke database.');
                } catch (e) {
                    alert(e.message);
                }
            }

            window.editKpParticipant = function (id) {
                const x = db.kpParticipants.find((s) => Number(s.id) === Number(id));
                if (!x) return;
                document.getElementById('kpEditId').value = x.id;
                setupRefs();
                document.getElementById('kpNama').value = x.nama || '';
                document.getElementById('kpNpm').value = x.npm || '';
                document.getElementById('kpAngkatan').value = x.angkatan || '';
                document.getElementById('kpPerusahaan').value = x.perusahaan || '';
                document.getElementById('kpDosenWali').value = x.dosen_wali || '';
                document.getElementById('kpDosenPenguji').value = x.dosen_penguji || '';
                document.getElementById('kpDosenPembimbingLapangan').value = x.dosen_pembimbing_lapangan || '';
                document.getElementById('kpWaktu').value = x.waktu || '';
                document.getElementById('kpStatus').value = x.status || 'Terjadwal';
                document.getElementById('kpFormTitle').textContent = 'Edit Peserta Kerja Praktik';
                window.scrollTo({ top: document.getElementById('kp').offsetTop - 90, behavior: 'smooth' });
            };

            window.deleteKpParticipant = async function (id) {
                if (!CAN_MANAGE_DB) { requireAdminNotice(); return; }
                if (!confirm('Hapus data peserta Kerja Praktik ini dari database?')) return;
                try {
                    await apiRequest(`${ENDPOINTS.kpDeleteBase}/${id}`, 'DELETE');
                    db.kpParticipants = db.kpParticipants.filter((x) => Number(x.id) !== Number(id));
                    renderAll();
                    toast('Data peserta Kerja Praktik dihapus.');
                } catch (e) {
                    alert(e.message);
                }
            };

            function filteredKpParticipants() {
                const q = val('kpSearch').toLowerCase();
                const fs = val('kpFilterStatus');
                const fa = val('kpFilterAngkatan');
                return db.kpParticipants.filter((x) =>
                    (!q || [x.nama, x.npm, x.perusahaan, x.dosen_wali, x.dosen_penguji, x.dosen_pembimbing_lapangan, x.waktu].join(' ').toLowerCase().includes(q))
                    && (!fs || x.status === fs)
                    && (!fa || String(x.angkatan || '') === fa)
                );
            }

            function renderKpParticipants() {
                const all = db.kpParticipants;
                document.getElementById('kpTotal').textContent = all.length;
                document.getElementById('kpTerjadwal').textContent = all.filter((x) => x.status === 'Terjadwal').length;
                document.getElementById('kpBerlangsung').textContent = all.filter((x) => x.status === 'Berlangsung').length;
                document.getElementById('kpSelesai').textContent = all.filter((x) => x.status === 'Selesai').length;

                const rows = filteredKpParticipants();
                const statusBadge = (status) => status === 'Selesai'
                    ? 'done'
                    : (status === 'Berlangsung' || status === 'Ditunda' ? 'warn' : '');

                document.getElementById('kpRows').innerHTML = rows.map((x, i) => `
                    <tr>
                        <td>${i + 1}</td>
                        <td class="font-semibold text-slate-900">${esc(x.nama)}</td>
                        <td>${esc(x.npm)}</td>
                        <td>${esc(x.angkatan || '—')}</td>
                        <td>${esc(x.perusahaan || '—')}</td>
                        <td>${esc(x.dosen_wali || '—')}</td>
                        <td>${esc(x.dosen_penguji || '—')}</td>
                        <td>${esc(x.dosen_pembimbing_lapangan || '—')}</td>
                        <td>${esc(x.waktu || '—')}</td>
                        <td><span class="adm-status ${statusBadge(x.status)}">${esc(x.status)}</span></td>
                        <td class="whitespace-nowrap">
                            ${CAN_MANAGE_DB
                                ? `<button type="button" class="px-2 py-1 text-[11px] font-semibold border border-slate-200 rounded-md hover:bg-slate-50 mr-1" onclick="editKpParticipant(${Number(x.id)})">Edit</button><button type="button" class="px-2 py-1 text-[11px] font-semibold border border-rose-200 text-rose-700 rounded-md hover:bg-rose-50" onclick="deleteKpParticipant(${Number(x.id)})">Hapus</button>`
                                : `<span class="text-[11px] text-slate-400">Admin only</span>`}
                        </td>
                    </tr>
                `).join('') || '<tr><td colspan="11" class="text-center py-6 text-slate-500">Belum ada data peserta Kerja Praktik.</td></tr>';
            }

            function renderAll() {
                setupRefs();
                renderStudents();
                renderLecturers();
                renderDashboard();
                renderKpParticipants();
                loadLetterStudentOptions();
                renderLetterRecipients();
                populateArchiveDropdowns();
            }

            function download(name, content, type) {
                const blob = new Blob([content], { type });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = name;
                a.click();
                URL.revokeObjectURL(url);
            }

            document.querySelectorAll('#mainNav button').forEach((b) => b.addEventListener('click', () => switchModule(b.dataset.module)));
            document.querySelectorAll('#subNav button').forEach((b) => b.addEventListener('click', () => {
                document.querySelectorAll('#subNav button').forEach((x) => x.classList.toggle('active', x === b));
                showAppSection(b.dataset.tab);
            }));

            document.getElementById('save').onclick = saveStudent;
            document.getElementById('clear').onclick = clearForm;
            [['npm', 'angkatan', 'editId'], ['kpNpm', 'kpAngkatan', 'kpEditId']].forEach(([npmId, angkatanId, editId]) => {
                document.getElementById(npmId)?.addEventListener('input', () => {
                    const angkatanEl = document.getElementById(angkatanId);
                    if (!angkatanEl || val(editId)) return;
                    const derived = angkatanFromNpm(val(npmId));
                    if (derived && [...angkatanEl.options].some((o) => o.value === derived)) {
                        angkatanEl.value = derived;
                    }
                });
            });
            document.getElementById('kpSave')?.addEventListener('click', saveKpParticipant);
            document.getElementById('kpClear')?.addEventListener('click', clearKpForm);
            ['kpSearch', 'kpFilterStatus', 'kpFilterAngkatan'].forEach((id) => {
                const el = document.getElementById(id);
                if (el) el.addEventListener(id === 'kpSearch' ? 'input' : 'change', renderKpParticipants);
            });
            document.getElementById('kpExportCsv')?.addEventListener('click', () => {
                const labels = ['No.', 'Nama Mahasiswa', 'NPM', 'Angkatan', 'Nama Perusahaan', 'Dosen Wali', 'Dosen Penguji', 'Dosen Pembimbing Lapangan', 'Waktu Pelaksanaan', 'Status'];
                const rows = filteredKpParticipants().map((x, i) => [i + 1, x.nama, x.npm, x.angkatan, x.perusahaan, x.dosen_wali, x.dosen_penguji, x.dosen_pembimbing_lapangan, x.waktu, x.status]);
                const csv = [labels, ...rows].map((r) => r.map((v) => `"${String(v ?? '').replace(/"/g, '""')}"`).join(';')).join('\r\n');
                download('Daftar_Kerja_Praktik_UNSIL.csv', `\ufeff${csv}`, 'text/csv;charset=utf-8');
            });
            ['filterTahun', 'monitoringYearSelect', 'rekapYearSelect'].forEach((id) => {
                document.getElementById(id)?.addEventListener('change', (e) => {
                    setMonitoringYear(e.target.value || 'ALL');
                });
            });
            document.getElementById('addYearBtn')?.addEventListener('click', async () => {
                if (!CAN_MANAGE_DB) { requireAdminNotice(); return; }
                const newYear = val('newYearInput');
                if (!/^\d{4}$/.test(newYear)) {
                    alert('Masukkan tahun 4 digit (contoh: 2025 atau 2027).');
                    return;
                }
                const nextYears = [...new Set([...availableYears(), newYear])];
                try {
                    const res = await apiRequest(ENDPOINTS.referensiSave, 'POST', { years: nextYears });
                    if (Array.isArray(res.years)) db.years = res.years;
                    document.getElementById('newYearInput').value = '';
                    setMonitoringYear(newYear);
                    toast(`Tahun monitoring ${newYear} ditambahkan.`);
                } catch (e) {
                    alert(e.message);
                }
            });
            document.getElementById('exportRekapCsv')?.addEventListener('click', () => {
                const scopedStudents = monitoringStudents();
                const labels = ['No.', 'Nama Dosen', 'Pembimbing 1', 'Pembimbing 2', 'Total Bimbingan', 'Penguji 1', 'Penguji 2', 'Total Ujian', 'Total Penugasan'];
                const stats = db.lecturers.map((n) => ({ name: n, ...lecturerStats(n, scopedStudents) })).sort((a, b) => b.total - a.total);
                const rows = stats.map((s, i) => [i + 1, s.name, s.p1, s.p2, s.b, s.u1, s.u2, s.u, s.total]);
                const csv = [labels, ...rows].map((r) => r.map((v) => `"${String(v).replace(/"/g, '""')}"`).join(';')).join('\r\n');
                const suffix = activeMonitoringYear === 'ALL' ? 'Seluruh_Tahun' : `Tahun_${activeMonitoringYear}`;
                download(`Rekap_Beban_Dosen_${suffix}.csv`, `\ufeff${csv}`, 'text/csv;charset=utf-8');
            });
            ['search', 'filterStatus', 'filterConc', 'filterAngkatan', 'sortAngkatan'].forEach((id) => {
                const el = document.getElementById(id);
                if (!el) return;
                el.addEventListener(id === 'search' ? 'input' : 'change', () => {
                    currentStudentPage = 1;
                    renderStudents();
                });
            });

            function inferReferenceRenames(oldList, newList) {
                const removed = oldList.filter((x) => !newList.includes(x));
                const added = newList.filter((x) => !oldList.includes(x));
                const map = {};
                if (removed.length === 1 && added.length === 1) {
                    map[removed[0]] = added[0];
                } else if (oldList.length === newList.length) {
                    oldList.forEach((oldName, idx) => {
                        const newName = newList[idx];
                        if (oldName !== newName && removed.includes(oldName) && added.includes(newName)) {
                            map[oldName] = newName;
                        }
                    });
                } else if (removed.length > 0 && removed.length === added.length) {
                    removed.forEach((oldName, idx) => {
                        map[oldName] = added[idx];
                    });
                }
                return map;
            }

            function syncActiveSelectionsAfterReferensi(renameMap, ids) {
                if (!renameMap || !Object.keys(renameMap).length) return;
                ids.forEach((id) => {
                    const el = document.getElementById(id);
                    if (el && el.value && renameMap[el.value]) {
                        el.value = renameMap[el.value];
                    }
                });
            }

            document.getElementById('saveLecturers').onclick = async () => {
                if (!CAN_MANAGE_DB) { requireAdminNotice(); return; }
                const list = [...new Set(val('lecturers').split(/\r?\n/).map((x) => x.trim()).filter(Boolean))];
                const renames = inferReferenceRenames(db.lecturers, list);
                try {
                    const prevDefaultSigner = DEFAULT_SIGNER;
                    const res = await apiRequest(ENDPOINTS.referensiSave, 'POST', { lecturers: list, lecturer_renames: renames });
                    if (Array.isArray(res.students)) db.students = res.students;
                    if (Array.isArray(res.kp_participants)) db.kpParticipants = res.kp_participants;
                    db.lecturers = res.lecturers;
                    if (res.default_signer) DEFAULT_SIGNER = res.default_signer;
                    ['letterSigner', 'generalSigner'].forEach((id) => {
                        const el = document.getElementById(id);
                        if (!el) return;
                        if (renames[el.value]) {
                            el.value = renames[el.value];
                        } else if (el.value === prevDefaultSigner && DEFAULT_SIGNER) {
                            el.value = DEFAULT_SIGNER;
                        }
                    });
                    if (Array.isArray(savedSurats)) {
                        savedSurats = savedSurats.map((s) => ({
                            ...s,
                            penandatangan_nama: renames[s.penandatangan_nama] || s.penandatangan_nama,
                            penerima_dosen: Array.isArray(s.penerima_dosen)
                                ? s.penerima_dosen.map((r) => ({ ...r, name: renames[r.name] || r.name }))
                                : s.penerima_dosen,
                        }));
                    }
                    syncActiveSelectionsAfterReferensi(renames, ['p1', 'p2', 'u1', 'u2', 'extraPengujiUtama', 'extraPenguji', 'kpDosenWali', 'kpDosenPenguji']);
                    renderAll();
                    if (document.querySelector('#letterPreview .letter-page')) generateLetters(null, null, true);
                    if (document.querySelector('#generalLetterPreview .letter-page')) generateGeneralLetterPreview(true);
                    toast('Daftar dosen dan data terkait diperbarui ke database.');
                } catch (e) { alert(e.message); }
            };

            document.getElementById('saveConcentrations').onclick = async () => {
                if (!CAN_MANAGE_DB) { requireAdminNotice(); return; }
                const list = [...new Set(val('concentrations').split(/\r?\n/).map((x) => x.trim()).filter(Boolean))];
                const renames = inferReferenceRenames(db.concentrations, list);
                try {
                    const res = await apiRequest(ENDPOINTS.referensiSave, 'POST', { concentrations: list, concentration_renames: renames });
                    if (Array.isArray(res.students)) db.students = res.students;
                    db.concentrations = res.concentrations;
                    syncActiveSelectionsAfterReferensi(renames, ['konsentrasi', 'filterConc']);
                    renderAll();
                    toast('Konsentrasi dan data terkait diperbarui ke database.');
                } catch (e) { alert(e.message); }
            };

            document.getElementById('exportCsv').onclick = () => {
                const cols = ['nama', 'npm', 'angkatan', 'tahun', 'judul', 'konsentrasi', 'p1', 'p2', 'u1', 'u2', 'status', 'catatan'];
                const labels = ['Nama Mahasiswa', 'NPM', 'Angkatan', 'Tahun Monitoring', 'Judul Skripsi', 'Konsentrasi', 'Pembimbing 1', 'Pembimbing 2', 'Penguji 1', 'Penguji 2', 'Status', 'Catatan'];
                const rowsToExport = monitoringStudents();
                const csv = [labels, ...rowsToExport.map((x) => cols.map((k) => k === 'tahun' ? studentTahun(x) : (x[k] || '')))]
                    .map((r) => r.map((v) => `"${String(v).replace(/"/g, '""')}"`).join(';'))
                    .join('\r\n');
                const suffix = activeMonitoringYear === 'ALL' ? 'Seluruh_Tahun' : `Tahun_${activeMonitoringYear}`;
                download(`Data_Skripsi_Teknik_Sipil_${suffix}.csv`, `\ufeff${csv}`, 'text/csv;charset=utf-8');
            };

            document.getElementById('backup').onclick = () => {
                download('Backup_Data_Skripsi_UNSIL.json', JSON.stringify(db, null, 2), 'application/json');
            };

            document.getElementById('restore').onchange = (e) => {
                if (!CAN_MANAGE_DB) { requireAdminNotice(); e.target.value = ''; return; }
                const f = e.target.files[0];
                if (!f) return;
                const r = new FileReader();
                r.onload = async () => {
                    try {
                        const parsed = JSON.parse(r.result);
                        if (!Array.isArray(parsed.students) || !Array.isArray(parsed.lecturers)) throw new Error('Format JSON tidak valid.');
                        const res = await apiRequest(ENDPOINTS.restoreBackup, 'POST', parsed);
                        db.students = res.students;
                        db.lecturers = res.lecturers;
                        db.concentrations = res.concentrations || DEFAULT_CONC;
                        renderAll();
                        toast('Data berhasil dipulihkan ke database.');
                    } catch (err) {
                        alert(err.message || 'File backup tidak valid.');
                    }
                    e.target.value = '';
                };
                r.readAsText(f);
            };

            let currentGeneralLetterId = null;
            let lastGeneralSavedSig = '';
            let currentInviteLetterId = null;
            let lastInviteSavedSig = '';

            function syncSavedSuratList(surat) {
                if (!surat?.id) return;
                const idx = savedSurats.findIndex((x) => Number(x.id) === Number(surat.id));
                if (idx >= 0) savedSurats[idx] = surat;
                else savedSurats.unshift(surat);
                populateArchiveDropdowns();
            }

            async function persistGeneralLetter(data, notify = false) {
                if (!CAN_MANAGE_DB || !data) return;
                const payload = {
                    jenis: 'umum',
                    nomor_surat: data.number,
                    lampiran: data.attachment,
                    tanggal_surat: data.date || null,
                    perihal: data.subject,
                    kepada: data.to,
                    isi_surat: data.body,
                    penandatangan_nama: data.signer,
                    penandatangan_nip: data.nip,
                    penandatangan_jabatan: data.position,
                    kota_terbit: data.city,
                };
                const sig = JSON.stringify(payload);
                if (sig === lastGeneralSavedSig) return;
                lastGeneralSavedSig = sig;
                try {
                    const res = await apiRequest(ENDPOINTS.letterStore, 'POST', currentGeneralLetterId ? { id: currentGeneralLetterId, ...payload } : payload);
                    currentGeneralLetterId = res.surat.id;
                    syncSavedSuratList(res.surat);
                    if (notify) toast('Surat tercatat ke Panel Admin.');
                } catch (e) {
                    lastGeneralSavedSig = '';
                    if (notify) alert(e.message);
                }
            }

            async function persistInviteLetter(data, notify = false) {
                if (!CAN_MANAGE_DB || !data || !data.student) return;
                const payload = {
                    jenis: 'undangan',
                    skripsi_monitoring_id: data.student.id || null,
                    nomor_surat: data.details.number,
                    lampiran: data.details.attachment,
                    tanggal_surat: data.details.issueDate || null,
                    jenis_kegiatan: data.type,
                    nama_mahasiswa: data.student.nama,
                    npm: data.student.npm,
                    angkatan: data.student.angkatan,
                    judul_skripsi: data.student.judul,
                    tanggal_kegiatan: data.details.date,
                    waktu_kegiatan: data.details.time,
                    tempat_kegiatan: data.details.place,
                    penerima_dosen: data.recipients,
                    alamat_kop: data.details.headerAddress,
                    penandatangan_nama: data.details.signer,
                    penandatangan_nip: data.details.nip,
                    penandatangan_jabatan: data.details.position,
                    kota_terbit: data.details.issuePlace,
                    catatan: data.details.notes,
                };
                const sig = JSON.stringify(payload);
                if (sig === lastInviteSavedSig) return;
                lastInviteSavedSig = sig;
                try {
                    const res = await apiRequest(ENDPOINTS.letterStore, 'POST', currentInviteLetterId ? { id: currentInviteLetterId, ...payload } : payload);
                    currentInviteLetterId = res.surat.id;
                    syncSavedSuratList(res.surat);
                    if (notify) toast('Surat undangan tercatat ke Panel Admin.');
                } catch (e) {
                    lastInviteSavedSig = '';
                    if (notify) alert(e.message);
                }
            }

            document.getElementById('letterStudent').addEventListener('change', () => {
                currentInviteLetterId = null;
                lastInviteSavedSig = '';
                const s = selectedLetterStudent();
                const u1El = document.getElementById('extraPengujiUtama');
                const u2El = document.getElementById('extraPenguji');
                if (u1El) u1El.value = [...u1El.options].some((o) => o.value === (s?.u1 || '')) ? (s?.u1 || '') : '';
                if (u2El) u2El.value = [...u2El.options].some((o) => o.value === (s?.u2 || '')) ? (s?.u2 || '') : '';
                renderLetterRecipients();
                generateLetters(null, null, true);
            });
            document.querySelectorAll('#letterRoleFilter [data-role-filter]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    currentLetterRoleFilter = btn.dataset.roleFilter;
                    applyLetterRecipientFilters(true);
                    generateLetters(null, null, true);
                });
            });
            document.getElementById('letterRecipientSearch')?.addEventListener('input', () => applyLetterRecipientFilters(false));
            ['extraPengujiUtama', 'extraPenguji'].forEach((id) => {
                document.getElementById(id)?.addEventListener('change', () => {
                    renderLetterRecipients();
                    generateLetters(null, null, true);
                });
            });
            ['letterType', 'letterNumber', 'letterAttachment', 'letterDate', 'letterTime', 'letterPlace', 'letterIssueDate', 'letterIssuePlace', 'letterHeaderAddress', 'letterSigner', 'letterNip', 'letterPosition', 'letterOutputMode', 'letterNotes', 'letterRecipients'].forEach((id) => {
                const el = document.getElementById(id);
                if (!el) return;
                const eventName = (el.tagName === 'SELECT' || el.type === 'date' || id === 'letterRecipients') ? 'change' : 'input';
                el.addEventListener(eventName, () => generateLetters(null, null, true));
            });
            document.getElementById('loadRecipients').onclick = () => renderLetterRecipients();
            document.getElementById('generateLetters').onclick = () => {
                generateLetters();
            };
            document.getElementById('printLetters').onclick = async () => {
                const data = generateLetters(null, null, Boolean(document.querySelector('#letterPreview .letter-page')));
                if (!data && !document.querySelector('#letterPreview .letter-page')) return;
                if (data) await persistInviteLetter(data, true);
                document.body.dataset.printTarget = 'academic';
                window.print();
            };

            function collectInlineSegments(rootNode, style = { bold: false, italic: false, underline: false }) {
                const segs = [];
                rootNode.childNodes.forEach((child) => {
                    if (child.nodeType === Node.TEXT_NODE) {
                        const raw = child.textContent.replace(/\s+/g, ' ');
                        if (raw) segs.push({ text: raw, ...style });
                        return;
                    }
                    if (child.nodeType !== Node.ELEMENT_NODE) return;
                    const tag = child.tagName.toLowerCase();
                    if (tag === 'br') {
                        segs.push({ text: '\n', ...style });
                        return;
                    }
                    const nextStyle = {
                        bold: style.bold || tag === 'b' || tag === 'strong',
                        italic: style.italic || tag === 'i' || tag === 'em',
                        underline: style.underline || tag === 'u',
                    };
                    segs.push(...collectInlineSegments(child, nextStyle));
                });
                return segs;
            }

            function trimEdgeSegments(segs) {
                const clean = segs.map((s) => ({ ...s }));
                while (clean.length && !clean[0].text.trim()) clean.shift();
                while (clean.length && !clean[clean.length - 1].text.trim()) clean.pop();
                if (clean.length) clean[0].text = clean[0].text.replace(/^\s+/, '');
                if (clean.length) clean[clean.length - 1].text = clean[clean.length - 1].text.replace(/\s+$/, '');
                return clean.filter((s) => s.text.length > 0);
            }

            function extractRecipientItems(recipientEl) {
                const items = [];
                let lineSegs = [];
                const flushLine = () => {
                    const clean = trimEdgeSegments(lineSegs);
                    if (clean.length) items.push({ kind: 'line', segments: clean });
                    lineSegs = [];
                };
                recipientEl.childNodes.forEach((child) => {
                    if (child.nodeType === Node.ELEMENT_NODE && child.tagName.toLowerCase() === 'ol') {
                        flushLine();
                        const olItems = [...child.querySelectorAll(':scope > li')].map((li) => ({
                            segments: trimEdgeSegments(collectInlineSegments(li)),
                        })).filter((x) => x.segments.length);
                        if (olItems.length) items.push({ kind: 'list', items: olItems });
                        return;
                    }
                    if (child.nodeType === Node.ELEMENT_NODE && child.tagName.toLowerCase() === 'div') {
                        flushLine();
                        const clean = trimEdgeSegments(collectInlineSegments(child));
                        if (clean.length) items.push({ kind: 'line', segments: clean });
                        return;
                    }
                    if (child.nodeType === Node.ELEMENT_NODE && child.tagName.toLowerCase() === 'br') {
                        flushLine();
                        return;
                    }
                    if (child.nodeType === Node.TEXT_NODE) {
                        const raw = child.textContent.replace(/\s+/g, ' ');
                        if (raw) lineSegs.push({ text: raw, bold: false, italic: false, underline: false });
                    } else if (child.nodeType === Node.ELEMENT_NODE) {
                        lineSegs.push(...collectInlineSegments(child));
                    }
                });
                flushLine();
                return items;
            }

            function extractLetterBlocks(containerEl) {
                const blocks = [];
                [...containerEl.children].forEach((el) => {
                    const tag = el.tagName.toLowerCase();
                    if (tag === 'img' && el.classList.contains('letterhead-image')) {
                        blocks.push({ type: 'kop' });
                    } else if (el.classList.contains('letter-meta')) {
                        const rows = [...el.querySelectorAll('table.letter-meta-table tr')].map((tr) => {
                            const tds = tr.querySelectorAll('td');
                            return {
                                label: tds[0] ? tds[0].textContent.trim() : '',
                                value: tds[2] ? tds[2].textContent.trim() : '',
                            };
                        });
                        const dateText = el.querySelector('.letter-date')?.textContent.trim() || '';
                        blocks.push({ type: 'meta', rows, date_text: dateText });
                    } else if (el.classList.contains('letter-recipient-block')) {
                        blocks.push({ type: 'recipient', items: extractRecipientItems(el) });
                    } else if (tag === 'p' && el.classList.contains('letter-para')) {
                        const segs = trimEdgeSegments(collectInlineSegments(el));
                        if (segs.length) {
                            blocks.push({ type: 'paragraph', segments: segs, justify: el.classList.contains('letter-para-indent') });
                        }
                    } else if (tag === 'p') {
                        const txt = el.textContent.trim();
                        if (txt) blocks.push({ type: 'center_note', text: txt });
                    } else if (tag === 'ol' && el.classList.contains('letter-recipient-list')) {
                        const listItems = [...el.querySelectorAll(':scope > li')].map((li) => ({
                            segments: trimEdgeSegments(collectInlineSegments(li)),
                        })).filter((x) => x.segments.length);
                        if (listItems.length) blocks.push({ type: 'list', items: listItems });
                    } else if (tag === 'table' && el.classList.contains('letter-detail-table')) {
                        const rows = [...el.querySelectorAll('tr')].map((tr) =>
                            [...tr.cells].map((td) => ({ segments: trimEdgeSegments(collectInlineSegments(td)) }))
                        );
                        if (rows.length) blocks.push({ type: 'detail_table', rows });
                    } else if (el.classList.contains('sign')) {
                        const clone = el.cloneNode(true);
                        const signerEl = clone.querySelector('b');
                        const signer = signerEl ? signerEl.textContent.trim() : '';
                        const spaceEl = clone.querySelector('.sign-space');
                        const position = spaceEl && clone.firstChild ? clone.firstChild.textContent.trim() : '';
                        let nip = '';
                        if (signerEl) {
                            const fullAfter = [];
                            let hitBold = false;
                            clone.childNodes.forEach((n) => {
                                if (n === signerEl) { hitBold = true; return; }
                                if (hitBold && n.nodeType === Node.TEXT_NODE) fullAfter.push(n.textContent);
                            });
                            nip = fullAfter.join(' ').trim();
                        }
                        blocks.push({ type: 'signature', position, signer, nip });
                    } else if (el.classList.contains('letter-catatan')) {
                        const rows = [...el.querySelectorAll('table.letter-catatan-table tr')].map((tr) =>
                            [...tr.cells].map((td) => td.textContent.trim())
                        );
                        const extra = [...el.querySelectorAll('p')].flatMap((p) =>
                            p.textContent.split(/\r?\n/).map((x) => x.trim()).filter(Boolean)
                        );
                        blocks.push({ type: 'catatan', rows, extra });
                    } else if (tag === 'div') {
                        blocks.push(...extractLetterBlocks(el));
                    }
                });
                return blocks;
            }

            async function downloadPreviewAsDocx(previewSelector, filenameBase) {
                const pageEls = [...document.querySelectorAll(`${previewSelector} .letter-page`)];
                if (!pageEls.length) {
                    toast('Pratinjau surat belum tersedia.');
                    return;
                }
                const pages = pageEls.map((el) => ({ blocks: extractLetterBlocks(el) }));
                const cleanName = String(filenameBase || 'Surat_Prodi_Teknik_Sipil')
                    .replace(/[^\w\s.-]+/g, ' ')
                    .trim()
                    .replace(/\s+/g, '_')
                    .slice(0, 90) || 'Surat_Prodi_Teknik_Sipil';

                const res = await fetch(ENDPOINTS.letterDocx, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                    },
                    body: JSON.stringify({ filename: cleanName, pages }),
                });
                if (!res.ok) {
                    const err = await res.json().catch(() => ({}));
                    throw new Error(err.message || `Gagal mengunduh dokumen Word (${res.status})`);
                }
                const blob = await res.blob();
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;
                link.download = `${cleanName}.docx`;
                document.body.appendChild(link);
                link.click();
                link.remove();
                setTimeout(() => URL.revokeObjectURL(url), 1000);
                toast(`Dokumen Word (${cleanName}.docx) berhasil diunduh.`);
            }

            document.getElementById('downloadLettersDocx').onclick = async () => {
                const data = generateLetters(null, null, Boolean(document.querySelector('#letterPreview .letter-page')));
                if (!data && !document.querySelector('#letterPreview .letter-page')) return;
                try {
                    const targetName = data?.student?.nama
                        ? `Undangan_${data.type || 'Skripsi'}_${data.student.nama}`
                        : 'Surat_Undangan_Prodi';
                    await downloadPreviewAsDocx('#letterPreview', targetName);
                    if (data) await persistInviteLetter(data, true);
                } catch (e) {
                    alert(e.message);
                }
            };

            const GENERAL_PRESET_DEFAULTS = {
                undangan: {
                    number: '3569/UN.58.13/OK.01.00/2026',
                    attachment: '-',
                    purpose: 'Lokakarya Penyusunan Visi dan Misi Fakultas dan Program Studi di Lingkungan Universitas Siliwangi',
                    name: '-',
                    nim: '-',
                    date: '2026-12-08',
                    time: 'Pukul 09.00 WIB s.d. selesai',
                    place: 'Online (Zoom Meeting, tautan akan diinformasikan melalui WhatsApp)',
                },
                izin_survei: {
                    number: '',
                    attachment: '-',
                    purpose: 'Judul Penelitian Mahasiswa',
                    name: 'Nama Mahasiswa',
                    nim: 'NPM Mahasiswa',
                    date: '',
                    time: '',
                    place: 'Lokasi / Wilayah Kajian',
                },
            };

            function buildQuickGeneralTo(key) {
                if (key === 'izin_survei') {
                    return "Yth. Kepala Dinas / Pimpinan Instansi\ndi tempat";
                }
                return "Yth. Bapak/Ibu:\n(daftar terlampir)\ndi tempat";
            }

            function syncQuickFieldsToGeneralLetter() {
                const key = currentGeneralPreset || 'undangan';
                const defs = GENERAL_PRESET_DEFAULTS[key] || GENERAL_PRESET_DEFAULTS.undangan;
                const purpose = val('qPurpose') || defs.purpose;
                const name = val('qIdentityName') || defs.name;
                const nim = val('qIdentityNim') || defs.nim;
                const dateVal = val('qDate') || defs.date;
                const dateText = dateVal ? formatDayDateID(dateVal) : '........................................................';
                const time = val('qTime') || defs.time || '09:00 WIB';
                const place = val('qPlace') || defs.place || 'Ruang Rapat / Lokasi';

                let subject = purpose;
                let body = '';
                if (key === 'undangan') {
                    subject = 'Undangan';
                    body = `Dengan hormat,\n\nMengundang dengan hormat kepada Bapak/Ibu untuk menghadiri kegiatan ${purpose}, mengharap kesediaan Bapak/Ibu untuk hadir pada kegiatan yang akan dilaksanakan pada:\n\nHari/Tanggal : ${dateText}\nWaktu : ${time}\nTempat : ${place}\nAcara : ${purpose}\n\nDemikian surat undangan ini kami sampaikan. Atas perhatian, kesediaan, dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.`;
                } else {
                    subject = 'Permohonan Izin Pengambilan Data / Survei Penelitian';
                    body = `Dengan hormat,\n\nSehubungan dengan penyusunan Tugas Akhir / Skripsi mahasiswa Program Studi Teknik Sipil Fakultas Teknik Universitas Siliwangi tersebut di bawah ini:\n\nNama : ${name}\nNPM : ${nim}\nJudul Penelitian : ${purpose}\nLokasi Survei : ${place}\n\nmengharap kesediaan Bapak/Ibu untuk memberikan izin pelaksanaan survei lapangan dan pengambilan data penelitian bagi keperluan akademik mahasiswa yang bersangkutan.\n\nDemikian permohonan ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.`;
                }

                document.getElementById('generalSubject').value = subject;
                document.getElementById('generalTo').value = buildQuickGeneralTo(key);
                document.getElementById('generalBody').value = body;
                generateGeneralLetterPreview(true);
            }

            function toggleProdiTemplateWorkspace(key) {
                const isSeminarSidang = key === 'seminar_sidang';
                document.getElementById('generalFormFields')?.classList.toggle('hidden', isSeminarSidang);
                document.getElementById('generalPreviewCard')?.classList.toggle('hidden', isSeminarSidang);
                document.getElementById('surat')?.classList.toggle('hidden', !isSeminarSidang);
                document.querySelectorAll('[data-general-preset]').forEach((btn) => {
                    const isActive = btn.dataset.generalPreset === key;
                    btn.classList.toggle('border-blue-200', isActive);
                    btn.classList.toggle('bg-blue-50', isActive);
                    btn.classList.toggle('hover:bg-blue-100', isActive);
                    btn.classList.toggle('text-[#0B2A4A]', isActive);
                    btn.classList.toggle('border-slate-200', !isActive);
                    btn.classList.toggle('bg-slate-50', !isActive);
                    btn.classList.toggle('hover:bg-slate-100', !isActive);
                    btn.classList.toggle('text-slate-700', !isActive);
                });
            }

            function applyGeneralTemplate(key) {
                const resolvedKey = key || 'undangan';
                currentGeneralPreset = resolvedKey;
                const tplEl = document.getElementById('generalTemplateSelect');
                if (tplEl && [...tplEl.options].some((o) => o.value === resolvedKey)) {
                    tplEl.value = resolvedKey;
                }
                toggleProdiTemplateWorkspace(resolvedKey);
                if (resolvedKey === 'seminar_sidang') {
                    return;
                }
                const defs = GENERAL_PRESET_DEFAULTS[resolvedKey];
                if (!defs) return;
                currentGeneralLetterId = null;
                lastGeneralSavedSig = '';
                document.getElementById('generalNumber').value = defs.number || '';
                document.getElementById('generalAttachment').value = defs.attachment || '-';
                if (!val('qStudent')) {
                    document.getElementById('qIdentityName').value = defs.name || '';
                    document.getElementById('qIdentityNim').value = defs.nim || '';
                }
                document.getElementById('qPurpose').value = defs.purpose || '';
                document.getElementById('qDate').value = defs.date || '';
                document.getElementById('qTime').value = defs.time || '';
                document.getElementById('qPlace').value = defs.place || '';
                syncQuickFieldsToGeneralLetter();
            }

            document.getElementById('qStudent')?.addEventListener('change', () => {
                currentGeneralLetterId = null;
                lastGeneralSavedSig = '';
                const sid = val('qStudent');
                const student = db.students.find((x) => String(x.id) === sid);
                if (student) {
                    document.getElementById('qIdentityName').value = student.nama || '';
                    document.getElementById('qIdentityNim').value = student.npm || '';
                    if (currentGeneralPreset === 'izin_survei' && student.judul) {
                        document.getElementById('qPurpose').value = student.judul;
                    }
                }
                syncQuickFieldsToGeneralLetter();
            });
            ['qPurpose', 'qIdentityName', 'qIdentityNim', 'qDate', 'qTime', 'qPlace'].forEach((id) => {
                const el = document.getElementById(id);
                if (!el) return;
                const eventName = (el.tagName === 'SELECT' || el.type === 'date') ? 'change' : 'input';
                el.addEventListener(eventName, () => syncQuickFieldsToGeneralLetter());
            });

            document.getElementById('generalTemplateSelect')?.addEventListener('change', (e) => applyGeneralTemplate(e.target.value));
            document.querySelectorAll('[data-general-preset]').forEach((btn) => {
                btn.addEventListener('click', () => applyGeneralTemplate(btn.dataset.generalPreset));
            });

            let __generalLiveTimer;
            ['generalNumber', 'generalAttachment', 'generalDate', 'generalCity', 'generalSubject', 'generalTo', 'generalBody', 'generalSigner', 'generalNip', 'generalPosition'].forEach((id) => {
                const el = document.getElementById(id);
                if (!el) return;
                const eventName = el.type === 'date' ? 'change' : 'input';
                el.addEventListener(eventName, () => {
                    clearTimeout(__generalLiveTimer);
                    __generalLiveTimer = setTimeout(() => generateGeneralLetterPreview(true), 120);
                });
            });
            document.getElementById('generalPreview').onclick = () => {
                generateGeneralLetterPreview(false);
            };
            document.getElementById('generalPrint').onclick = async () => {
                const data = generateGeneralLetterPreview();
                if (data) {
                    await persistGeneralLetter(data, true);
                    document.body.dataset.printTarget = 'general';
                    window.print();
                }
            };
            document.getElementById('generalDownloadDocx').onclick = async () => {
                const data = generateGeneralLetterPreview();
                if (!data) return;
                try {
                    await downloadPreviewAsDocx('#generalLetterPreview', data.subject || 'Surat_Prodi_Teknik_Sipil');
                    await persistGeneralLetter(data, true);
                } catch (e) {
                    alert(e.message);
                }
            };
            document.getElementById('generalClear').onclick = () => {
                currentGeneralLetterId = null;
                lastGeneralSavedSig = '';
                ['generalNumber', 'generalSubject', 'generalTo', 'generalBody', 'qStudent', 'qPurpose', 'qIdentityName', 'qIdentityNim', 'qDate', 'qTime', 'qPlace'].forEach((id) => {
                    const el = document.getElementById(id);
                    if (el) el.value = '';
                });
                const tplEl = document.getElementById('generalTemplateSelect');
                if (tplEl) tplEl.value = '';
                document.getElementById('generalAttachment').value = '-';
                document.getElementById('generalDate').value = @json(now()->format('Y-m-d'));
                document.getElementById('generalSigner').value = DEFAULT_SIGNER;
                document.getElementById('generalNip').value = '198008032015041003';
                document.getElementById('generalPosition').value = 'Ketua Program Studi Teknik Sipil';
                document.getElementById('generalCity').value = 'Tasikmalaya';
                document.getElementById('generalLetterPreview').innerHTML = '<p class="text-xs text-slate-500 text-center py-6">Isi formulir dan tekan Tampilkan / Perbarui Pratinjau.</p>';
            };

            if (CAN_MANAGE_DB) {
                document.getElementById('inviteArchiveSelect')?.addEventListener('change', (e) => {
                    const s = savedSurats.find((x) => String(x.id) === e.target.value);
                    if (s) loadSuratIntoForm(s);
                });
            }

            window.addEventListener('afterprint', () => { delete document.body.dataset.printTarget; });

            renderAll();
            applyGeneralTemplate(initialProdiTemplate || 'undangan');
            switchModule(initialModule || 'monitor');
            if (initialSurat) {
                loadSuratIntoForm(initialSurat);
            } else if (!val('generalSubject') && !val('generalTo') && !val('generalBody')) {
                applyGeneralTemplate(initialProdiTemplate || 'undangan');
            } else if (currentGeneralPreset !== 'seminar_sidang') {
                generateGeneralLetterPreview(true);
            }
        })();
    </script>
@endsection
