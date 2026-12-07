<?php

namespace App\Filament\Resources\KalenderAkademiks\Tables;

use App\Models\KalenderAkademik;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class KalenderAkademikTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('urutan')
                    ->label('No')
                    ->sortable(),
                TextColumn::make('kategori')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => KalenderAkademik::kategoriOptions()[$state] ?? $state)
                    ->colors([
                        'info' => KalenderAkademik::KATEGORI_KALENDER,
                        'success' => KalenderAkademik::KATEGORI_PEDOMAN,
                    ]),
                TextColumn::make('tahun_akademik')
                    ->label('Tahun Akademik')
                    ->placeholder('-')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('judul')
                    ->label('Judul Dokumen')
                    ->weight('bold')
                    ->searchable()
                    ->wrap()
                    ->limit(70),
                TextColumn::make('nomor_dokumen')
                    ->label('Nomor SK / Ket.')
                    ->placeholder('-')
                    ->limit(50)
                    ->toggleable(),
                IconColumn::make('is_active')
                    ->label('Berlaku')
                    ->boolean(),
                IconColumn::make('is_published')
                    ->label('Tayang')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('kategori')
                    ->label('Jenis Dokumen')
                    ->options(KalenderAkademik::kategoriOptions()),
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
