@extends('layouts.app')

@section('title', 'Beranda | Program Studi S-1 Teknik Sipil Universitas Siliwangi')
@section('meta_description', 'Website Resmi Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi (UNSIL) Tasikmalaya. Akreditasi BAIK LAM Teknik.')

@push('head')
    @php
        $headSetting = $siteSetting ?? \App\Models\SiteSetting::current();
    @endphp
    <link rel="preload" as="image" href="{{ $headSetting->resolvedMediaUrl('hero_foto', 'images/gedung-rektorat-unsil.jpg') }}">
@endpush

@section('content')
    @php
        $setting = $siteSetting ?? \App\Models\SiteSetting::current();
        $heroFotoUrl = $setting->resolvedMediaUrl('hero_foto', 'images/gedung-rektorat-unsil.jpg');
        $sambutanParagraphs = collect(preg_split('/\R{2,}/', trim((string) $setting->kaprodi_sambutan)))->filter();
        $homeLabs = $homeLabs ?? \App\Models\Laboratorium::featuredHome()->take(3)->get();
        $homeLabCount = $homeLabCount ?? \App\Models\Laboratorium::published()->count();
        $prodiCards = $setting->resolvedRepeater('home_prodi_cards', 'judul');
        $kegiatanCards = $setting->resolvedRepeater('home_kegiatan_cards', 'judul');
        $transportList = $setting->resolvedRepeater('lokasi_transportasi', 'poin');
    @endphp
    
    <section id="beranda" class="hero-banner relative min-h-[560px] lg:min-h-[640px] flex items-center py-20 lg:py-28 border-b border-slate-800 overflow-hidden" style="background-image: linear-gradient(to right, rgba(11,42,74,0.92) 0%, rgba(11,42,74,0.65) 50%, rgba(11,42,74,0.15) 100%), url('{{ $heroFotoUrl }}');">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10">
            <div class="max-w-2xl lg:max-w-3xl space-y-4 reveal">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white font-heading tracking-tight leading-tight drop-shadow-lg">
                    {{ $setting->resolvedText('hero_judul') }}<br><span class="text-amber-400">{{ $setting->resolvedText('hero_judul_sorotan') }}</span>
                </h1>

                <p class="text-xl sm:text-2xl text-slate-100 font-bold drop-shadow-md pb-1">
                    {{ $setting->resolvedText('hero_subjudul') }}
                </p>

                <p class="text-slate-100 text-base sm:text-lg leading-relaxed text-justify sm:text-left font-normal pt-2 drop-shadow-md max-w-2xl">
                    {{ $setting->resolvedText('hero_deskripsi') }}
                </p>
            </div>
        </div>
    </section>

    
    {{-- Section Sambutan Ketua Program Studi --}}
    <section class="py-14 lg:py-20 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                
                <div class="lg:col-span-4 flex justify-center reveal">
                    <div class="rounded-2xl overflow-hidden shadow-sm border border-slate-200 bg-white w-full max-w-[250px] sm:max-w-[270px] hover:shadow-md transition-shadow">
                        <div class="aspect-[4/5] overflow-hidden bg-slate-100">
                            <img loading="lazy" src="{{ $setting->kaprodi_foto_url }}" 
                                 alt="{{ $setting->kaprodi_nama }} - {{ $setting->kaprodi_jabatan }}" 
                                 decoding="async"
                                 class="w-full h-full object-cover object-top hover:scale-105 transition-transform duration-500"
                                 onerror="this.src='{{ asset('images/tugu-fakultas-teknik-unsil.jpg') }}'">
                        </div>
                        <div class="p-3 bg-[#0B2A4A] text-white text-center">
                            <h4 class="text-xs sm:text-sm font-bold text-white leading-tight">{{ $setting->kaprodi_nama }}</h4>
                            <p class="text-[11px] text-amber-400 font-medium mt-0.5">{{ $setting->kaprodi_jabatan }}</p>
                            <p class="text-[10px] text-slate-300">Fakultas Teknik Universitas Siliwangi</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-8 space-y-4 reveal reveal-delay-1">
                    <p class="text-[#0070BA] font-semibold text-xs sm:text-sm uppercase tracking-wide">
                        Sambutan Ketua Program Studi
                    </p>

                    <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-[#0B2A4A] font-heading leading-snug">
                        Selamat datang di Program Studi Teknik Sipil
                    </h2>

                    <div class="space-y-3.5 text-slate-600 text-sm sm:text-[15px] leading-relaxed">
                        @foreach($sambutanParagraphs as $paragraph)
                        <p>
                            {{ $paragraph }}
                        </p>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- Statistik --}}
    <section class="py-10 bg-[#0B2A4A] border-b border-blue-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                <div class="text-center py-3 reveal reveal-delay-1">
                    <span class="block text-3xl sm:text-4xl font-bold text-amber-400 counter-num" data-target="{{ $setting->mahasiswa_aktif }}">{{ number_format($setting->mahasiswa_aktif, 0, ',', '.') }}</span>
                    <span class="block text-xs font-medium text-slate-300 mt-1">Mahasiswa Aktif</span>
                </div>
                <div class="text-center py-3 reveal reveal-delay-2">
                    <span class="block text-3xl sm:text-4xl font-bold text-amber-400 counter-num" data-target="{{ $setting->mahasiswa_laki_laki }}">{{ number_format($setting->mahasiswa_laki_laki, 0, ',', '.') }}</span>
                    <span class="block text-xs font-medium text-slate-300 mt-1">Mahasiswa Laki-Laki</span>
                </div>
                <div class="text-center py-3 reveal reveal-delay-3">
                    <span class="block text-3xl sm:text-4xl font-bold text-amber-400 counter-num" data-target="{{ $setting->mahasiswa_perempuan }}">{{ number_format($setting->mahasiswa_perempuan, 0, ',', '.') }}</span>
                    <span class="block text-xs font-medium text-slate-300 mt-1">Mahasiswa Perempuan</span>
                </div>
                <div class="text-center py-3 reveal reveal-delay-4">
                    <span class="block text-3xl sm:text-4xl font-bold text-amber-400 counter-num" data-target="{{ $setting->total_lulusan }}">{{ number_format($setting->total_lulusan, 0, ',', '.') }}</span>
                    <span class="block text-xs font-medium text-slate-300 mt-1">Kelulusan</span>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-14 bg-slate-50 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
                
                
                <div class="lg:col-span-8 space-y-10">
                    
                    
                    <div class="reveal">
                        <h2 class="text-2xl sm:text-3xl font-bold text-[#0B2A4A] font-heading mb-5">
                            Sorotan Utama
                        </h2>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                            @foreach ($prodiCards as $cardIndex => $card)
                                @php
                                    $cardPhoto = \App\Models\SiteSetting::resolvePublicUrl($card['foto'] ?? null) ?? asset($card['fallback'] ?? 'images/unsil-campus-hd.jpg');
                                    $cardFallback = trim((string) ($card['fallback'] ?? ''));
                                    $fallbackSrc = str_starts_with($cardFallback, 'http') ? $cardFallback : asset($cardFallback !== '' ? $cardFallback : 'images/unsil-campus-hd.jpg');
                                    $cardHref = $setting->resolvedUrlPath($card['tautan_url'] ?? '/kurikulum');
                                @endphp
                                <div class="rounded-xl overflow-hidden shadow-sm hover:shadow-md border border-slate-200 bg-white group reveal reveal-delay-{{ ($cardIndex % 3) + 1 }} hover-lift flex flex-col">
                                    <div class="h-44 overflow-hidden bg-slate-100">
                                        @php
                                            $prodiObjectPos = str_contains($cardPhoto, 'fahmi')
                                                ? 'object-[center_20%]'
                                                : (str_contains($cardPhoto, 'auditorium-group') ? 'object-[center_62%]' : (str_contains($cardPhoto, 'raka') ? 'object-[center_20%]' : 'object-center'));
                                        @endphp
                                        <img src="{{ $cardPhoto }}" alt="{{ $card['judul'] }}" loading="lazy" decoding="async" class="w-full h-full object-cover {{ $prodiObjectPos }} group-hover:scale-105 transition-transform duration-500" onerror="this.src='{{ $fallbackSrc }}'">
                                    </div>
                                    <div class="p-4 flex-1 flex flex-col justify-between">
                                        <div>
                                            <h3 class="text-sm font-bold text-slate-900 leading-snug group-hover:text-[#0070BA] transition-colors">
                                                {{ $card['judul'] }}
                                            </h3>
                                            @if (filled($card['deskripsi'] ?? null))
                                                <p class="text-xs text-slate-500 mt-1.5 line-clamp-4 leading-relaxed">
                                                    {{ $card['deskripsi'] }}
                                                </p>
                                            @endif
                                        </div>
                                        <a href="{{ $cardHref }}" class="inline-block text-xs font-semibold text-[#0070BA] hover:underline mt-3">
                                            Selengkapnya →
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    
                    <div class="reveal">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                            <h2 class="text-2xl sm:text-3xl font-bold text-[#0B2A4A] font-heading">
                                Kegiatan Mahasiswa
                            </h2>
                            <div class="flex items-center">
                                <a href="{{ $setting->instagramUrl() }}" target="_blank" class="inline-flex items-center text-xs font-semibold text-slate-600 hover:text-pink-600 gap-1 transition">
                                    <i class="fa-brands fa-instagram text-sm"></i> {{ $setting->instagramHandle() }}
                                </a>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 {{ count($kegiatanCards) === 4 ? 'sm:grid-cols-2' : 'sm:grid-cols-3' }} gap-5">
                            @foreach ($kegiatanCards as $kegIndex => $card)
                                @php
                                    $kegPhoto = \App\Models\SiteSetting::resolvePublicUrl($card['foto'] ?? null) ?? asset($card['fallback'] ?? 'images/unsil-final-bridge-competition.jpeg');
                                    $kegFallback = trim((string) ($card['fallback'] ?? ''));
                                    $kegFallbackSrc = str_starts_with($kegFallback, 'http') ? $kegFallback : asset($kegFallback !== '' ? $kegFallback : 'images/unsil-final-bridge-competition.jpeg');
                                    $kegHref = $setting->resolvedUrlPath($card['tautan_url'] ?? '/himpunan-mahasiswa');
                                    $kegTanggal = trim((string) ($card['tanggal'] ?? ''));
                                @endphp
                                <div class="rounded-xl overflow-hidden shadow-sm hover:shadow-md border border-slate-200 bg-white group reveal reveal-delay-{{ ($kegIndex % 3) + 1 }} hover-lift">
                                    @php
                                        $isKegPoster = str_contains($kegPhoto, 'kkn-2026/poster');
                                    @endphp
                                    <div class="h-44 overflow-hidden bg-slate-100 {{ $isKegPoster ? 'relative' : '' }}">
                                        @if ($isKegPoster)
                                            <img src="{{ $kegPhoto }}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover" style="filter: blur(18px); transform: scale(1.15); opacity: 0.45;">
                                        @endif
                                        <img src="{{ $kegPhoto }}" alt="{{ $card['judul'] }}" loading="lazy" decoding="async" class="{{ $isKegPoster ? 'relative z-10 w-full h-full object-contain' : 'w-full h-full object-cover' }} group-hover:scale-105 transition-transform duration-500" onerror="this.src='{{ $kegFallbackSrc }}'">
                                    </div>
                                    <div class="p-4">
                                        @if ($kegTanggal !== '')
                                            <span class="text-[11px] font-semibold text-slate-400">{{ $kegTanggal }}</span>
                                        @endif
                                        <h3 class="text-sm font-bold text-slate-900 leading-snug {{ $kegTanggal !== '' ? 'mt-0.5 ' : '' }}group-hover:text-[#0070BA] transition-colors">
                                            {{ $card['judul'] }}
                                        </h3>
                                        <p class="text-xs text-slate-500 mt-1.5 line-clamp-4 leading-relaxed">
                                            {{ $card['deskripsi'] ?? '' }}
                                        </p>
                                        <a href="{{ $kegHref }}" class="inline-block text-xs font-semibold text-[#0070BA] hover:underline mt-3">
                                            Selengkapnya →
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    
                    <div class="reveal">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                            <div>
                                <h2 class="text-2xl sm:text-3xl font-bold text-[#0B2A4A] font-heading">
                                    Fasilitas Laboratorium
                                </h2>
                            </div>
                            <a href="{{ route('laboratorium') }}" class="text-xs font-semibold text-[#0070BA] hover:underline self-start sm:self-auto">
                                Lihat {{ $homeLabCount }} Laboratorium →
                            </a>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                            @foreach ($homeLabs as $index => $lab)
                                <div class="rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 border border-slate-200 bg-white group reveal reveal-delay-{{ $index + 1 }}">
                                    <a href="{{ route('laboratorium') }}#{{ $lab->slug }}" class="block h-44 overflow-hidden bg-slate-100">
                                        <img src="{{ $lab->foto_url }}" alt="{{ $lab->nama }}" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" onerror="this.src='{{ $lab->fallback_url }}'">
                                    </a>
                                    <div class="p-4">
                                        <h3 class="text-sm font-bold text-slate-900 leading-snug group-hover:text-[#0070BA] transition-colors">
                                            {{ $lab->nama }}
                                        </h3>
                                        <p class="text-xs text-slate-500 mt-1.5 line-clamp-2 leading-relaxed">
                                            {{ $lab->deskripsi }}
                                        </p>
                                        <a href="{{ route('laboratorium') }}#{{ $lab->slug }}" class="inline-block text-xs font-semibold text-[#0070BA] hover:underline mt-3">
                                            Selengkapnya →
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>

                
                <div class="lg:col-span-4 space-y-8 lg:pl-2">
                    
                    
                    @if(isset($agendaTerdekat) && $agendaTerdekat)
                    <div id="beranda-agenda-section" class="reveal">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-2xl font-bold text-[#0B2A4A] font-heading">
                                Agenda
                            </h2>
                        </div>

                        @php
                            $agThumb = \App\Models\Article::resolvePublicUrl($agendaTerdekat->thumbnail) ?? asset('images/workshop-obe.jpg');
                            $agUrl = Route::has('berita.' . $agendaTerdekat->slug) ? route('berita.' . $agendaTerdekat->slug) : route('berita.show', $agendaTerdekat->slug);
                        @endphp
                        <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 border border-slate-200 group">
                            <div class="overflow-hidden bg-slate-100">
                                <img loading="lazy" src="{{ $agThumb }}" alt="{{ $agendaTerdekat->title }}" loading="lazy" decoding="async" class="w-full h-auto object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                            <div class="p-4 space-y-3">
                                <div>
                                    <span class="text-[11px] font-semibold text-slate-400 block mb-1">{{ $agendaTerdekat->published_at ? $agendaTerdekat->published_at->translatedFormat('d F Y') : '-' }}</span>
                                    <h4 class="text-sm font-bold text-slate-900 leading-snug">
                                        {{ $agendaTerdekat->title }}
                                    </h4>
                                </div>
                                @if($agendaTerdekat->excerpt)
                                <div class="text-xs text-slate-500 space-y-1 pt-1 border-t border-slate-100">
                                    <p>{{ $agendaTerdekat->excerpt }}</p>
                                </div>
                                @endif
                                <a href="{{ $agUrl }}" class="inline-block text-xs font-semibold text-[#0070BA] hover:underline">
                                    Selengkapnya →
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif

                    
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-2xl font-bold text-[#0B2A4A] font-heading">
                                Berita
                            </h2>
                            <a href="{{ route('berita.index') }}" class="text-xs font-semibold text-[#0070BA] hover:underline">
                                Semua →
                            </a>
                        </div>

                        <div class="space-y-4">
                            @forelse($articles as $art)
                            @php
                                $artUrl = Route::has('berita.' . $art->slug) ? route('berita.' . $art->slug) : route('berita.show', $art->slug);
                                $artThumb = \App\Models\Article::resolvePublicUrl($art->thumbnail) ?? asset('images/unsil-seminar-jalan-tol.jpeg');
                            @endphp
                            <article class="flex items-start gap-3 group">
                                <a href="{{ $artUrl }}" class="w-24 flex-shrink-0 rounded-lg overflow-hidden bg-slate-200 aspect-video block">
                                    <img loading="lazy" src="{{ $artThumb }}" alt="{{ $art->title }}" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                </a>
                                <div class="flex-1 min-w-0">
                                    <span class="text-[11px] text-slate-400 block mb-0.5">
                                        {{ $art->published_at ? $art->published_at->translatedFormat('d F Y') : '-' }}
                                    </span>
                                    <h3 class="text-xs sm:text-sm font-semibold text-slate-900 group-hover:text-[#0070BA] leading-snug line-clamp-2">
                                        <a href="{{ $artUrl }}">{{ $art->title }}</a>
                                    </h3>
                                </div>
                            </article>
                            @empty
                            <p class="text-xs text-slate-400">Belum ada berita terbaru.</p>
                            @endforelse
                        </div>

                        <div class="mt-5">
                            <a href="{{ route('berita.index') }}" class="inline-flex items-center justify-center gap-1.5 w-full py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition">
                                <span>Lihat Semua Berita</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>


    
    <section id="lokasi" class="bg-white py-12 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-6">
                <div>
                    <p class="text-amber-600 font-semibold uppercase text-xs tracking-wider">
                        Lokasi Kampus
                    </p>
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#0B2A4A] mt-1 font-heading">
                        {{ $setting->resolvedText('lokasi_judul') }}
                    </h2>
                    <p class="text-slate-500 text-sm mt-1">{{ $setting->resolvedText('lokasi_subjudul') }}</p>
                </div>
                <a href="{{ $setting->resolvedText('lokasi_maps_url') }}" target="_blank"
                   class="inline-flex items-center gap-2 bg-[#0B2A4A] hover:bg-[#133E6C] text-white text-xs font-semibold px-4 py-2 rounded-lg shadow-sm transition whitespace-nowrap self-start md:self-auto">
                    <i class="fa-solid fa-location-arrow text-amber-400"></i>
                    Buka Google Maps
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-0 rounded-xl overflow-hidden shadow-sm border border-slate-200">
                <div class="lg:col-span-2 h-72 lg:h-[380px]">
                    <iframe
                        src="{{ $setting->resolvedText('lokasi_maps_embed') }}"
                        width="100%"
                        height="100%"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="{{ $setting->resolvedText('lokasi_judul') }}">
                    </iframe>
                </div>

                <div class="bg-slate-50 p-6 flex flex-col justify-between gap-5 border-t lg:border-t-0 lg:border-l border-slate-200">
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-map-pin text-[#0070BA] text-sm mt-0.5"></i>
                            <div>
                                <p class="text-[#0B2A4A] font-semibold text-xs uppercase tracking-wide mb-0.5">Alamat</p>
                                <p class="text-slate-600 text-xs leading-relaxed">
                                    {{ $setting->resolvedText('lokasi_alamat') }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-envelope text-[#0070BA] text-sm mt-0.5"></i>
                            <div>
                                <p class="text-[#0B2A4A] font-semibold text-xs uppercase tracking-wide mb-0.5">Email</p>
                                <p class="text-slate-600 text-xs">{{ $setting->kontak_email }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-clock text-[#0070BA] text-sm mt-0.5"></i>
                            <div>
                                <p class="text-[#0B2A4A] font-semibold text-xs uppercase tracking-wide mb-0.5">Jam Layanan</p>
                                <p class="text-slate-600 text-xs leading-relaxed">
                                    {{ $setting->jam_layanan }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-slate-200 pt-4">
                        <p class="text-slate-500 text-[11px] font-semibold uppercase tracking-wider mb-2">Akses Transportasi</p>
                        <ul class="text-xs text-slate-600 space-y-1">
                            @foreach ($transportList as $transportItem)
                                <li>&bull; {{ $transportItem['poin'] }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
