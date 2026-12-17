@php
    use App\Filament\Pages\KelolaKurikulum;
    use App\Filament\Resources\Agendas\AgendaResource;
    use App\Filament\Resources\DokumentasiKerjaPraktiks\DokumentasiKerjaPraktikResource;
    use App\Filament\Resources\FacilityPhotos\FacilityPhotoResource;
    use App\Filament\Resources\HmsActivities\HmsActivityResource;
    use App\Filament\Resources\KemahasiswaanItems\KemahasiswaanResource;
    use App\Filament\Resources\KerjaPraktiks\KerjaPraktikResource;
    use App\Filament\Resources\KurikulumItems\KurikulumItemResource;
    use App\Filament\Resources\Laboratoriums\LaboratoriumResource;
    use App\Filament\Resources\Mitras\MitraResource;
    use App\Filament\Resources\AdministrasiSurats\AdministrasiSuratResource;
    use App\Filament\Resources\ArsipSurats\ArsipSuratResource;
    use App\Filament\Resources\CantileverItems\CantileverItemResource;
    use App\Filament\Resources\PesertaKerjaPraktiks\PesertaKerjaPraktikResource;
    use App\Filament\Resources\ProsesPublikasis\ProsesPublikasiResource;
    use App\Filament\Resources\SiteSettings\SiteSettingResource;
    use App\Filament\Resources\SkripsiMonitorings\SkripsiMonitoringResource;
    use App\Filament\Resources\TenagaKependidikans\TenagaKependidikanResource;
    use App\Filament\Resources\Users\UserResource;
    use Filament\Support\Icons\Heroicon;

    $shortcuts = [
        [
            'label' => 'Tambah Penelitian',
            'sub' => 'Jurnal & Prosiding',
            'href' => route('filament.admin.resources.penelitians.create'),
            'icon' => Heroicon::OutlinedBeaker,
            'bg' => 'linear-gradient(145deg, #e0f2fe 0%, #bae6fd 100%)',
            'color' => '#0284c7',
        ],
        [
            'label' => 'Tambah Pengabdian',
            'sub' => 'Program PkM Dosen',
            'href' => route('filament.admin.resources.pengabdians.create'),
            'icon' => Heroicon::OutlinedHandRaised,
            'bg' => 'linear-gradient(145deg, #dcfce7 0%, #bbf7d0 100%)',
            'color' => '#059669',
        ],
        [
            'label' => 'Tulis Berita',
            'sub' => 'Artikel & Pengumuman',
            'href' => route('filament.admin.resources.articles.create'),
            'icon' => Heroicon::OutlinedNewspaper,
            'bg' => 'linear-gradient(145deg, #dbeafe 0%, #bfdbfe 100%)',
            'color' => '#0070ba',
        ],
        [
            'label' => 'Tambah Jadwal Sidang',
            'sub' => 'Sempro, Semhas & Akhir',
            'href' => route('filament.admin.resources.defense-schedules.create'),
            'icon' => Heroicon::OutlinedCalendarDays,
            'bg' => 'linear-gradient(145deg, #ede9fe 0%, #ddd6fe 100%)',
            'color' => '#6d28d9',
        ],
        [
            'label' => 'Tambah Buku',
            'sub' => 'Buku Referensi & Monograf',
            'href' => route('filament.admin.resources.bukus.create'),
            'icon' => Heroicon::OutlinedBookOpen,
            'bg' => 'linear-gradient(145deg, #fef3c7 0%, #fde68a 100%)',
            'color' => '#b45309',
        ],
        [
            'label' => 'Tambah Prestasi',
            'sub' => 'Kejuaraan Mahasiswa',
            'href' => route('filament.admin.resources.prestasis.create'),
            'icon' => Heroicon::OutlinedTrophy,
            'bg' => 'linear-gradient(145deg, #e0e7ff 0%, #c7d2fe 100%)',
            'color' => '#4338ca',
        ],
        [
            'label' => 'Direktori Dosen',
            'sub' => 'Profil & CV Pengajar',
            'href' => route('filament.admin.resources.dosens.index'),
            'icon' => Heroicon::OutlinedAcademicCap,
            'bg' => 'linear-gradient(145deg, #cffafe 0%, #a5f3fc 100%)',
            'color' => '#0e7490',
        ],
        [
            'label' => 'Tenaga Kependidikan',
            'sub' => 'Staf & Laboran Prodi',
            'href' => TenagaKependidikanResource::getUrl(),
            'icon' => Heroicon::OutlinedUsers,
            'bg' => 'linear-gradient(145deg, #f3e8ff 0%, #e9d5ff 100%)',
            'color' => '#7e22ce',
        ],
        [
            'label' => 'Galeri Fasilitas',
            'sub' => 'Kantin, Seminar, Sidang & Lab',
            'href' => FacilityPhotoResource::getUrl(),
            'icon' => Heroicon::OutlinedPhoto,
            'bg' => 'linear-gradient(145deg, #ffe4e6 0%, #fecdd3 100%)',
            'color' => '#be123c',
        ],
        [
            'label' => 'Panduan KP, Skripsi & Publikasi',
            'sub' => 'KP, Skripsi & Jalur Publikasi',
            'href' => KerjaPraktikResource::getUrl(),
            'icon' => Heroicon::OutlinedBriefcase,
            'bg' => 'linear-gradient(145deg, #fef9c3 0%, #fef08a 100%)',
            'color' => '#a16207',
        ],
        [
            'label' => 'Peserta Kerja Praktik',
            'sub' => 'Daftar Mahasiswa & DPL',
            'href' => PesertaKerjaPraktikResource::getUrl(),
            'icon' => Heroicon::OutlinedClipboardDocumentList,
            'bg' => 'linear-gradient(145deg, #e0f2fe 0%, #bae6fd 100%)',
            'color' => '#0369a1',
        ],
        [
            'label' => 'Dokumentasi Kerja Praktik',
            'sub' => 'Foto & Video Kegiatan KP',
            'href' => DokumentasiKerjaPraktikResource::getUrl(),
            'icon' => Heroicon::OutlinedPhoto,
            'bg' => 'linear-gradient(145deg, #d1fae5 0%, #a7f3d0 100%)',
            'color' => '#047857',
        ],
        [
            'label' => 'Informasi Proses Publikasi',
            'sub' => 'Artikel, Pembimbing & Status',
            'href' => ProsesPublikasiResource::getUrl(),
            'icon' => Heroicon::OutlinedDocumentCheck,
            'bg' => 'linear-gradient(145deg, #dbeafe 0%, #bfdbfe 100%)',
            'color' => '#1d4ed8',
        ],
        [
            'label' => 'Agenda Kegiatan',
            'sub' => 'Sidebar Agenda Berita',
            'href' => AgendaResource::getUrl(),
            'icon' => Heroicon::OutlinedCalendar,
            'bg' => 'linear-gradient(145deg, #ffedd5 0%, #fed7aa 100%)',
            'color' => '#c2410c',
        ],
        [
            'label' => 'Mitra & Kolaborasi',
            'sub' => 'Industri, PUPR & Kampus',
            'href' => MitraResource::getUrl(),
            'icon' => Heroicon::OutlinedBuildingOffice2,
            'bg' => 'linear-gradient(145deg, #e0e7ff 0%, #c7d2fe 100%)',
            'color' => '#3730a3',
        ],
        [
            'label' => 'Ikatan Alumni (IKATSI)',
            'sub' => 'Program & Tracer Study',
            'href' => KemahasiswaanResource::getUrl(),
            'icon' => Heroicon::OutlinedUserGroup,
            'bg' => 'linear-gradient(145deg, #ccfbf1 0%, #99f6e4 100%)',
            'color' => '#0f766e',
        ],
        [
            'label' => 'Himpunan Mahasiswa Sipil (HMS)',
            'sub' => 'Video & Aktivitas SCIENCE',
            'href' => HmsActivityResource::getUrl(),
            'icon' => Heroicon::OutlinedMegaphone,
            'bg' => 'linear-gradient(145deg, #dbeafe 0%, #bfdbfe 100%)',
            'color' => '#1d4ed8',
        ],
        [
            'label' => 'CANTILEVER (HMS)',
            'sub' => 'Buletin & Publikasi HMS',
            'href' => CantileverItemResource::getUrl(),
            'icon' => Heroicon::OutlinedBookOpen,
            'bg' => 'linear-gradient(145deg, #fef3c7 0%, #fde68a 100%)',
            'color' => '#b45309',
        ],
        [
            'label' => 'Kurikulum & Mata Kuliah',
            'sub' => 'Profil, PEO, CPL, Kode MK & SKS',
            'href' => KelolaKurikulum::getUrl(),
            'icon' => Heroicon::OutlinedBookOpen,
            'bg' => 'linear-gradient(145deg, #dbeafe 0%, #bfdbfe 100%)',
            'color' => '#0B2A4A',
        ],
        [
            'label' => 'Kurikulum & KBK',
            'sub' => 'Bidang Keahlian Akademik',
            'href' => KurikulumItemResource::getUrl(),
            'icon' => Heroicon::OutlinedAcademicCap,
            'bg' => 'linear-gradient(145deg, #ede9fe 0%, #ddd6fe 100%)',
            'color' => '#6d28d9',
        ],
        [
            'label' => 'Monitoring Skripsi',
            'sub' => 'Mahasiswa, Dosen & Referensi',
            'href' => SkripsiMonitoringResource::getUrl(),
            'icon' => Heroicon::OutlinedClipboardDocumentList,
            'bg' => 'linear-gradient(145deg, #dbeafe 0%, #bfdbfe 100%)',
            'color' => '#1d4ed8',
        ],
        [
            'label' => 'Surat Administrasi Prodi',
            'sub' => 'Surat Umum & Undangan A4',
            'href' => AdministrasiSuratResource::getUrl(),
            'icon' => Heroicon::OutlinedDocumentCheck,
            'bg' => 'linear-gradient(145deg, #fef3c7 0%, #fde68a 100%)',
            'color' => '#b45309',
        ],
        [
            'label' => 'Arsip Surat',
            'sub' => 'Masuk, Keluar, Tugas & SK',
            'href' => ArsipSuratResource::getUrl(),
            'icon' => Heroicon::OutlinedArchiveBox,
            'bg' => 'linear-gradient(145deg, #e0f2fe 0%, #bae6fd 100%)',
            'color' => '#0284c7',
        ],
        [
            'label' => 'Laboratorium & Alat Lab',
            'sub' => 'Profil Lab & Alat Uji',
            'href' => LaboratoriumResource::getUrl(),
            'icon' => Heroicon::OutlinedWrenchScrewdriver,
            'bg' => 'linear-gradient(145deg, #e0f2fe 0%, #bae6fd 100%)',
            'color' => '#0369a1',
        ],
        [
            'label' => 'Statistik & Info Prodi',
            'sub' => 'Visi Misi, Sejarah & Portal',
            'href' => SiteSettingResource::getUrl(),
            'icon' => Heroicon::OutlinedAdjustmentsHorizontal,
            'bg' => 'linear-gradient(145deg, #f1f5f9 0%, #e2e8f0 100%)',
            'color' => '#334155',
        ],
    ];

    if (UserResource::canAccess()) {
        $shortcuts[] = [
            'label' => 'Pengguna & Role',
            'sub' => 'Verifikasi Akun Mahasiswa',
            'href' => UserResource::getUrl(),
            'icon' => Heroicon::OutlinedUserGroup,
            'bg' => 'linear-gradient(145deg, #fef3c7 0%, #fde68a 100%)',
            'color' => '#b45309',
        ];
    }
@endphp

<x-filament-widgets::widget>
    <x-filament::section
        heading="Pintasan & Panduan Singkat"
        :icon="Heroicon::OutlinedSparkles"
        icon-color="info"
    >
        <div style="display: grid; gap: 0.85rem;">
            <div class="adm-quick-grid">
                @foreach ($shortcuts as $item)
                    <a href="{{ $item['href'] }}" class="adm-quick-tile">
                        <span class="adm-quick-icon" style="background: {{ $item['bg'] }}; color: {{ $item['color'] }};">
                            {{ \Filament\Support\generate_icon_html($item['icon']) }}
                        </span>
                        <span style="min-width: 0; line-height: 1.25;">
                            <span style="display: block; font-size: 0.8125rem; font-weight: 700; color: #0b172a;">
                                {{ $item['label'] }}
                            </span>
                            <span style="display: block; font-size: 0.7rem; font-weight: 500; color: #64748b;">
                                {{ $item['sub'] }}
                            </span>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
