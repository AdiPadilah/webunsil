<?php

namespace App\Filament\Resources\ArsipSurats\Tables;

use App\Models\ArsipSurat;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ArsipSuratTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nomor_urut')
                    ->label('No')
                    ->sortable(),
                TextColumn::make('kategori')
                    ->label('Kategori')
                    ->badge()
                    ->formatStateUsing(static fn (string $state): string => ArsipSurat::kategoriOptions()[$state] ?? $state)
                    ->colors([
                        'info' => ArsipSurat::KATEGORI_MASUK,
                        'primary' => ArsipSurat::KATEGORI_KELUAR,
                        'warning' => ArsipSurat::KATEGORI_TUGAS,
                        'success' => ArsipSurat::KATEGORI_KEPUTUSAN,
                    ]),
                TextColumn::make('tanggal_surat')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->placeholder('-')
                    ->sortable(),
                TextColumn::make('nomor_surat')
                    ->label('Nomor Surat')
                    ->searchable()
                    ->sortable()
                    ->wrap(),
                TextColumn::make('perihal')
                    ->label('Perihal')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('atas_nama')
                    ->label('Atas Nama')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('tujuan')
                    ->label('Tujuan')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->placeholder('-')
                    ->colors([
                        'success' => ['Selesai', 'Diterima'],
                        'info' => 'Diajukan',
                        'warning' => 'Ditunda',
                        'danger' => 'Dikembalikan',
                    ]),
                TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->placeholder('-')
                    ->searchable()
                    ->wrap()
                    ->toggleable(),
                TextColumn::make('nama_dokumen')
                    ->label('Dokumen')
                    ->placeholder('-')
                    ->toggleable(),
                ToggleColumn::make('is_published')
                    ->label('Tampil'),
            ])
            ->filters([
                SelectFilter::make('kategori')
                    ->label('Kategori')
                    ->options(ArsipSurat::kategoriOptions()),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(ArsipSurat::statusOptions()),
            ])
            ->defaultSort('id', 'desc')
            ->recordActions([
                Action::make('unduhPdf')
                    ->label('PDF')
                    ->icon(Heroicon::OutlinedDocumentArrowDown)
                    ->color('info')
                    ->visible(static fn (ArsipSurat $record): bool => filled($record->file_dokumen))
                    ->url(static fn (ArsipSurat $record): string => (string) $record->dokumen_url, shouldOpenInNewTab: true),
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
