<?php

namespace App\Filament\Resources\DokumentasiKerjaPraktiks\Tables;

use App\Models\DokumentasiKerjaPraktik;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DokumentasiKerjaPraktikTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('media_file')
                    ->label('Pratinjau')
                    ->disk('public')
                    ->getStateUsing(fn (DokumentasiKerjaPraktik $record): ?string => $record->media_type === 'foto'
                        ? DokumentasiKerjaPraktik::resolveFilamentColumnState($record->media_file)
                        : null)
                    ->square(),
                TextColumn::make('media_type')
                    ->label('Media')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => DokumentasiKerjaPraktik::mediaTypeOptions()[$state] ?? ucfirst($state))
                    ->color(fn (string $state): string => $state === 'video' ? 'warning' : 'info'),
                TextColumn::make('angkatan')
                    ->label('Angkatan')
                    ->badge()
                    ->sortable(),
                TextColumn::make('judul')
                    ->label('Judul')
                    ->placeholder('-')
                    ->searchable()
                    ->wrap()
                    ->weight('bold'),
                TextColumn::make('caption')
                    ->label('Keterangan')
                    ->limit(50)
                    ->placeholder('-')
                    ->searchable()
                    ->toggleable(),
                IconColumn::make('is_published')
                    ->label('Tayang')
                    ->boolean(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                SelectFilter::make('media_type')
                    ->label('Jenis Media')
                    ->options(DokumentasiKerjaPraktik::mediaTypeOptions()),
                SelectFilter::make('angkatan')
                    ->label('Angkatan')
                    ->options(fn (): array => DokumentasiKerjaPraktik::query()
                        ->whereNotNull('angkatan')
                        ->distinct()
                        ->orderByDesc('angkatan')
                        ->pluck('angkatan', 'angkatan')
                        ->all()),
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
