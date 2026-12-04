<?php

namespace App\Filament\Resources\Mitras\Schemas;

use App\Models\Mitra;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MitraForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identitas Mitra & Kolaborasi')
                ->schema([
                    TextInput::make('nama')
                        ->label('Nama Instansi / Perusahaan / Kampus / Judul PKS')
                        ->required()
                        ->columnSpanFull(),
                    Select::make('kategori')
                        ->label('Kategori Mitra')
                        ->options(Mitra::kategoriOptions())
                        ->default('industri')
                        ->required(),
                    TextInput::make('periode')
                        ->label('Periode / Tanggal Kerja Sama (Opsional)')
                        ->placeholder('Contoh: 2025 – 2030 atau 15 Oktober 2026'),
                    Textarea::make('deskripsi')
                        ->label('Bentuk Kolaborasi / Ruang Lingkup (Opsional)')
                        ->rows(3)
                        ->columnSpanFull(),
                    FileUpload::make('logo')
                        ->label('Logo Instansi (Opsional)')
                        ->image()
                        ->disk('public')
                        ->directory('mitra'),
                    TextInput::make('tautan_url')
                        ->label('Tautan Resmi / Dokumen MoU (Opsional)')
                        ->url(),
                    Toggle::make('is_published')
                        ->label('Tampilkan di Halaman Kolaborasi?')
                        ->default(true)
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Dokumentasi Foto Kolaborasi (Opsional)')
                ->description('Unggah dokumentasi foto kegiatan PKS/MoU atau kunjungan kolaborasi untuk ditampilkan pada halaman /kolaborasi.')
                ->schema([
                    Repeater::make('galeri')
                        ->label('Daftar Foto Dokumentasi')
                        ->schema([
                            FileUpload::make('gambar')
                                ->label('Foto Kegiatan')
                                ->image()
                                ->disk('public')
                                ->directory('mitra/galeri')
                                ->imageEditor()
                                ->required(),
                            TextInput::make('caption')
                                ->label('Keterangan Foto (Opsional)')
                                ->maxLength(255),
                        ])
                        ->columns(2)
                        ->defaultItems(0)
                        ->collapsible()
                        ->itemLabel(fn (array $state): string => filled($state['caption'] ?? null) ? (string) $state['caption'] : 'Foto Dokumentasi')
                        ->addActionLabel('Tambah Foto Dokumentasi')
                        ->columnSpanFull(),
                ]),
        ]);
    }
}
