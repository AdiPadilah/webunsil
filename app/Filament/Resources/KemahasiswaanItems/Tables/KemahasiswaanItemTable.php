<?php

namespace App\Filament\Resources\KemahasiswaanItems\Tables;

use App\Models\KemahasiswaanItem;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class KemahasiswaanItemTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul')
                    ->label('Program / Kegiatan')
                    ->searchable()
                    ->weight('bold')
                    ->wrap(),
                TextColumn::make('bagian')
                    ->label('Halaman')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'hms' ? 'info' : 'warning')
                    ->formatStateUsing(fn (string $state): string => KemahasiswaanItem::bagianOptions()[$state] ?? $state),
                TextColumn::make('urutan')
                    ->label('Urutan')
                    ->sortable()
                    ->alignCenter(),
                IconColumn::make('is_published')
                    ->label('Tayang')
                    ->boolean(),
            ])
            ->defaultSort('urutan')
            ->filters([
                SelectFilter::make('bagian')
                    ->label('Halaman')
                    ->options(KemahasiswaanItem::bagianOptions()),
            ])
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
