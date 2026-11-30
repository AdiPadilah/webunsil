<?php

namespace App\Filament\Resources\Agendas\Schemas;

use App\Models\Agenda;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AgendaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Detail Agenda Kegiatan')
                ->schema([
                    TextInput::make('judul')
                        ->label('Nama Agenda / Kegiatan')
                        ->required()
                        ->columnSpanFull(),
                    TextInput::make('tanggal_label')
                        ->label('Tanggal / Periode Pelaksanaan')
                        ->placeholder('Contoh: 27 November 2026')
                        ->required(),
                    Select::make('status')
                        ->label('Status Agenda')
                        ->options(Agenda::statusOptions())
                        ->default('mendatang')
                        ->required(),
                    TextInput::make('lokasi')
                        ->label('Lokasi / Penyelenggara (Opsional)'),
                    TextInput::make('urutan')
                        ->label('Urutan Tampil')
                        ->numeric()
                        ->default(0)
                        ->dehydrateStateUsing(fn (mixed $state): int => (int) ($state ?? 0)),
                    Textarea::make('subjudul')
                        ->label('Keterangan / Narasumber (Opsional)')
                        ->rows(2)
                        ->columnSpanFull(),
                    TextInput::make('tautan_label')
                        ->label('Teks Tombol Tautan (Opsional)')
                        ->placeholder('Contoh: Selengkapnya'),
                    TextInput::make('tautan_url')
                        ->label('Tautan Halaman / Eksternal (Opsional)')
                        ->placeholder('/berita/... atau https://...'),
                    Toggle::make('is_published')
                        ->label('Tampilkan di Sidebar Berita?')
                        ->default(true)
                        ->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }
}
