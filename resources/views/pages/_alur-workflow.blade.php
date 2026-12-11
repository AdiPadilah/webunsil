@php
    $workflowKey = $workflow ?? 'kerja_praktik';
    $data = config("alur_pengurusan.{$workflowKey}");
    $sections = collect($data['sections'] ?? []);
    $totalTahap = (int) ($data['total_tahap'] ?? $sections->sum(fn ($s) => count($s['steps'] ?? [])));
    $rootId = 'alur-' . str_replace('_', '-', $workflowKey) . '-' . uniqid();

    $verifikasiBadge = static function (string $pihak): array {
        $lower = strtolower($pihak);
        if (str_contains($lower, 'program studi')) {
            return ['bg-amber-50 text-amber-900 border-amber-200', 'fa-solid fa-building-columns'];
        }
        if (str_contains($lower, 'tim penguji')) {
            return ['bg-indigo-50 text-indigo-800 border-indigo-200', 'fa-solid fa-users'];
        }
        if (str_contains($lower, 'dosen')) {
            return ['bg-blue-50 text-[#0B2A4A] border-blue-200', 'fa-solid fa-user-tie'];
        }
        if (str_contains($lower, 'perusahaan') || str_contains($lower, 'lapangan')) {
            return ['bg-emerald-50 text-emerald-800 border-emerald-200', 'fa-solid fa-industry'];
        }

        return ['bg-slate-100 text-slate-700 border-slate-200', 'fa-solid fa-user-graduate'];
    };

    $formatDokumen = static function (string $dokumen): array {
        if (preg_match('/^(TS-(?:KP|TA)-\d+[A-Z]?)\s*(?:[:–-])\s*(.+)$/u', $dokumen, $matches)) {
            return [
                'kode' => trim($matches[1]),
                'nama' => trim($matches[2]),
            ];
        }

        return [
            'kode' => null,
            'nama' => $dokumen,
        ];
    };
@endphp

@if ($data)
<section class="py-10 md:py-14 bg-slate-50" id="{{ $rootId }}" data-alur-root>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        {{-- Ringkasan & Overview Fase --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-7">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-6 border-b border-slate-100">
                <div class="max-w-3xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-[#0B2A4A] border border-blue-100 text-[11px] font-bold mb-2.5">
                        <i class="fa-solid fa-diagram-project text-[#0070BA]" aria-hidden="true"></i>
                        <span>{{ $sections->count() }} Bagian Utama &bull; {{ $totalTahap }} Tahapan</span>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-bold font-heading text-[#0B2A4A]">
                        {{ $data['judul'] }}
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 mt-1.5 leading-relaxed">
                        {{ $data['ringkasan'] }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    <a href="{{ route('layanan') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0B2A4A] hover:bg-[#0070BA] text-white text-xs font-semibold shadow-xs transition">
                        <i class="fa-solid fa-folder-open" aria-hidden="true"></i>
                        <span>Portal Layanan &amp; Berkas</span>
                    </a>
                    @if ($workflowKey === 'kerja_praktik')
                        <a href="{{ route('alur-pengurusan-skripsi') }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-[#0B2A4A] border border-slate-200 text-xs font-semibold transition">
                            <span>Alur Skripsi</span>
                            <i class="fa-solid fa-arrow-right text-[10px]" aria-hidden="true"></i>
                        </a>
                    @else
                        <a href="{{ route('alur-pengurusan-kerja-praktik') }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-[#0B2A4A] border border-slate-200 text-xs font-semibold transition">
                            <span>Alur Kerja Praktik</span>
                            <i class="fa-solid fa-arrow-right text-[10px]" aria-hidden="true"></i>
                        </a>
                    @endif
                </div>
            </div>

            {{-- Stepper Kartu Fase --}}
            <div class="grid grid-cols-1 {{ $sections->count() === 4 ? 'sm:grid-cols-2 xl:grid-cols-4' : 'md:grid-cols-3' }} gap-3.5 mt-6">
                @foreach ($sections as $section)
                    <button type="button"
                            data-phase-card="{{ $section['kode'] }}"
                            class="text-left group rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-blue-50/60 hover:border-blue-300 p-4 transition flex items-start gap-3">
                        <span class="w-8 h-8 rounded-lg bg-[#0B2A4A] text-amber-400 font-bold text-xs flex items-center justify-center shrink-0 group-hover:bg-[#0070BA] group-hover:text-white transition">
                            {{ $section['kode'] }}
                        </span>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 text-[11px] font-bold text-[#0070BA]">
                                <span>{{ $section['rentang'] }}</span>
                                <span class="text-slate-300">&bull;</span>
                                <span>{{ count($section['steps']) }} Tahap</span>
                            </div>
                            <p class="text-xs sm:text-[13px] font-bold text-slate-900 font-heading leading-snug mt-0.5">
                                {{ $section['judul'] }}
                            </p>
                        </div>
                    </button>
                @endforeach
            </div>

            {{-- Filter Bar --}}
            <div class="mt-6 pt-5 border-t border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
                <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar" role="tablist" aria-label="Filter bagian alur">
                    <button type="button"
                            data-phase-filter="all"
                            class="shrink-0 px-3.5 py-1.5 rounded-lg text-xs font-semibold transition bg-[#0B2A4A] text-white shadow-xs">
                        Semua ({{ $totalTahap }})
                    </button>
                    @foreach ($sections as $section)
                        <button type="button"
                                data-phase-filter="{{ $section['kode'] }}"
                                class="shrink-0 px-3.5 py-1.5 rounded-lg text-xs font-semibold transition bg-white text-slate-700 border border-slate-200 hover:border-blue-300 hover:text-[#0070BA]">
                            {{ $section['kode'] }}. {{ $section['judul'] }}
                        </button>
                    @endforeach
                </div>

                <div class="relative w-full md:w-72 shrink-0">
                    <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true"></i>
                    <input type="search"
                           data-alur-search
                           placeholder="Cari tahapan, TS-KP/TS-TA, verifikator..."
                           class="w-full pl-9 pr-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-[#0070BA] focus:outline-none text-xs text-slate-800 transition">
                </div>
            </div>
        </div>

        {{-- Daftar Fase & Tabel Tahapan --}}
        <div class="space-y-6" data-alur-list>
            @foreach ($sections as $section)
                <article class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden"
                         data-phase-group="{{ $section['kode'] }}">
                    {{-- Header Bagian --}}
                    <div class="px-5 sm:px-6 py-4 bg-[#0B2A4A] text-white flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-amber-400 text-[#0B2A4A] font-extrabold text-sm flex items-center justify-center shrink-0">
                                {{ $section['kode'] }}
                            </span>
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-amber-300">
                                    Bagian {{ $section['kode'] }} &bull; {{ $section['rentang'] }}
                                </p>
                                <h3 class="text-sm sm:text-base font-bold font-heading text-white uppercase tracking-wide">
                                    {{ $section['judul'] }}
                                </h3>
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold text-slate-100">
                            {{ count($section['steps']) }} Tahapan
                        </span>
                    </div>

                    {{-- Tabel Desktop --}}
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    <th class="py-3 px-4 w-14 text-center">No.</th>
                                    <th class="py-3 px-4 w-56">Tahapan</th>
                                    <th class="py-3 px-4">Aktivitas / Proses</th>
                                    <th class="py-3 px-4 w-64">Dokumen Administrasi</th>
                                    <th class="py-3 px-4 w-52">Verifikasi / Persetujuan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs sm:text-[13px]">
                                @foreach ($section['steps'] as $step)
                                    @php
                                        $dok = $formatDokumen($step['dokumen']);
                                        [$badgeClass, $badgeIcon] = $verifikasiBadge($step['verifikasi']);
                                        $searchIndex = strtolower(implode(' ', [
                                            $section['kode'],
                                            $section['judul'],
                                            (string) $step['no'],
                                            $step['tahapan'],
                                            $step['aktivitas'],
                                            $step['dokumen'],
                                            $step['verifikasi'],
                                        ]));
                                    @endphp
                                    <tr class="hover:bg-blue-50/35 transition-colors align-top" data-alur-row data-search="{{ $searchIndex }}">
                                        <td class="py-4 px-4 text-center">
                                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-slate-100 text-[#0B2A4A] font-bold text-xs border border-slate-200">
                                                {{ $step['no'] }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-4 font-bold text-slate-900 leading-snug">
                                            {{ $step['tahapan'] }}
                                        </td>
                                        <td class="py-4 px-4 text-slate-600 leading-relaxed">
                                            {{ $step['aktivitas'] }}
                                        </td>
                                        <td class="py-4 px-4">
                                            @if ($dok['kode'])
                                                <span class="inline-block font-mono text-[11px] font-bold px-2 py-0.5 rounded bg-blue-50 text-[#0B2A4A] border border-blue-200 mb-1">
                                                    {{ $dok['kode'] }}
                                                </span>
                                                <div class="text-slate-700 font-medium leading-snug">{{ $dok['nama'] }}</div>
                                            @else
                                                <span class="text-slate-700 font-medium leading-snug">{{ $dok['nama'] }}</span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-4">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border text-[11px] font-semibold leading-snug {{ $badgeClass }}">
                                                <i class="{{ $badgeIcon }} text-[10px] shrink-0" aria-hidden="true"></i>
                                                <span>{{ $step['verifikasi'] }}</span>
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Kartu Mobile --}}
                    <div class="md:hidden divide-y divide-slate-100">
                        @foreach ($section['steps'] as $step)
                            @php
                                $dok = $formatDokumen($step['dokumen']);
                                [$badgeClass, $badgeIcon] = $verifikasiBadge($step['verifikasi']);
                                $searchIndex = strtolower(implode(' ', [
                                    $section['kode'],
                                    $section['judul'],
                                    (string) $step['no'],
                                    $step['tahapan'],
                                    $step['aktivitas'],
                                    $step['dokumen'],
                                    $step['verifikasi'],
                                ]));
                            @endphp
                            <div class="p-4 space-y-3" data-alur-row data-search="{{ $searchIndex }}">
                                <div class="flex items-start gap-3">
                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-[#0B2A4A] text-amber-300 font-bold text-xs shrink-0 mt-0.5">
                                        {{ $step['no'] }}
                                    </span>
                                    <div class="min-w-0">
                                        <h4 class="text-sm font-bold text-slate-900 leading-snug">
                                            {{ $step['tahapan'] }}
                                        </h4>
                                        <p class="text-xs text-slate-600 leading-relaxed mt-1">
                                            {{ $step['aktivitas'] }}
                                        </p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pl-10">
                                    <div class="rounded-lg bg-slate-50 border border-slate-200/80 p-2.5">
                                        <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">
                                            Dokumen Administrasi
                                        </span>
                                        @if ($dok['kode'])
                                            <span class="inline-block font-mono text-[10px] font-bold px-1.5 py-0.5 rounded bg-blue-50 text-[#0B2A4A] border border-blue-200 mb-1">
                                                {{ $dok['kode'] }}
                                            </span>
                                            <p class="text-xs font-medium text-slate-700 leading-snug">{{ $dok['nama'] }}</p>
                                        @else
                                            <p class="text-xs font-medium text-slate-700 leading-snug">{{ $dok['nama'] }}</p>
                                        @endif
                                    </div>

                                    <div class="rounded-lg bg-slate-50 border border-slate-200/80 p-2.5">
                                        <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">
                                            Verifikasi / Persetujuan
                                        </span>
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border text-[11px] font-semibold leading-snug {{ $badgeClass }}">
                                            <i class="{{ $badgeIcon }} text-[10px] shrink-0" aria-hidden="true"></i>
                                            <span>{{ $step['verifikasi'] }}</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </article>
            @endforeach

            {{-- State Pencarian Kosong --}}
            <div class="hidden bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500 text-sm" data-alur-empty>
                <i class="fa-solid fa-filter-circle-xmark text-2xl text-slate-300 mb-2 block" aria-hidden="true"></i>
                Tidak ditemukan tahapan yang cocok dengan kata kunci pencarian Anda.
            </div>
        </div>

        {{-- Tautan Terkait Akademik --}}
        @if ($showLinks ?? true)
            <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-sm sm:text-base font-bold font-heading text-[#0B2A4A]">
                        Butuh Formulir atau Informasi Jadwal Terkait?
                    </h3>
                    <p class="text-xs text-slate-600 mt-0.5">
                        Akses portal layanan administrasi akademik atau halaman informasi terkait di bawah ini.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @if ($workflowKey === 'kerja_praktik')
                        <a href="{{ route('dokumentasi-kerja-praktik') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-blue-50 text-slate-700 hover:text-[#0B2A4A] text-xs font-semibold transition">
                            Dokumentasi Kerja Praktik
                        </a>
                        <a href="{{ route('layanan') }}" class="px-3.5 py-2 rounded-xl bg-amber-100 hover:bg-amber-200 text-amber-900 text-xs font-semibold transition">
                            Layanan Terpadu
                        </a>
                    @else
                        <a href="{{ route('seminar-proposal') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-blue-50 text-slate-700 hover:text-[#0B2A4A] text-xs font-semibold transition">
                            Seminar Proposal
                        </a>
                        <a href="{{ route('seminar-hasil') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-blue-50 text-slate-700 hover:text-[#0B2A4A] text-xs font-semibold transition">
                            Seminar Hasil
                        </a>
                        <a href="{{ route('sidang-akhir') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-blue-50 text-slate-700 hover:text-[#0B2A4A] text-xs font-semibold transition">
                            Sidang Akhir
                        </a>
                        <a href="{{ route('jadwal-sidang-skripsi') }}" class="px-3.5 py-2 rounded-xl bg-amber-100 hover:bg-amber-200 text-amber-900 text-xs font-semibold transition">
                            Jadwal Sidang Skripsi
                        </a>
                    @endif
                </div>
            </div>
        @endif

    </div>
</section>

@once
<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-alur-root]').forEach((root) => {
            const filterButtons = root.querySelectorAll('[data-phase-filter]');
            const phaseCards = root.querySelectorAll('[data-phase-card]');
            const phaseGroups = root.querySelectorAll('[data-phase-group]');
            const searchInput = root.querySelector('[data-alur-search]');
            const emptyState = root.querySelector('[data-alur-empty]');
            let activePhase = 'all';

            const applyFilters = () => {
                const keyword = (searchInput?.value || '').trim().toLowerCase();
                let visibleGroupCount = 0;

                phaseGroups.forEach((group) => {
                    const groupCode = group.getAttribute('data-phase-group');
                    const matchesPhase = activePhase === 'all' || groupCode === activePhase;

                    if (!matchesPhase) {
                        group.classList.add('hidden');
                        return;
                    }

                    const rows = group.querySelectorAll('[data-alur-row]');
                    let visibleRowsInGroup = 0;

                    rows.forEach((row) => {
                        const haystack = row.getAttribute('data-search') || '';
                        const matchesSearch = keyword === '' || haystack.includes(keyword);
                        row.classList.toggle('hidden', !matchesSearch);
                        if (matchesSearch) {
                            visibleRowsInGroup++;
                        }
                    });

                    const showGroup = visibleRowsInGroup > 0;
                    group.classList.toggle('hidden', !showGroup);
                    if (showGroup) {
                        visibleGroupCount++;
                    }
                });

                if (emptyState) {
                    emptyState.classList.toggle('hidden', visibleGroupCount > 0);
                }
            };

            const setActivePhase = (code) => {
                activePhase = code;
                filterButtons.forEach((btn) => {
                    const isSelected = btn.getAttribute('data-phase-filter') === code;
                    btn.className = isSelected
                        ? 'shrink-0 px-3.5 py-1.5 rounded-lg text-xs font-semibold transition bg-[#0B2A4A] text-white shadow-xs'
                        : 'shrink-0 px-3.5 py-1.5 rounded-lg text-xs font-semibold transition bg-white text-slate-700 border border-slate-200 hover:border-blue-300 hover:text-[#0070BA]';
                });
                applyFilters();
            };

            filterButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    setActivePhase(btn.getAttribute('data-phase-filter') || 'all');
                });
            });

            phaseCards.forEach((card) => {
                card.addEventListener('click', () => {
                    const code = card.getAttribute('data-phase-card') || 'all';
                    setActivePhase(activePhase === code ? 'all' : code);
                    const target = root.querySelector(`[data-phase-group="${code}"]`);
                    if (target && activePhase === code) {
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            });

            if (searchInput) {
                searchInput.addEventListener('input', applyFilters);
            }
        });
    });
</script>
@endonce
@endif
