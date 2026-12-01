@php
    $photos = $photos ?? \App\Models\FacilityPhoto::galleryFor($facilityKey);
    $columns = $columns ?? 2;
    $centerLastOnOdd = $centerLastOnOdd ?? true;
    $eyebrow = $eyebrow ?? 'Dokumentasi Ruangan';
    $inline = $inline ?? false;
    $gridClass = $columns === 3
        ? 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6'
        : 'grid-cols-1 sm:grid-cols-2 gap-6';
    $shouldCenterLast = $centerLastOnOdd && $columns === 2 && ($photos->count() % 2 === 1);
@endphp

@if (! $inline || $photos->isNotEmpty())
    <section class="{{ $inline ? 'pt-8 pb-4 border-t border-slate-200 mt-12' : 'py-12 md:py-16 bg-slate-50 min-h-screen' }}">
        <div class="{{ $inline ? '' : 'max-w-7xl mx-auto px-4 sm:px-6 lg:px-8' }}">
            <div class="text-center max-w-xl mx-auto mb-12">
                <span class="text-blue-700 font-bold uppercase text-xs tracking-wider">{{ $eyebrow }}</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-2 font-heading">{{ $heading }}</h2>
                <div class="w-14 h-1 bg-amber-500 mx-auto mt-3.5 rounded-full"></div>
            </div>

            @if ($photos->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                    {{ $emptyText ?? 'Belum ada foto dokumentasi yang ditayangkan untuk fasilitas ini.' }}
                </div>
            @else
                <div class="grid {{ $gridClass }}">
                    @foreach ($photos as $photo)
                        <div class="group bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-lg transition duration-300 {{ ($shouldCenterLast && $loop->last) ? 'sm:col-span-2 sm:w-[calc(50%-0.75rem)] sm:mx-auto' : '' }}">
                            <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                                <img loading="lazy" src="{{ $photo->image_url }}"
                                     alt="{{ $photo->title ?: ($heading . ' ' . $loop->iteration) }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                     loading="lazy"
                                     decoding="async">
                            </div>
                            @if (filled($photo->caption))
                                <div class="px-4 py-3 border-t border-slate-100 text-xs text-slate-600">
                                    {{ $photo->caption }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif
