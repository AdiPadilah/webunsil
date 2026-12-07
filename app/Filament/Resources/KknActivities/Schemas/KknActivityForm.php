<?php

namespace App\Filament\Resources\KknActivities\Schemas;

use App\Models\Article;
use App\Models\KknActivity;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KknActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Program & Narasi KKN')
                ->description('Konten ini ditampilkan langsung pada halaman KKN (/kkn).')
                ->schema([
                    TextInput::make('periode')
                        ->label('Periode / Gelombang')
                        ->placeholder('Contoh: Periode 1 T.A. 2026/2027')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('meta_info')
                        ->label('Tempat, Tanggal & Mode')
                        ->placeholder('Contoh: Tasikmalaya, 5 Desember 2026 · Daring via Zoom Meeting')
                        ->maxLength(255),
                    TextInput::make('judul')
                        ->label('Judul Kegiatan KKN')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),
                    RichEditor::make('ringkasan')
                        ->label('Narasi / Deskripsi Utama')
                        ->required()
                        ->columnSpanFull(),
                    Select::make('article_slug')
                        ->label('Tautkan ke Artikel Berita (Opsional)')
                        ->options(fn (): array => Article::query()
                            ->orderByDesc('published_at')
                            ->pluck('title', 'slug')
                            ->all())
                        ->searchable()
                        ->nullable(),
                    TextInput::make('berita_label')
                        ->label('Teks Tombol Berita')
                        ->default('Baca Berita Lengkap')
                        ->maxLength(100),
                ])
                ->columns(2),

            Section::make('Galeri Foto & Video Dokumentasi KKN')
                ->schema([
                    Repeater::make('photos')
                        ->label('Dokumentasi Foto')
                        ->schema([
                            KknActivity::configureFileUpload(
                                FileUpload::make('image')
                                    ->label('File Foto')
                                    ->image()
                                    ->imageEditor()
                                    ->required(),
                                'kkn'
                            ),
                            TextInput::make('alt')
                                ->label('Keterangan Alt Foto')
                                ->maxLength(255),
                            Select::make('fit')
                                ->label('Mode Tampil')
                                ->options([
                                    'cover' => 'Penuh (Crop 4:3)',
                                    'contain' => 'Utuh / Poster (Contain)',
                                ])
                                ->default('cover')
                                ->required(),
                            TextInput::make('position')
                                ->label('Posisi Fokus Crop (Opsional)')
                                ->placeholder('Contoh: 50% 62%')
                                ->helperText('Isi misalnya 50% 62% jika wajah di foto perlu digeser.')
                                ->maxLength(50),
                        ])
                        ->columns(2)
                        ->defaultItems(0)
                        ->collapsible()
                        ->collapsed()
                        ->itemLabel(fn (array $state): string => trim((string) ($state['alt'] ?? $state['image'] ?? 'Foto KKN')))
                        ->addActionLabel('Tambah Foto KKN')
                        ->columnSpanFull(),
                    Repeater::make('videos')
                        ->label('Video Dokumentasi')
                        ->schema([
                            KknActivity::configureFileUpload(
                                FileUpload::make('video')
                                    ->label('File Video (MP4 / WebM)')
                                    ->acceptedFileTypes(['video/mp4', 'video/webm'])
                                    ->maxSize(102400)
                                    ->required(),
                                'videos/kkn'
                            ),
                        ])
                        ->defaultItems(0)
                        ->collapsible()
                        ->collapsed()
                        ->itemLabel(fn (array $state): string => basename((string) ($state['video'] ?? 'Video KKN')))
                        ->addActionLabel('Tambah Video KKN')
                        ->columnSpanFull(),
                    TextInput::make('urutan')
                        ->label('Urutan Tampil')
                        ->numeric()
                        ->default(fn (): int => ((int) KknActivity::max('urutan')) + 1)
                        ->minValue(0)
                        ->required(),
                    Toggle::make('is_published')
                        ->label('Tampilkan di Halaman KKN?')
                        ->default(true),
                ])
                ->columns(2),
        ]);
    }
}
