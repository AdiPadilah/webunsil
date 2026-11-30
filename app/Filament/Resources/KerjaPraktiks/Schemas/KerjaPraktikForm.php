<?php

namespace App\Filament\Resources\KerjaPraktiks\Schemas;

use App\Models\KerjaPraktik;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KerjaPraktikForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Konten Kerja Praktik & Alur Akademik')
                ->schema([
                    TextInput::make('judul')
                        ->label('Judul Informasi / Panduan')
                        ->required()
                        ->columnSpanFull(),
                    Select::make('halaman')
                        ->label('Halaman Tujuan')
                        ->options(KerjaPraktik::halamanOptions())
                        ->default('kerja-praktik')
                        ->required(),
                    Select::make('kategori')
                        ->label('Kategori')
                        ->options(KerjaPraktik::kategoriOptions())
                        ->default('informasi')
                        ->required(),
                    TextInput::make('urutan')
                        ->label('Urutan Tampil')
                        ->numeric()
                        ->default(0)
                        ->dehydrateStateUsing(fn (mixed $state): int => (int) ($state ?? 0))
                        ->columnSpanFull(),
                    Textarea::make('ringkasan')
                        ->label('Ringkasan Singkat (Opsional)')
                        ->rows(2)
                        ->columnSpanFull(),
                    RichEditor::make('konten')
                        ->label('Detail Ketentuan / Isi')
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Lampiran, Tautan & Status Tayang')
                ->schema([
                    FileUpload::make('lampiran_file')
                        ->label('Berkas Panduan / Formulir (Opsional)')
                        ->disk('public')
                        ->directory('kerja-praktik')
                        ->acceptedFileTypes([
                            'application/pdf',
                            'application/msword',
                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                        ]),
                    TextInput::make('tautan_url')
                        ->label('Tautan Eksternal (Opsional)')
                        ->url(),
                    Toggle::make('is_published')
                        ->label('Tampilkan di Halaman Kerja Praktik?')
                        ->default(true),
                ])
                ->columns(2),
        ]);
    }
}
