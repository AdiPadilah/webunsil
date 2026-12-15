<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Program Studi Teknik Sipil | Fakultas Teknik Universitas Siliwangi')</title>
    <meta name="description" content="@yield('meta_description', 'Website Resmi Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi (UNSIL) Tasikmalaya.')">
    <link rel="icon" href="{{ asset('images/logo-unsil.png') }}" type="image/png">
    
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Montserrat:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    @php
        $siteCssPath = public_path('css/site.css');
        $siteCssVer = file_exists($siteCssPath) ? filemtime($siteCssPath) : '1';
    @endphp
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ $siteCssVer }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @stack('head')

    <script type="speculationrules">
        {
            "prerender": [
                {
                    "where": {
                        "and": [
                            { "href_matches": "/*" },
                            { "not": { "href_matches": "/admin*" } },
                            { "not": { "href_matches": "/administrasi*" } },
                            { "not": { "href_matches": "/layanan/logout*" } },
                            { "not": { "href_matches": "/storage/*" } }
                        ]
                    },
                    "eagerness": "moderate"
                }
            ],
            "prefetch": [
                {
                    "where": {
                        "and": [
                            { "href_matches": "/*" },
                            { "not": { "href_matches": "/admin*" } },
                            { "not": { "href_matches": "/administrasi*" } },
                            { "not": { "href_matches": "/layanan/logout*" } },
                            { "not": { "href_matches": "/storage/*" } }
                        ]
                    },
                    "eagerness": "conservative"
                }
            ]
        }
    </script>
    
    <style>
        /* Smooth Dropdown & Nav Link Animations */
        .dropdown {
            position: relative;
        }
        .dropdown-menu {
            opacity: 0;
            visibility: hidden;
            transform: translateY(6px) scale(0.985);
            transform-origin: top center;
            transition: opacity 0.13s cubic-bezier(0.16, 1, 0.3, 1), transform 0.13s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.13s;
            pointer-events: none;
            display: block !important;
            box-shadow: 0 16px 36px -8px rgba(11, 42, 74, 0.22), 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        .dropdown:hover > .dropdown-menu,
        .dropdown:focus-within > .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }
        .dropdown > .nav-link i.fa-chevron-down {
            transition: transform 0.15s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .dropdown:hover > .nav-link i.fa-chevron-down,
        .dropdown:focus-within > .nav-link i.fa-chevron-down {
            transform: rotate(180deg);
        }
        .sub-dropdown-menu {
            opacity: 0;
            visibility: hidden;
            transform: translateX(-5px) scale(0.985);
            transform-origin: top left;
            transition: opacity 0.11s cubic-bezier(0.16, 1, 0.3, 1), transform 0.11s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.11s;
            pointer-events: none;
            display: block !important;
            box-shadow: 0 16px 36px -8px rgba(11, 42, 74, 0.22), 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        .sub-dropdown:hover > .sub-dropdown-menu,
        .sub-dropdown:focus-within > .sub-dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateX(0) scale(1);
            pointer-events: auto;
        }
        
        /* Modern Animated Underline for Navbar */
        nav .nav-link {
            position: relative;
            transition: color 0.15s ease, background-color 0.15s ease;
        }
        nav > .dropdown > .nav-link::after,
        nav > a.nav-link::after {
            content: '';
            position: absolute;
            bottom: 2px;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #F59E0B, #FBBF24);
            border-radius: 9999px;
            transition: width 0.18s cubic-bezier(0.16, 1, 0.3, 1), left 0.18s cubic-bezier(0.16, 1, 0.3, 1);
            pointer-events: none;
        }
        nav > .dropdown:hover > .nav-link::after,
        nav > .dropdown > .nav-link:hover::after,
        nav > a.nav-link:hover::after,
        nav > .dropdown > .nav-link.active-nav::after,
        nav > a.nav-link.active-nav::after {
            width: calc(100% - 14px);
            left: 7px;
        }

        /* Dropdown Item Micro-Interactions */
        .dropdown-menu a {
            transition: transform 0.12s cubic-bezier(0.16, 1, 0.3, 1), padding-left 0.12s cubic-bezier(0.16, 1, 0.3, 1), color 0.12s ease, background-color 0.12s ease;
        }
        .dropdown-menu a:hover {
            transform: translateX(4px);
            padding-left: 1.15rem;
        }
        .sub-dropdown > a:hover {
            transform: none;
            padding-left: 1.15rem;
        }

        .nav-link.active-nav { color: #FBBF24 !important; }
        .nav-link.active-nav span { color: #FBBF24; }
        .hero-banner {
            background-image: linear-gradient(to right, rgba(11,42,74,0.92) 0%, rgba(11,42,74,0.65) 50%, rgba(11,42,74,0.15) 100%), url('{{ asset("images/gedung-rektorat-unsil.jpg") }}');
            background-size: cover;
            background-position: center right;
        }
        .counter-num { transition: color 0.2s ease; }
        .ig-card:hover .ig-overlay { opacity: 1; }
        .ig-overlay { opacity: 0; transition: opacity 0.2s ease; }
        
        /* Snappy Reveal Animations */
        .reveal {
            opacity: 0;
            transform: translateY(10px);
            transition: opacity 0.22s cubic-bezier(0.16, 1, 0.3, 1), transform 0.22s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }
        .reveal-left {
            opacity: 0;
            transform: translateX(-14px);
            transition: opacity 0.22s cubic-bezier(0.16, 1, 0.3, 1), transform 0.22s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .reveal-left.visible {
            opacity: 1;
            transform: translateX(0);
        }
        .reveal-right {
            opacity: 0;
            transform: translateX(14px);
            transition: opacity 0.22s cubic-bezier(0.16, 1, 0.3, 1), transform 0.22s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .reveal-right.visible {
            opacity: 1;
            transform: translateX(0);
        }
        .reveal-scale {
            opacity: 0;
            transform: scale(0.98);
            transition: opacity 0.22s cubic-bezier(0.16, 1, 0.3, 1), transform 0.22s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .reveal-scale.visible {
            opacity: 1;
            transform: scale(1);
        }
        .reveal-delay-1 { transition-delay: 35ms; }
        .reveal-delay-2 { transition-delay: 70ms; }
        .reveal-delay-3 { transition-delay: 105ms; }
        .reveal-delay-4 { transition-delay: 140ms; }

        /* Card Hover Lift & Scale Utilities */
        .hover-lift {
            transition: transform 0.18s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.18s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .hover-lift:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 28px -10px rgba(11, 42, 74, 0.16);
        }
        .hover-scale {
            transition: transform 0.18s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .hover-scale:hover {
            transform: scale(1.02);
        }

        /* Subtle Floating Animation */
        @keyframes subtle-float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
        .animate-subtle-float {
            animation: subtle-float 3.5s ease-in-out infinite;
        }

        /* ── Magnetic Card Tilt ── */
        .mag-card {
            transform-style: preserve-3d;
            will-change: transform;
        }
        .mag-card .mag-shine {
            position: absolute; inset: 0;
            border-radius: inherit;
            pointer-events: none;
            opacity: 0;
            background: radial-gradient(circle at var(--mx,50%) var(--my,50%), rgba(255,255,255,0.18) 0%, transparent 60%);
            transition: opacity 0.3s ease;
        }
        .mag-card:hover .mag-shine { opacity: 1; }

        /* ── Ambient Blob Background ── */
        .ambient-blobs {
            position: fixed; inset: 0;
            z-index: -1;
            overflow: hidden;
            pointer-events: none;
        }
        .blob {
            position: absolute;
            border-radius: 9999px;
            filter: blur(80px);
            opacity: 0.045;
            will-change: transform;
            animation: blob-drift var(--dur, 18s) ease-in-out infinite;
            animation-delay: var(--delay, 0s);
        }
        @keyframes blob-drift {
            0%,100% { transform: translate(0,0) scale(1); }
            25%      { transform: translate(var(--tx1,30px), var(--ty1,-25px)) scale(1.06); }
            50%      { transform: translate(var(--tx2,-20px), var(--ty2,20px)) scale(0.96); }
            75%      { transform: translate(var(--tx3,15px), var(--ty3,10px)) scale(1.03); }
        }

        /* ── Staggered Reveal (upgraded spring easing) ── */
        .reveal, .reveal-left, .reveal-right, .reveal-scale {
            transition-timing-function: cubic-bezier(0.22, 1, 0.36, 1) !important;
            transition-duration: 0.55s !important;
        }
        .reveal-delay-1 { transition-delay: 60ms !important; }
        .reveal-delay-2 { transition-delay: 120ms !important; }
        .reveal-delay-3 { transition-delay: 180ms !important; }
        .reveal-delay-4 { transition-delay: 240ms !important; }

        /* ── Hover Lift with subtle glow ── */
        .hover-lift {
            transition: transform 0.32s cubic-bezier(0.22,1,0.36,1),
                        box-shadow 0.32s cubic-bezier(0.22,1,0.36,1) !important;
        }
        .hover-lift:hover {
            transform: translateY(-5px) !important;
            box-shadow: 0 20px 40px -12px rgba(11,42,74,0.18),
                        0 4px 12px -4px rgba(0,112,186,0.1) !important;
        }

        /* ── Link hover underline grow ── */
        .animated-link {
            background-image: linear-gradient(90deg, #0070BA, #38bdf8);
            background-size: 0% 2px;
            background-position: 0 100%;
            background-repeat: no-repeat;
            transition: background-size 0.28s cubic-bezier(0.22,1,0.36,1);
            padding-bottom: 1px;
        }
        .animated-link:hover { background-size: 100% 2px; }
        .img-fallback { background: linear-gradient(135deg, #0B2A4A 0%, #1e4d8c 100%); }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* Sembunyikan elemen bawaan Google Translate & Banner */
        .goog-te-banner-frame.skiptranslate,
        .goog-te-banner-frame,
        iframe.goog-te-banner-frame,
        .VIpgJd-ZVi9od-ORHb-OEVmcd,
        iframe.VIpgJd-ZVi9od-ORHb-OEVmcd,
        body > .skiptranslate,
        html > .skiptranslate {
            display: none !important;
            visibility: hidden !important;
            height: 0 !important;
            opacity: 0 !important;
        }
        html, body {
            top: 0px !important;
            position: static !important;
            margin-top: 0 !important;
            padding-top: 0 !important;
        }
        #goog-gt-tt, 
        .goog-te-balloon-frame, 
        .goog-tooltip, 
        .goog-tooltip:hover {
            display: none !important;
        }
        .goog-text-highlight {
            background: none !important;
            box-shadow: none !important;
        }
        #google_translate_element {
            display: none !important;
        }
        .VIpgJd-ZVi9od-aZ2wEe-wOHMyf,
        .VIpgJd-ZVi9od-aZ2wEe-OiiCO {
            display: none !important;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased selection:bg-amber-500 selection:text-white flex flex-col min-h-screen">

    <!-- Ambient Blob Background -->
    <div class="ambient-blobs" aria-hidden="true">
        <div class="blob w-[600px] h-[600px] bg-blue-600 top-[-10%] left-[-8%]"
             style="--dur:22s;--delay:0s;--tx1:40px;--ty1:-30px;--tx2:-25px;--ty2:35px;--tx3:20px;--ty3:-10px"></div>
        <div class="blob w-[500px] h-[500px] bg-sky-400 top-[30%] right-[-10%]"
             style="--dur:28s;--delay:-8s;--tx1:-35px;--ty1:20px;--tx2:30px;--ty2:-40px;--tx3:-15px;--ty3:25px"></div>
        <div class="blob w-[400px] h-[400px] bg-amber-400 bottom-[10%] left-[20%]"
             style="--dur:19s;--delay:-4s;--tx1:25px;--ty1:30px;--tx2:-30px;--ty2:-20px;--tx3:15px;--ty3:35px"></div>
        <div class="blob w-[350px] h-[350px] bg-indigo-500 top-[55%] left-[55%]"
             style="--dur:24s;--delay:-12s;--tx1:-20px;--ty1:-35px;--tx2:35px;--ty2:15px;--tx3:-25px;--ty3:-10px"></div>
    </div>

    
    <header class="bg-unsil-nav sticky top-0 z-50 shadow-md border-b border-blue-950">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6">
            <div class="flex justify-between items-center h-20">
                
                <a href="{{ route('home') }}" class="flex items-center space-x-3 group flex-shrink-0 py-2" title="Program Studi Teknik Sipil FT UNSIL">
                    <img src="{{ asset('images/logo-unsil.png') }}" alt="Logo UNSIL" class="h-12 w-auto object-contain transition-transform group-hover:scale-105" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/e/e0/Logo_Universitas_Siliwangi.png'">
                    <div class="border-l-2 border-slate-500/80 pl-3 flex flex-col justify-center font-heading" style="line-height:1.1; gap:0">
                        <span class="block text-sm font-black text-white uppercase tracking-tight leading-none">PROGRAM STUDI</span>
                        <span class="block text-sm font-black text-white uppercase tracking-tight leading-none mt-[3px]">TEKNIK SIPIL</span>
                        <span class="block text-[9px] font-bold text-slate-300 uppercase tracking-wide leading-none mt-[4px]">UNIVERSITAS SILIWANGI</span>
                    </div>
                </a>

                
                <nav class="hidden lg:flex items-center space-x-0.5 xl:space-x-1 2xl:space-x-1.5 text-[12px] xl:text-[13px] 2xl:text-[13.5px] font-semibold text-slate-200 whitespace-nowrap">

                    
                    <div class="relative dropdown">
                        <a href="{{ route('tentang-kami') }}" id="nav-tentang" class="nav-link px-2 py-1.5 hover:text-amber-400 hover:bg-unsil-navhover rounded-lg flex items-center space-x-1 transition whitespace-nowrap {{ request()->routeIs('tentang-kami', 'visi-misi', 'sejarah', 'dosen', 'tenaga-kependidikan', 'tenaga-kependidikan.show') ? 'active-nav text-amber-400' : '' }}">
                            <span>Tentang Kami</span>
                            <i class="fa-solid fa-chevron-down text-[8px] text-slate-400 ml-0.5"></i>
                        </a>
                        <div class="dropdown-menu hidden absolute top-full left-0 w-48 bg-white border border-slate-200 shadow-2xl rounded-xl py-2 z-50 text-slate-800">
                            <a href="{{ route('visi-misi') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('visi-misi') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Visi &amp; Misi</a>
                            <a href="{{ route('sejarah') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('sejarah') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Sejarah Program Studi</a>
                            <a href="{{ route('dosen') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('dosen') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Dosen</a>
                            <a href="{{ route('tenaga-kependidikan') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('tenaga-kependidikan', 'tenaga-kependidikan.show') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Tenaga Kependidikan</a>
                        </div>
                    </div>

                    
                    <div class="relative dropdown">
                        <span id="nav-akademik" class="nav-link px-2 py-1.5 hover:text-amber-400 hover:bg-unsil-navhover rounded-lg flex items-center space-x-1 transition whitespace-nowrap cursor-default select-none {{ request()->routeIs('kurikulum', 'kalender-akademik', 'administrasi', 'administrasi.login', 'administrasi.surat-masuk-keluar', 'administrasi.surat-tugas', 'administrasi.surat-keputusan', 'layanan', 'kerja-praktik', 'dokumentasi-kerja-praktik', 'alur-pengurusan-kp-skripsi', 'alur-pengurusan-kerja-praktik', 'alur-pengurusan-skripsi', 'jadwal-sidang-skripsi', 'seminar-proposal', 'seminar-hasil', 'sidang-akhir', 'alur-kelulusan-jalur-publikasi', 'naskah-akademik-kelulusan-jalur-publikasi', 'informasi-proses-publikasi') ? 'active-nav text-amber-400' : '' }}" aria-haspopup="true" tabindex="0">
                            <span>Akademik</span>
                            <i class="fa-solid fa-chevron-down text-[8px] text-slate-400 ml-0.5"></i>
                        </span>
                        <div class="dropdown-menu hidden absolute top-full left-0 min-w-60 w-max bg-white border border-slate-200 shadow-2xl rounded-xl py-2 z-50 text-slate-800">
                            <a href="{{ route('kurikulum') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('kurikulum') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Kurikulum</a>
                            <a href="{{ route('kalender-akademik') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('kalender-akademik') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Pedoman dan Kalender Akademik</a>
                            <a href="{{ route('layanan') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('layanan') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Layanan Terpadu</a>
                            <div class="border-t border-slate-100 my-1"></div>
                            <div class="relative sub-dropdown">
                                <span class="nav-link flex items-center justify-between px-4 py-2 text-xs font-medium cursor-default select-none hover:bg-slate-50 whitespace-nowrap {{ request()->routeIs('kerja-praktik', 'dokumentasi-kerja-praktik', 'alur-pengurusan-kerja-praktik') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}" aria-haspopup="true">
                                    <span>Kerja Praktik</span>
                                    <i class="fa-solid fa-chevron-right text-[9px] text-slate-400 ml-2"></i>
                                </span>
                                <div class="sub-dropdown-menu hidden absolute left-full -top-2 w-56 bg-white border border-slate-200 shadow-2xl rounded-xl py-2 z-50 text-slate-800">
                                    <a href="{{ route('alur-pengurusan-kerja-praktik') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('alur-pengurusan-kerja-praktik') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Alur Pengurusan Kerja Praktik</a>
                                    <a href="{{ route('dokumentasi-kerja-praktik') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('dokumentasi-kerja-praktik') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Dokumentasi Kerja Praktik</a>
                                </div>
                            </div>
                            <div class="relative sub-dropdown">
                                <span class="nav-link flex items-center justify-between px-4 py-2 text-xs font-medium cursor-default select-none hover:bg-slate-50 whitespace-nowrap {{ request()->routeIs('jadwal-sidang-skripsi', 'alur-pengurusan-skripsi', 'seminar-proposal', 'seminar-hasil', 'sidang-akhir') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}" aria-haspopup="true">
                                    <span>Skripsi</span>
                                    <i class="fa-solid fa-chevron-right text-[9px] text-slate-400 ml-2"></i>
                                </span>
                                <div class="sub-dropdown-menu hidden absolute left-full -top-2 w-56 bg-white border border-slate-200 shadow-2xl rounded-xl py-2 z-50 text-slate-800">
                                    <a href="{{ route('alur-pengurusan-skripsi') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('alur-pengurusan-skripsi') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Alur Pengurusan Skripsi</a>
                                    <a href="{{ route('jadwal-sidang-skripsi') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('jadwal-sidang-skripsi') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Jadwal Sidang Skripsi</a>
                                    <a href="{{ route('seminar-proposal') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('seminar-proposal') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Seminar Proposal</a>
                                    <a href="{{ route('seminar-hasil') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('seminar-hasil') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Seminar Hasil</a>
                                    <a href="{{ route('sidang-akhir') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('sidang-akhir') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Sidang Akhir</a>
                                </div>
                            </div>
                            <div class="relative sub-dropdown">
                                <span class="nav-link flex items-center justify-between gap-3 px-4 py-2 text-xs font-medium cursor-default select-none hover:bg-slate-50 whitespace-nowrap {{ request()->routeIs('alur-kelulusan-jalur-publikasi', 'naskah-akademik-kelulusan-jalur-publikasi', 'informasi-proses-publikasi') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}" aria-haspopup="true">
                                    <span>Kelulusan Jalur Publikasi Nasional/International</span>
                                    <i class="fa-solid fa-chevron-right text-[9px] text-slate-400 shrink-0"></i>
                                </span>
                                <div class="sub-dropdown-menu hidden absolute left-full -top-2 min-w-64 w-max bg-white border border-slate-200 shadow-2xl rounded-xl py-2 z-50 text-slate-800">
                                    <a href="{{ route('alur-kelulusan-jalur-publikasi') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('alur-kelulusan-jalur-publikasi') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Alur Kelulusan Jalur Publikasi</a>
                                    <a href="{{ route('naskah-akademik-kelulusan-jalur-publikasi') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('naskah-akademik-kelulusan-jalur-publikasi') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Naskah Akademik Kelulusan Jalur Publikasi</a>
                                    <a href="{{ route('informasi-proses-publikasi') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('informasi-proses-publikasi') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Informasi Proses Publikasi</a>
                                </div>
                            </div>
                            <div class="border-t border-slate-100 my-1"></div>
                            <div class="relative sub-dropdown">
                                <a href="{{ route('administrasi') }}" class="nav-link flex items-center justify-between px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('administrasi', 'administrasi.login', 'administrasi.surat-masuk-keluar', 'administrasi.surat-tugas', 'administrasi.surat-keputusan') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}" aria-haspopup="true">
                                    <span>Administrasi</span>
                                    <i class="fa-solid fa-chevron-right text-[9px] text-slate-400 ml-2"></i>
                                </a>
                                <div class="sub-dropdown-menu hidden absolute left-full -top-2 w-56 bg-white border border-slate-200 shadow-2xl rounded-xl py-2 z-50 text-slate-800">
                                    <a href="{{ route('administrasi.surat-masuk-keluar') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('administrasi.surat-masuk-keluar') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Surat Masuk &amp; Keluar</a>
                                    <a href="{{ route('administrasi.surat-tugas') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('administrasi.surat-tugas') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Surat Tugas</a>
                                    <a href="{{ route('administrasi.surat-keputusan') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('administrasi.surat-keputusan') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Surat Keputusan</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Fasilitas (Dropdown dengan urutan: Laboratorium, Ruang Kelas, Ruang Aula, Ruang Auditorium, Ruang Seminar, Ruang Sidang, Ruang Rapat, Konsentrasi Bidang Keahlian (KBK), Ruang Komunal Mahasiswa, Kantin) --}}
                    <div class="relative dropdown">
                        <span id="nav-fasilitas" class="nav-link px-2 py-1.5 hover:text-amber-400 hover:bg-unsil-navhover rounded-lg flex items-center space-x-1 transition whitespace-nowrap cursor-default select-none {{ request()->routeIs('laboratorium', 'kelas', 'aula', 'auditorium', 'ruang-seminar', 'ruang-sidang', 'ruang-rapat', 'ruang-konsentrasi-keahlian', 'ruang-komunal-mahasiswa', 'kantin') ? 'active-nav text-amber-400' : '' }}" aria-haspopup="true" tabindex="0">
                            <span>Fasilitas</span>
                            <i class="fa-solid fa-chevron-down text-[8px] text-slate-400 ml-0.5"></i>
                        </span>
                        <div class="dropdown-menu hidden absolute top-full left-0 w-64 bg-white border border-slate-200 shadow-2xl rounded-xl py-2 z-50 text-slate-800">
                            <a href="{{ route('laboratorium') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('laboratorium') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Laboratorium</a>
                            <a href="{{ route('kelas') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('kelas') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Ruang Kelas</a>
                            <a href="{{ route('aula') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('aula') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Ruang Aula</a>
                            <a href="{{ route('auditorium') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('auditorium') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Ruang Auditorium</a>
                            <a href="{{ route('ruang-seminar') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('ruang-seminar') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Ruang Seminar</a>
                            <a href="{{ route('ruang-sidang') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('ruang-sidang') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Ruang Sidang</a>
                            <a href="{{ route('ruang-rapat') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('ruang-rapat') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Ruang Rapat</a>
                            <a href="{{ route('ruang-konsentrasi-keahlian') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('ruang-konsentrasi-keahlian') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Konsentrasi Bidang Keahlian (KBK)</a>
                            <a href="{{ route('ruang-komunal-mahasiswa') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('ruang-komunal-mahasiswa') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Ruang Komunal Mahasiswa</a>
                            <a href="{{ route('kantin') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('kantin') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Kantin</a>
                        </div>
                    </div>
                    
                    {{-- Riset dan Kolaborasi (Dropdown: Penelitian, Pengabdian, Kolaborasi, Jurnal) --}}
                    <div class="relative dropdown">
                        <span id="nav-riset" class="nav-link px-2 py-1.5 hover:text-amber-400 hover:bg-unsil-navhover rounded-lg flex items-center space-x-1 transition whitespace-nowrap cursor-default select-none {{ request()->routeIs('penelitian', 'pengabdian', 'kolaborasi') ? 'active-nav text-amber-400' : '' }}" aria-haspopup="true" tabindex="0">
                            <span>Riset dan Kolaborasi</span>
                            <i class="fa-solid fa-chevron-down text-[8px] text-slate-400 ml-0.5"></i>
                        </span>
                        <div class="dropdown-menu hidden absolute top-full left-0 w-48 bg-white border border-slate-200 shadow-2xl rounded-xl py-2 z-50 text-slate-800">

                            {{-- Turunan 1: Penelitian --}}
                            <a href="{{ route('penelitian') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('penelitian') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">
                                Penelitian
                            </a>

                            {{-- Turunan 2: Pengabdian --}}
                            <a href="{{ route('pengabdian') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('pengabdian') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">
                                Pengabdian
                            </a>

                            {{-- Turunan 3: Kolaborasi --}}
                            <a href="{{ route('kolaborasi') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('kolaborasi') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">
                                Kolaborasi
                            </a>

                            {{-- Turunan 4: Jurnal (link langsung ke portal OJS Akselerasi) --}}
                            <a href="https://jurnal.unsil.ac.id/index.php/akselerasi/id" target="_blank" rel="noopener noreferrer" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap">
                                Jurnal
                            </a>

                        </div>
                    </div>

                    {{-- Karya Dosen (Dropdown: Buku, Publikasi) --}}
                    <div class="relative dropdown">
                        <span id="nav-karya-dosen" class="nav-link px-2 py-1.5 hover:text-amber-400 hover:bg-unsil-navhover rounded-lg flex items-center space-x-1 transition whitespace-nowrap cursor-default select-none {{ request()->routeIs('buku', 'publikasi') ? 'active-nav text-amber-400' : '' }}" aria-haspopup="true" tabindex="0">
                            <span>Karya Dosen</span>
                            <i class="fa-solid fa-chevron-down text-[8px] text-slate-400 ml-0.5"></i>
                        </span>
                        <div class="dropdown-menu hidden absolute top-full left-0 w-44 bg-white border border-slate-200 shadow-2xl rounded-xl py-2 z-50 text-slate-800">
                            <a href="{{ route('buku') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('buku') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">
                                Buku
                            </a>
                            <a href="{{ route('publikasi') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('publikasi') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">
                                Publikasi
                            </a>
                        </div>
                    </div>
                    
                    {{-- Mahasiswa dan Alumni (Dropdown dengan turunan Prestasi Mahasiswa, HMS, Ikatan Alumni) --}}
                    <div class="relative dropdown">
                        <span id="nav-mahasiswa-alumni" class="nav-link px-2 py-1.5 hover:text-amber-400 hover:bg-unsil-navhover rounded-lg flex items-center space-x-1 transition whitespace-nowrap cursor-default select-none {{ request()->routeIs('prestasi-mahasiswa', 'himpunan-mahasiswa', 'cantilever', 'kkn', 'ikatan-alumni') ? 'active-nav text-amber-400' : '' }}" aria-haspopup="true" tabindex="0">
                            <span>Mahasiswa dan Alumni</span>
                            <i class="fa-solid fa-chevron-down text-[8px] text-slate-400 ml-0.5"></i>
                        </span>
                        <div class="dropdown-menu hidden absolute top-full right-0 w-64 bg-white border border-slate-200 shadow-2xl rounded-xl py-2 z-50 text-slate-800">
                            <a href="{{ route('prestasi-mahasiswa') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('prestasi-mahasiswa') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Prestasi Mahasiswa</a>
                            <div class="relative sub-dropdown">
                                <a href="{{ route('himpunan-mahasiswa') }}" class="nav-link flex items-center justify-between gap-2 px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('himpunan-mahasiswa', 'cantilever') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}" aria-haspopup="true">
                                    <span>Himpunan Mahasiswa Sipil (HMS)</span>
                                    <i class="fa-solid fa-chevron-left text-[9px] text-slate-400 shrink-0"></i>
                                </a>
                                <div class="sub-dropdown-menu hidden absolute -top-2 w-44 bg-white border border-slate-200 shadow-2xl rounded-xl py-2 z-50 text-slate-800" style="right: 100%; left: auto; transform-origin: top right;">
                                    <a href="{{ route('cantilever') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('cantilever') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">CANTILEVER</a>
                                </div>
                            </div>
                            <a href="{{ route('kkn') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('kkn') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Kuliah Kerja Nyata (KKN)</a>
                            <a href="{{ route('ikatan-alumni') }}" class="nav-link block px-4 py-2 text-xs font-medium hover:bg-slate-50 hover:text-blue-700 whitespace-nowrap {{ request()->routeIs('ikatan-alumni') ? 'text-blue-700 font-bold bg-blue-50/60' : '' }}">Ikatan Alumni</a>
                        </div>
                    </div>
                </nav>

                
                <div class="hidden lg:flex items-center space-x-3 text-xs text-slate-300">
                    <button type="button" onclick="openModal('modal-search-global')" class="w-8 h-8 rounded-full bg-slate-800 hover:bg-slate-700 text-slate-200 hover:text-amber-400 flex items-center justify-center transition shadow-sm" title="Cari halaman & informasi">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </button>
                    <div class="flex items-center bg-slate-800 px-2 py-1 rounded-full text-[11px] font-bold border border-slate-700/50">
                        <button type="button" onclick="switchLanguage('ID')" id="lang-btn-id" class="text-amber-400 px-1 font-extrabold cursor-pointer transition">ID</button>
                        <span class="text-slate-600">|</span>
                        <button type="button" onclick="switchLanguage('EN')" id="lang-btn-en" class="text-slate-400 px-1 hover:text-amber-300 cursor-pointer transition">EN</button>
                    </div>
                </div>

                
                <div class="flex lg:hidden items-center">
                    <button id="mobile-menu-btn" class="text-white hover:text-amber-400 p-2 rounded-lg focus:outline-none">
                        <i class="fa-solid fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>

        
        <div id="mobile-menu" class="hidden lg:hidden bg-slate-900 border-b border-slate-800 px-6 pt-3 pb-6 space-y-2 text-sm text-slate-200">
            <a href="{{ route('tentang-kami') }}" class="nav-link block py-2 hover:text-amber-400 border-b border-slate-800 {{ request()->routeIs('tentang-kami', 'visi-misi', 'sejarah', 'dosen', 'tenaga-kependidikan', 'tenaga-kependidikan.show') ? 'text-amber-400 font-bold' : '' }}">Tentang Kami</a>
            <a href="{{ route('visi-misi') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('visi-misi') ? 'text-amber-400 font-bold' : '' }}">&mdash; Visi &amp; Misi</a>
            <a href="{{ route('sejarah') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('sejarah') ? 'text-amber-400 font-bold' : '' }}">&mdash; Sejarah Program Studi</a>
            <a href="{{ route('dosen') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('dosen') ? 'text-amber-400 font-bold' : '' }}">&mdash; Dosen</a>
            <a href="{{ route('tenaga-kependidikan') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('tenaga-kependidikan', 'tenaga-kependidikan.show') ? 'text-amber-400 font-bold' : '' }}">&mdash; Tenaga Kependidikan</a>

            <span class="block py-2 border-b border-slate-800 cursor-default select-none {{ request()->routeIs('kurikulum', 'kalender-akademik', 'administrasi', 'administrasi.login', 'administrasi.surat-masuk-keluar', 'administrasi.surat-tugas', 'administrasi.surat-keputusan', 'layanan', 'kerja-praktik', 'dokumentasi-kerja-praktik', 'alur-pengurusan-kp-skripsi', 'alur-pengurusan-kerja-praktik', 'alur-pengurusan-skripsi', 'jadwal-sidang-skripsi', 'seminar-proposal', 'seminar-hasil', 'sidang-akhir', 'alur-kelulusan-jalur-publikasi', 'naskah-akademik-kelulusan-jalur-publikasi', 'informasi-proses-publikasi') ? 'text-amber-400 font-bold' : '' }}">Akademik</span>
            <a href="{{ route('kurikulum') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('kurikulum') ? 'text-amber-400 font-bold' : '' }}">&mdash; Kurikulum</a>
            <a href="{{ route('kalender-akademik') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('kalender-akademik') ? 'text-amber-400 font-bold' : '' }}">&mdash; Pedoman dan Kalender Akademik</a>
            <a href="{{ route('layanan') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('layanan') ? 'text-amber-400 font-bold' : '' }}">&mdash; Layanan Terpadu</a>
            <span class="block py-1.5 pl-4 border-b border-slate-800 text-xs cursor-default select-none {{ request()->routeIs('kerja-praktik', 'dokumentasi-kerja-praktik', 'alur-pengurusan-kerja-praktik') ? 'text-amber-400 font-bold' : 'text-slate-400' }}">&mdash; Kerja Praktik</span>
            <a href="{{ route('alur-pengurusan-kerja-praktik') }}" class="nav-link block py-1.5 pl-8 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('alur-pengurusan-kerja-praktik') ? 'text-amber-400 font-bold' : '' }}">&bull; Alur Pengurusan Kerja Praktik</a>
            <a href="{{ route('dokumentasi-kerja-praktik') }}" class="nav-link block py-1.5 pl-8 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('dokumentasi-kerja-praktik') ? 'text-amber-400 font-bold' : '' }}">&bull; Dokumentasi Kerja Praktik</a>
            <span class="block py-1.5 pl-4 border-b border-slate-800 text-xs cursor-default select-none {{ request()->routeIs('jadwal-sidang-skripsi', 'alur-pengurusan-skripsi', 'seminar-proposal', 'seminar-hasil', 'sidang-akhir') ? 'text-amber-400 font-bold' : 'text-slate-400' }}">&mdash; Skripsi</span>
            <a href="{{ route('alur-pengurusan-skripsi') }}" class="nav-link block py-1.5 pl-8 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('alur-pengurusan-skripsi') ? 'text-amber-400 font-bold' : '' }}">&bull; Alur Pengurusan Skripsi</a>
            <a href="{{ route('jadwal-sidang-skripsi') }}" class="nav-link block py-1.5 pl-8 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('jadwal-sidang-skripsi') ? 'text-amber-400 font-bold' : '' }}">&bull; Jadwal Sidang Skripsi</a>
            <a href="{{ route('seminar-proposal') }}" class="nav-link block py-1.5 pl-8 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('seminar-proposal') ? 'text-amber-400 font-bold' : '' }}">&bull; Seminar Proposal</a>
            <a href="{{ route('seminar-hasil') }}" class="nav-link block py-1.5 pl-8 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('seminar-hasil') ? 'text-amber-400 font-bold' : '' }}">&bull; Seminar Hasil</a>
            <a href="{{ route('sidang-akhir') }}" class="nav-link block py-1.5 pl-8 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('sidang-akhir') ? 'text-amber-400 font-bold' : '' }}">&bull; Sidang Akhir</a>
            <span class="block py-1.5 pl-4 border-b border-slate-800 text-xs cursor-default select-none {{ request()->routeIs('alur-kelulusan-jalur-publikasi', 'naskah-akademik-kelulusan-jalur-publikasi', 'informasi-proses-publikasi') ? 'text-amber-400 font-bold' : 'text-slate-400' }}">&mdash; Kelulusan Jalur Publikasi Nasional/International</span>
            <a href="{{ route('alur-kelulusan-jalur-publikasi') }}" class="nav-link block py-1.5 pl-8 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('alur-kelulusan-jalur-publikasi') ? 'text-amber-400 font-bold' : '' }}">&bull; Alur Kelulusan Jalur Publikasi</a>
            <a href="{{ route('naskah-akademik-kelulusan-jalur-publikasi') }}" class="nav-link block py-1.5 pl-8 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('naskah-akademik-kelulusan-jalur-publikasi') ? 'text-amber-400 font-bold' : '' }}">&bull; Naskah Akademik Kelulusan Jalur Publikasi</a>
            <a href="{{ route('informasi-proses-publikasi') }}" class="nav-link block py-1.5 pl-8 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('informasi-proses-publikasi') ? 'text-amber-400 font-bold' : '' }}">&bull; Informasi Proses Publikasi</a>
            <a href="{{ route('administrasi') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('administrasi', 'administrasi.login') ? 'text-amber-400 font-bold' : '' }}">&mdash; Administrasi</a>
            <a href="{{ route('administrasi.surat-masuk-keluar') }}" class="nav-link block py-1.5 pl-8 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('administrasi.surat-masuk-keluar') ? 'text-amber-400 font-bold' : '' }}">&bull; Surat Masuk &amp; Keluar</a>
            <a href="{{ route('administrasi.surat-tugas') }}" class="nav-link block py-1.5 pl-8 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('administrasi.surat-tugas') ? 'text-amber-400 font-bold' : '' }}">&bull; Surat Tugas</a>
            <a href="{{ route('administrasi.surat-keputusan') }}" class="nav-link block py-1.5 pl-8 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('administrasi.surat-keputusan') ? 'text-amber-400 font-bold' : '' }}">&bull; Surat Keputusan</a>

            <span class="block py-2 border-b border-slate-800 cursor-default select-none {{ request()->routeIs('laboratorium', 'kelas', 'aula', 'auditorium', 'ruang-seminar', 'ruang-sidang', 'ruang-rapat', 'ruang-konsentrasi-keahlian', 'ruang-komunal-mahasiswa', 'kantin') ? 'text-amber-400 font-bold' : '' }}">Fasilitas</span>
            <a href="{{ route('laboratorium') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('laboratorium') ? 'text-amber-400 font-bold' : '' }}">&mdash; Laboratorium</a>
            <a href="{{ route('kelas') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('kelas') ? 'text-amber-400 font-bold' : '' }}">&mdash; Ruang Kelas</a>
            <a href="{{ route('aula') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('aula') ? 'text-amber-400 font-bold' : '' }}">&mdash; Ruang Aula</a>
            <a href="{{ route('auditorium') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('auditorium') ? 'text-amber-400 font-bold' : '' }}">&mdash; Ruang Auditorium</a>
            <a href="{{ route('ruang-seminar') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('ruang-seminar') ? 'text-amber-400 font-bold' : '' }}">&mdash; Ruang Seminar</a>
            <a href="{{ route('ruang-sidang') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('ruang-sidang') ? 'text-amber-400 font-bold' : '' }}">&mdash; Ruang Sidang</a>
            <a href="{{ route('ruang-rapat') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('ruang-rapat') ? 'text-amber-400 font-bold' : '' }}">&mdash; Ruang Rapat</a>
            <a href="{{ route('ruang-konsentrasi-keahlian') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('ruang-konsentrasi-keahlian') ? 'text-amber-400 font-bold' : '' }}">&mdash; Konsentrasi Bidang Keahlian (KBK)</a>
            <a href="{{ route('ruang-komunal-mahasiswa') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('ruang-komunal-mahasiswa') ? 'text-amber-400 font-bold' : '' }}">&mdash; Ruang Komunal Mahasiswa</a>
            <a href="{{ route('kantin') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('kantin') ? 'text-amber-400 font-bold' : '' }}">&mdash; Kantin</a>
            <span class="block py-2 border-b border-slate-800 cursor-default select-none {{ request()->routeIs('penelitian', 'pengabdian', 'kolaborasi') ? 'text-amber-400 font-bold' : '' }}">Riset dan Kolaborasi</span>
            <a href="{{ route('penelitian') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('penelitian') ? 'text-amber-400 font-bold' : '' }}">&mdash; Penelitian</a>
            <a href="{{ route('pengabdian') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('pengabdian') ? 'text-amber-400 font-bold' : '' }}">&mdash; Pengabdian</a>
            <a href="{{ route('kolaborasi') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('kolaborasi') ? 'text-amber-400 font-bold' : '' }}">&mdash; Kolaborasi</a>
            <a href="https://jurnal.unsil.ac.id/index.php/akselerasi/id" target="_blank" rel="noopener noreferrer" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs">&mdash; Jurnal</a>
            <span class="block py-2 border-b border-slate-800 cursor-default select-none {{ request()->routeIs('buku', 'publikasi') ? 'text-amber-400 font-bold' : '' }}">Karya Dosen</span>
            <a href="{{ route('buku') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('buku') ? 'text-amber-400 font-bold' : '' }}">&mdash; Buku</a>
            <a href="{{ route('publikasi') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('publikasi') ? 'text-amber-400 font-bold' : '' }}">&mdash; Publikasi</a>
            <span class="block py-2 border-b border-slate-800 cursor-default select-none {{ request()->routeIs('prestasi-mahasiswa', 'himpunan-mahasiswa', 'cantilever', 'kkn', 'ikatan-alumni') ? 'text-amber-400 font-bold' : '' }}">Mahasiswa dan Alumni</span>
            <a href="{{ route('prestasi-mahasiswa') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('prestasi-mahasiswa') ? 'text-amber-400 font-bold' : '' }}">&mdash; Prestasi Mahasiswa</a>
            <a href="{{ route('himpunan-mahasiswa') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('himpunan-mahasiswa') ? 'text-amber-400 font-bold' : '' }}">&mdash; Himpunan Mahasiswa Sipil (HMS)</a>
            <a href="{{ route('cantilever') }}" class="nav-link block py-1.5 pl-8 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('cantilever') ? 'text-amber-400 font-bold' : '' }}">&mdash; CANTILEVER</a>
            <a href="{{ route('kkn') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('kkn') ? 'text-amber-400 font-bold' : '' }}">&mdash; Kuliah Kerja Nyata (KKN)</a>
            <a href="{{ route('ikatan-alumni') }}" class="nav-link block py-1.5 pl-4 text-slate-400 hover:text-amber-400 border-b border-slate-800 text-xs {{ request()->routeIs('ikatan-alumni') ? 'text-amber-400 font-bold' : '' }}">&mdash; Ikatan Alumni</a>


            
            <div class="pt-3 mt-2 border-t border-slate-800 flex items-center justify-between">
                <span class="text-xs text-slate-400 font-medium">Bahasa / Language:</span>
                <div class="flex items-center bg-slate-800 px-2.5 py-1 rounded-full text-xs font-bold border border-slate-700/50">
                    <button type="button" onclick="switchLanguage('ID')" id="mobile-lang-btn-id" class="text-amber-400 px-1 font-extrabold cursor-pointer transition">ID</button>
                    <span class="text-slate-600">|</span>
                    <button type="button" onclick="switchLanguage('EN')" id="mobile-lang-btn-en" class="text-slate-400 px-1 hover:text-white cursor-pointer transition">EN</button>
                </div>
            </div>
        </div>
    </header>

    
    <main class="flex-grow">
        @if (Auth::guard('layanan')->check() && request()->is(...\App\Http\Middleware\AutoLogoutLayanan::protectedPaths()))
            @php
                $layananStudent = Auth::guard('layanan')->user();
            @endphp
            <div class="bg-sky-50 border-b border-sky-200/80 text-slate-700 text-xs">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="inline-flex items-center gap-1.5 font-semibold text-[#0B2A4A]">
                            <i class="fa-solid fa-user-check text-sky-600"></i>
                            <span class="truncate">{{ $layananStudent->name }}</span>
                        </span>
                        @if ($layananStudent->npm)
                            <span class="font-mono text-[11px] text-slate-500">&bull; NPM {{ $layananStudent->npm }}</span>
                        @endif
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <a href="{{ route('layanan') }}" class="font-medium text-sky-700 hover:text-sky-900 transition">
                            Portal Layanan
                        </a>
                        <form action="{{ route('layanan.logout') }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="redirect_to" value="{{ url()->current() }}">
                            <button type="submit" class="px-2.5 py-1 rounded-md bg-white border border-slate-200 hover:border-rose-300 hover:text-rose-600 font-semibold transition">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="bg-unsil-nav text-slate-300 pt-14 pb-8 border-t border-slate-800 mt-auto">
        @php
            $settingLayout = $siteSetting ?? \App\Models\SiteSetting::current();
        @endphp
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-12 border-b border-slate-800 text-xs">
                
                <div class="md:col-span-2">
                    <div class="flex items-center space-x-3 mb-4">
                        <img src="{{ asset('images/logo-unsil.png') }}" alt="Logo UNSIL" class="h-10 w-auto"
                             onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/e/e0/Logo_Universitas_Siliwangi.png'">
                        <div class="font-heading">
                            <span class="block text-[10px] font-black text-amber-400 uppercase tracking-wider leading-none">PROGRAM STUDI</span>
                            <span class="block text-sm font-black text-white uppercase tracking-tight my-0.5 leading-tight">TEKNIK SIPIL</span>
                            <span class="block text-[10px] font-bold text-slate-300 uppercase tracking-wide leading-none">UNIVERSITAS SILIWANGI</span>
                        </div>
                    </div>
                    <p class="text-slate-400 leading-relaxed mb-4 max-w-md">
                        {{ $settingLayout->resolvedText('footer_deskripsi') }}
                    </p>
                    <p class="text-slate-400 leading-relaxed flex items-start gap-2">
                        <i class="fa-solid fa-map-pin text-amber-400 mt-0.5"></i>
                        <span>{{ $settingLayout->resolvedText('footer_alamat') }}</span>
                    </p>
                </div>

                
                <div>
                    <h4 class="text-white font-bold text-xs uppercase tracking-wider mb-5">Kontak Resmi</h4>
                    <ul class="space-y-3 text-slate-400">
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-envelope text-amber-400 mt-0.5 w-4"></i>
                            <span>{{ $settingLayout->kontak_email }}</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-globe text-amber-400 mt-0.5 w-4"></i>
                            <a href="https://unsil.ac.id" target="_blank" class="hover:text-white transition">unsil.ac.id</a>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fa-brands fa-instagram text-pink-400 mt-0.5 w-4"></i>
                            <a href="{{ $settingLayout->instagramUrl() }}" target="_blank" class="hover:text-white transition">{{ $settingLayout->instagramHandle() }}</a>
                        </li>
                    </ul>
                </div>

                
                <div>
                    <h4 class="text-white font-bold text-xs uppercase tracking-wider mb-5">Halaman Utama</h4>
                    <div class="grid grid-cols-2 gap-x-2 gap-y-1.5 text-slate-400">
                        <a href="{{ route('visi-misi') }}" class="hover:text-amber-400 transition flex items-center gap-1.5"><i class="fa-solid fa-chevron-right text-[8px] text-amber-400"></i> Visi &amp; Misi</a>
                        <a href="{{ route('sejarah') }}" class="hover:text-amber-400 transition flex items-center gap-1.5"><i class="fa-solid fa-chevron-right text-[8px] text-amber-400"></i> Sejarah Program Studi</a>
                        <a href="{{ route('dosen') }}" class="hover:text-amber-400 transition flex items-center gap-1.5"><i class="fa-solid fa-chevron-right text-[8px] text-amber-400"></i> Dosen</a>
                        <a href="{{ route('kurikulum') }}" class="hover:text-amber-400 transition flex items-center gap-1.5"><i class="fa-solid fa-chevron-right text-[8px] text-amber-400"></i> Kurikulum</a>
                        <a href="{{ route('layanan') }}" class="hover:text-amber-400 transition flex items-center gap-1.5"><i class="fa-solid fa-chevron-right text-[8px] text-amber-400"></i> Layanan Terpadu</a>
                        <a href="{{ route('fasilitas') }}" class="hover:text-amber-400 transition flex items-center gap-1.5"><i class="fa-solid fa-chevron-right text-[8px] text-amber-400"></i> Fasilitas</a>
                        <a href="{{ route('riset') }}" class="hover:text-amber-400 transition flex items-center gap-1.5"><i class="fa-solid fa-chevron-right text-[8px] text-amber-400"></i> Riset dan Kolaborasi</a>
                        <a href="{{ route('publikasi') }}" class="hover:text-amber-400 transition flex items-center gap-1.5"><i class="fa-solid fa-chevron-right text-[8px] text-amber-400"></i> Publikasi</a>
                        <a href="{{ route('mahasiswa-alumni') }}" class="hover:text-amber-400 transition flex items-center gap-1.5"><i class="fa-solid fa-chevron-right text-[8px] text-amber-400"></i> Mahasiswa dan Alumni</a>
                        <a href="{{ route('berita.index') }}" class="hover:text-amber-400 transition flex items-center gap-1.5"><i class="fa-solid fa-chevron-right text-[8px] text-amber-400"></i> Berita &amp; Informasi</a>
                    </div>
                </div>
            </div>

            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between text-[11px] text-slate-500 gap-3">
                <p>&copy; {{ date('Y') }} Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi. Hak Cipta Dilindungi.</p>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" class="hover:text-slate-300 transition">Beranda</a>
                    <span>&bull;</span>
                    <a href="{{ route('visi-misi') }}" class="hover:text-slate-300 transition">Visi &amp; Misi</a>
                    <span>&bull;</span>
                    <a href="{{ route('layanan') }}" class="hover:text-slate-300 transition">Layanan Terpadu</a>
                </div>
            </div>
        </div>
    </footer>

    
    <div id="modal-akreditasi-top" class="fixed inset-0 z-50 hidden bg-slate-950/75 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-xl w-full max-h-[90vh] overflow-y-auto shadow-2xl border border-slate-200">
            <div class="relative bg-[#0B2A4A] p-6 text-white rounded-t-xl">
                <button type="button" onclick="closeModal('modal-akreditasi-top')" class="absolute top-5 right-5 text-slate-300 hover:text-white w-8 h-8 rounded-full bg-white/10 flex items-center justify-center transition" title="Tutup">
                    <i class="fa-solid fa-xmark"></i>
                </button>
                <span class="text-amber-400 text-[10px] font-bold uppercase tracking-wider block mb-2">Akreditasi Resmi</span>
                <h3 class="text-xl font-bold">Akreditasi Program Studi</h3>
                <p class="text-slate-300 text-xs mt-1">S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi</p>
            </div>
            <div class="p-6 space-y-4 text-sm text-slate-700">
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center gap-4">
                    <div class="w-10 h-10 bg-emerald-500 text-white rounded-lg flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fa-solid fa-award"></i>
                    </div>
                    <div>
                        <span class="text-emerald-800 text-[11px] font-bold uppercase tracking-wider block">Peringkat Akreditasi</span>
                        <span class="text-2xl font-black text-emerald-950">{{ $settingLayout->akreditasi_peringkat }}</span>
                        <span class="text-xs text-emerald-700 block">{{ \Illuminate\Support\Str::before($settingLayout->akreditasi_lembaga, ' (') }} &bull; Terakreditasi Aktif</span>
                    </div>
                </div>

                <div class="space-y-3 pt-2 text-xs">
                    <div class="flex justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-500 font-medium">Lembaga Akreditasi:</span>
                        <span class="text-slate-900 font-semibold text-right">{{ $settingLayout->akreditasi_lembaga }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-500 font-medium">Nomor Keputusan SK:</span>
                        <span class="text-slate-900 font-semibold text-right font-mono text-[11px]">{{ $settingLayout->akreditasi_sk }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-500 font-medium">Masa Berlaku:</span>
                        <span class="text-slate-900 font-semibold text-right">{{ $settingLayout->akreditasi_berlaku }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-500 font-medium">Jenjang &amp; Gelar:</span>
                        <span class="text-slate-900 font-semibold text-right">Sarjana (S-1) &bull; S.T. (Sarjana Teknik)</span>
                    </div>
                </div>

                <div class="pt-4 flex flex-wrap gap-2.5">
                    <a href="{{ route('tentang-kami') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#0B2A4A] hover:bg-blue-900 text-white text-xs font-semibold rounded-lg transition">
                        Profil Lengkap Prodi
                    </a>
                </div>
            </div>
            <div class="p-4 bg-slate-50 rounded-b-xl border-t border-slate-100 flex justify-end">
                <button type="button" onclick="closeModal('modal-akreditasi-top')" class="px-5 py-2 bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold rounded-xl transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    
    <div id="modal-search-global" class="fixed inset-0 z-50 hidden bg-slate-950/75 backdrop-blur-sm flex items-start justify-center p-4 pt-16 sm:pt-24">
        <div class="bg-white rounded-xl max-w-2xl w-full max-h-[80vh] overflow-hidden shadow-2xl border border-slate-200 flex flex-col">
            
            <div class="p-4 sm:p-5 border-b border-slate-200 flex items-center gap-3 bg-slate-50">
                <i class="fa-solid fa-magnifying-glass text-slate-400 text-lg ml-2"></i>
                <input type="text" id="global-search-input"
                       placeholder="Cari halaman, kurikulum, dosen, laboratorium, atau layanan..."
                       class="w-full bg-transparent text-sm sm:text-base text-slate-900 placeholder:text-slate-400 focus:outline-none"
                       oninput="filterSearchResults(this.value)" autocomplete="off">
                <button type="button" onclick="closeModal('modal-search-global')" class="text-slate-400 hover:text-slate-700 px-2.5 py-1 text-xs font-semibold bg-slate-200 hover:bg-slate-300 rounded-lg transition" title="Tutup">
                    ESC
                </button>
            </div>

            
            <div id="search-results-container" class="overflow-y-auto p-4 space-y-1.5 flex-1 divide-y divide-slate-100">
                <a href="{{ route('home') }}" class="search-item flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition group" data-keywords="beranda home utama unsil fakultas teknik sipil">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center flex-shrink-0 group-hover:bg-[#0B2A4A] group-hover:text-white transition">
                            <i class="fa-solid fa-house text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900 group-hover:text-blue-700">Beranda</p>
                            <p class="text-[11px] text-slate-500">Halaman utama Program Studi S-1 Teknik Sipil FT UNSIL</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-arrow-right text-[10px] text-slate-400 group-hover:text-blue-700 transition"></i>
                </a>

                <a href="{{ route('tentang-kami') }}" class="search-item flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition group" data-keywords="tentang kami profil jurusan sambutan struktur organisasi akreditasi">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center flex-shrink-0 group-hover:bg-[#0B2A4A] group-hover:text-white transition">
                            <i class="fa-solid fa-building-columns text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900 group-hover:text-blue-700">Tentang Kami</p>
                            <p class="text-[11px] text-slate-500">Profil jurusan, sambutan koordinator prodi, dan struktur organisasi</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-arrow-right text-[10px] text-slate-400 group-hover:text-blue-700 transition"></i>
                </a>

                <a href="{{ route('visi-misi') }}" class="search-item flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition group" data-keywords="visi misi sasaran tujuan 2030 kompetensi keunggulan wirausaha">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center flex-shrink-0 group-hover:bg-[#0B2A4A] group-hover:text-white transition">
                            <i class="fa-solid fa-bullseye text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900 group-hover:text-blue-700">Visi &amp; Misi</p>
                            <p class="text-[11px] text-slate-500">Visi keunggulan 2030, misi tridharma, dan profil lulusan</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-arrow-right text-[10px] text-slate-400 group-hover:text-blue-700 transition"></i>
                </a>

                <a href="{{ route('sejarah') }}" class="search-item flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition group" data-keywords="sejarah rekam jejak berdirinya 1984 penegerian unsil mugarsari">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center flex-shrink-0 group-hover:bg-[#0B2A4A] group-hover:text-white transition">
                            <i class="fa-solid fa-clock-rotate-left text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900 group-hover:text-blue-700">Sejarah Program Studi</p>
                            <p class="text-[11px] text-slate-500">Perjalanan lebih dari 4 dekade sejak tahun 1984 hingga penegerian</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-arrow-right text-[10px] text-slate-400 group-hover:text-blue-700 transition"></i>
                </a>

                <a href="{{ route('dosen') }}" class="search-item flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition group" data-keywords="dosen pengajar staf tenaga pengajar kbk struktur guru besar lektor">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center flex-shrink-0 group-hover:bg-[#0B2A4A] group-hover:text-white transition">
                            <i class="fa-solid fa-user-tie text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900 group-hover:text-blue-700">Dosen</p>
                            <p class="text-[11px] text-slate-500">Daftar dosen dan kepakaran bidang keahlian</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-arrow-right text-[10px] text-slate-400 group-hover:text-blue-700 transition"></i>
                </a>

                <a href="{{ route('tenaga-kependidikan') }}" class="search-item flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition group" data-keywords="tenaga kependidikan tendik staf laboran tata usaha administrasi plp">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center flex-shrink-0 group-hover:bg-[#0B2A4A] group-hover:text-white transition">
                            <i class="fa-solid fa-users-gear text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900 group-hover:text-blue-700">Tenaga Kependidikan</p>
                            <p class="text-[11px] text-slate-500">Layanan administrasi, laboratorium, dan tata usaha prodi</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-arrow-right text-[10px] text-slate-400 group-hover:text-blue-700 transition"></i>
                </a>

                <a href="{{ route('akademik') }}" class="search-item flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition group" data-keywords="akademik pendidikan perkuliahan kalender peraturan sarjana s1">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center flex-shrink-0 group-hover:bg-[#0B2A4A] group-hover:text-white transition">
                            <i class="fa-solid fa-graduation-cap text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900 group-hover:text-blue-700">Akademik</p>
                            <p class="text-[11px] text-slate-500">Pusat informasi akademik, peraturan evaluasi studi, dan pengumuman</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-arrow-right text-[10px] text-slate-400 group-hover:text-blue-700 transition"></i>
                </a>

                <a href="{{ route('kurikulum') }}" class="search-item flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition group" data-keywords="kurikulum mata kuliah sks obe silabus semester struktur konsentrasi prasyarat">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center flex-shrink-0 group-hover:bg-[#0B2A4A] group-hover:text-white transition">
                            <i class="fa-solid fa-book-open text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900 group-hover:text-blue-700">Kurikulum</p>
                            <p class="text-[11px] text-slate-500">Sebaran 8 semester, 5 peminatan KBK, dan silabus mata kuliah</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-arrow-right text-[10px] text-slate-400 group-hover:text-blue-700 transition"></i>
                </a>

                <a href="{{ route('kalender-akademik') }}" class="search-item flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition group" data-keywords="kalender akademik pedoman peraturan rektor jadwal semester perkuliahan uts uas krs registrasi">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center flex-shrink-0 group-hover:bg-[#0B2A4A] group-hover:text-white transition">
                            <i class="fa-solid fa-calendar-days text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900 group-hover:text-blue-700">Pedoman dan Kalender Akademik</p>
                            <p class="text-[11px] text-slate-500">Dokumen Pedoman Akademik &amp; Kalender Akademik Universitas Siliwangi</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-arrow-right text-[10px] text-slate-400 group-hover:text-blue-700 transition"></i>
                </a>

                <a href="{{ route('administrasi') }}" class="search-item flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition group" data-keywords="administrasi akademik surat menyurat prosedur prodi teknik sipil">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center flex-shrink-0 group-hover:bg-[#0B2A4A] group-hover:text-white transition">
                            <i class="fa-solid fa-folder-open text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900 group-hover:text-blue-700">Administrasi</p>
                            <p class="text-[11px] text-slate-500">Informasi administrasi akademik Program Studi S-1 Teknik Sipil UNSIL</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-arrow-right text-[10px] text-slate-400 group-hover:text-blue-700 transition"></i>
                </a>

                <a href="{{ route('layanan') }}" class="search-item flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition group" data-keywords="layanan surat permohonan pengajuan krs cuti bebas lab tugas akhir skripsi sidang yudisium">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center flex-shrink-0 group-hover:bg-[#0B2A4A] group-hover:text-white transition">
                            <i class="fa-solid fa-bell-concierge text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900 group-hover:text-blue-700">Layanan Terpadu</p>
                            <p class="text-[11px] text-slate-500">Pengajuan surat aktif, izin penelitian, kerja praktik, dan ujian skripsi</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-arrow-right text-[10px] text-slate-400 group-hover:text-blue-700 transition"></i>
                </a>


                <a href="{{ route('fasilitas') }}" class="search-item flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition group" data-keywords="fasilitas laboratorium alat uji struktur tanah hidrolika ukur tanah transportasi komputasi">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center flex-shrink-0 group-hover:bg-[#0B2A4A] group-hover:text-white transition">
                            <i class="fa-solid fa-flask-vial text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900 group-hover:text-blue-700">Fasilitas</p>
                            <p class="text-[11px] text-slate-500">Laboratorium bahan struktur, mekanika tanah, keairan, ukur tanah, dsb</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-arrow-right text-[10px] text-slate-400 group-hover:text-blue-700 transition"></i>
                </a>

                <a href="{{ route('riset') }}" class="search-item flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition group" data-keywords="riset kolaborasi penelitian pengabdian kerjasama industri bumn pemda lp2m hibah">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center flex-shrink-0 group-hover:bg-[#0B2A4A] group-hover:text-white transition">
                            <i class="fa-solid fa-handshake text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900 group-hover:text-blue-700">Riset dan Kolaborasi</p>
                            <p class="text-[11px] text-slate-500">Roadmap penelitian terapan, pengabdian masyarakat, dan kemitraan</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-arrow-right text-[10px] text-slate-400 group-hover:text-blue-700 transition"></i>
                </a>

                <a href="{{ route('publikasi') }}" class="search-item flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition group" data-keywords="karya dosen publikasi jurnal scopus sinta prosiding buku referensi monograf buku ajar paten hki">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center flex-shrink-0 group-hover:bg-[#0B2A4A] group-hover:text-white transition">
                            <i class="fa-solid fa-newspaper text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900 group-hover:text-blue-700">Publikasi</p>
                            <p class="text-[11px] text-slate-500">Karya ilmiah terindeks Sinta, Scopus, jurnal Akselerasi, dan publikasi</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-arrow-right text-[10px] text-slate-400 group-hover:text-blue-700 transition"></i>
                </a>

                <a href="{{ route('berita.index') }}" class="search-item flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition group" data-keywords="berita informasi agenda kegiatan seminar kompetensi lomba wisuda pengumuman">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center flex-shrink-0 group-hover:bg-[#0B2A4A] group-hover:text-white transition">
                            <i class="fa-solid fa-bullhorn text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900 group-hover:text-blue-700">Berita &amp; Informasi</p>
                            <p class="text-[11px] text-slate-500">Portal berita resmi, seminar, prestasi kompetisi, dan agenda akademik</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-arrow-right text-[10px] text-slate-400 group-hover:text-blue-700 transition"></i>
                </a>

                <a href="{{ route('himpunan-mahasiswa') }}" class="search-item flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition group" data-keywords="himpunan mahasiswa sipil hms science kemahasiswaan organisasi">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center flex-shrink-0 group-hover:bg-[#0B2A4A] group-hover:text-white transition">
                            <i class="fa-solid fa-people-group text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900 group-hover:text-blue-700">Himpunan Mahasiswa Sipil (HMS)</p>
                            <p class="text-[11px] text-slate-500">Organisasi mahasiswa, SCIENCE, kegiatan ilmiah, dan pengabdian</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-arrow-right text-[10px] text-slate-400 group-hover:text-blue-700 transition"></i>
                </a>

                <a href="{{ route('cantilever') }}" class="search-item flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition group" data-keywords="cantilever hms himpunan mahasiswa sipil">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center flex-shrink-0 group-hover:bg-[#0B2A4A] group-hover:text-white transition">
                            <i class="fa-solid fa-file-lines text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900 group-hover:text-blue-700">CANTILEVER</p>
                            <p class="text-[11px] text-slate-500">Sub-menu Himpunan Mahasiswa Sipil (HMS)</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-arrow-right text-[10px] text-slate-400 group-hover:text-blue-700 transition"></i>
                </a>

                <a href="{{ route('kkn') }}" class="search-item flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition group" data-keywords="kkn kuliah kerja nyata mahasiswa pengabdian masyarakat lppm">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center flex-shrink-0 group-hover:bg-[#0B2A4A] group-hover:text-white transition">
                            <i class="fa-solid fa-people-carry-box text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900 group-hover:text-blue-700">Kuliah Kerja Nyata (KKN)</p>
                            <p class="text-[11px] text-slate-500">Informasi Kuliah Kerja Nyata mahasiswa Teknik Sipil UNSIL</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-arrow-right text-[10px] text-slate-400 group-hover:text-blue-700 transition"></i>
                </a>

                <a href="{{ route('ikatan-alumni') }}" class="search-item flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition group" data-keywords="ikatan alumni ikatsi lulusan tracer study karir bumn pupr mentoring">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center flex-shrink-0 group-hover:bg-[#0B2A4A] group-hover:text-white transition">
                            <i class="fa-solid fa-user-graduate text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900 group-hover:text-blue-700">Ikatan Alumni</p>
                            <p class="text-[11px] text-slate-500">Jejaring lulusan IKATSI UNSIL, tracer study, dan transisi karier</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-arrow-right text-[10px] text-slate-400 group-hover:text-blue-700 transition"></i>
                </a>

                <a href="{{ route('mahasiswa-alumni') }}" class="search-item flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition group" data-keywords="mahasiswa alumni prestasi ikatan alumni lulusan karir">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center flex-shrink-0 group-hover:bg-[#0B2A4A] group-hover:text-white transition">
                            <i class="fa-solid fa-users text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900 group-hover:text-blue-700">Mahasiswa dan Alumni</p>
                            <p class="text-[11px] text-slate-500">Portal ringkasan kegiatan mahasiswa dan jejaring alumni Teknik Sipil</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-arrow-right text-[10px] text-slate-400 group-hover:text-blue-700 transition"></i>
                </a>

                <a href="{{ route('home') }}#lokasi" class="search-item flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition group" data-keywords="lokasi alamat maps google peta kampus 2 unsil mugarsari tamansari tasikmalaya">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center flex-shrink-0 group-hover:bg-[#0B2A4A] group-hover:text-white transition">
                            <i class="fa-solid fa-map-location-dot text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900 group-hover:text-blue-700">Lokasi Kampus 2 UNSIL Mugarsari</p>
                            <p class="text-[11px] text-slate-500">Peta Google Maps, alamat resmi, rute transportasi, dan jam layanan</p>
                        </div>
                    </div>
                    <i class="fa-solid fa-arrow-right text-[10px] text-slate-400 group-hover:text-blue-700 transition"></i>
                </a>
            </div>

            <div id="no-search-results" class="hidden p-8 text-center text-slate-500">
                <i class="fa-solid fa-circle-exclamation text-2xl text-slate-400 mb-2"></i>
                <p class="text-xs font-semibold">Tidak ditemukan hasil untuk kata kunci tersebut.</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Coba kata kunci lain seperti: kurikulum, visi, dosen, atau layanan.</p>
            </div>

            
            <div class="p-3 bg-slate-50 border-t border-slate-200 text-[11px] text-slate-500 flex justify-between items-center px-5">
                <span>Tekan <kbd class="px-1.5 py-0.5 bg-slate-200 text-slate-700 rounded text-[10px] font-mono">ESC</kbd> untuk menutup</span>
                <span class="text-blue-600 font-medium">18 Halaman &amp; Layanan Siap Diakses</span>
            </div>
        </div>
    </div>

    
    <div id="toast-notification" class="fixed bottom-6 right-6 z-50 hidden max-w-sm bg-slate-900 text-white p-4 rounded-lg shadow-2xl border border-slate-700/80 flex items-start gap-3 transition-all duration-300">
        <div id="toast-icon" class="w-8 h-8 rounded-lg bg-amber-400/20 text-amber-400 flex items-center justify-center flex-shrink-0 mt-0.5">
            <i class="fa-solid fa-info text-sm"></i>
        </div>
        <div class="flex-1 min-w-0">
            <p id="toast-title" class="text-xs font-bold text-white">Pemberitahuan</p>
            <p id="toast-message" class="text-[11px] text-slate-300 mt-0.5 leading-relaxed">Pesan</p>
        </div>
        <button type="button" onclick="hideToast()" class="text-slate-400 hover:text-white text-xs p-1" title="Tutup">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    
    <script>
        // 1. Mobile Drawer Toggle
        const menuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        if (menuBtn && mobileMenu) {
            menuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }

        // 2. Global Modal Functions
        function openModal(id) {
            const el = document.getElementById(id);
            if (el) {
                el.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
                if (id === 'modal-search-global') {
                    const inp = document.getElementById('global-search-input');
                    if (inp) setTimeout(() => inp.focus(), 80);
                }
            }
        }

        function closeModal(id) {
            const el = document.getElementById(id);
            if (el) {
                el.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }

        // Close modal on outside backdrop click or ESC key
        window.addEventListener('click', function(e) {
            ['modal-akreditasi-top', 'modal-search-global', 'modal-regulasi', 'modal-sambutan', 'modal-angka'].forEach(id => {
                const modal = document.getElementById(id);
                if (modal && e.target === modal) {
                    closeModal(id);
                }
            });
        });

        window.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                ['modal-akreditasi-top', 'modal-search-global', 'modal-regulasi', 'modal-sambutan', 'modal-angka'].forEach(id => {
                    closeModal(id);
                });
            }
        });

        // 3. Global Search Live Filter
        function filterSearchResults(query) {
            const term = (query || '').toLowerCase().trim();
            const items = document.querySelectorAll('#search-results-container .search-item');
            const noRes = document.getElementById('no-search-results');
            let visibleCount = 0;

            items.forEach(item => {
                const text = (item.textContent + ' ' + (item.dataset.keywords || '')).toLowerCase();
                if (!term || text.includes(term)) {
                    item.style.display = 'flex';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            if (noRes) {
                if (visibleCount === 0 && term) {
                    noRes.classList.remove('hidden');
                } else {
                    noRes.classList.add('hidden');
                }
            }
        }

        // 4. Language Switcher (Google Translate Integration)
        function setTranslateCookie(val) {
            document.cookie = "googtrans=" + val + "; path=/;";
            const host = window.location.hostname;
            if (host) {
                document.cookie = "googtrans=" + val + "; path=/; domain=" + host + ";";
                const parts = host.split('.');
                if (parts.length > 2) {
                    document.cookie = "googtrans=" + val + "; path=/; domain=." + parts.slice(-2).join('.') + ";";
                }
            }
        }

        function clearTranslateCookie() {
            document.cookie = "googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
            const host = window.location.hostname;
            if (host) {
                document.cookie = "googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; domain=" + host + ";";
                const parts = host.split('.');
                if (parts.length > 2) {
                    document.cookie = "googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; domain=." + parts.slice(-2).join('.') + ";";
                }
            }
        }

        function updateLangButtons(lang) {
            const isEn = (lang === 'EN');
            ['lang-btn-id', 'mobile-lang-btn-id'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.className = isEn ? 'text-slate-400 px-1 hover:text-white cursor-pointer transition' : 'text-amber-400 px-1 font-extrabold cursor-pointer transition';
            });
            ['lang-btn-en', 'mobile-lang-btn-en'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.className = isEn ? 'text-amber-400 px-1 font-extrabold cursor-pointer transition' : 'text-slate-400 px-1 hover:text-white cursor-pointer transition';
            });
        }

        function switchLanguage(lang) {
            if (lang === 'EN') {
                localStorage.setItem('app_lang', 'EN');
                setTranslateCookie('/id/en');
                updateLangButtons('EN');

                const select = document.querySelector('.goog-te-combo');
                if (select) {
                    select.value = 'en';
                    select.dispatchEvent(new Event('change'));
                    showToast('Language: English', 'Website telah dialihkan ke Bahasa Inggris.');
                } else {
                    showToast('Language: English', 'Menerapkan Bahasa Inggris...');
                    let attempts = 0;
                    const checkInterval = setInterval(() => {
                        attempts++;
                        const s = document.querySelector('.goog-te-combo');
                        if (s) {
                            clearInterval(checkInterval);
                            s.value = 'en';
                            s.dispatchEvent(new Event('change'));
                        } else if (attempts > 15) {
                            clearInterval(checkInterval);
                            location.reload();
                        }
                    }, 100);
                }
            } else {
                localStorage.setItem('app_lang', 'ID');
                clearTranslateCookie();
                setTranslateCookie('/id/id');
                updateLangButtons('ID');
                showToast('Bahasa Indonesia', 'Mengembalikan ke Bahasa Indonesia...');
                setTimeout(() => {
                    location.reload();
                }, 200);
            }
        }

        // Sinkronisasi status bahasa saat pertama kali halaman dimuat
        document.addEventListener('DOMContentLoaded', () => {
            const savedLang = localStorage.getItem('app_lang');
            const hasEnCookie = document.cookie.indexOf('googtrans=/id/en') !== -1;
            if (savedLang === 'EN' || hasEnCookie) {
                updateLangButtons('EN');
                setTranslateCookie('/id/en');
                let attempts = 0;
                const checkInterval = setInterval(() => {
                    attempts++;
                    const s = document.querySelector('.goog-te-combo');
                    if (s) {
                        clearInterval(checkInterval);
                        if (s.value !== 'en') {
                            s.value = 'en';
                            s.dispatchEvent(new Event('change'));
                        }
                    } else if (attempts > 20) {
                        clearInterval(checkInterval);
                    }
                }, 150);
            } else {
                updateLangButtons('ID');
            }
        });

        let toastTimer = null;
        function showToast(title, message) {
            const toast = document.getElementById('toast-notification');
            const titleEl = document.getElementById('toast-title');
            const msgEl = document.getElementById('toast-message');
            if (!toast) return;
            if (titleEl) titleEl.textContent = title;
            if (msgEl) msgEl.textContent = message;
            toast.classList.remove('hidden');
            if (toastTimer) clearTimeout(toastTimer);
            toastTimer = setTimeout(hideToast, 4000);
        }

        function hideToast() {
            const toast = document.getElementById('toast-notification');
            if (toast) toast.classList.add('hidden');
        }

        // 5. Fast Counter Animation (requestAnimationFrame)
        function animateCounter(el) {
            if (el.dataset.counted) return;
            const target = +el.dataset.target;
            if (!target) return;
            el.dataset.counted = '1';
            const duration = 650;
            const start = performance.now();
            function tick(now) {
                const progress = Math.min(1, (now - start) / duration);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = Math.floor(target * eased).toLocaleString('id-ID');
                if (progress < 1) {
                    requestAnimationFrame(tick);
                } else {
                    el.textContent = target.toLocaleString('id-ID');
                }
            }
            requestAnimationFrame(tick);
        }

        // 6. Snappy Scroll Reveal Observer + Above-the-Fold Immediate Trigger
        const revealEls = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale');
        const counterEls = document.querySelectorAll('.counter-num');

        function revealElement(el) {
            el.classList.add('visible');
            if (el.classList.contains('counter-num')) {
                animateCounter(el);
            }
            el.querySelectorAll('.counter-num').forEach(animateCounter);
        }

        const vpHeight = window.innerHeight || document.documentElement.clientHeight;
        revealEls.forEach(el => {
            if (el.getBoundingClientRect().top < vpHeight + 60) {
                revealElement(el);
            }
        });

        if (window.IntersectionObserver) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(e => {
                    if (e.isIntersecting) {
                        revealElement(e.target);
                        observer.unobserve(e.target);
                    }
                });
            }, { threshold: 0.01, rootMargin: '100px 0px 100px 0px' });

            revealEls.forEach(el => {
                if (!el.classList.contains('visible')) observer.observe(el);
            });
            counterEls.forEach(el => {
                if (!el.dataset.counted) observer.observe(el);
            });
        } else {
            revealEls.forEach(revealElement);
            counterEls.forEach(animateCounter);
        }

        // 7. Keyboard Shortcut (Ctrl+K / Cmd+K or '/') to open Quick Search
        document.addEventListener('keydown', function(e) {
            const tag = (document.activeElement && document.activeElement.tagName || '').toLowerCase();
            const isInput = tag === 'input' || tag === 'textarea' || tag === 'select' || document.activeElement?.isContentEditable;
            if ((e.key === 'k' && (e.ctrlKey || e.metaKey)) || (e.key === '/' && !isInput)) {
                e.preventDefault();
                openModal('modal-search-global');
            }
        });

        // 9. Magnetic Tilt on hover-lift cards
        (function() {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            const TILT = 7; // max degrees
            let rafId = null;
            document.querySelectorAll('.hover-lift').forEach(card => {
                // Inject shine layer
                if (!card.querySelector('.mag-shine')) {
                    card.classList.add('mag-card');
                    const shine = document.createElement('div');
                    shine.className = 'mag-shine';
                    if (getComputedStyle(card).position === 'static') {
                        card.style.position = 'relative';
                    }
                    card.appendChild(shine);
                }

                let curX = 0, curY = 0, tgtX = 0, tgtY = 0, animating = false;

                function lerp(a, b, t) { return a + (b - a) * t; }

                function animate() {
                    curX = lerp(curX, tgtX, 0.12);
                    curY = lerp(curY, tgtY, 0.12);
                    card.style.transform = `perspective(700px) rotateY(${curX}deg) rotateX(${-curY}deg) translateY(-5px)`;
                    if (Math.abs(curX - tgtX) > 0.01 || Math.abs(curY - tgtY) > 0.01) {
                        rafId = requestAnimationFrame(animate);
                    } else {
                        animating = false;
                    }
                }

                card.addEventListener('mousemove', e => {
                    const r = card.getBoundingClientRect();
                    const nx = (e.clientX - r.left) / r.width  - 0.5; // -0.5..0.5
                    const ny = (e.clientY - r.top)  / r.height - 0.5;
                    tgtX = nx * TILT * 2;
                    tgtY = ny * TILT * 2;
                    // shine
                    const shine = card.querySelector('.mag-shine');
                    if (shine) {
                        shine.style.setProperty('--mx', (nx + 0.5) * 100 + '%');
                        shine.style.setProperty('--my', (ny + 0.5) * 100 + '%');
                    }
                    if (!animating) { animating = true; animate(); }
                }, { passive: true });

                card.addEventListener('mouseleave', () => {
                    tgtX = 0; tgtY = 0;
                    if (!animating) { animating = true; animate(); }
                }, { passive: true });
            });
        })();


    </script>
    @stack('scripts')

    <!-- Instant Page Prefetcher & Idle Menu Warmer for Smooth SPA-like Navigation -->
    <script>
        (function() {
            const prefetched = new Set();
            const supportsSpeculation = HTMLScriptElement.supports && HTMLScriptElement.supports('speculationrules');

            function prefetchLink(url) {
                if (!url || url.startsWith('#') || url.startsWith('javascript:') || url.startsWith('mailto:')) return;
                try {
                    const u = new URL(url, window.location.origin);
                    if (u.origin !== window.location.origin || u.href === window.location.href) return;
                    if (u.pathname.startsWith('/admin') || u.pathname.startsWith('/layanan/logout') || prefetched.has(u.href)) return;
                    prefetched.add(u.href);

                    if (supportsSpeculation) {
                        return;
                    }
                    const link = document.createElement('link');
                    link.rel = 'prefetch';
                    link.href = u.href;
                    document.head.appendChild(link);
                } catch (e) {}
            }

            document.addEventListener('pointerenter', function(e) {
                const a = e.target.closest && e.target.closest('a[href]');
                if (a) prefetchLink(a.href);
            }, { capture: true, passive: true });
            document.addEventListener('touchstart', function(e) {
                const a = e.target.closest && e.target.closest('a[href]');
                if (a) prefetchLink(a.href);
            }, { passive: true });
            document.addEventListener('focusin', function(e) {
                const a = e.target.closest && e.target.closest('a[href]');
                if (a) prefetchLink(a.href);
            }, { passive: true });

            // Pre-warm primary nav pages after browser finishes initial paint
            if (!supportsSpeculation) {
                const warmNav = () => {
                    document.querySelectorAll('header nav > a[href], header nav > .dropdown > a[href]').forEach((a) => {
                        prefetchLink(a.href);
                    });
                };
                if ('requestIdleCallback' in window) {
                    requestIdleCallback(warmNav, { timeout: 1500 });
                } else {
                    setTimeout(warmNav, 800);
                }
            }
        })();
    </script>

    <div id="google_translate_element" style="display:none !important; visibility:hidden !important; height:0 !important; overflow:hidden !important;"></div>

    <script type="text/javascript">
        window.googleTranslateElementInit = function() {
            new google.translate.TranslateElement({
                pageLanguage: 'id',
                includedLanguages: 'en,id',
                autoDisplay: false
            }, 'google_translate_element');
        };
        window.addEventListener('load', function() {
            const loadGt = function() {
                const gtScript = document.createElement('script');
                gtScript.type = 'text/javascript';
                gtScript.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
                gtScript.defer = true;
                document.body.appendChild(gtScript);
            };
            if (document.cookie.indexOf('googtrans=/id/en') !== -1 || localStorage.getItem('app_lang') === 'EN') {
                loadGt();
            } else if ('requestIdleCallback' in window) {
                requestIdleCallback(loadGt, { timeout: 2500 });
            } else {
                setTimeout(loadGt, 1500);
            }
        });
    </script>
</body>
</html>


