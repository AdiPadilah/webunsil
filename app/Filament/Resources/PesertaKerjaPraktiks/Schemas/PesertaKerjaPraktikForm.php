<?php

namespace App\Filament\Resources\PesertaKerjaPraktiks\Schemas;

use App\Models\Dosen;
use App\Models\PesertaKerjaPraktik;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PesertaKerjaPraktikForm
{
    public static function configure(Schema $schema): Schema
    {
        $lecturerSuggestions = fn (): array => Dosen::published()
            ->orderBy('nama')
            ->pluck('nama')
            ->all();

        return $schema->components([
            Section::make('Data Mahasiswa & Perusahaan')
                ->description('Data peserta langsung tersinkron ke tabel halaman Daftar Kerja Praktik.')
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
                    TextInput::make('nama_perusahaan')
                        ->label('Nama Perusahaan')
                        ->placeholder('Contoh: PT Wijaya Karya (Persero) Tbk')
                        ->required()
                        ->maxLength(255),
                ])
                ->columns(2),

            Section::make('Pembimbingan & Waktu Pelaksanaan')
                ->schema([
                    TextInput::make('dosen_wali')
                        ->label('Dosen Wali')
                        ->datalist($lecturerSuggestions)
                        ->required()
                        ->maxLength(255),
                    TextInput::make('dosen_penguji')
                        ->label('Dosen Penguji')
                        ->datalist($lecturerSuggestions)
                        ->required()
                        ->maxLength(255),
                    TextInput::make('dosen_pembimbing_lapangan')
                        ->label('Dosen Pembimbing Lapangan')
                        ->placeholder('Ketik manual nama pembimbing lapangan')
                        ->maxLength(255),
                    TextInput::make('waktu_pelaksanaan')
                        ->label('Waktu Pelaksanaan')
                        ->placeholder('Contoh: 1 Juli – 31 Agustus 2026')
                        ->required()
                        ->maxLength(255),
                    Select::make('status')
                        ->label('Status')
                        ->options(PesertaKerjaPraktik::statusOptions())
                        ->default('Terjadwal')
                        ->required(),
                    Toggle::make('is_published')
                        ->label('Tampilkan di Halaman Daftar Kerja Praktik?')
                        ->default(true)
                        ->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }
}
