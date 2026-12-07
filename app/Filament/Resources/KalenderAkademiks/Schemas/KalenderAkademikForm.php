<?php

namespace App\Filament\Resources\KalenderAkademiks\Schemas;

use App\Models\KalenderAkademik;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class KalenderAkademikForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identitas Dokumen Akademik')
                ->description('Data ini tampil langsung pada halaman Kalender Akademik (/kalender-akademik).')
                ->schema([
                    Select::make('kategori')
                        ->label('Jenis Dokumen')
                        ->options(KalenderAkademik::kategoriOptions())
                        ->default(KalenderAkademik::KATEGORI_KALENDER)
                        ->live()
                        ->required(),
                    TextInput::make('tahun_akademik')
                        ->label('Tahun Akademik')
                        ->placeholder('Contoh: 2026/2027')
                        ->visible(fn (Get $get): bool => ($get('kategori') ?? KalenderAkademik::KATEGORI_KALENDER) === KalenderAkademik::KATEGORI_KALENDER)
                        ->maxLength(30),
                    TextInput::make('judul')
                        ->label('Judul Dokumen')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),
                    TextInput::make('nomor_dokumen')
                        ->label('Nomor SK / Keterangan Singkat')
                        ->placeholder('Contoh: Keputusan Rektor Nomor 964/UN58/P/2026 (28 April 2026)')
                        ->visible(fn (Get $get): bool => ($get('kategori') ?? KalenderAkademik::KATEGORI_KALENDER) === KalenderAkademik::KATEGORI_KALENDER)
                        ->maxLength(255)
                        ->columnSpanFull(),
                    Textarea::make('keterangan')
                        ->label('Uraian / Keterangan Peraturan')
                        ->rows(3)
                        ->visible(fn (Get $get): bool => $get('kategori') === KalenderAkademik::KATEGORI_PEDOMAN)
                        ->columnSpanFull(),
                    TextInput::make('status_label')
                        ->label('Lencana Status (Opsional)')
                        ->placeholder('Contoh: Berlaku')
                        ->maxLength(50),
                    Toggle::make('is_active')
                        ->label('Tandai sebagai Dokumen Aktif / Berlaku?')
                        ->default(false),
                ])
                ->columns(2),

            Section::make('Berkas PDF, Infografis & Tayang')
                ->schema([
                    KalenderAkademik::configureFileUpload(
                        FileUpload::make('file_pdf')
                            ->label('File Dokumen Resmi (PDF)')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(30720)
                            ->downloadable()
                            ->openable()
                            ->required()
                            ->columnSpanFull(),
                        'dokumen-akademik'
                    ),
                    KalenderAkademik::configureFileUpload(
                        FileUpload::make('poster_image')
                            ->label('Infografis / Poster Kalender (Opsional)')
                            ->image()
                            ->imageEditor()
                            ->openable()
                            ->visible(fn (Get $get): bool => ($get('kategori') ?? KalenderAkademik::KATEGORI_KALENDER) === KalenderAkademik::KATEGORI_KALENDER)
                            ->columnSpanFull(),
                        'dokumen-akademik/poster'
                    ),
                    TextInput::make('urutan')
                        ->label('Urutan Tampil')
                        ->numeric()
                        ->default(fn (): int => ((int) KalenderAkademik::max('urutan')) + 1)
                        ->minValue(0)
                        ->required(),
                    Toggle::make('is_published')
                        ->label('Tampilkan di Halaman Kalender Akademik?')
                        ->default(true),
                ])
                ->columns(2),
        ]);
    }
}
