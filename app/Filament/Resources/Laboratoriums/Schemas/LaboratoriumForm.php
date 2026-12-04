<?php

namespace App\Filament\Resources\Laboratoriums\Schemas;

use App\Models\Laboratorium;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class LaboratoriumForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Profil & Foto Utama Laboratorium')
                ->description('Data ini ditampilkan sebagai daftar unit laboratorium pada halaman /laboratorium dan kartu preview Beranda.')
                ->schema([
                    TextInput::make('nama')
                        ->label('Nama Laboratorium')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (?string $state, callable $set, ?string $operation): void {
                            if ($operation === 'create' && filled($state)) {
                                $set('slug', Str::slug($state));
                            }
                        }),
                    TextInput::make('slug')
                        ->label('Anchor / Slug')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255),
                    Textarea::make('deskripsi')
                        ->label('Deskripsi Laboratorium & Fungsi Praktikum')
                        ->rows(4)
                        ->required()
                        ->columnSpanFull(),
                    FileUpload::make('foto')
                        ->label('Foto Utama Laboratorium')
                        ->image()
                        ->disk('public')
                        ->directory('laboratorium')
                        ->imageEditor()
                        ->columnSpanFull(),
                    TextInput::make('urutan')
                        ->label('Urutan Tampil')
                        ->numeric()
                        ->default(fn (): int => ((int) Laboratorium::max('urutan')) + 1)
                        ->minValue(0)
                        ->required(),
                    Toggle::make('tampil_beranda')
                        ->label('Prioritas Kartu Preview Beranda?')
                        ->default(false),
                    Toggle::make('is_published')
                        ->label('Tampilkan di Halaman Laboratorium?')
                        ->default(true)
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Daftar Alat Laboratorium (Lightbox Perbesar)')
                ->description('Thumbnail peralatan pengujian yang dapat diklik untuk diperbesar di halaman Laboratorium.')
                ->schema([
                    Repeater::make('alat_uji')
                        ->label('Daftar Peralatan Uji')
                        ->schema([
                            TextInput::make('judul')
                                ->label('Nama Alat')
                                ->required()
                                ->maxLength(255),
                            FileUpload::make('gambar')
                                ->label('Foto Alat')
                                ->image()
                                ->disk('public')
                                ->directory('laboratorium/alat')
                                ->imageEditor()
                                ->required(),
                        ])
                        ->columns(2)
                        ->defaultItems(0)
                        ->collapsible()
                        ->itemLabel(fn (array $state): string => (string) ($state['judul'] ?? 'Alat Laboratorium'))
                        ->addActionLabel('Tambah Alat Laboratorium')
                        ->columnSpanFull(),
                ]),
        ]);
    }
}
