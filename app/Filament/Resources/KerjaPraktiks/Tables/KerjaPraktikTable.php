<?php

namespace App\Filament\Resources\KerjaPraktiks\Tables;

use App\Models\KerjaPraktik;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class KerjaPraktikTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul')
                    ->label('Judul')
                    ->searchable()
                    ->weight('bold')
                    ->wrap(),
                TextColumn::make('halaman')
                    ->label('Halaman')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => KerjaPraktik::halamanOptions()[$state] ?? $state),
                TextColumn::make('kategori')
                    ->label('Kategori')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => KerjaPraktik::kategoriOptions()[$state] ?? $state),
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
                SelectFilter::make('halaman')
                    ->label('Halaman')
                    ->options(KerjaPraktik::halamanOptions()),
                SelectFilter::make('kategori')
                    ->label('Kategori')
                    ->options(KerjaPraktik::kategoriOptions()),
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
