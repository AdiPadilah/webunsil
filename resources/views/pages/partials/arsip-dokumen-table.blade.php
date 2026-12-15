<div class="bg-white border border-slate-200 rounded-2xl shadow-xs overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2 bg-slate-50/70">
        <div>
            <h2 class="text-base font-bold text-[#0B2A4A] font-heading">{{ $heading }}</h2>
            <p class="text-xs text-slate-500">{{ $subheading }}</p>
        </div>
        <span class="px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold">{{ $items->count() }} Dokumen</span>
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
                @forelse ($items as $item)
                    <tr class="arsip-row hover:bg-slate-50/80 transition"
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
                            @include('pages.partials.arsip-dokumen-cell', ['item' => $item])
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-xs text-slate-500">Belum ada data {{ strtolower($heading) }}.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
