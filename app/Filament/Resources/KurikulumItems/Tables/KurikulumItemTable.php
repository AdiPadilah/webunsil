<?php

namespace App\Filament\Resources\KurikulumItems\Tables;

use App\Models\KurikulumItem;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class KurikulumItemTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('urutan')
                    ->label('No')
                    ->sortable(),
                TextColumn::make('judul')
                    ->label('Bidang Keahlian')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('keahlian_ringkas')
                    ->label('Kompetensi / Software')
                    ->placeholder('-')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(70)
                    ->wrap(),
                TextColumn::make('warna')
                    ->label('Tema')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => KurikulumItem::warnaOptions()[$state] ?? $state),
                IconColumn::make('is_published')
                    ->label('Tayang')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('warna')
                    ->label('Tema Warna')
                    ->options(KurikulumItem::warnaOptions()),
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
