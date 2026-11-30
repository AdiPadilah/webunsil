@php
    $items = $items ?? \App\Models\KerjaPraktik::published()
        ->where('halaman', $halaman ?? 'kerja-praktik')
        ->orderBy('urutan')
        ->orderBy('id')
        ->get();
@endphp

@if ($items->isNotEmpty())
    <section class="py-12 md:py-16 bg-slate-50 min-h-[45vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @foreach ($items as $item)
                <article class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-[#0B2A4A] uppercase tracking-wide">
                            {{ $item->kategori_label }}
                        </span>
                    </div>

                    <h2 class="text-xl sm:text-2xl font-bold font-heading text-slate-900 leading-snug">
                        {{ $item->judul }}
                    </h2>

                    @if (filled($item->ringkasan))
                        <p class="text-sm sm:text-base text-slate-600 mt-2 leading-relaxed">
                            {{ $item->ringkasan }}
                        </p>
                    @endif

                    @if (filled($item->konten))
                        <div class="prose prose-sm sm:prose-base max-w-none text-slate-700 mt-4 leading-relaxed">
                            {!! $item->konten !!}
                        </div>
                    @endif

                    @if ($item->lampiran_url || filled($item->tautan_url))
                        <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-center gap-3">
                            @if ($item->lampiran_url)
                                <a href="{{ $item->lampiran_url }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0B2A4A] hover:bg-[#0070BA] text-white text-xs font-semibold transition">
                                    <i class="fa-solid fa-file-arrow-down"></i>
                                    <span>Unduh Berkas</span>
                                </a>
                            @endif
                            @if (filled($item->tautan_url))
                                <a href="{{ $item->tautan_url }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-900 border border-amber-200 text-xs font-semibold transition">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    <span>Buka Tautan</span>
                                </a>
                            @endif
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    </section>
@else
    <section class="py-12 md:py-16 bg-slate-50 min-h-[45vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500 text-sm">
                <i class="fa-solid fa-file-lines text-2xl text-slate-300 mb-2 block" aria-hidden="true"></i>
                Belum ada panduan atau ketentuan yang ditampilkan saat ini.
            </div>
        </div>
    </section>
@endif
