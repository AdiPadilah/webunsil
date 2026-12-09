<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use App\Models\Concerns\ResolvesPublicImage;
use App\Models\SiteSetting;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SiteSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        $defaults = SiteSetting::defaults();

        return $schema->components([
            Section::make('Angka Statistik Beranda')
                ->description('Angka ini tampil di pita statistik halaman Beranda dan dapat diperbarui setiap semester/tahun.')
                ->schema([
                    TextInput::make('mahasiswa_aktif')
                        ->label('Mahasiswa Aktif')
                        ->numeric()
                        ->minValue(0)
                        ->default($defaults['mahasiswa_aktif'])
                        ->required(),
                    TextInput::make('total_lulusan')
                        ->label('Total Kelulusan')
                        ->numeric()
                        ->minValue(0)
                        ->default($defaults['total_lulusan'])
                        ->required(),
                    TextInput::make('prestasi_mahasiswa')
                        ->label('Prestasi & Aktivitas Mahasiswa')
                        ->numeric()
                        ->minValue(0)
                        ->default($defaults['prestasi_mahasiswa'])
                        ->required(),
                    TextInput::make('aktivitas_dosen')
                        ->label('Aktivitas Riset & PkM Dosen')
                        ->numeric()
                        ->minValue(0)
                        ->default($defaults['aktivitas_dosen'])
                        ->required(),
                ])
                ->columns(2),

            Section::make('Ketua Program Studi & Sambutan')
                ->description('Identitas pimpinan, foto, dan teks sambutan di Beranda serta halaman Tentang Kami.')
                ->schema([
                    SiteSetting::configureFileUpload(
                        FileUpload::make('kaprodi_foto')
                            ->label('Foto Ketua Program Studi')
                            ->image()
                            ->imageEditor()
                            ->columnSpanFull(),
                        'settings'
                    ),
                    TextInput::make('kaprodi_nama')
                        ->label('Nama Lengkap & Gelar')
                        ->default($defaults['kaprodi_nama'])
                        ->required(),
                    TextInput::make('kaprodi_jabatan')
                        ->label('Jabatan')
                        ->default($defaults['kaprodi_jabatan'])
                        ->required(),
                    Textarea::make('kaprodi_sambutan')
                        ->label('Isi Teks Sambutan')
                        ->rows(7)
                        ->default($defaults['kaprodi_sambutan'])
                        ->helperText('Pisahkan antar-paragraf dengan satu baris kosong.')
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Status Akreditasi & Kontak Resmi')
                ->description('Data akreditasi pada lencana Hero, pop-up Akreditasi, dan informasi kontak di Beranda.')
                ->schema([
                    TextInput::make('akreditasi_peringkat')
                        ->label('Peringkat Akreditasi')
                        ->default($defaults['akreditasi_peringkat'])
                        ->required(),
                    TextInput::make('akreditasi_lembaga')
                        ->label('Lembaga Akreditasi')
                        ->default($defaults['akreditasi_lembaga'])
                        ->required(),
                    TextInput::make('akreditasi_sk')
                        ->label('Nomor Keputusan SK')
                        ->default($defaults['akreditasi_sk'])
                        ->required(),
                    TextInput::make('akreditasi_berlaku')
                        ->label('Masa Berlaku Akreditasi')
                        ->default($defaults['akreditasi_berlaku'])
                        ->required(),
                    TextInput::make('kontak_email')
                        ->label('Email Resmi Prodi')
                        ->email()
                        ->default($defaults['kontak_email'])
                        ->required(),
                    TextInput::make('jam_layanan')
                        ->label('Jam Layanan Akademik')
                        ->default($defaults['jam_layanan'])
                        ->required(),
                ])
                ->columns(2),

            Section::make('Portal Layanan, Sosial & Alumni')
                ->schema([
                    TextInput::make('layanan_portal_url')
                        ->label('Tautan Portal Tugas Akhir')
                        ->url()
                        ->default($defaults['layanan_portal_url'])
                        ->required(),
                    TextInput::make('instagram_url')
                        ->label('Tautan Instagram Resmi Prodi')
                        ->url()
                        ->default($defaults['instagram_url'])
                        ->required(),
                    TextInput::make('alumni_tracer_url')
                        ->label('Tautan Tracer Study Alumni (Opsional)')
                        ->url()
                        ->nullable()
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Visi & Misi Program Studi')
                ->description('Konten halaman Visi & Misi (/visi-misi).')
                ->collapsed()
                ->schema([
                    Textarea::make('visi_teks')
                        ->label('Rumusan Visi Program Studi')
                        ->rows(3)
                        ->default($defaults['visi_teks'])
                        ->columnSpanFull(),
                    Textarea::make('visi_deskripsi')
                        ->label('Penjelasan Singkat Visi')
                        ->rows(3)
                        ->default($defaults['visi_deskripsi'])
                        ->columnSpanFull(),
                    Repeater::make('misi_items')
                        ->label('Butir Misi Program Studi')
                        ->schema([
                            TextInput::make('judul')
                                ->label('Judul Butir Misi')
                                ->required(),
                            Textarea::make('deskripsi')
                                ->label('Uraian Misi')
                                ->rows(2)
                                ->required(),
                        ])
                        ->default($defaults['misi_items'])
                        ->collapsible()
                        ->itemLabel(fn (array $state): string => (string) ($state['judul'] ?? 'Butir Misi'))
                        ->addActionLabel('Tambah Butir Misi')
                        ->columnSpanFull(),
                ]),

            Section::make('Sejarah Program Studi')
                ->description('Statistik ringkas, narasi sejarah, foto arsip, dan linimasa pada halaman Sejarah (/sejarah).')
                ->collapsed()
                ->schema([
                    SiteSetting::configureFileUpload(
                        FileUpload::make('sejarah_foto')
                            ->label('Foto Arsip Historis')
                            ->image()
                            ->imageEditor()
                            ->columnSpanFull(),
                        'settings'
                    ),
                    Textarea::make('sejarah_kutipan')
                        ->label('Kutipan Dasar Hukum / SK Pendirian')
                        ->rows(3)
                        ->default($defaults['sejarah_kutipan'])
                        ->columnSpanFull(),
                    Textarea::make('sejarah_narasi')
                        ->label('Narasi Sejarah Program Studi')
                        ->rows(8)
                        ->default($defaults['sejarah_narasi'])
                        ->helperText('Pisahkan antar-paragraf dengan satu baris kosong.')
                        ->columnSpanFull(),
                    Repeater::make('sejarah_stats')
                        ->label('Kartu Ringkasan Angka Sejarah (4 Kartu Atas)')
                        ->schema([
                            TextInput::make('label')
                                ->label('Label')
                                ->required(),
                            TextInput::make('nilai')
                                ->label('Angka / Tahun')
                                ->required(),
                            TextInput::make('keterangan')
                                ->label('Keterangan Bawah')
                                ->required(),
                        ])
                        ->columns(3)
                        ->default($defaults['sejarah_stats'])
                        ->collapsible()
                        ->collapsed()
                        ->itemLabel(fn (array $state): string => trim((string) (($state['nilai'] ?? '') . ' — ' . ($state['label'] ?? 'Statistik'))))
                        ->addActionLabel('Tambah Statistik Sejarah')
                        ->columnSpanFull(),
                    Repeater::make('sejarah_tonggak')
                        ->label('Garis Waktu / Tonggak Sejarah (1984 — Kini)')
                        ->schema([
                            TextInput::make('periode')
                                ->label('Periode / Tanggal')
                                ->required(),
                            TextInput::make('fase')
                                ->label('Label Fase')
                                ->required(),
                            TextInput::make('judul')
                                ->label('Judul Tonggak')
                                ->required(),
                            Select::make('ikon')
                                ->label('Ikon')
                                ->options([
                                    'fa-solid fa-flag' => 'Bendera (Perintisan)',
                                    'fa-solid fa-flask' => 'Lab / Riset',
                                    'fa-solid fa-award' => 'Penghargaan / Akreditasi',
                                    'fa-solid fa-star' => 'Bintang (Tonggak Utama)',
                                    'fa-solid fa-building' => 'Gedung / Kampus',
                                    'fa-solid fa-graduation-cap' => 'Wisuda / Kurikulum',
                                ])
                                ->default('fa-solid fa-flag'),
                            Select::make('gaya')
                                ->label('Tema Kartu')
                                ->options([
                                    'navy' => 'Navy Gelap (Perintisan)',
                                    'blue' => 'Biru Cerah',
                                    'emerald' => 'Hijau Emerald',
                                    'amber' => 'Emas Highlight (PTN)',
                                    'indigo' => 'Biru Indigo',
                                    'gold' => 'Putih Aksen Emas (Visi 2030)',
                                ])
                                ->default('blue'),
                            Textarea::make('deskripsi')
                                ->label('Deskripsi Singkat')
                                ->rows(2)
                                ->required()
                                ->columnSpanFull(),
                        ])
                        ->columns(3)
                        ->default($defaults['sejarah_tonggak'])
                        ->collapsible()
                        ->collapsed()
                        ->itemLabel(fn (array $state): string => trim((string) (($state['periode'] ?? '') . ' • ' . ($state['judul'] ?? 'Tonggak'))))
                        ->addActionLabel('Tambah Tonggak Sejarah')
                        ->columnSpanFull(),
                ]),

            Section::make('Hero & Kartu Highlight Beranda')
                ->description('Mengatur banner atas, 3 kartu Program Studi, dan 3 kartu Kegiatan Mahasiswa di halaman Beranda (/).')
                ->collapsed()
                ->schema([
                    SiteSetting::configureFileUpload(
                        FileUpload::make('hero_foto')
                            ->label('Foto Latar Hero Beranda')
                            ->image()
                            ->imageEditor()
                            ->columnSpanFull(),
                        'settings'
                    ),
                    TextInput::make('hero_judul')
                        ->label('Judul Utama Baris 1')
                        ->default($defaults['hero_judul'])
                        ->required(),
                    TextInput::make('hero_judul_sorotan')
                        ->label('Judul Utama Sorotan Emas')
                        ->default($defaults['hero_judul_sorotan'])
                        ->required(),
                    TextInput::make('hero_subjudul')
                        ->label('Subjudul Fakultas / Universitas')
                        ->default($defaults['hero_subjudul'])
                        ->required()
                        ->columnSpanFull(),
                    Textarea::make('hero_deskripsi')
                        ->label('Deskripsi Hero Beranda')
                        ->rows(3)
                        ->default($defaults['hero_deskripsi'])
                        ->required()
                        ->columnSpanFull(),
                    Repeater::make('home_prodi_cards')
                        ->label('Kartu Sorotan Program Studi (Beranda)')
                        ->schema([
                            TextInput::make('judul')
                                ->label('Judul Kartu')
                                ->required(),
                            TextInput::make('tautan_url')
                                ->label('URL Tujuan')
                                ->default('/kurikulum')
                                ->required(),
                            Textarea::make('deskripsi')
                                ->label('Deskripsi Singkat')
                                ->rows(2)
                                ->required()
                                ->columnSpanFull(),
                            SiteSetting::configureFileUpload(
                                FileUpload::make('foto')
                                    ->label('Foto Kartu')
                                    ->image()
                                    ->imageEditor()
                                    ->columnSpanFull(),
                                'settings'
                            ),
                        ])
                        ->columns(2)
                        ->defaultItems(0)
                        ->collapsible()
                        ->collapsed()
                        ->itemLabel(fn (array $state): string => (string) ($state['judul'] ?? 'Kartu Prodi'))
                        ->addActionLabel('Tambah Kartu Prodi')
                        ->columnSpanFull(),
                    Repeater::make('home_kegiatan_cards')
                        ->label('Kartu Kegiatan Mahasiswa (Beranda)')
                        ->schema([
                            TextInput::make('judul')
                                ->label('Judul Kegiatan')
                                ->required(),
                            TextInput::make('tanggal')
                                ->label('Tanggal Singkat (Opsional)')
                                ->placeholder('Contoh: 12 Oktober 2026'),
                            TextInput::make('tautan_url')
                                ->label('URL Tujuan')
                                ->default('/himpunan-mahasiswa')
                                ->required()
                                ->columnSpanFull(),
                            Textarea::make('deskripsi')
                                ->label('Deskripsi Singkat')
                                ->rows(2)
                                ->required()
                                ->columnSpanFull(),
                            SiteSetting::configureFileUpload(
                                FileUpload::make('foto')
                                    ->label('Foto Kegiatan')
                                    ->image()
                                    ->imageEditor()
                                    ->columnSpanFull(),
                                'settings'
                            ),
                        ])
                        ->columns(2)
                        ->defaultItems(0)
                        ->collapsible()
                        ->collapsed()
                        ->itemLabel(fn (array $state): string => (string) ($state['judul'] ?? 'Kegiatan Mahasiswa'))
                        ->addActionLabel('Tambah Kartu Kegiatan')
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Lokasi Kampus & Footer Global')
                ->description('Informasi alamat Kampus 2 Mugarsari, tautan Google Maps, transportasi, dan deskripsi Footer seluruh halaman.')
                ->collapsed()
                ->schema([
                    TextInput::make('lokasi_judul')
                        ->label('Judul Lokasi Kampus')
                        ->default($defaults['lokasi_judul'])
                        ->required(),
                    TextInput::make('lokasi_subjudul')
                        ->label('Subjudul Kota / Provinsi')
                        ->default($defaults['lokasi_subjudul'])
                        ->required(),
                    Textarea::make('lokasi_alamat')
                        ->label('Alamat Lengkap Lokasi Kampus')
                        ->rows(2)
                        ->default($defaults['lokasi_alamat'])
                        ->required()
                        ->columnSpanFull(),
                    TextInput::make('lokasi_maps_url')
                        ->label('Tautan Tombol Google Maps')
                        ->url()
                        ->default($defaults['lokasi_maps_url'])
                        ->required()
                        ->columnSpanFull(),
                    Textarea::make('lokasi_maps_embed')
                        ->label('URL Iframe Embed Google Maps')
                        ->rows(2)
                        ->default($defaults['lokasi_maps_embed'])
                        ->required()
                        ->columnSpanFull(),
                    Repeater::make('lokasi_transportasi')
                        ->label('Daftar Akses Transportasi')
                        ->schema([
                            TextInput::make('poin')
                                ->label('Keterangan Akses')
                                ->required(),
                        ])
                        ->default($defaults['lokasi_transportasi'])
                        ->collapsible()
                        ->collapsed()
                        ->itemLabel(fn (array $state): string => (string) ($state['poin'] ?? 'Akses Transportasi'))
                        ->addActionLabel('Tambah Poin Transportasi')
                        ->columnSpanFull(),
                    Textarea::make('footer_deskripsi')
                        ->label('Deskripsi Singkat Prodi di Footer')
                        ->rows(2)
                        ->default($defaults['footer_deskripsi'])
                        ->required()
                        ->columnSpanFull(),
                    TextInput::make('footer_alamat')
                        ->label('Alamat Ringkas di Footer')
                        ->default($defaults['footer_alamat'])
                        ->required()
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Halaman Tentang Kami & Akademik')
                ->description('Kartu penghubung Sejarah/Dosen di /tentang-kami serta menu dan 5 Bidang Keahlian di /akademik.')
                ->collapsed()
                ->schema([
                    SiteSetting::configureFileUpload(
                        FileUpload::make('tentang_sejarah_foto')
                            ->label('Foto Kartu Sejarah (/tentang-kami)')
                            ->image()
                            ->imageEditor(),
                        'settings'
                    ),
                    SiteSetting::configureFileUpload(
                        FileUpload::make('tentang_dosen_foto')
                            ->label('Foto Kartu Dosen (/tentang-kami)')
                            ->image()
                            ->imageEditor(),
                        'settings'
                    ),
                    Repeater::make('akademik_menu_cards')
                        ->label('Kartu Menu Utama Akademik (/akademik)')
                        ->schema([
                            TextInput::make('judul')
                                ->label('Judul Kartu')
                                ->required(),
                            TextInput::make('tautan_url')
                                ->label('URL Tujuan')
                                ->required(),
                            SiteSetting::configureFileUpload(
                                FileUpload::make('foto')
                                    ->label('Foto Kartu')
                                    ->image()
                                    ->imageEditor()
                                    ->columnSpanFull(),
                                'settings'
                            ),
                        ])
                        ->columns(2)
                        ->defaultItems(0)
                        ->collapsible()
                        ->collapsed()
                        ->itemLabel(fn (array $state): string => (string) ($state['judul'] ?? 'Menu Akademik'))
                        ->addActionLabel('Tambah Menu Akademik')
                        ->columnSpanFull(),
                    Textarea::make('akademik_bidang_intro')
                        ->label('Pengantar 5 Bidang Keahlian (/akademik)')
                        ->rows(2)
                        ->default($defaults['akademik_bidang_intro'])
                        ->required()
                        ->columnSpanFull(),
                    Repeater::make('akademik_bidang_cards')
                        ->label('Kartu Bidang Keahlian (/akademik)')
                        ->schema([
                            TextInput::make('judul')
                                ->label('Nama Bidang Keahlian')
                                ->required(),
                            Select::make('hover_color')
                                ->label('Warna Sorotan Judul')
                                ->options([
                                    'amber' => 'Emas / Amber',
                                    'cyan' => 'Biru Cyan',
                                    'emerald' => 'Hijau Emerald',
                                ])
                                ->default('amber'),
                            SiteSetting::configureFileUpload(
                                FileUpload::make('foto')
                                    ->label('Foto Latar Bidang')
                                    ->image()
                                    ->imageEditor()
                                    ->columnSpanFull(),
                                'settings'
                            ),
                        ])
                        ->columns(2)
                        ->defaultItems(0)
                        ->collapsible()
                        ->collapsed()
                        ->itemLabel(fn (array $state): string => (string) ($state['judul'] ?? 'Bidang Keahlian'))
                        ->addActionLabel('Tambah Bidang Keahlian')
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Halaman Fasilitas (Deskripsi Kartu)')
                ->description('Judul dan deskripsi 10 kartu pada halaman /fasilitas. Foto cover tetap sinkron otomatis dari menu Galeri Fasilitas.')
                ->collapsed()
                ->schema([
                    Repeater::make('fasilitas_items')
                        ->label('Daftar Kartu Fasilitas')
                        ->schema([
                            TextInput::make('judul')
                                ->label('Nama Fasilitas')
                                ->required(),
                            TextInput::make('tautan_label')
                                ->label('Teks Tautan')
                                ->required(),
                            Textarea::make('deskripsi')
                                ->label('Deskripsi Fasilitas')
                                ->rows(2)
                                ->required()
                                ->columnSpanFull(),
                        ])
                        ->columns(2)
                        ->default($defaults['fasilitas_items'])
                        ->collapsible()
                        ->collapsed()
                        ->itemLabel(fn (array $state): string => (string) ($state['judul'] ?? 'Fasilitas'))
                        ->addActionLabel('Tambah Kartu Fasilitas')
                        ->columnSpanFull(),
                ]),

            Section::make('Halaman Riset & Kolaborasi (/riset)')
                ->description('Foto sampul, kartu jejaring kerja sama industri, fokus penelitian dosen, dan poin pengabdian masyarakat.')
                ->collapsed()
                ->schema([
                    SiteSetting::configureFileUpload(
                        FileUpload::make('riset_kolaborasi_foto')
                            ->label('Foto Jejaring Kerja Sama')
                            ->image()
                            ->imageEditor()
                            ->columnSpanFull(),
                        'settings'
                    ),
                    TextInput::make('riset_kolaborasi_judul')
                        ->label('Judul Foto Jejaring')
                        ->default($defaults['riset_kolaborasi_judul'])
                        ->required(),
                    TextInput::make('riset_kolaborasi_deskripsi')
                        ->label('Keterangan Foto Jejaring')
                        ->default($defaults['riset_kolaborasi_deskripsi'])
                        ->required(),
                    Repeater::make('riset_kolaborasi_cards')
                        ->label('Kartu Mitra Industri / Pemerintah / Profesi')
                        ->schema([
                            TextInput::make('judul')
                                ->label('Judul Mitra')
                                ->required(),
                            Select::make('warna')
                                ->label('Warna Ikon')
                                ->options([
                                    'blue' => 'Biru',
                                    'amber' => 'Emas',
                                    'emerald' => 'Hijau',
                                ])
                                ->default('blue'),
                            Textarea::make('deskripsi')
                                ->label('Deskripsi Kolaborasi')
                                ->rows(2)
                                ->required()
                                ->columnSpanFull(),
                        ])
                        ->columns(2)
                        ->default($defaults['riset_kolaborasi_cards'])
                        ->collapsible()
                        ->collapsed()
                        ->itemLabel(fn (array $state): string => (string) ($state['judul'] ?? 'Mitra'))
                        ->columnSpanFull(),
                    SiteSetting::configureFileUpload(
                        FileUpload::make('riset_penelitian_foto')
                            ->label('Foto Fokus Penelitian')
                            ->image()
                            ->imageEditor(),
                        'settings'
                    ),
                    SiteSetting::configureFileUpload(
                        FileUpload::make('riset_pkm_foto')
                            ->label('Foto Pengabdian Masyarakat (PKM)')
                            ->image()
                            ->imageEditor(),
                        'settings'
                    ),
                    Repeater::make('riset_penelitian_poin')
                        ->label('Poin Fokus Penelitian Dosen')
                        ->schema([
                            Textarea::make('poin')
                                ->label('Topik Riset')
                                ->rows(2)
                                ->required(),
                        ])
                        ->default($defaults['riset_penelitian_poin'])
                        ->collapsible()
                        ->collapsed()
                        ->itemLabel(fn (array $state): string => (string) ($state['poin'] ?? 'Poin Riset'))
                        ->columnSpanFull(),
                    Repeater::make('riset_pkm_poin')
                        ->label('Poin Pengabdian Masyarakat (PKM)')
                        ->schema([
                            Textarea::make('poin')
                                ->label('Program Pengabdian')
                                ->rows(2)
                                ->required(),
                        ])
                        ->default($defaults['riset_pkm_poin'])
                        ->collapsible()
                        ->collapsed()
                        ->itemLabel(fn (array $state): string => (string) ($state['poin'] ?? 'Poin PKM'))
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Halaman Mahasiswa & Ikatan Alumni (/mahasiswa-alumni & /ikatan-alumni)')
                ->description('Narasi penghubung organisasi mahasiswa & alumni serta blok profil pembuka IKATSI UNSIL.')
                ->collapsed()
                ->schema([
                    Textarea::make('mahasiswa_alumni_hms_deskripsi')
                        ->label('Deskripsi HMS (/mahasiswa-alumni)')
                        ->rows(3)
                        ->default($defaults['mahasiswa_alumni_hms_deskripsi']),
                    Textarea::make('mahasiswa_alumni_hms_sorotan')
                        ->label('Sorotan Prestasi HMS (/mahasiswa-alumni)')
                        ->rows(2)
                        ->default($defaults['mahasiswa_alumni_hms_sorotan']),
                    Textarea::make('mahasiswa_alumni_alumni_deskripsi')
                        ->label('Deskripsi Alumni (/mahasiswa-alumni)')
                        ->rows(3)
                        ->default($defaults['mahasiswa_alumni_alumni_deskripsi']),
                    Textarea::make('mahasiswa_alumni_alumni_sorotan')
                        ->label('Sorotan Tracer & Rekrutmen (/mahasiswa-alumni)')
                        ->rows(2)
                        ->default($defaults['mahasiswa_alumni_alumni_sorotan']),
                    SiteSetting::configureFileUpload(
                        FileUpload::make('alumni_foto')
                            ->label('Foto Utama IKATSI (/ikatan-alumni)')
                            ->image()
                            ->imageEditor()
                            ->columnSpanFull(),
                        'settings'
                    ),
                    TextInput::make('alumni_label')
                        ->label('Label Atas (/ikatan-alumni)')
                        ->default($defaults['alumni_label']),
                    TextInput::make('alumni_judul')
                        ->label('Judul Profil IKATSI (/ikatan-alumni)')
                        ->default($defaults['alumni_judul']),
                    Textarea::make('alumni_deskripsi')
                        ->label('Narasi Profil IKATSI (/ikatan-alumni)')
                        ->rows(4)
                        ->default($defaults['alumni_deskripsi'])
                        ->helperText('Pisahkan antar-paragraf dengan satu baris kosong.')
                        ->columnSpanFull(),
                    TextInput::make('alumni_berita_url')
                        ->label('Tautan Tombol Berita Wisudawan')
                        ->default($defaults['alumni_berita_url'])
                        ->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }
}
