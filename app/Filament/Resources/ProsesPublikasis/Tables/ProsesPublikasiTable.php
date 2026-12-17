<?php

namespace App\Filament\Resources\ProsesPublikasis\Tables;

use App\Models\ProsesPublikasi;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProsesPublikasiTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_mahasiswa')
                    ->label('Nama')
                    ->description(fn (ProsesPublikasi $record): string => 'NPM: ' . $record->npm)
                    ->weight('bold')
                    ->searchable(['nama_mahasiswa', 'npm'])
                    ->sortable(),
                TextColumn::make('judul_artikel')
                    ->label('Judul Artikel')
                    ->searchable()
                    ->wrap()
                    ->limit(70),
                TextColumn::make('dosen_pembimbing_1')
                    ->label('Pembimbing 1')
                    ->searchable(),
                TextColumn::make('dosen_pembimbing_2')
                    ->label('Pembimbing 2')
                    ->placeholder('-')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('dosen_penguji_1')
                    ->label('Penguji 1')
                    ->placeholder('-')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('dosen_penguji_2')
                    ->label('Penguji 2')
                    ->placeholder('-')
                    ->searchable()
                    ->toggleable(),
                ImageColumn::make('konten_berita')
                    ->label('Konten Berita')
                    ->disk('public')
                    ->getStateUsing(fn (ProsesPublikasi $record): ?string => ProsesPublikasi::resolveFilamentColumnState($record->konten_berita))
                    ->square()
                    ->toggleable(),
                TextColumn::make('nama_jurnal')
                    ->label('Nama Jurnal')
                    ->placeholder('-')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('sinta')
                    ->label('SINTA')
                    ->placeholder('-')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('scopus')
                    ->label('Scopus')
                    ->placeholder('-')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('tanggal_terbit')
                    ->label('Tanggal Terbit')
                    ->date('d M Y')
                    ->placeholder('-')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('link')
                    ->label('Link')
                    ->placeholder('-')
                    ->url(fn (ProsesPublikasi $record): ?string => $record->link ?: null, shouldOpenInNewTab: true)
                    ->limit(30)
                    ->toggleable(),
                TextColumn::make('progres')
                    ->label('Progres')
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'info' => 'Diproses',
                        'warning' => 'Revisi',
                        'primary' => 'Disetujui',
                        'success' => 'Selesai',
                        'danger' => 'Ditunda',
                    ]),
                IconColumn::make('is_published')
                    ->label('Tayang')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(ProsesPublikasi::statusOptions()),
            ])
            ->defaultSort('urutan')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
