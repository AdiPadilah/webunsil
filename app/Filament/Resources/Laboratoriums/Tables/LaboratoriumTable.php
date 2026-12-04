<?php

namespace App\Filament\Resources\Laboratoriums\Tables;

use App\Models\Laboratorium;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LaboratoriumTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('urutan')
                    ->label('No')
                    ->sortable(),
                TextColumn::make('nama')
                    ->label('Nama Laboratorium')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(65)
                    ->wrap(),
                TextColumn::make('alat_count')
                    ->label('Alat Uji')
                    ->state(fn (Laboratorium $record): string => count(is_array($record->alat_uji) ? $record->alat_uji : []) . ' alat')
                    ->badge()
                    ->color('info'),
                IconColumn::make('tampil_beranda')
                    ->label('Beranda')
                    ->boolean(),
                IconColumn::make('is_published')
                    ->label('Tayang')
                    ->boolean(),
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
