<?php

namespace App\Filament\Resources\ProsesPublikasis\Schemas;

use App\Models\Dosen;
use App\Models\ProsesPublikasi;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProsesPublikasiForm
{
    public static function configure(Schema $schema): Schema
    {
        $lecturerSuggestions = fn (): array => Dosen::published()
            ->orderBy('nama')
            ->pluck('nama')
            ->all();

        return $schema->components([
            Section::make('Data Mahasiswa & Artikel Publikasi')
                ->description('Data ini langsung tampil di tabel halaman Informasi Proses Publikasi.')
                ->schema([
                    TextInput::make('nama_mahasiswa')
                        ->label('Nama')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('npm')
                        ->label('NPM')
                        ->required()
                        ->maxLength(50),
                    Textarea::make('judul_artikel')
                        ->label('Judul Artikel')
                        ->rows(2)
                        ->required()
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Dosen Pembimbing & Dosen Penguji')
                ->schema([
                    TextInput::make('dosen_pembimbing_1')
                        ->label('Dosen Pembimbing 1')
                        ->datalist($lecturerSuggestions)
                        ->required()
                        ->maxLength(255),
                    TextInput::make('dosen_pembimbing_2')
                        ->label('Dosen Pembimbing 2')
                        ->datalist($lecturerSuggestions)
                        ->maxLength(255),
                    TextInput::make('dosen_penguji_1')
                        ->label('Dosen Penguji 1')
                        ->datalist($lecturerSuggestions)
                        ->maxLength(255),
                    TextInput::make('dosen_penguji_2')
                        ->label('Dosen Penguji 2')
                        ->datalist($lecturerSuggestions)
                        ->maxLength(255),
                ])
                ->columns(2),

            Section::make('Konten Berita, Jurnal, Progres & Status')
                ->schema([
                    ProsesPublikasi::configureFileUpload(
                        FileUpload::make('konten_berita')
                            ->label('Konten Berita (Gambar)')
                            ->image()
                            ->imageEditor()
                            ->helperText('Gambar berita/dokumentasi publikasi mahasiswa (tampil setelah kolom Dosen Penguji 2).')
                            ->columnSpanFull(),
                        'proses-publikasi'
                    ),
                    TextInput::make('nama_jurnal')
                        ->label('Nama Jurnal')
                        ->placeholder('Contoh: Jurnal Konstruksia / Civil Engineering Forum')
                        ->maxLength(255)
                        ->columnSpanFull(),
                    TextInput::make('sinta')
                        ->label('SINTA')
                        ->placeholder('Contoh: Sinta 2')
                        ->datalist(['Sinta 1', 'Sinta 2', 'Sinta 3', 'Sinta 4', 'Sinta 5', 'Sinta 6'])
                        ->maxLength(100),
                    TextInput::make('scopus')
                        ->label('Scopus')
                        ->placeholder('Contoh: Q1 / Q2 / Terindeks Scopus')
                        ->datalist(['Q1', 'Q2', 'Q3', 'Q4', 'Terindeks Scopus'])
                        ->maxLength(100),
                    DatePicker::make('tanggal_terbit')
                        ->label('Tanggal Terbit')
                        ->displayFormat('d M Y'),
                    TextInput::make('progres')
                        ->label('Progres')
                        ->datalist(ProsesPublikasi::progresSuggestions())
                        ->default('Pengajuan Judul')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('link')
                        ->label('Link Artikel / Jurnal')
                        ->url()
                        ->placeholder('https://...')
                        ->maxLength(500)
                        ->columnSpanFull(),
                    Select::make('status')
                        ->label('Status')
                        ->options(ProsesPublikasi::statusOptions())
                        ->default('Diproses')
                        ->required(),
                    Toggle::make('is_published')
                        ->label('Tampilkan di Halaman Informasi Proses Publikasi?')
                        ->default(true),
                ])
                ->columns(2),
        ]);
    }
}
