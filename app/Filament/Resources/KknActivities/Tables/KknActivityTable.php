<?php

namespace App\Filament\Resources\KknActivities\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class KknActivityTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('urutan')
                    ->label('No')
                    ->sortable(),
                TextColumn::make('periode')
                    ->label('Periode')
                    ->badge()
                    ->color('warning')
                    ->searchable(),
                TextColumn::make('judul')
                    ->label('Judul Kegiatan')
                    ->weight('bold')
                    ->searchable()
                    ->wrap()
                    ->limit(70),
                TextColumn::make('meta_info')
                    ->label('Tanggal & Mode')
                    ->placeholder('-')
                    ->limit(45)
                    ->toggleable(),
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
