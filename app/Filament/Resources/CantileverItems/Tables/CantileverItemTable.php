<?php

namespace App\Filament\Resources\CantileverItems\Tables;

use App\Models\CantileverItem;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CantileverItemTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('urutan')
                    ->label('No')
                    ->sortable(),
                TextColumn::make('kategori')
                    ->label('Kategori')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => CantileverItem::kategoriOptions()[$state] ?? $state),
                TextColumn::make('judul')
                    ->label('Judul')
                    ->weight('bold')
                    ->searchable()
                    ->wrap()
                    ->limit(70),
                TextColumn::make('tag')
                    ->label('Label / Edisi')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('tanggal_label')
                    ->label('Tanggal')
                    ->placeholder('-'),
                ToggleColumn::make('is_published')
                    ->label('Tayang'),
            ])
            ->filters([
                SelectFilter::make('kategori')
                    ->label('Kategori')
                    ->options(CantileverItem::kategoriOptions()),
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
