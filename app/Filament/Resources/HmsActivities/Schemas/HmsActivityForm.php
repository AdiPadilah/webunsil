<?php

namespace App\Filament\Resources\HmsActivities\Schemas;

use App\Models\HmsActivity;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class HmsActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Kegiatan / Video HMS')
                ->description('Konten ini tampil langsung pada halaman Himpunan Mahasiswa Sipil (HMS).')
                ->schema([
                    Select::make('jenis')
                        ->label('Jenis Konten')
                        ->options(HmsActivity::jenisOptions())
                        ->default(HmsActivity::JENIS_AKTIVITAS)
                        ->live()
                        ->required(),
                    TextInput::make('tag')
                        ->label('Label / Tag Kegiatan')
                        ->placeholder('Contoh: Kunjungan Ilmiah • SCIENCE 2026')
                        ->maxLength(255),
                    TextInput::make('judul')
                        ->label('Judul Kegiatan / Video')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),
                    TextInput::make('tanggal_label')
                        ->label('Tanggal Kegiatan')
                        ->placeholder('Contoh: 23 Oktober 2026')
                        ->visible(fn (Get $get): bool => ($get('jenis') ?? HmsActivity::JENIS_AKTIVITAS) === HmsActivity::JENIS_AKTIVITAS)
                        ->maxLength(100),
                    Textarea::make('ringkasan')
                        ->label('Ringkasan / Deskripsi Kegiatan')
                        ->rows(4)
                        ->required()
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Media Foto / Video & Tautan Resmi')
                ->schema([
                    FileUpload::make('gambar')
                        ->label(fn (Get $get): string => ($get('jenis') ?? HmsActivity::JENIS_AKTIVITAS) === HmsActivity::JENIS_VIDEO
                            ? 'Poster Video (Thumbnail)'
                            : 'Foto Kegiatan (Rasio 4:3)')
                        ->image()
                        ->disk('public')
                        ->directory('hms')
                        ->imageEditor()
                        ->columnSpanFull(),
                    FileUpload::make('video_file')
                        ->label('File Video Dokumentasi (MP4 / WebM)')
                        ->disk('public')
                        ->directory('videos/hms')
                        ->acceptedFileTypes(['video/mp4', 'video/webm'])
                        ->maxSize(102400)
                        ->visible(fn (Get $get): bool => $get('jenis') === HmsActivity::JENIS_VIDEO)
                        ->columnSpanFull(),
                    TextInput::make('tautan_label')
                        ->label('Teks Tombol Tautan (Opsional)')
                        ->placeholder('Contoh: Baca di Website UNSIL atau Tonton di Instagram')
                        ->maxLength(255),
                    TextInput::make('tautan_url')
                        ->label('URL Liputan / Instagram (Opsional)')
                        ->url()
                        ->placeholder('https://unsil.ac.id/... atau https://www.instagram.com/reel/...')
                        ->maxLength(500),
                    TextInput::make('urutan')
                        ->label('Urutan Tampil')
                        ->numeric()
                        ->default(fn (): int => ((int) HmsActivity::max('urutan')) + 1)
                        ->minValue(0)
                        ->required(),
                    Toggle::make('is_published')
                        ->label('Tampilkan di Halaman HMS?')
                        ->default(true),
                ])
                ->columns(2),
        ]);
    }
}
