<?php

namespace App\Filament\Resources\TenagaKependidikans\Schemas;

use App\Models\TenagaKependidikan;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TenagaKependidikanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identitas Tenaga Kependidikan')
                ->schema([
                    TextInput::make('nama')
                        ->label('Nama Lengkap & Gelar')
                        ->required()
                        ->columnSpanFull(),
                    TextInput::make('slug')
                        ->label('Slug URL Profil (Otomatis jika dikosongkan)')
                        ->unique(ignoreRecord: true)
                        ->maxLength(255),
                    TextInput::make('nip')
                        ->label('NIP / NITK (Opsional)'),
                    TextInput::make('jabatan')
                        ->label('Jabatan / Peran')
                        ->required(),
                    Select::make('bidang')
                        ->label('Bidang Layanan')
                        ->options(TenagaKependidikan::bidangOptions())
                        ->default('administrasi')
                        ->required(),
                    TextInput::make('homebase')
                        ->label('Instansi / Unit Kerja')
                        ->placeholder('Program Studi S-1 Teknik Sipil • Fakultas Teknik Universitas Siliwangi')
                        ->columnSpanFull(),
                    TextInput::make('email')
                        ->label('Email (Opsional)')
                        ->email(),
                    TextInput::make('telepon')
                        ->label('Telepon / Ekstensi (Opsional)'),
                ])
                ->columns(2),

            Section::make('Profil, Keahlian & Riwayat CV')
                ->schema([
                    Textarea::make('biografi')
                        ->label('Biografi / Profil Singkat')
                        ->rows(3)
                        ->columnSpanFull(),
                    TagsInput::make('keahlian')
                        ->label('Keahlian & Fokus Tugas')
                        ->placeholder('Tambahkan keahlian lalu tekan Enter')
                        ->columnSpanFull(),
                    Repeater::make('pendidikan')
                        ->label('Riwayat Pendidikan Formal')
                        ->schema([
                            TextInput::make('jenjang')->label('Jenjang (S-1 / S-2 / D-3)')->required(),
                            TextInput::make('periode')->label('Tahun / Periode'),
                            TextInput::make('institusi')->label('Perguruan Tinggi')->required(),
                            TextInput::make('prodi')->label('Bidang Ilmu / Jurusan'),
                            Textarea::make('tugas_akhir')->label('Judul Skripsi / Tugas Akhir')->rows(2)->columnSpanFull(),
                            Textarea::make('pembimbing')->label('Pembimbing / Penguji')->rows(2)->columnSpanFull(),
                        ])
                        ->columns(2)
                        ->collapsible()
                        ->defaultItems(0)
                        ->columnSpanFull(),
                    Repeater::make('pengalaman_kerja')
                        ->label('Pengalaman Penelitian & Pekerjaan')
                        ->schema([
                            TextInput::make('tag')->label('Peran / Jabatan (Ketua / Anggota / Jabatan)')->required(),
                            TextInput::make('periode')->label('Tahun / Periode')->required(),
                            TextInput::make('instansi')->label('Nama Kegiatan / Proyek / Instansi')->required()->columnSpanFull(),
                            TextInput::make('jabatan')->label('Posisi / Sumber / Keterangan')->columnSpanFull(),
                            Textarea::make('deskripsi')->label('Uraian Singkat')->rows(2)->columnSpanFull(),
                        ])
                        ->columns(2)
                        ->collapsible()
                        ->defaultItems(0)
                        ->columnSpanFull(),
                ]),

            Section::make('Foto & Status Tayang')
                ->schema([
                    FileUpload::make('foto')
                        ->label('Foto Profil (Opsional)')
                        ->image()
                        ->disk('public')
                        ->directory('tenaga-kependidikan')
                        ->imageEditor()
                        ->columnSpanFull(),
                    Toggle::make('is_published')
                        ->label('Tampilkan di Website?')
                        ->default(true)
                        ->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }
}
