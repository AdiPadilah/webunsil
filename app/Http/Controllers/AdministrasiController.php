<?php

namespace App\Http\Controllers;

use App\Models\AdministrasiSurat;
use App\Models\ArsipSurat;
use App\Models\PesertaKerjaPraktik;
use App\Models\SiteSetting;
use App\Models\SkripsiMonitoring;
use App\Models\User;
use App\Services\AdministrasiDocxBuilder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AdministrasiController extends Controller
{
    public function showLogin(Request $request): Response|RedirectResponse
    {
        $user = Auth::guard('web')->user();

        if (Auth::guard('web')->check() && $user instanceof User && $user->isAdmin() && $user->is_active) {
            return redirect()->route('administrasi');
        }

        return response()
            ->view('pages.administrasi-login')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $login = trim($credentials['login']);
        $user = User::query()->where('email', $login)->first()
            ?? User::query()
                ->whereIn('role', [User::ROLE_SUPER_ADMIN, User::ROLE_ADMIN])
                ->where('name', $login)
                ->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withInput()
                ->with('login_error', 'Email / nama atau kata sandi tidak sesuai.');
        }

        if (! $user->is_active) {
            return back()
                ->withInput()
                ->with('login_error', 'Akun Anda dinonaktifkan. Hubungi Administrator Prodi.');
        }

        if (! $user->isAdmin()) {
            return back()
                ->withInput()
                ->with('login_error', 'Hanya akun Admin / Pengelola Prodi yang dapat mengakses menu Administrasi.');
        }

        Auth::guard('web')->login($user, (bool) $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('administrasi'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->regenerateToken();

        return redirect()
            ->route('administrasi.login')
            ->with('info', 'Anda telah keluar dari sesi Administrasi.');
    }

    public function index(Request $request): Response|RedirectResponse
    {
        $user = Auth::guard('web')->user();

        if (! Auth::guard('web')->check() || ! $user instanceof User || ! $user->isAdmin() || ! $user->is_active) {
            if (Auth::guard('web')->check()) {
                Auth::guard('web')->logout();
            }

            return redirect()
                ->guest(route('administrasi.login'))
                ->with('info', 'Silakan masuk terlebih dahulu untuk mengakses Administrasi.');
        }

        $setting = SiteSetting::current();
        $canManageDb = true;

        $students = SkripsiMonitoring::serializeAllForAdministrasi();
        $lecturers = $setting->resolvedAdministrasiLecturers();
        $concentrations = $setting->resolvedAdministrasiConcentrations();
        $statuses = SkripsiMonitoring::DEFAULT_STATUSES;

        $savedSurats = $canManageDb
            ? AdministrasiSurat::query()
                ->latest('id')
                ->limit(30)
                ->get()
                ->map(static fn (AdministrasiSurat $s): array => self::serializeSurat($s))
                ->values()
                ->all()
            : [];

        $initialSurat = null;
        if ($canManageDb && $request->filled('surat_id')) {
            $found = AdministrasiSurat::find((int) $request->query('surat_id'));
            if ($found) {
                $initialSurat = self::serializeSurat($found);
            }
        }

        $requestedTab = match ($request->query('tab')) {
            'kp', 'kerja-praktik', 'daftar-kerja-praktik' => 'kp',
            'prodi', 'suratumum' => 'prodi',
            'invite', 'surat' => 'invite',
            default => 'monitor',
        };

        return response()
            ->view('pages.administrasi', [
                'setting' => $setting,
                'defaultSigner' => $setting->resolvedAdministrasiSignerName(),
                'canManageDb' => $canManageDb,
                'students' => $students,
                'kpParticipants' => PesertaKerjaPraktik::serializeAllForAdministrasi(),
                'kpStatuses' => array_values(PesertaKerjaPraktik::statusOptions()),
                'lecturers' => $lecturers,
                'concentrations' => $concentrations,
                'years' => SkripsiMonitoring::yearList(),
                'statuses' => $statuses,
                'savedSurats' => $savedSurats,
                'initialSurat' => $initialSurat,
                'initialModule' => $initialSurat
                    ? ($initialSurat['jenis'] === AdministrasiSurat::JENIS_UNDANGAN ? 'invite' : 'prodi')
                    : $requestedTab,
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    public function storeStudent(Request $request): JsonResponse
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:skripsi_monitorings,id'],
            'nama' => ['required', 'string', 'max:255'],
            'npm' => ['required', 'string', 'max:50'],
            'angkatan' => ['required', 'string', 'max:20'],
            'tahun' => ['nullable', 'string', 'max:10'],
            'judul' => ['nullable', 'string', 'max:5000'],
            'konsentrasi' => ['nullable', 'string', 'max:100'],
            'p1' => ['nullable', 'string', 'max:255'],
            'p2' => ['nullable', 'string', 'max:255'],
            'u1' => ['nullable', 'string', 'max:255'],
            'u2' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:5000'],
        ]);

        $existingRecord = ! empty($data['id']) ? SkripsiMonitoring::findOrFail($data['id']) : null;

        $payload = [
            'nama_mahasiswa' => trim($data['nama']),
            'npm' => trim($data['npm']),
            'angkatan' => trim($data['angkatan']),
            'tahun' => SkripsiMonitoring::resolvedTahun($data['tahun'] ?? null, $existingRecord),
            'judul_skripsi' => filled($data['judul'] ?? null) ? trim((string) $data['judul']) : null,
            'konsentrasi' => filled($data['konsentrasi'] ?? null) ? trim((string) $data['konsentrasi']) : null,
            'pembimbing_1' => filled($data['p1'] ?? null) ? trim((string) $data['p1']) : null,
            'pembimbing_2' => filled($data['p2'] ?? null) ? trim((string) $data['p2']) : null,
            'penguji_1' => filled($data['u1'] ?? null) ? trim((string) $data['u1']) : null,
            'penguji_2' => filled($data['u2'] ?? null) ? trim((string) $data['u2']) : null,
            'status' => filled($data['status'] ?? null) ? trim((string) $data['status']) : 'Penentuan Pembimbing',
            'catatan' => filled($data['catatan'] ?? null) ? trim((string) $data['catatan']) : null,
            'is_published' => true,
        ];

        if ($existingRecord !== null) {
            $existingRecord->update($payload);
            $record = $existingRecord;
        } else {
            $payload['urutan'] = ((int) SkripsiMonitoring::max('urutan')) + 1;
            $record = SkripsiMonitoring::create($payload);
        }

        return response()->json([
            'student' => $record->toAdministrasiPayload(),
        ]);
    }

    public function destroyStudent(Request $request, SkripsiMonitoring $skripsiMonitoring): JsonResponse
    {
        $this->authorizeAdmin($request);
        $skripsiMonitoring->delete();

        return response()->json(['deleted' => true]);
    }

    public function storeKpParticipant(Request $request): JsonResponse
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:peserta_kerja_praktiks,id'],
            'nama' => ['required', 'string', 'max:255'],
            'npm' => ['required', 'string', 'max:50'],
            'angkatan' => ['required', 'string', 'max:20'],
            'perusahaan' => ['required', 'string', 'max:255'],
            'dosen_wali' => ['required', 'string', 'max:255'],
            'dosen_pembimbing' => ['required', 'string', 'max:255'],
            'waktu' => ['required', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'max:50'],
        ]);

        $payload = [
            'nama_mahasiswa' => trim($data['nama']),
            'npm' => trim($data['npm']),
            'angkatan' => trim($data['angkatan']),
            'nama_perusahaan' => trim($data['perusahaan']),
            'dosen_wali' => trim($data['dosen_wali']),
            'dosen_pembimbing' => trim($data['dosen_pembimbing']),
            'waktu_pelaksanaan' => trim($data['waktu']),
            'status' => filled($data['status'] ?? null) ? trim((string) $data['status']) : 'Terjadwal',
            'is_published' => true,
        ];

        if (! empty($data['id'])) {
            $record = PesertaKerjaPraktik::findOrFail($data['id']);
            $record->update($payload);
        } else {
            $payload['urutan'] = ((int) PesertaKerjaPraktik::max('urutan')) + 1;
            $record = PesertaKerjaPraktik::create($payload);
        }

        return response()->json([
            'participant' => $record->toAdministrasiPayload(),
        ]);
    }

    public function destroyKpParticipant(Request $request, PesertaKerjaPraktik $pesertaKerjaPraktik): JsonResponse
    {
        $this->authorizeAdmin($request);
        $pesertaKerjaPraktik->delete();

        return response()->json(['deleted' => true]);
    }

    public function saveReferensi(Request $request): JsonResponse
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'lecturers' => ['nullable', 'array'],
            'lecturers.*' => ['string', 'max:255'],
            'concentrations' => ['nullable', 'array'],
            'concentrations.*' => ['string', 'max:100'],
            'years' => ['nullable', 'array'],
            'years.*' => ['string', 'max:10'],
            'lecturer_renames' => ['nullable', 'array'],
            'lecturer_renames.*' => ['string', 'max:255'],
            'concentration_renames' => ['nullable', 'array'],
            'concentration_renames.*' => ['string', 'max:100'],
        ]);

        return response()->json(SkripsiMonitoring::syncReferensi(
            lecturers: array_key_exists('lecturers', $data) ? ($data['lecturers'] ?? []) : null,
            concentrations: array_key_exists('concentrations', $data) ? ($data['concentrations'] ?? []) : null,
            lecturerRenames: $data['lecturer_renames'] ?? [],
            concentrationRenames: $data['concentration_renames'] ?? [],
            years: array_key_exists('years', $data) ? ($data['years'] ?? []) : null,
        ));
    }

    public function restoreBackup(Request $request): JsonResponse
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'students' => ['required', 'array'],
            'students.*.nama' => ['required', 'string', 'max:255'],
            'students.*.npm' => ['required', 'string', 'max:50'],
            'students.*.angkatan' => ['required', 'string', 'max:20'],
            'students.*.tahun' => ['nullable', 'string', 'max:10'],
            'students.*.judul' => ['nullable', 'string', 'max:5000'],
            'students.*.konsentrasi' => ['nullable', 'string', 'max:100'],
            'students.*.p1' => ['nullable', 'string', 'max:255'],
            'students.*.p2' => ['nullable', 'string', 'max:255'],
            'students.*.u1' => ['nullable', 'string', 'max:255'],
            'students.*.u2' => ['nullable', 'string', 'max:255'],
            'students.*.status' => ['nullable', 'string', 'max:100'],
            'students.*.catatan' => ['nullable', 'string', 'max:5000'],
            'lecturers' => ['required', 'array'],
            'lecturers.*' => ['string', 'max:255'],
            'concentrations' => ['nullable', 'array'],
            'concentrations.*' => ['string', 'max:100'],
        ]);

        DB::transaction(function () use ($data): void {
            SkripsiMonitoring::query()->delete();

            foreach (array_values($data['students']) as $idx => $row) {
                SkripsiMonitoring::create([
                    'nama_mahasiswa' => trim($row['nama']),
                    'npm' => trim($row['npm']),
                    'angkatan' => trim($row['angkatan']),
                    'tahun' => SkripsiMonitoring::resolvedTahun($row['tahun'] ?? null),
                    'judul_skripsi' => filled($row['judul'] ?? null) ? trim((string) $row['judul']) : null,
                    'konsentrasi' => filled($row['konsentrasi'] ?? null) ? trim((string) $row['konsentrasi']) : null,
                    'pembimbing_1' => filled($row['p1'] ?? null) ? trim((string) $row['p1']) : null,
                    'pembimbing_2' => filled($row['p2'] ?? null) ? trim((string) $row['p2']) : null,
                    'penguji_1' => filled($row['u1'] ?? null) ? trim((string) $row['u1']) : null,
                    'penguji_2' => filled($row['u2'] ?? null) ? trim((string) $row['u2']) : null,
                    'status' => filled($row['status'] ?? null) ? trim((string) $row['status']) : 'Penentuan Pembimbing',
                    'catatan' => filled($row['catatan'] ?? null) ? trim((string) $row['catatan']) : null,
                    'urutan' => $idx + 1,
                    'is_published' => true,
                ]);
            }

            $setting = SiteSetting::current();
            $setting->forceFill([
                'administrasi_lecturers' => array_values(array_unique(array_filter(array_map('trim', $data['lecturers'])))),
                'administrasi_concentrations' => ! empty($data['concentrations'])
                    ? array_values(array_unique(array_filter(array_map('trim', $data['concentrations']))))
                    : SkripsiMonitoring::DEFAULT_CONCENTRATIONS,
            ])->save();
        });

        return response()->json([
            'students' => SkripsiMonitoring::serializeAllForAdministrasi(),
            'lecturers' => $setting->fresh()->resolvedAdministrasiLecturers(),
            'concentrations' => $setting->fresh()->resolvedAdministrasiConcentrations(),
        ]);
    }

    public function storeLetter(Request $request): JsonResponse
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:administrasi_surats,id'],
            'jenis' => ['required', 'in:umum,undangan'],
            'skripsi_monitoring_id' => ['nullable', 'integer', 'exists:skripsi_monitorings,id'],
            'nomor_surat' => ['nullable', 'string', 'max:255'],
            'lampiran' => ['nullable', 'string', 'max:255'],
            'tanggal_surat' => ['nullable', 'date'],
            'perihal' => ['nullable', 'string', 'max:500'],
            'kepada' => ['nullable', 'string', 'max:5000'],
            'isi_surat' => ['nullable', 'string', 'max:20000'],
            'jenis_kegiatan' => ['nullable', 'string', 'max:100'],
            'nama_mahasiswa' => ['nullable', 'string', 'max:255'],
            'npm' => ['nullable', 'string', 'max:50'],
            'angkatan' => ['nullable', 'string', 'max:20'],
            'judul_skripsi' => ['nullable', 'string', 'max:5000'],
            'tanggal_kegiatan' => ['nullable', 'date'],
            'waktu_kegiatan' => ['nullable', 'string', 'max:120'],
            'tempat_kegiatan' => ['nullable', 'string', 'max:500'],
            'penerima_dosen' => ['nullable', 'array'],
            'penerima_dosen.*.name' => ['required_with:penerima_dosen', 'string', 'max:255'],
            'penerima_dosen.*.roles' => ['nullable', 'array'],
            'alamat_kop' => ['nullable', 'string', 'max:500'],
            'penandatangan_nama' => ['required', 'string', 'max:255'],
            'penandatangan_nip' => ['nullable', 'string', 'max:100'],
            'penandatangan_jabatan' => ['required', 'string', 'max:255'],
            'kota_terbit' => ['required', 'string', 'max:120'],
            'catatan' => ['nullable', 'string', 'max:5000'],
        ]);

        if (! empty($data['skripsi_monitoring_id']) && blank($data['nama_mahasiswa'] ?? null)) {
            $student = SkripsiMonitoring::find($data['skripsi_monitoring_id']);
            if ($student) {
                $data['nama_mahasiswa'] = $student->nama_mahasiswa;
                $data['npm'] = $student->npm;
                $data['angkatan'] = $student->angkatan;
                $data['judul_skripsi'] = $student->judul_skripsi;
            }
        }

        $attributes = [
            'jenis' => $data['jenis'],
            'skripsi_monitoring_id' => $data['skripsi_monitoring_id'] ?? null,
            'nomor_surat' => filled($data['nomor_surat'] ?? null) ? trim((string) $data['nomor_surat']) : null,
            'lampiran' => filled($data['lampiran'] ?? null) ? trim((string) $data['lampiran']) : '-',
            'tanggal_surat' => $data['tanggal_surat'] ?? null,
            'perihal' => $data['perihal'] ?? null,
            'kepada' => $data['kepada'] ?? null,
            'isi_surat' => $data['isi_surat'] ?? null,
            'jenis_kegiatan' => $data['jenis_kegiatan'] ?? null,
            'nama_mahasiswa' => $data['nama_mahasiswa'] ?? null,
            'npm' => $data['npm'] ?? null,
            'angkatan' => $data['angkatan'] ?? null,
            'judul_skripsi' => $data['judul_skripsi'] ?? null,
            'tanggal_kegiatan' => $data['tanggal_kegiatan'] ?? null,
            'waktu_kegiatan' => $data['waktu_kegiatan'] ?? null,
            'tempat_kegiatan' => $data['tempat_kegiatan'] ?? null,
            'penerima_dosen' => $data['penerima_dosen'] ?? null,
            'alamat_kop' => $data['alamat_kop'] ?? null,
            'penandatangan_nama' => trim($data['penandatangan_nama']),
            'penandatangan_nip' => $data['penandatangan_nip'] ?? null,
            'penandatangan_jabatan' => trim($data['penandatangan_jabatan']),
            'kota_terbit' => trim($data['kota_terbit']),
            'catatan' => $data['catatan'] ?? null,
        ];

        if (! empty($data['id'])) {
            $surat = AdministrasiSurat::findOrFail($data['id']);
            $surat->update($attributes);

            return response()->json(['surat' => self::serializeSurat($surat->fresh())]);
        }

        $surat = AdministrasiSurat::create($attributes);

        return response()->json(['surat' => self::serializeSurat($surat)], 201);
    }

    public function exportLetterDocx(Request $request, AdministrasiDocxBuilder $docxBuilder): BinaryFileResponse
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'filename' => ['nullable', 'string', 'max:150'],
            'pages' => ['required', 'array', 'min:1', 'max:40'],
            'pages.*.blocks' => ['required', 'array', 'min:1'],
        ]);

        $rawName = pathinfo((string) ($data['filename'] ?? 'Surat_Prodi_Teknik_Sipil'), PATHINFO_FILENAME);
        $safeBase = preg_replace('/[^A-Za-z0-9._-]+/', '_', trim($rawName)) ?: 'Surat_Prodi_Teknik_Sipil';
        $safeBase = trim($safeBase, '._-') ?: 'Surat_Prodi_Teknik_Sipil';
        $downloadName = $safeBase . '.docx';

        $kopPath = public_path('images/kop-surat-unsil.png');
        $docxPath = $docxBuilder->build($data['pages'], is_file($kopPath) ? $kopPath : null);

        return response()
            ->download(
                $docxPath,
                $downloadName,
                [
                    'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                ]
            )
            ->deleteFileAfterSend(true);
    }

    public function showArsip(string $section): Response
    {
        $sections = [
            'masuk-keluar' => [
                'title' => 'Surat Masuk & Keluar',
                'subtitle' => 'Rekapitulasi arsip Surat Masuk dan Surat Keluar Program Studi S-1 Teknik Sipil Universitas Siliwangi.',
                'meta_description' => 'Daftar Surat Masuk dan Surat Keluar Program Studi S-1 Teknik Sipil Universitas Siliwangi.',
                'categories' => [ArsipSurat::KATEGORI_MASUK, ArsipSurat::KATEGORI_KELUAR],
            ],
            'tugas' => [
                'title' => 'Surat Tugas',
                'subtitle' => 'Arsip penerbitan Surat Tugas kegiatan akademik, akreditasi, dan penugasan Program Studi S-1 Teknik Sipil UNSIL.',
                'meta_description' => 'Daftar Surat Tugas Program Studi S-1 Teknik Sipil Universitas Siliwangi.',
                'categories' => [ArsipSurat::KATEGORI_TUGAS],
            ],
            'keputusan' => [
                'title' => 'Surat Keputusan',
                'subtitle' => 'Arsip Surat Keputusan (SK) tim penyusun dan kegiatan strategis Program Studi S-1 Teknik Sipil UNSIL.',
                'meta_description' => 'Daftar Surat Keputusan Program Studi S-1 Teknik Sipil Universitas Siliwangi.',
                'categories' => [ArsipSurat::KATEGORI_KEPUTUSAN],
            ],
        ];

        abort_unless(isset($sections[$section]), 404);

        $config = $sections[$section];

        $records = ArsipSurat::published()
            ->whereIn('kategori', $config['categories'])
            ->orderByDesc('tahun')
            ->orderBy('nomor_urut')
            ->orderBy('id')
            ->get();

        $masukSurats = $records->where('kategori', ArsipSurat::KATEGORI_MASUK)->values();
        $keluarSurats = $records->where('kategori', ArsipSurat::KATEGORI_KELUAR)->values();
        $dokumenSurats = $section === 'masuk-keluar' ? collect() : $records->values();

        return response()->view('pages.administrasi-arsip', [
            'section' => $section,
            'pageTitle' => $config['title'],
            'pageSubtitle' => $config['subtitle'],
            'metaDescription' => $config['meta_description'],
            'records' => $records,
            'masukSurats' => $masukSurats,
            'keluarSurats' => $keluarSurats,
            'dokumenSurats' => $dokumenSurats,
        ]);
    }

    private function authorizeAdmin(Request $request): void
    {
        abort_unless(Auth::guard('web')->check() && (bool) Auth::guard('web')->user()?->isAdmin(), 403);
    }

    /**
     * @return array<string, mixed>
     */
    private static function serializeSurat(AdministrasiSurat $s): array
    {
        return [
            'id' => (int) $s->id,
            'jenis' => $s->jenis,
            'skripsi_monitoring_id' => $s->skripsi_monitoring_id,
            'nomor_surat' => (string) ($s->nomor_surat ?? ''),
            'lampiran' => (string) ($s->lampiran ?? '-'),
            'tanggal_surat' => $s->tanggal_surat?->format('Y-m-d') ?? '',
            'perihal' => (string) ($s->perihal ?? ''),
            'kepada' => (string) ($s->kepada ?? ''),
            'isi_surat' => (string) ($s->isi_surat ?? ''),
            'jenis_kegiatan' => (string) ($s->jenis_kegiatan ?? 'Seminar Proposal'),
            'nama_mahasiswa' => (string) ($s->nama_mahasiswa ?? ''),
            'npm' => (string) ($s->npm ?? ''),
            'angkatan' => (string) ($s->angkatan ?? ''),
            'judul_skripsi' => (string) ($s->judul_skripsi ?? ''),
            'tanggal_kegiatan' => $s->tanggal_kegiatan?->format('Y-m-d') ?? '',
            'waktu_kegiatan' => (string) ($s->waktu_kegiatan ?? ''),
            'tempat_kegiatan' => (string) ($s->tempat_kegiatan ?? ''),
            'penerima_dosen' => $s->resolvedRecipients(),
            'alamat_kop' => (string) ($s->alamat_kop ?? ''),
            'penandatangan_nama' => (string) ($s->penandatangan_nama ?: SiteSetting::current()->resolvedAdministrasiSignerName()),
            'penandatangan_nip' => (string) ($s->penandatangan_nip ?? ''),
            'penandatangan_jabatan' => (string) ($s->penandatangan_jabatan ?: 'Ketua Program Studi Teknik Sipil'),
            'kota_terbit' => (string) ($s->kota_terbit ?: 'Tasikmalaya'),
            'catatan' => (string) ($s->catatan ?? ''),
        ];
    }
}
