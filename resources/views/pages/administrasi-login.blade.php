<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Administrasi Prodi | Teknik Sipil UNSIL</title>
    <link rel="icon" href="{{ asset('images/logo-unsil.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8FAFC;
        }
        .adm-login-input {
            background-color: #EEF4FE;
            border-color: #CBD5E1;
            transition: all 0.2s ease;
        }
        .adm-login-input:focus {
            background-color: #FFFFFF;
            border-color: #0070BA;
            box-shadow: 0 0 0 3px rgba(0, 112, 186, 0.16);
            outline: none;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col p-4 sm:p-6 text-slate-800 antialiased selection:bg-sky-200">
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
        <div class="w-full max-w-[28.5rem] bg-white rounded-2xl shadow-[0_4px_24px_-4px_rgba(0,0,0,0.06),0_2px_8px_-2px_rgba(0,0,0,0.04)] border border-slate-200/80 p-7 sm:p-9">
            <div class="flex items-center justify-center gap-2.5 mb-6">
                <img loading="lazy" src="{{ asset('images/logo-unsil.png') }}" alt="Logo Universitas Siliwangi" class="h-9 w-9 object-contain shrink-0">
                <div class="leading-tight text-left">
                    <div class="text-[0.95rem] font-bold text-slate-800 tracking-tight">Administrasi Prodi Teknik Sipil</div>
                    <div class="text-[0.75rem] font-medium text-slate-500">Universitas Siliwangi</div>
                </div>
            </div>

            <h1 class="text-2xl font-bold text-slate-900 text-center tracking-tight mb-1.5">
                Masuk ke Administrasi
            </h1>
            <p class="text-xs text-slate-500 text-center mb-6">
                Khusus Admin Program Studi Teknik Sipil UNSIL.
            </p>

            @if (session('info'))
                <div class="mb-5 p-3 rounded-lg bg-sky-50 border border-sky-200 text-sky-800 text-xs font-semibold">
                    {{ session('info') }}
                </div>
            @endif

            @if (session('login_error'))
                <div class="mb-5 p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-start gap-2">
                    <svg class="w-4 h-4 text-rose-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <span>{{ session('login_error') }}</span>
                </div>
            @endif

            <form action="{{ route('administrasi.login.submit') }}" method="POST" class="space-y-4" autocomplete="off">
                @csrf
                <div>
                    <label for="login" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Email atau Nama Pengelola<span class="text-rose-500 font-bold">*</span>
                    </label>
                    <input type="text"
                           name="login"
                           id="login"
                           value="{{ old('login') }}"
                           required
                           autofocus
                           autocomplete="off"
                           class="adm-login-input w-full px-3.5 py-2.5 text-sm rounded-lg border text-slate-900"
                           placeholder="admin@unsil.ac.id">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Kata sandi<span class="text-rose-500 font-bold">*</span>
                    </label>
                    <div class="relative">
                        <input type="password"
                               name="password"
                               id="password"
                               required
                               autocomplete="new-password"
                               class="adm-login-input w-full pl-3.5 pr-10 py-2.5 text-sm rounded-lg border text-slate-900">
                        <button type="button"
                                onclick="toggleAdmPwd()"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none"
                                title="Lihat/Sembunyikan sandi">
                            <svg id="adm-eye-open" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg id="adm-eye-closed" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center pt-0.5">
                    <input type="checkbox"
                           name="remember"
                           id="remember"
                           value="1"
                           class="w-4 h-4 rounded border-slate-300 text-[#0070BA] focus:ring-[#0070BA] cursor-pointer">
                    <label for="remember" class="ml-2 text-xs font-medium text-slate-700 cursor-pointer select-none">
                        Ingat saya
                    </label>
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="w-full py-2.5 px-4 bg-[#0B2A4A] hover:bg-[#0070BA] text-white font-semibold text-sm rounded-lg shadow-sm hover:shadow transition flex items-center justify-center">
                        Masuk Administrasi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleAdmPwd() {
            const pwd = document.getElementById('password');
            const eyeOpen = document.getElementById('adm-eye-open');
            const eyeClosed = document.getElementById('adm-eye-closed');
            if (pwd.type === 'password') {
                pwd.type = 'text';
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            } else {
                pwd.type = 'password';
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            }
        }
    </script>
</body>
</html>
