<?php

namespace App\Filament\Resources\CantileverItems\Schemas;

use App\Models\CantileverItem;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CantileverItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Konten CANTILEVER')
                ->description('Konten ini tampil langsung pada halaman CANTILEVER (/cantilever).')
                ->schema([
                    Select::make('kategori')
                        ->label('Kategori')
                        ->options(CantileverItem::kategoriOptions())
                        ->default('edisi')
                        ->required(),
                    TextInput::make('tag')
                        ->label('Label / Edisi')
                        ->placeholder('Contoh: Edisi I • 2026')
                        ->maxLength(255),
                    TextInput::make('judul')
                        ->label('Judul')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),
                    TextInput::make('tanggal_label')
                        ->label('Tanggal / Periode')
                        ->placeholder('Contoh: Desember 2026')
                        ->maxLength(100),
                    TextInput::make('urutan')
                        ->label('Urutan Tampil')
                        ->numeric()
                        ->default(fn (): int => ((int) CantileverItem::max('urutan')) + 1)
                        ->minValue(0)
                        ->required(),
                    Textarea::make('ringkasan')
                        ->label('Ringkasan Singkat')
                        ->rows(3)
                        ->columnSpanFull(),
                    Textarea::make('konten')
                        ->label('Uraian / Konten Lengkap (Opsional)')
                        ->rows(5)
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Media, Lampiran PDF & Tautan')
                ->schema([
                    FileUpload::make('gambar')
                        ->label('Gambar Cover / Dokumentasi')
                        ->image()
                        ->disk('public')
                        ->directory('cantilever')
                        ->imageEditor()
                        ->columnSpanFull(),
                    FileUpload::make('lampiran_file')
                        ->label('File Lampiran PDF (Opsional)')
                        ->disk('public')
                        ->directory('cantilever/files')
                        ->acceptedFileTypes(['application/pdf'])
                        ->maxSize(20480)
                        ->openable()
                        ->downloadable()
                        ->columnSpanFull(),
                    TextInput::make('tautan_label')
                        ->label('Teks Tombol Tautan (Opsional)')
                        ->placeholder('Contoh: Baca Buletin / Lihat Selengkapnya')
                        ->maxLength(255),
                    TextInput::make('tautan_url')
                        ->label('URL Tautan (Opsional)')
                        ->url()
                        ->maxLength(500),
                    Toggle::make('is_published')
                        ->label('Tampilkan di Halaman CANTILEVER?')
                        ->default(true)
                        ->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }
}
