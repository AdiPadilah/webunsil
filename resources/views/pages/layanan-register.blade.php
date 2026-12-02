@php
    $targetPageTitle = \App\Http\Middleware\AutoLogoutLayanan::targetTitleFromUrl(session('layanan_intended'));
    $registerPageTitle = $targetPageTitle ?? 'Layanan Terpadu Teknik Sipil';
    $registerPageSubtitle = $targetPageTitle ? 'Teknik Sipil Universitas Siliwangi' : 'Universitas Siliwangi';
    $registerHeadTitle = $targetPageTitle ?? 'Layanan Terpadu';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - {{ $registerHeadTitle }} | Teknik Sipil UNSIL</title>
    <link rel="icon" href="{{ asset('images/logo-unsil.png') }}" type="image/png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind Play CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            blue: '#0070BA',
                            sky: '#38BDF8',
                            dark: '#0B2A4A',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; }
        .filament-input {
            background-color: #EEF4FE;
            border-color: #CBD5E1;
            transition: all 0.2s ease;
        }
        .filament-input:focus {
            background-color: #FFFFFF;
            border-color: #38BDF8;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
            outline: none;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col p-4 sm:p-6 text-slate-800 antialiased selection:bg-sky-200">

    <!-- Top-Left Navigation -->
    <div class="w-full flex items-center justify-start sm:px-2 pt-0.5 pb-3 sm:pb-0">
        <a href="{{ route('home') }}"
           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/80 shadow-[0_1px_2px_rgba(0,0,0,0.03)] text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
            <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali ke Website Utama</span>
        </a>
    </div>

    <div class="flex-1 flex items-center justify-center py-2">
    <!-- Main Card -->
    <div class="w-full max-w-[28.5rem] bg-white rounded-2xl shadow-[0_4px_24px_-4px_rgba(0,0,0,0.06),0_2px_8px_-2px_rgba(0,0,0,0.04)] border border-slate-200/80 p-7 sm:p-9 transition-all">

        <!-- Brand Logo Header -->
        <div class="flex items-center justify-center gap-2.5 mb-6">
            <img loading="lazy" src="{{ asset('images/logo-unsil.png') }}"
                 alt="Logo Universitas Siliwangi"
                 class="h-9 w-9 object-contain shrink-0">
            <div class="leading-tight text-left">
                <div class="text-[0.95rem] font-bold text-slate-800 tracking-tight">
                    {{ $registerPageTitle }}
                </div>
                <div class="text-[0.75rem] font-medium text-slate-500">
                    {{ $registerPageSubtitle }}
                </div>
            </div>
        </div>

        <h1 class="text-2xl font-bold text-slate-900 text-center tracking-tight mb-1">
            Daftar Akun Mahasiswa
        </h1>
        <p class="text-center text-xs text-slate-500 mb-6">
            Akun Anda akan aktif setelah diverifikasi oleh admin prodi.
        </p>

        @if ($errors->any())
            <div class="mb-5 p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold space-y-1">
                @foreach ($errors->all() as $error)
                    <div class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-rose-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <span>{{ $error }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('layanan.register.store') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Nama Lengkap -->
            <div>
                <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Nama Lengkap<span class="text-rose-500 font-bold">*</span>
                </label>
                <input type="text"
                       name="name"
                       id="name"
                       value="{{ old('name') }}"
                       required
                       autofocus
                       autocomplete="name"
                       class="filament-input w-full px-3.5 py-2.5 text-sm rounded-lg border text-slate-900"
                       placeholder="Nama sesuai KTM">
            </div>

            <!-- NPM -->
            <div>
                <label for="npm" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    NPM (Nomor Pokok Mahasiswa)<span class="text-rose-500 font-bold">*</span>
                </label>
                <input type="text"
                       name="npm"
                       id="npm"
                       value="{{ old('npm') }}"
                       required
                       autocomplete="off"
                       inputmode="numeric"
                       class="filament-input w-full px-3.5 py-2.5 text-sm rounded-lg border text-slate-900 font-mono"
                       placeholder="Contoh: 217002001">
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Email<span class="text-rose-500 font-bold">*</span>
                </label>
                <input type="email"
                       name="email"
                       id="email"
                       value="{{ old('email') }}"
                       required
                       autocomplete="email"
                       class="filament-input w-full px-3.5 py-2.5 text-sm rounded-lg border text-slate-900"
                       placeholder="nama@student.unsil.ac.id">
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Kata Sandi<span class="text-rose-500 font-bold">*</span>
                </label>
                <div class="relative">
                    <input type="password"
                           name="password"
                           id="password"
                           required
                           autocomplete="new-password"
                           class="filament-input w-full pl-3.5 pr-10 py-2.5 text-sm rounded-lg border text-slate-900"
                           placeholder="Minimal 8 karakter">
                    <button type="button" onclick="togglePwd('password','eye1','eyeoff1')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                        <svg id="eye1" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg id="eyeoff1" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Konfirmasi Password -->
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Konfirmasi Kata Sandi<span class="text-rose-500 font-bold">*</span>
                </label>
                <div class="relative">
                    <input type="password"
                           name="password_confirmation"
                           id="password_confirmation"
                           required
                           autocomplete="new-password"
                           class="filament-input w-full pl-3.5 pr-10 py-2.5 text-sm rounded-lg border text-slate-900"
                           placeholder="Ulangi kata sandi">
                    <button type="button" onclick="togglePwd('password_confirmation','eye2','eyeoff2')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                        <svg id="eye2" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg id="eyeoff2" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Catatan verifikasi -->
            <div class="p-3 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-xs flex items-start gap-2">
                <svg class="w-4 h-4 shrink-0 mt-0.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Setelah mendaftar, akun Anda akan <strong>menunggu verifikasi admin prodi</strong> sebelum dapat digunakan untuk masuk.</span>
            </div>

            <!-- Submit -->
            <div class="pt-1">
                <button type="submit"
                        class="w-full py-2.5 px-4 bg-[#38BDF8] hover:bg-[#0ea5e9] text-white font-semibold text-sm rounded-lg shadow-sm hover:shadow transition flex items-center justify-center">
                    Daftar Sekarang
                </button>
            </div>
        </form>

        <!-- Back to login -->
        <div class="mt-5 text-center">
            <a href="{{ route('layanan') }}" class="text-xs font-medium text-slate-500 hover:text-sky-600 transition">
                Sudah punya akun? <span class="font-semibold text-sky-600">Masuk di sini</span>
            </a>
        </div>
    </div>
    </div>

    <script>
        function togglePwd(fieldId, eyeId, eyeOffId) {
            const pwd = document.getElementById(fieldId);
            const eye = document.getElementById(eyeId);
            const eyeOff = document.getElementById(eyeOffId);
            if (pwd.type === 'password') {
                pwd.type = 'text';
                eye.classList.add('hidden');
                eyeOff.classList.remove('hidden');
            } else {
                pwd.type = 'password';
                eye.classList.remove('hidden');
                eyeOff.classList.add('hidden');
            }
        }
    </script>
</body>
</html>
