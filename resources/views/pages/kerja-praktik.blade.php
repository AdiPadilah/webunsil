@extends('layouts.app')

@section('title', 'Kerja Praktik | Program Studi S-1 Teknik Sipil FT UNSIL')
@section('meta_description', 'Data peserta dan informasi pelaksanaan Kerja Praktik Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi.')

@section('content')
    @php
        $pesertaList = $pesertaList ?? \App\Models\PesertaKerjaPraktik::published()
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();
        $totalPeserta = $pesertaList->count();
    @endphp

    <section class="bg-[#0B2A4A] text-white py-12 md:py-16 border-b border-blue-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-amber-400 mb-3 font-medium">
                <a href="{{ route('home') }}" class="hover:underline flex items-center gap-1.5 text-slate-300 hover:text-amber-400 transition"><i class="fa-solid fa-house text-[10px]" aria-hidden="true"></i> Beranda</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400" aria-hidden="true"></i>
                <a href="{{ route('akademik') }}" class="hover:underline text-slate-300 hover:text-amber-400 transition">Akademik</a>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400" aria-hidden="true"></i>
                <span class="text-slate-200">Kerja Praktik</span>
            </nav>
            <p class="text-[#0070BA] font-medium text-xs">
                Panduan Akademik
            </p>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading tracking-tight text-white mt-1">
                Kerja Praktik
            </h1>
        </div>
    </section>

    <section class="py-10 lg:py-14 bg-slate-50 {{ $items->isEmpty() ? 'min-h-[60vh]' : '' }}">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-5 sm:p-6 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900 font-heading">Daftar Mahasiswa Kerja Praktik</h2>
                        <p class="text-xs text-slate-500 mt-1">Rekap data mahasiswa peserta Kerja Praktik Program Studi S-1 Teknik Sipil FT UNSIL</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 self-start sm:self-auto">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-[#0B2A4A] border border-blue-200/80">
                            {{ $totalPeserta }} Mahasiswa
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse" aria-hidden="true"></span>
                            Update Real-time dari Prodi
                        </span>
                    </div>
                </div>

                @if ($totalPeserta > 0)
                    <div class="px-5 sm:px-6 py-3.5 bg-slate-50/70 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="relative w-full sm:max-w-md">
                            <i class="fa-solid fa-magnifying-glass text-xs text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true"></i>
                            <input type="search"
                                   id="kpSearchInput"
                                   oninput="filterKpRows()"
                                   aria-label="Cari peserta Kerja Praktik"
                                   placeholder="Cari nama mahasiswa, NPM, asal kota, perusahaan, atau dosen..."
                                   class="w-full pl-9 pr-3.5 py-2 text-xs sm:text-sm rounded-xl border border-slate-200 bg-white focus:border-[#0070BA] focus:ring-2 focus:ring-blue-100 outline-none transition">
                        </div>
                        <p class="text-xs text-slate-500">
                            Menampilkan <strong id="kpVisibleCount" class="text-[#0B2A4A] font-bold">{{ $totalPeserta }}</strong> dari {{ $totalPeserta }} mahasiswa
                        </p>
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead class="bg-slate-50 text-slate-700 font-bold uppercase text-[11px] border-b border-slate-200">
                            <tr>
                                <th scope="col" class="p-4 text-center w-14">No</th>
                                <th scope="col" class="p-4">Nama Mahasiswa</th>
                                <th scope="col" class="p-4 whitespace-nowrap">NPM</th>
                                <th scope="col" class="p-4 whitespace-nowrap">Asal Kota</th>
                                <th scope="col" class="p-4">Nama Perusahaan</th>
                                <th scope="col" class="p-4">Dosen Wali</th>
                                <th scope="col" class="p-4">Dosen Pembimbing</th>
                                <th scope="col" class="p-4 whitespace-nowrap">Waktu Pelaksanaan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($pesertaList as $peserta)
                                <tr class="kp-row hover:bg-blue-50/40 transition"
                                    data-search="{{ mb_strtolower(implode(' ', [
                                        $peserta->nama_mahasiswa,
                                        $peserta->npm,
                                        $peserta->asal_kota,
                                        $peserta->nama_perusahaan,
                                        $peserta->dosen_wali,
                                        $peserta->dosen_pembimbing,
                                        $peserta->waktu_pelaksanaan,
                                    ])) }}">
                                    <td class="p-4 text-center font-semibold text-slate-600 tabular-nums kp-row-number">{{ $loop->iteration }}</td>
                                    <td class="p-4 font-bold text-slate-900">{{ $peserta->nama_mahasiswa }}</td>
                                    <td class="p-4 font-mono text-xs text-slate-700 whitespace-nowrap">{{ $peserta->npm }}</td>
                                    <td class="p-4 text-slate-700 whitespace-nowrap">{{ $peserta->asal_kota }}</td>
                                    <td class="p-4 font-medium text-slate-800">{{ $peserta->nama_perusahaan }}</td>
                                    <td class="p-4 text-slate-700">{{ $peserta->dosen_wali }}</td>
                                    <td class="p-4 text-slate-700">{{ $peserta->dosen_pembimbing }}</td>
                                    <td class="p-4 whitespace-nowrap">
                                        <span class="inline-block px-2.5 py-1 rounded-md text-xs font-medium bg-blue-50 text-[#0B2A4A] border border-blue-200/70">
                                            {{ $peserta->waktu_pelaksanaan }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="p-10 text-center text-slate-500">
                                        <i class="fa-solid fa-clipboard-list text-2xl text-slate-300 mb-2 block" aria-hidden="true"></i>
                                        Belum ada data peserta Kerja Praktik yang ditampilkan saat ini.
                                    </td>
                                </tr>
                            @endforelse
                            @if ($totalPeserta > 0)
                                <tr id="kpNoMatchRow" class="hidden">
                                    <td colspan="8" class="p-8 text-center text-slate-500">
                                        <p class="text-sm font-medium text-slate-600">Tidak ada data peserta yang cocok dengan kata kunci tersebut.</p>
                                        <button type="button"
                                                onclick="document.getElementById('kpSearchInput').value=''; filterKpRows();"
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

    @if ($totalPeserta > 0)
        <script>
            function filterKpRows() {
                const query = (document.getElementById('kpSearchInput').value || '').trim().toLowerCase();
                let visibleCount = 0;

                document.querySelectorAll('.kp-row').forEach(function (row) {
                    const matched = query === '' || (row.dataset.search || '').includes(query);
                    row.style.display = matched ? '' : 'none';
                    if (matched) {
                        visibleCount++;
                        const numCell = row.querySelector('.kp-row-number');
                        if (numCell) {
                            numCell.textContent = visibleCount;
                        }
                    }
                });

                const countEl = document.getElementById('kpVisibleCount');
                if (countEl) {
                    countEl.textContent = visibleCount;
                }
                const noMatchEl = document.getElementById('kpNoMatchRow');
                if (noMatchEl) {
                    noMatchEl.classList.toggle('hidden', visibleCount > 0);
                }
            }
        </script>
    @endif

    @include('pages._panduan-list', ['halaman' => 'kerja-praktik'])
@endsection
