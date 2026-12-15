<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Program Studi S-1 Teknik Sipil FT Universitas Siliwangi
|--------------------------------------------------------------------------
| Setiap menu di navbar kini memiliki rute dan halaman tersendiri yang
| terpisah secara mandiri.
*/

// 1. Beranda
Route::get('/', function () {
    $agendaTerdekat = \App\Models\Article::where('is_published', true)
        ->where('category', 'Agenda')
        ->where('published_at', '>=', now()->startOfDay())
        ->orderBy('published_at', 'asc')
        ->first();

    $articles = \App\Models\Article::where('is_published', true)
        ->when($agendaTerdekat, fn ($q) => $q->where('id', '!=', $agendaTerdekat->id))
        ->orderBy('published_at', 'desc')
        ->take(3)
        ->get();

    $homeLabCount = \App\Models\Laboratorium::published()->count();
    $homeLabs = \App\Models\Laboratorium::featuredHome()->take(3)->get();

    return view('pages.home', compact('articles', 'agendaTerdekat', 'homeLabs', 'homeLabCount'));
})->name('home');

// 2. Tentang Kami (Hub Page sesuai layout ITS)
Route::get('/tentang-kami', function () {
    $articles = \App\Models\Article::where('is_published', true)
        ->orderBy('published_at', 'desc')
        ->take(3)
        ->get();
    return view('pages.tentang-kami', compact('articles'));
})->name('tentang-kami');

// 3. Visi & Misi
Route::get('/visi-misi', function () {
    $setting = \App\Models\SiteSetting::current();

    return view('pages.visi-misi', compact('setting'));
})->name('visi-misi');

// 3. Sejarah Program Studi
Route::get('/sejarah', function () {
    $setting = \App\Models\SiteSetting::current();

    return view('pages.sejarah', compact('setting'));
})->name('sejarah');

// 4. Dosen & Tenaga Pengajar
Route::get('/dosen', function () {
    $dosens = \App\Models\Dosen::published()
        ->orderBy('urutan')
        ->orderBy('id')
        ->get();
    return view('pages.dosen', compact('dosens'));
})->name('dosen');

// 4b. Tenaga Kependidikan
Route::get('/tenaga-kependidikan', function () {
    $tendiks = \App\Models\TenagaKependidikan::published()
        ->orderBy('urutan')
        ->orderBy('id')
        ->get();

    return view('pages.tenaga-kependidikan', compact('tendiks'));
})->name('tenaga-kependidikan');

Route::get('/tenaga-kependidikan/{slug}', function (string $slug) {
    $tendik = \App\Models\TenagaKependidikan::where('slug', $slug)->first();

    if (! $tendik || ! $tendik->is_published) {
        abort(404);
    }

    return view('pages.tenaga-kependidikan-detail', compact('tendik'));
})->name('tenaga-kependidikan.show');

// Profil Dosen Khusus & Dinamis (terhubung penuh ke Admin Dosen, Buku, Penelitian & Pengabdian)
$renderDosenProfile = function (string $dosenSlug, ?string $routeName = null, bool $requireDb = false) {
    $dosen = \App\Models\Dosen::where('slug', $dosenSlug)
        ->when($routeName, fn ($q) => $q->orWhere('profile_route', $routeName))
        ->first();

    if ($requireDb) {
        if (! $dosen || ! $dosen->is_published || (! $dosen->profile_route && ! $dosen->hasBiodata())) {
            abort(404);
        }
    } elseif ($dosen && ! $dosen->is_published) {
        abort(404);
    }

    if (! $dosen) {
        $presets = \Database\Seeders\DosenBiodataSeeder::profiles();
        $preset = $presets[$dosenSlug] ?? null;

        if (! $preset) {
            abort(404);
        }

        $dosen = new \App\Models\Dosen(array_merge([
            'slug' => $dosenSlug,
            'nama' => $preset['nama'] ?? \Illuminate\Support\Str::headline(str_replace('-', ' ', $dosenSlug)),
            'kbk' => $preset['kbk'] ?? 'struktur',
            'profile_route' => $routeName,
            'is_published' => true,
        ], $preset));
    }

    $bookRoutes = array_values(array_unique(array_filter([
        'dosen.' . $dosen->slug,
        'dosen.' . $dosenSlug,
        $routeName,
        $dosen->profile_route,
    ])));

    $books = $dosen->resolvedBooks($bookRoutes);

    return view('pages.dosen-detail', compact('dosen', 'books'));
};

foreach ([
    'andhy-romdani',
    'sri-wanto',
    'kartika-seinari',
    'shanti-astri-noviani',
    'muhamad-anugerah',
    'ridha-al-mustafa',
    'gary-raya-prima',
    'raden-roro-dita',
    'indrajathie-aziz',
] as $dosenSlug) {
    $routeName = 'dosen.' . $dosenSlug;

    Route::get('/dosen/' . $dosenSlug, fn () => $renderDosenProfile($dosenSlug, $routeName, false))
        ->name($routeName);
}

Route::get('/dosen/{slug}', fn (string $slug) => $renderDosenProfile($slug, 'dosen.' . $slug, true))
    ->name('dosen.show');

// 5. Akademik (Hub Page sesuai layout ITS)
Route::get('/akademik', function () {
    return view('pages.akademik');
})->name('akademik');

// 6. Kurikulum & Pembelajaran
Route::get('/kurikulum', function () {
    $kurikulumItems = \App\Models\KurikulumItem::published()
        ->orderBy('urutan')
        ->orderBy('id')
        ->get();

    return view('pages.kurikulum', compact('kurikulumItems'));
})->name('kurikulum');

Route::get('/kalender-akademik', function () {
    return view('pages.kalender-akademik');
})->name('kalender-akademik');

Route::get('/administrasi/surat', [\App\Http\Controllers\AdministrasiController::class, 'showArsip'])
    ->name('administrasi.surat');
Route::get('/administrasi/surat-masuk-keluar', static fn () => redirect()->route('administrasi.surat', ['tab' => 'masuk-keluar']))
    ->name('administrasi.surat-masuk-keluar');
Route::get('/administrasi/surat-tugas', static fn () => redirect()->route('administrasi.surat', ['tab' => 'tugas']))
    ->name('administrasi.surat-tugas');
Route::get('/administrasi/surat-keputusan', static fn () => redirect()->route('administrasi.surat', ['tab' => 'keputusan']))
    ->name('administrasi.surat-keputusan');
Route::get('/administrasi/login', [\App\Http\Controllers\AdministrasiController::class, 'showLogin'])
    ->middleware(\App\Http\Middleware\EnsureAdminSessionOnly::class)
    ->name('administrasi.login');
Route::post('/administrasi/login', [\App\Http\Controllers\AdministrasiController::class, 'login'])
    ->middleware(['throttle:10,1', \App\Http\Middleware\EnsureAdminSessionOnly::class])
    ->name('administrasi.login.submit');
Route::post('/administrasi/logout', [\App\Http\Controllers\AdministrasiController::class, 'logout'])
    ->name('administrasi.logout');
Route::get('/administrasi', [\App\Http\Controllers\AdministrasiController::class, 'index'])
    ->middleware(\App\Http\Middleware\EnsureAdminSessionOnly::class)
    ->name('administrasi');
Route::post('/administrasi/students', [\App\Http\Controllers\AdministrasiController::class, 'storeStudent'])
    ->name('administrasi.students.store');
Route::delete('/administrasi/students/{skripsiMonitoring}', [\App\Http\Controllers\AdministrasiController::class, 'destroyStudent'])
    ->name('administrasi.students.destroy');
Route::post('/administrasi/referensi', [\App\Http\Controllers\AdministrasiController::class, 'saveReferensi'])
    ->name('administrasi.referensi.save');
Route::post('/administrasi/restore', [\App\Http\Controllers\AdministrasiController::class, 'restoreBackup'])
    ->name('administrasi.restore');
Route::post('/administrasi/letters', [\App\Http\Controllers\AdministrasiController::class, 'storeLetter'])
    ->name('administrasi.letters.store');
Route::post('/administrasi/letters/docx', [\App\Http\Controllers\AdministrasiController::class, 'exportLetterDocx'])
    ->name('administrasi.letters.docx');
Route::post('/administrasi/kp', [\App\Http\Controllers\AdministrasiController::class, 'storeKpParticipant'])
    ->name('administrasi.kp.store');
Route::delete('/administrasi/kp/{pesertaKerjaPraktik}', [\App\Http\Controllers\AdministrasiController::class, 'destroyKpParticipant'])
    ->name('administrasi.kp.destroy');
Route::get('/daftar-kerja-praktik', static fn () => redirect()->route('administrasi', ['tab' => 'kp']))
    ->name('daftar-kerja-praktik');

// Prestasi Mahasiswa
Route::get('/prestasi-mahasiswa', function () {
    $prestasis = \App\Models\Prestasi::published()
        ->orderByDesc('tahun')
        ->orderByDesc('id')
        ->get();
    return view('pages.prestasi-mahasiswa', compact('prestasis'));
})->name('prestasi-mahasiswa');

// 6. Layanan Terpadu (Portal Akademik & Tugas Akhir Terproteksi)
Route::get('/layanan', function () {
    return view('pages.layanan-login');
})->name('layanan');

Route::get('/layanan/daftar', function () {
    return view('pages.layanan-register');
})->name('layanan.register');

Route::post('/layanan/daftar', function (\Illuminate\Http\Request $request) {
    $data = $request->validate([
        'name'                  => ['required', 'string', 'max:255'],
        'npm'                   => ['required', 'string', 'max:30', 'unique:users,npm'],
        'email'                 => ['required', 'email', 'max:255', 'unique:users,email'],
        'password'              => ['required', 'string', 'min:8', 'confirmed'],
    ], [
        'npm.unique'   => 'NPM sudah terdaftar. Jika lupa kata sandi, hubungi admin.',
        'email.unique' => 'Email sudah terdaftar.',
        'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        'password.min'       => 'Kata sandi minimal 8 karakter.',
    ]);

    \App\Models\User::create([
        'name'        => $data['name'],
        'npm'         => $data['npm'],
        'email'       => $data['email'],
        'password'    => $data['password'],
        'role'        => \App\Models\User::ROLE_MAHASISWA,
        'is_active'   => true,
        'is_verified' => null, // menunggu verifikasi admin
    ]);

    return redirect()->route('layanan')->with('info', 'Pendaftaran berhasil! Akun Anda sedang menunggu verifikasi dari admin. Silakan coba masuk setelah disetujui.');
})->name('layanan.register.store')->middleware('throttle:5,1');

// Autentikasi Mahasiswa / Sivitas untuk Akses Dokumen Privat Layanan Terpadu
Route::post('/layanan/login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'login' => ['required', 'string'],
        'password' => ['required', 'string'],
    ]);

    $login = trim($credentials['login']);
    $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'npm';

    $user = \App\Models\User::where($field, $login)->first();

    if (! $user || ! \Illuminate\Support\Facades\Hash::check($credentials['password'], $user->password)) {
        return back()->withInput()->with('login_error', 'NPM/Email atau kata sandi tidak sesuai.');
    }

    if (! $user->is_active) {
        return back()->withInput()->with('login_error', 'Akun Anda dinonaktifkan. Silakan hubungi admin prodi.');
    }

    // Cek verifikasi untuk mahasiswa
    if ($user->isMahasiswa() && ! $user->isVerified()) {
        return back()->withInput()->with('login_error', 'Akun Anda masih menunggu verifikasi admin. Harap bersabar atau hubungi admin prodi.');
    }

    // Block admin/super_admin dari layanan mahasiswa
    if ($user->isAdmin()) {
        return back()->withInput()->with('login_error', 'Akun admin tidak dapat mengakses portal layanan mahasiswa.');
    }

    \Illuminate\Support\Facades\Auth::guard('layanan')->login($user, (bool) $request->boolean('remember'));
    $request->session()->regenerate();

    $intendedUrl = $request->session()->pull('layanan_intended');
    if (is_string($intendedUrl) && str_starts_with($intendedUrl, $request->getSchemeAndHttpHost() . '/')) {
        return redirect()->to($intendedUrl);
    }

    // Langsung redirect ke tautan Tugas Akhir dari Pengaturan Website Admin
    return redirect()->away(\App\Models\SiteSetting::current()->portalUrl());
})->name('layanan.login')->middleware('throttle:10,1');

Route::post('/layanan/logout', function (\Illuminate\Http\Request $request) {
    \Illuminate\Support\Facades\Auth::guard('layanan')->logout();

    $sourceUrl = $request->input('redirect_to') ?: $request->headers->get('referer');
    $sourceSlug = is_string($sourceUrl) ? trim((string) parse_url($sourceUrl, PHP_URL_PATH), '/') : '';
    $targetTitle = \App\Http\Middleware\AutoLogoutLayanan::PROTECTED_PAGES[$sourceSlug] ?? null;

    if ($targetTitle !== null) {
        $request->session()->put('layanan_intended', $request->getSchemeAndHttpHost() . '/' . $sourceSlug);

        return redirect()
            ->route('layanan')
            ->with('info', "Anda telah keluar dari sesi {$targetTitle}.");
    }

    $request->session()->forget('layanan_intended');

    return redirect()->route('layanan')->with('info', 'Anda telah keluar dari sesi Layanan Terpadu.');
})->name('layanan.logout');

// 7. Redirect Download ke Layanan Terpadu
Route::redirect('/download', '/layanan');

// 8. Fasilitas (Hub Page)
Route::get('/fasilitas', function () {
    return view('pages.fasilitas');
})->name('fasilitas');

// 8a. Turunan Fasilitas: Laboratorium
Route::get('/laboratorium', function () {
    $labs = \App\Models\Laboratorium::published()
        ->orderBy('urutan')
        ->orderBy('id')
        ->get();

    return view('pages.laboratorium', compact('labs'));
})->name('laboratorium');

// 8b. Turunan Fasilitas: Kelas
Route::get('/kelas', function () {
    return view('pages.kelas');
})->name('kelas');

// 8c. Turunan Fasilitas: Aula
Route::get('/aula', function () {
    return view('pages.aula');
})->name('aula');

// 8d. Turunan Fasilitas: Kantin
Route::get('/kantin', function () {
    return view('pages.kantin');
})->name('kantin');

// 8e. Turunan Fasilitas: Auditorium
Route::get('/auditorium', function () {
    return view('pages.auditorium');
})->name('auditorium');

// 8f. Turunan Fasilitas: Ruang Rapat
Route::get('/ruang-rapat', function () {
    return view('pages.ruang-rapat');
})->name('ruang-rapat');

// 8g. Turunan Fasilitas: Ruang Seminar & Ruang Sidang
Route::get('/ruang-seminar', function () {
    return view('pages.ruang-seminar');
})->name('ruang-seminar');

Route::get('/ruang-sidang', function () {
    return view('pages.ruang-sidang');
})->name('ruang-sidang');

// 8h. Turunan Fasilitas: Ruang Komunal Mahasiswa
Route::get('/ruang-komunal-mahasiswa', function () {
    return view('pages.ruang-komunal-mahasiswa');
})->name('ruang-komunal-mahasiswa');

// 8i. Turunan Fasilitas: Ruang Konsentrasi Keahlian (KBK)
Route::get('/ruang-konsentrasi-keahlian', function () {
    return view('pages.ruang-konsentrasi-keahlian');
})->name('ruang-konsentrasi-keahlian');
Route::redirect('/ruang-kbk', '/ruang-konsentrasi-keahlian');

// 9. Riset dan Kolaborasi (Hub Page)
Route::get('/riset', function () {
    return view('pages.riset');
})->name('riset');

// 9a. Turunan Riset & Kolaborasi: Penelitian
Route::get('/penelitian', function () {
    $risetList = \App\Models\Penelitian::published()
        ->orderByDesc('tahun')
        ->orderByDesc('id')
        ->get();
    return view('pages.penelitian', compact('risetList'));
})->name('penelitian');

// 9b. Turunan Riset & Kolaborasi: Kolaborasi
Route::get('/kolaborasi', function () {
    $mitras = \App\Models\Mitra::published()
        ->orderBy('urutan')
        ->orderBy('id')
        ->get();

    return view('pages.kolaborasi', compact('mitras'));
})->name('kolaborasi');

// 9c. Turunan Riset & Kolaborasi: Pengabdian (PkM)
Route::get('/pengabdian', function () {
    $abmasList = \App\Models\Pengabdian::published()
        ->orderByDesc('tahun')
        ->orderByDesc('id')
        ->get();
    return view('pages.pengabdian', compact('abmasList'));
})->name('pengabdian');

// 9d. Turunan Penelitian / Riset: Buku
Route::get('/buku', function () {
    $books = \App\Models\Buku::published()
        ->with('dosens')
        ->orderByDesc('id')
        ->get();
    return view('pages.buku', compact('books'));
})->name('buku');

// 9e. Turunan Penelitian / Riset: Publikasi
Route::get('/publikasi', function () {
    $penelitians = \App\Models\Penelitian::published()->orderByDesc('tahun')->orderByDesc('id')->get();
    $pengabdians = \App\Models\Pengabdian::published()->orderByDesc('tahun')->orderByDesc('id')->get();
    $books = \App\Models\Buku::published()->orderByDesc('tahun')->orderByDesc('id')->get();

    return view('pages.publikasi', compact('penelitians', 'pengabdians', 'books'));
})->name('publikasi');

// 11. Mahasiswa dan Alumni
Route::get('/mahasiswa-alumni', function () {
    return view('pages.mahasiswa-alumni');
})->name('mahasiswa-alumni');

Route::get('/himpunan-mahasiswa', function () {
    $hmsVideos = \App\Models\HmsActivity::published()
        ->video()
        ->orderBy('urutan')
        ->orderBy('id')
        ->get();

    $hmsActivities = \App\Models\HmsActivity::published()
        ->aktivitas()
        ->orderBy('urutan')
        ->orderBy('id')
        ->get();

    return view('pages.himpunan-mahasiswa', compact('hmsVideos', 'hmsActivities'));
})->name('himpunan-mahasiswa');

Route::get('/himpunan-mahasiswa/cantilever', function () {
    return view('pages.cantilever');
})->name('cantilever');

Route::get('/ikatan-alumni', function () {
    $items = \App\Models\KemahasiswaanItem::itemsFor('alumni');

    return view('pages.ikatan-alumni', compact('items'));
})->name('ikatan-alumni');

Route::get('/kkn', function () {
    return view('pages.kkn');
})->name('kkn');

// 11a. Kerja Praktik & Alur Pengurusan Kerja Praktik & Skripsi
$renderPanduanPage = function (string $halaman, string $view) {
    $items = \App\Models\KerjaPraktik::published()
        ->where('halaman', $halaman)
        ->orderBy('urutan')
        ->orderBy('id')
        ->get();

    return view($view, compact('items'));
};

Route::get('/kerja-praktik', function () {
    $items = \App\Models\KerjaPraktik::published()
        ->where('halaman', 'kerja-praktik')
        ->orderBy('urutan')
        ->orderBy('id')
        ->get();

    $pesertaList = \App\Models\PesertaKerjaPraktik::published()
        ->orderBy('urutan')
        ->orderBy('id')
        ->get();

    return view('pages.kerja-praktik', compact('items', 'pesertaList'));
})->name('kerja-praktik');

Route::middleware(\App\Http\Middleware\EnsureLayananAuthenticated::class)->group(function () {
    // 11b. Jadwal Sidang Skripsi
    Route::get('/jadwal-sidang-skripsi', function () {
        $schedules = \App\Models\DefenseSchedule::orderBy('date_time', 'asc')->get();
        return view('pages.jadwal-sidang-skripsi', compact('schedules'));
    })->name('jadwal-sidang-skripsi');

    // 11c. Seminar Proposal
    Route::get('/seminar-proposal', function () {
        $schedules = \App\Models\DefenseSchedule::where('type', 'Seminar Proposal')
            ->orderBy('date_time', 'asc')->get();
        return view('pages.seminar-proposal', compact('schedules'));
    })->name('seminar-proposal');

    // 11d. Seminar Hasil
    Route::get('/seminar-hasil', function () {
        $schedules = \App\Models\DefenseSchedule::where('type', 'Seminar Hasil')
            ->orderBy('date_time', 'asc')->get();
        return view('pages.seminar-hasil', compact('schedules'));
    })->name('seminar-hasil');

    // 11e. Sidang Akhir
    Route::get('/sidang-akhir', function () {
        $schedules = \App\Models\DefenseSchedule::where('type', 'Sidang Akhir Skripsi')
            ->orderBy('date_time', 'asc')->get();
        return view('pages.sidang-akhir', compact('schedules'));
    })->name('sidang-akhir');
});

Route::get('/dokumentasi-kerja-praktik', fn () => view('pages.dokumentasi-kerja-praktik'))
    ->name('dokumentasi-kerja-praktik');

Route::get('/alur-pengurusan-kerja-praktik', fn () => $renderPanduanPage('alur-kerja-praktik', 'pages.alur-pengurusan-kerja-praktik'))
    ->name('alur-pengurusan-kerja-praktik');

Route::get('/alur-pengurusan-skripsi', fn () => $renderPanduanPage('alur-skripsi', 'pages.alur-pengurusan-skripsi'))
    ->name('alur-pengurusan-skripsi');

Route::get('/alur-pengurusan-kp-skripsi', fn () => $renderPanduanPage('alur-kp-skripsi', 'pages.alur-pengurusan-kp-skripsi'))
    ->name('alur-pengurusan-kp-skripsi');

foreach ([
    'alur-kelulusan-jalur-publikasi' => [
        'title' => 'Alur Kelulusan Jalur Publikasi',
        'meta' => 'Panduan alur kelulusan jalur publikasi nasional dan internasional Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi.',
    ],
    'naskah-akademik-kelulusan-jalur-publikasi' => [
        'title' => 'Naskah Akademik Kelulusan Jalur Publikasi',
        'meta' => 'Naskah akademik dan ketentuan kelulusan jalur publikasi nasional dan internasional Program Studi S-1 Teknik Sipil FT Universitas Siliwangi.',
    ],
] as $jalurPublikasiSlug => $jalurPublikasiMeta) {
    Route::get('/' . $jalurPublikasiSlug, function () use ($jalurPublikasiSlug, $jalurPublikasiMeta) {
        $items = \App\Models\KerjaPraktik::published()
            ->where('halaman', $jalurPublikasiSlug)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        return view('pages.panduan-akademik', [
            'items' => $items,
            'halaman' => $jalurPublikasiSlug,
            'pageTitle' => $jalurPublikasiMeta['title'],
            'metaDescription' => $jalurPublikasiMeta['meta'],
            'breadcrumbParent' => 'Kelulusan Jalur Publikasi Nasional/International',
            'eyebrow' => 'Kelulusan Jalur Publikasi Nasional/International',
        ]);
    })->name($jalurPublikasiSlug);
}

Route::get('/informasi-proses-publikasi', function () {
    $items = \App\Models\KerjaPraktik::published()
        ->where('halaman', 'informasi-proses-publikasi')
        ->orderBy('urutan')
        ->orderBy('id')
        ->get();

    $publikasiList = \App\Models\ProsesPublikasi::published()
        ->orderBy('urutan')
        ->orderBy('id')
        ->get();

    return view('pages.informasi-proses-publikasi', compact('items', 'publikasiList'));
})->name('informasi-proses-publikasi');

// 12. Portal Berita & Informasi
Route::get('/berita', function () {
    $articles = \App\Models\Article::where('is_published', true)
        ->orderBy('published_at', 'desc')
        ->paginate(8);
    $agendas = \App\Models\Agenda::groupedForSidebar();

    return view('pages.berita', compact('articles', 'agendas'));
})->name('berita.index');

Route::get('/berita/detail/{slug}', function ($slug) {
    $article = \App\Models\Article::where('slug', $slug)
        ->where('is_published', true)
        ->firstOrFail();
    $article->increment('views');
    return view('pages.berita-detail', compact('article'));
})->name('berita.show');

// Berita & Informasi Spesifik (tersinkron otomatis ke database Artikel Admin)
$legacyBeritaRoutes = [
    'seminar-internasional-indonesia-taiwan-2026' => ['berita.seminar-taiwan', 'berita.seminar-taiwan'],
    'kompetisi-jembatan-nasional-science-2026' => ['berita.kompetisi-jembatan', 'berita.kompetisi-jembatan'],
    'seminar-nasional-science-2026-jalan-tol-berkelanjutan' => ['berita.seminar-jalan-tol', 'berita.seminar-jalan-tol'],
    'kunjungan-ilmiah-bendungan-leuwikeris' => ['berita.kunjungan-leuwikeris', 'berita.kunjungan-leuwikeris'],
    'pelepasan-calon-wisudawan-teknik-sipil' => ['berita.wisuda-sarjana', 'berita.wisuda-sarjana'],
    'kuliah-tamu-bim-infrastruktur-modern' => ['berita.kuliah-tamu-bim', 'berita.kuliah-tamu-bim'],
    'workshop-penguatan-kurikulum-obe-2026' => ['berita.workshop-obe', 'berita.workshop-obe'],
    'fahmi-rahmat-el-ghifari-teknik-sipil-scopus' => ['berita.fahmi-rahmat', 'berita.fahmi-rahmat'],
    'muhammad-raka-el-ghifari-lulusan-scopus-teknik-sipil-unsil' => ['berita.muhammad-raka', 'berita.muhammad-raka'],
    'tim-tirta-adhipermana-juara-1-national-paper-competition-2023' => ['berita.tirta-adhipermana', 'berita.tirta-adhipermana'],
    'hathi-fgd-sedimentasi-segara-anakan-teknik-sipil-unsil-2024' => ['berita.hathi-segara-anakan', 'berita.hathi-segara-anakan'],
    'seminar-nasional-hathi-sumber-daya-air-berkelanjutan-2024' => ['berita.seminar-hathi-air', 'berita.seminar-hathi-air'],
    'dosen-penguji-eksternal-seminar-hasil-disertasi-uns-2026' => ['berita.seminar-hasil-uns', 'berita.seminar-hasil-uns'],
    'workshop-penulisan-artikel-jurnal-internasional-q1-pasti-2026' => ['berita.workshop-pasti-q1', 'berita.workshop-pasti-q1'],
];

foreach ($legacyBeritaRoutes as $legacySlug => [$routeName, $fallbackView]) {
    Route::get('/berita/' . $legacySlug, function () use ($legacySlug, $fallbackView) {
        $article = \App\Models\Article::where('slug', $legacySlug)->first();

        if ($article) {
            if (! $article->is_published) {
                abort(404);
            }

            $article->increment('views');

            return view('pages.berita-detail', compact('article'));
        }

        return view($fallbackView);
    })->name($routeName);
}
