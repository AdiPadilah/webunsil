<?php

namespace App\Filament\Resources\ArsipSurats\Schemas;

use App\Models\ArsipSurat;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ArsipSuratForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identitas Surat')
                ->schema([
                    Select::make('kategori')
                        ->label('Kategori Surat')
                        ->options(ArsipSurat::kategoriOptions())
                        ->default(ArsipSurat::KATEGORI_KELUAR)
                        ->required()
                        ->live(),
                    TextInput::make('tahun')
                        ->label('Tahun')
                        ->numeric()
                        ->default((int) now()->format('Y'))
                        ->required(),
                    TextInput::make('nomor_urut')
                        ->label('No. Urut')
                        ->numeric(),
                    DatePicker::make('tanggal_surat')
                        ->label('Tanggal Surat')
                        ->default(now()->toDateString()),
                    TextInput::make('nomor_surat')
                        ->label('Nomor Surat')
                        ->maxLength(255),
                    Select::make('status')
                        ->label('Status')
                        ->options(ArsipSurat::statusOptions())
                        ->searchable()
                        ->nullable(),
                    TextInput::make('perihal')
                        ->label('Perihal')
                        ->required()
                        ->maxLength(500)
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Pihak Terkait & Keterangan')
                ->schema([
                    TextInput::make('atas_nama')
                        ->label('Atas Nama')
                        ->maxLength(255),
                    TextInput::make('tujuan')
                        ->label('Tujuan')
                        ->maxLength(255),
                    Textarea::make('keterangan')
                        ->label('Keterangan')
                        ->rows(2)
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Lampiran Dokumen & Publikasi')
                ->schema([
                    TextInput::make('nama_dokumen')
                        ->label('Nama File / Dokumen (Referensi)')
                        ->placeholder('Contoh: 2975_SURAT TUGAS.pdf')
                        ->maxLength(255),
                    FileUpload::make('file_dokumen')
                        ->label('Upload PDF Dokumen (Opsional)')
                        ->disk('public')
                        ->directory('arsip-surat')
                        ->acceptedFileTypes(['application/pdf'])
                        ->maxSize(10240)
                        ->openable()
                        ->downloadable(),
                    Toggle::make('is_published')
                        ->label('Tampilkan di Halaman Administrasi Publik')
                        ->default(true),
                ])
                ->columns(2),
        ]);
    }
}
