@extends('layouts.app')

@section('title', 'Informasi Proses Publikasi | Program Studi S-1 Teknik Sipil FT UNSIL')
@section('meta_description', 'Informasi proses publikasi dan rekap data kelulusan jalur publikasi nasional dan internasional Program Studi S-1 Teknik Sipil FT UNSIL.')

@section('content')
    @php
        $publikasiList = $publikasiList ?? \App\Models\ProsesPublikasi::published()
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();
        $totalPublikasi = $publikasiList->count();
    @endphp

    <section class="bg-[#0B2A4A] text-white py-12 md:py-16 border-b border-blue-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium flex-wrap">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition"><i class="fa-solid fa-house text-[10px]"></i> Beranda</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <a href="{{ route('akademik') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Akademik</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-300">Kelulusan Jalur Publikasi Nasional/International</span>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="text-slate-200">Informasi Proses Publikasi</span>
            </nav>
            <p class="text-[#0070BA] font-medium text-xs">
                Kelulusan Jalur Publikasi Nasional/International
            </p>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white mt-1">
                Informasi Proses Publikasi
            </h1>
        </div>
    </section>

    <section class="py-10 lg:py-14 bg-slate-50 min-h-[60vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-5 sm:p-6 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900 font-heading">Daftar Proses Publikasi Mahasiswa</h2>
                        <p class="text-xs text-slate-500 mt-1">Rekap data proses publikasi mahasiswa Program Studi S-1 Teknik Sipil FT UNSIL</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 self-start sm:self-auto">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-[#0B2A4A] border border-blue-200/80">
                            {{ $totalPublikasi }} Mahasiswa
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse" aria-hidden="true"></span>
                            Update Real-time dari Prodi
                        </span>
                    </div>
                </div>

                @if ($totalPublikasi > 0)
                    <div class="px-5 sm:px-6 py-3.5 bg-slate-50/70 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="relative w-full sm:max-w-md">
                            <i class="fa-solid fa-magnifying-glass text-xs text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true"></i>
                            <input type="search"
                                   id="publikasiSearchInput"
                                   oninput="filterPublikasiRows()"
                                   aria-label="Cari proses publikasi mahasiswa"
                                   placeholder="Cari nama, NPM, judul artikel, dosen, jurnal, SINTA, Scopus, progres, atau status..."
                                   class="w-full pl-9 pr-3.5 py-2 text-xs sm:text-sm rounded-xl border border-slate-200 bg-white focus:border-[#0070BA] focus:ring-2 focus:ring-blue-100 outline-none transition">
                        </div>
                        <p class="text-xs text-slate-500">
                            Menampilkan <strong id="publikasiVisibleCount" class="text-[#0B2A4A] font-bold">{{ $totalPublikasi }}</strong> dari {{ $totalPublikasi }} mahasiswa
                        </p>
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-700 font-bold uppercase text-[10px] tracking-wide border-b border-slate-200">
                            <tr>
                                <th scope="col" class="px-2.5 py-3.5 text-center w-10">No</th>
                                <th scope="col" class="px-3 py-3.5">Nama</th>
                                <th scope="col" class="px-3 py-3.5 whitespace-nowrap">NPM</th>
                                <th scope="col" class="px-3 py-3.5">Judul Artikel</th>
                                <th scope="col" class="px-3 py-3.5">Dosen Pembimbing 1</th>
                                <th scope="col" class="px-3 py-3.5">Dosen Pembimbing 2</th>
                                <th scope="col" class="px-3 py-3.5">Dosen Penguji 1</th>
                                <th scope="col" class="px-3 py-3.5">Dosen Penguji 2</th>
                                <th scope="col" class="px-3 py-3.5 text-center whitespace-nowrap">Konten Berita</th>
                                <th scope="col" class="px-3 py-3.5">Nama Jurnal</th>
                                <th scope="col" class="px-3 py-3.5 whitespace-nowrap">SINTA</th>
                                <th scope="col" class="px-3 py-3.5 whitespace-nowrap">Scopus</th>
                                <th scope="col" class="px-3 py-3.5 whitespace-nowrap">Tanggal Terbit</th>
                                <th scope="col" class="px-3 py-3.5 text-center whitespace-nowrap">Link</th>
                                <th scope="col" class="px-3 py-3.5 whitespace-nowrap">Progres</th>
                                <th scope="col" class="px-3 py-3.5 text-center whitespace-nowrap">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($publikasiList as $item)
                                @php
                                    $tanggalLabel = $item->tanggal_terbit?->translatedFormat('d M Y');
                                @endphp
                                <tr class="publikasi-row hover:bg-blue-50/40 transition"
                                    data-search="{{ mb_strtolower(implode(' ', [
                                        $item->nama_mahasiswa,
                                        $item->npm,
                                        $item->judul_artikel,
                                        $item->dosen_pembimbing_1,
                                        $item->dosen_pembimbing_2,
                                        $item->dosen_penguji_1,
                                        $item->dosen_penguji_2,
                                        $item->nama_jurnal,
                                        $item->sinta,
                                        $item->scopus,
                                        $tanggalLabel,
                                        $item->link,
                                        $item->progres,
                                        $item->status,
                                    ])) }}">
                                    <td class="px-2.5 py-3 text-center font-semibold text-slate-600 tabular-nums publikasi-row-number">{{ $loop->iteration }}</td>
                                    <td class="px-3 py-3 font-bold text-slate-900">{{ $item->nama_mahasiswa }}</td>
                                    <td class="px-3 py-3 font-mono text-[11px] text-slate-700 whitespace-nowrap">{{ $item->npm }}</td>
                                    <td class="px-3 py-3 font-medium text-slate-800 leading-snug max-w-[220px]">{{ $item->judul_artikel }}</td>
                                    <td class="px-3 py-3 text-slate-700">{{ $item->dosen_pembimbing_1 }}</td>
                                    <td class="px-3 py-3 text-slate-700">{{ $item->dosen_pembimbing_2 ?: '-' }}</td>
                                    <td class="px-3 py-3 text-slate-700">{{ $item->dosen_penguji_1 ?: '-' }}</td>
                                    <td class="px-3 py-3 text-slate-700">{{ $item->dosen_penguji_2 ?: '-' }}</td>
                                    <td class="px-3 py-3 text-center whitespace-nowrap">
                                        @if ($item->konten_berita_url)
                                            <a href="{{ $item->konten_berita_url }}" target="_blank" rel="noopener noreferrer" title="Lihat gambar konten berita"
                                               class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-[#0070BA] font-semibold text-[11px] border border-blue-200/80 transition">
                                                <span>Lihat</span>
                                                <i class="fa-solid fa-arrow-up-right-from-square text-[9px]" aria-hidden="true"></i>
                                            </a>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3 text-slate-700 min-w-[150px]">{{ $item->nama_jurnal ?: '-' }}</td>
                                    <td class="px-3 py-3 whitespace-nowrap text-slate-700">{{ $item->sinta ?: '-' }}</td>
                                    <td class="px-3 py-3 whitespace-nowrap text-slate-700">{{ $item->scopus ?: '-' }}</td>
                                    <td class="px-3 py-3 whitespace-nowrap text-slate-700">{{ $tanggalLabel ?: '-' }}</td>
                                    <td class="px-3 py-3 text-center whitespace-nowrap">
                                        @if (filled($item->link))
                                            <a href="{{ $item->link }}" target="_blank" rel="noopener noreferrer"
                                               class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-[#0070BA] font-semibold text-[11px] border border-blue-200/80 transition">
                                                <span>Lihat</span>
                                                <i class="fa-solid fa-arrow-up-right-from-square text-[9px]" aria-hidden="true"></i>
                                            </a>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3 whitespace-nowrap">
                                        <span class="inline-block px-2 py-0.5 rounded-md text-[11px] font-medium bg-blue-50 text-[#0B2A4A] border border-blue-200/70">
                                            {{ $item->progres }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 text-center whitespace-nowrap">
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $item->status_badge_class }}">
                                            {{ $item->status ?? 'Diproses' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="16" class="p-10 text-center text-slate-500">
                                        <i class="fa-solid fa-clipboard-list text-2xl text-slate-300 mb-2 block" aria-hidden="true"></i>
                                        Belum ada data proses publikasi yang ditampilkan saat ini.
                                    </td>
                                </tr>
                            @endforelse
                            @if ($totalPublikasi > 0)
                                <tr id="publikasiNoMatchRow" class="hidden">
                                    <td colspan="16" class="p-8 text-center text-slate-500">
                                        <p class="text-sm font-medium text-slate-600">Tidak ada data proses publikasi yang cocok dengan kata kunci tersebut.</p>
                                        <button type="button"
                                                onclick="document.getElementById('publikasiSearchInput').value=''; filterPublikasiRows();"
                                                class="mt-3 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-[#0B2A4A] hover:bg-[#0070BA] text-white text-xs font-semibold transition">
                                            <i class="fa-solid fa-rotate-left text-[10px]" aria-hidden="true"></i>
                                            Reset Pencarian
                                        </button>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    @if (! empty($items) && $items->isNotEmpty())
        @include('pages._panduan-list', ['items' => $items, 'halaman' => 'informasi-proses-publikasi'])
    @endif

    @if ($totalPublikasi > 0)
        <script>
            function filterPublikasiRows() {
                const query = (document.getElementById('publikasiSearchInput').value || '').trim().toLowerCase();
                let visibleCount = 0;

                document.querySelectorAll('.publikasi-row').forEach(function (row) {
                    const matched = query === '' || (row.dataset.search || '').includes(query);
                    row.style.display = matched ? '' : 'none';
                    if (matched) {
                        visibleCount++;
                        const numCell = row.querySelector('.publikasi-row-number');
                        if (numCell) {
                            numCell.textContent = visibleCount;
                        }
                    }
                });

                const countEl = document.getElementById('publikasiVisibleCount');
                if (countEl) {
                    countEl.textContent = visibleCount;
                }
                const noMatchEl = document.getElementById('publikasiNoMatchRow');
                if (noMatchEl) {
                    noMatchEl.classList.toggle('hidden', visibleCount > 0);
                }
            }
        </script>
    @endif
@endsection
