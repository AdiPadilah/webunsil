<?php

namespace App\Filament\Resources\Mitras\Schemas;

use App\Models\Mitra;
use Filament\Forms\Components\FileUpload;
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
                        ->label('Nama Instansi / Perusahaan / Kampus')
                        ->required()
                        ->columnSpanFull(),
                    Select::make('kategori')
                        ->label('Kategori Mitra')
                        ->options(Mitra::kategoriOptions())
                        ->default('industri')
                        ->required(),
                    TextInput::make('periode')
                        ->label('Periode Kerja Sama (Opsional)')
                        ->placeholder('Contoh: 2025 – 2030'),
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
                    TextInput::make('urutan')
                        ->label('Urutan Tampil')
                        ->numeric()
                        ->default(0)
                        ->dehydrateStateUsing(fn (mixed $state): int => (int) ($state ?? 0)),
                    Toggle::make('is_published')
                        ->label('Tampilkan di Halaman Kolaborasi?')
                        ->default(true),
                ])
                ->columns(2),
        ]);
    }
}
