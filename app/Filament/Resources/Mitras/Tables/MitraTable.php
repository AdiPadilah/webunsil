<?php

namespace App\Filament\Resources\Mitras\Tables;

use App\Models\Mitra;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MitraTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo')
                    ->label('Logo')
                    ->disk('public')
                    ->getStateUsing(fn (Mitra $record): ?string => Mitra::resolveFilamentColumnState($record->logo))
                    ->square(),
                TextColumn::make('nama')
                    ->label('Nama Mitra')
                    ->searchable()
                    ->weight('bold')
                    ->wrap(),
                TextColumn::make('kategori')
                    ->label('Kategori')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Mitra::kategoriOptions()[$state] ?? $state),
                TextColumn::make('periode')
                    ->label('Periode'),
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
                SelectFilter::make('kategori')
                    ->label('Kategori')
                    ->options(Mitra::kategoriOptions()),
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
