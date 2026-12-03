<?php

namespace App\Filament\Resources\KurikulumItems\Schemas;

use App\Models\KurikulumItem;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KurikulumItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Bidang Keahlian / Peminatan Kurikulum')
                ->description('Data ini ditampilkan sebagai kartu Bidang Keahlian Akademik pada halaman Kurikulum.')
                ->schema([
                    TextInput::make('judul')
                        ->label('Nama Bidang Keahlian / KBK')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('keahlian_ringkas')
                        ->label('Fokus Alat / Kompetensi (Baris Bawah Kartu)')
                        ->placeholder('Contoh: SAP2000 • ETABS • SNI Gempa')
                        ->maxLength(255),
                    Select::make('ikon')
                        ->label('Ikon Kartu')
                        ->options(KurikulumItem::ikonOptions())
                        ->default('fa-solid fa-building')
                        ->required(),
                    Select::make('warna')
                        ->label('Warna Aksen')
                        ->options(KurikulumItem::warnaOptions())
                        ->default('blue')
                        ->required(),
                    Textarea::make('deskripsi')
                        ->label('Deskripsi Ruang Lingkup & Mata Kuliah')
                        ->rows(4)
                        ->required()
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Dokumen Pendukung & Pengaturan Tampil')
                ->schema([
                    FileUpload::make('lampiran_file')
                        ->label('Dokumen Silabus / RPS / Sebaran MK (Opsional)')
                        ->disk('public')
                        ->directory('kurikulum-files')
                        ->acceptedFileTypes(['application/pdf'])
                        ->maxSize(10240)
                        ->downloadable()
                        ->openable()
                        ->columnSpanFull(),
                    TextInput::make('urutan')
                        ->label('Urutan Tampil')
                        ->numeric()
                        ->default(fn (): int => ((int) KurikulumItem::max('urutan')) + 1)
                        ->minValue(0)
                        ->required(),
                    Toggle::make('is_published')
                        ->label('Tampilkan di Halaman Kurikulum?')
                        ->default(true),
                ])
                ->columns(2),
        ]);
    }
}
