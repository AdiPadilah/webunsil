<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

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
                    FileUpload::make('kaprodi_foto')
                        ->label('Foto Ketua Program Studi')
                        ->image()
                        ->disk('public')
                        ->directory('settings')
                        ->imageEditor()
                        ->columnSpanFull(),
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
                        ->label('Rumusan Visi 2030')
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
                    FileUpload::make('sejarah_foto')
                        ->label('Foto Arsip Historis')
                        ->image()
                        ->disk('public')
                        ->directory('settings')
                        ->imageEditor()
                        ->columnSpanFull(),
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
        ]);
    }
}
