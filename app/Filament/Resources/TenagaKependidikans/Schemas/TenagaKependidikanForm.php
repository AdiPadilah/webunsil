<?php

namespace App\Filament\Resources\TenagaKependidikans\Schemas;

use App\Models\TenagaKependidikan;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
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
                    TextInput::make('email')
                        ->label('Email (Opsional)')
                        ->email(),
                    TextInput::make('telepon')
                        ->label('Telepon / Ekstensi (Opsional)'),
                ])
                ->columns(2),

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
