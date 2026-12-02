<?php

namespace App\Filament\Resources\DokumentasiKerjaPraktiks\Schemas;

use App\Models\DokumentasiKerjaPraktik;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class DokumentasiKerjaPraktikForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Dokumentasi Kerja Praktik (Foto / Video)')
                ->schema([
                    Select::make('media_type')
                        ->label('Jenis Media')
                        ->options(DokumentasiKerjaPraktik::mediaTypeOptions())
                        ->default('foto')
                        ->live()
                        ->required(),
                    TextInput::make('angkatan')
                        ->label('Angkatan')
                        ->placeholder('Contoh: 2023')
                        ->datalist(['2023', '2024', '2025', '2026'])
                        ->default('2023')
                        ->maxLength(20)
                        ->required(),
                    TextInput::make('judul')
                        ->label('Judul Kegiatan / Media (Opsional)')
                        ->columnSpanFull(),
                    FileUpload::make('media_file')
                        ->label(fn (Get $get): string => $get('media_type') === 'video' ? 'Upload Video (MP4 / WebM / MOV)' : 'Upload Foto / Video Dokumentasi')
                        ->disk('public')
                        ->directory('dokumentasi-kp')
                        ->acceptedFileTypes([
                            'image/jpeg',
                            'image/png',
                            'image/webp',
                            'image/gif',
                            'video/mp4',
                            'video/webm',
                            'video/quicktime',
                        ])
                        ->maxSize(40960)
                        ->helperText('Foto: JPG/PNG/WebP. Video: MP4/WebM/MOV (maks. 40 MB), atau isi tautan video di bawah.')
                        ->dehydrated(fn (mixed $state, ?DokumentasiKerjaPraktik $record): bool => filled($state) || $record === null)
                        ->columnSpanFull(),
                    TextInput::make('video_url')
                        ->label('Tautan Video YouTube / URL (Opsional)')
                        ->url()
                        ->placeholder('https://www.youtube.com/watch?v=...')
                        ->visible(fn (Get $get): bool => $get('media_type') === 'video')
                        ->columnSpanFull(),
                    Textarea::make('caption')
                        ->label('Keterangan Singkat (Opsional)')
                        ->rows(2)
                        ->maxLength(500)
                        ->columnSpanFull(),
                    Toggle::make('is_published')
                        ->label('Tampilkan di Halaman Dokumentasi KP?')
                        ->default(true)
                        ->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }
}
