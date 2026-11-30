<?php

namespace App\Filament\Resources\TenagaKependidikans\Tables;

use App\Models\TenagaKependidikan;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TenagaKependidikanTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto')
                    ->label('Foto')
                    ->disk('public')
                    ->getStateUsing(fn (TenagaKependidikan $record): ?string => TenagaKependidikan::resolveFilamentColumnState($record->foto))
                    ->circular(),
                TextColumn::make('nama')
                    ->label('Nama')
                    ->searchable()
                    ->weight('bold')
                    ->wrap(),
                TextColumn::make('jabatan')
                    ->label('Jabatan')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('bidang')
                    ->label('Bidang')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => TenagaKependidikan::bidangOptions()[$state] ?? $state),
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
                SelectFilter::make('bidang')
                    ->label('Bidang')
                    ->options(TenagaKependidikan::bidangOptions()),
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
