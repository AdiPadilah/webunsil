<?php

namespace App\Filament\Resources\FacilityPhotos\Tables;

use App\Models\FacilityPhoto;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class FacilityPhotoTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Foto')
                    ->disk('public')
                    ->getStateUsing(fn (FacilityPhoto $record): ?string => FacilityPhoto::resolveFilamentColumnState($record->image))
                    ->square(),
                TextColumn::make('facility_key')
                    ->label('Ruang / Fasilitas')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => FacilityPhoto::categoryOptions()[$state] ?? $state)
                    ->sortable(),
                TextColumn::make('angkatan')
                    ->label('Angkatan')
                    ->badge()
                    ->placeholder('-')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('title')
                    ->label('Judul Foto')
                    ->searchable()
                    ->wrap(),
                IconColumn::make('is_published')
                    ->label('Tayang')
                    ->boolean(),
            ])
            ->defaultSort('urutan')
            ->filters([
                SelectFilter::make('facility_key')
                    ->label('Ruang / Fasilitas')
                    ->options(FacilityPhoto::categoryOptions()),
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
