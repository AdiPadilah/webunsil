<?php

namespace App\Filament\Resources\KemahasiswaanItems\Schemas;

use App\Models\KemahasiswaanItem;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KemahasiswaanItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Program Kemahasiswaan (HMS) & Ikatan Alumni')
                ->schema([
                    Select::make('bagian')
                        ->label('Halaman Tujuan')
                        ->options(KemahasiswaanItem::bagianOptions())
                        ->default('hms')
                        ->required(),
                    TextInput::make('judul')
                        ->label('Judul Program / Kegiatan')
                        ->required(),
                    Select::make('ikon')
                        ->label('Ikon Kartu')
                        ->options(KemahasiswaanItem::ikonOptions())
                        ->default('fa-solid fa-star')
                        ->required(),
                    Select::make('warna')
                        ->label('Warna Aksen')
                        ->options(KemahasiswaanItem::warnaOptions())
                        ->default('blue')
                        ->required(),
                    Textarea::make('deskripsi')
                        ->label('Deskripsi Singkat')
                        ->rows(3)
                        ->columnSpanFull(),
                    TextInput::make('tautan_label')
                        ->label('Teks Tautan (Opsional)'),
                    TextInput::make('tautan_url')
                        ->label('Tautan URL (Opsional)')
                        ->placeholder('/berita/... atau https://...'),
                    TextInput::make('urutan')
                        ->label('Urutan Tampil')
                        ->numeric()
                        ->default(0)
                        ->dehydrateStateUsing(fn (mixed $state): int => (int) ($state ?? 0)),
                    Toggle::make('is_published')
                        ->label('Tampilkan di Website?')
                        ->default(true),
                ])
                ->columns(2),
        ]);
    }
}
