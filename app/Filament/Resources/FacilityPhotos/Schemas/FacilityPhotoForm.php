<?php

namespace App\Filament\Resources\FacilityPhotos\Schemas;

use App\Models\FacilityPhoto;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FacilityPhotoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Dokumentasi Ruang & Fasilitas')
                ->schema([
                    Select::make('facility_key')
                        ->label('Kategori Ruang / Fasilitas')
                        ->options(FacilityPhoto::categoryOptions())
                        ->default('kantin')
                        ->required(),
                    TextInput::make('title')
                        ->label('Judul / Teks Alt Foto (Opsional)'),
                    FileUpload::make('image')
                        ->label('Foto Fasilitas')
                        ->image()
                        ->disk('public')
                        ->directory('fasilitas')
                        ->imageEditor()
                        ->required(fn (string $operation): bool => $operation === 'create')
                        ->dehydrated(fn (mixed $state, ?FacilityPhoto $record): bool => filled($state) || $record === null)
                        ->columnSpanFull(),
                    TextInput::make('caption')
                        ->label('Keterangan Singkat di Bawah Foto (Opsional)')
                        ->columnSpanFull(),
                    TextInput::make('urutan')
                        ->label('Urutan Tampil')
                        ->numeric()
                        ->default(0)
                        ->dehydrateStateUsing(fn (mixed $state): int => (int) ($state ?? 0)),
                    Toggle::make('is_published')
                        ->label('Tampilkan di Halaman Fasilitas?')
                        ->default(true),
                ])
                ->columns(2),
        ]);
    }
}
