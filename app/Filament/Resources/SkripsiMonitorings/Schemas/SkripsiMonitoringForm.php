<?php

namespace App\Filament\Resources\SkripsiMonitorings\Schemas;

use App\Models\SkripsiMonitoring;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SkripsiMonitoringForm
{
    public static function configure(Schema $schema): Schema
    {
        $lecturerSuggestions = static fn (): array => array_values(SkripsiMonitoring::lecturerOptions());
        $concentrationSuggestions = static fn (): array => array_values(SkripsiMonitoring::concentrationOptions());

        return $schema->components([
            Section::make('Identitas Mahasiswa & Judul Skripsi')
                ->description('Data tersinkron langsung dengan aplikasi Monitoring Skripsi dan Generator Surat Undangan pada halaman /administrasi.')
                ->schema([
                    TextInput::make('nama_mahasiswa')
                        ->label('Nama Mahasiswa')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('npm')
                        ->label('NPM')
                        ->required()
                        ->maxLength(50),
                    TextInput::make('angkatan')
                        ->label('Angkatan')
                        ->placeholder('Contoh: 2022')
                        ->required()
                        ->maxLength(20),
                    TextInput::make('tahun')
                        ->label('Tahun Monitoring')
                        ->numeric()
                        ->minValue(2000)
                        ->maxValue(2100)
                        ->default(now()->format('Y'))
                        ->required()
                        ->maxLength(10),
                    TextInput::make('konsentrasi')
                        ->label('Konsentrasi')
                        ->datalist($concentrationSuggestions)
                        ->placeholder('Struktur, Geoteknik, Keairan, Transportasi...')
                        ->maxLength(100),
                    Select::make('status')
                        ->label('Status Proses Skripsi')
                        ->options(SkripsiMonitoring::statusOptions())
                        ->default('Penentuan Pembimbing')
                        ->required(),
                    Toggle::make('is_published')
                        ->label('Tampilkan di Halaman Administrasi')
                        ->default(true)
                        ->inline(false),
                    Textarea::make('judul_skripsi')
                        ->label('Judul Skripsi')
                        ->rows(3)
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Penugasan Pembimbing & Penguji')
                ->schema([
                    TextInput::make('pembimbing_1')
                        ->label('Pembimbing 1')
                        ->datalist($lecturerSuggestions)
                        ->maxLength(255),
                    TextInput::make('pembimbing_2')
                        ->label('Pembimbing 2')
                        ->datalist($lecturerSuggestions)
                        ->maxLength(255),
                    TextInput::make('penguji_1')
                        ->label('Penguji 1')
                        ->datalist($lecturerSuggestions)
                        ->maxLength(255),
                    TextInput::make('penguji_2')
                        ->label('Penguji 2')
                        ->datalist($lecturerSuggestions)
                        ->maxLength(255),
                    TextInput::make('urutan')
                        ->label('Urutan Tampil')
                        ->numeric()
                        ->default(0),
                    Textarea::make('catatan')
                        ->label('Catatan')
                        ->rows(2)
                        ->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }
}
