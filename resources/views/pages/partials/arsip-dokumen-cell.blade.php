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
