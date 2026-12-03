<?php

namespace App\Filament\Resources\HmsActivities\Tables;

use App\Models\HmsActivity;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class HmsActivityTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('urutan')
                    ->label('No')
                    ->sortable(),
                TextColumn::make('jenis')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => HmsActivity::jenisOptions()[$state] ?? $state)
                    ->colors([
                        'info' => HmsActivity::JENIS_AKTIVITAS,
                        'warning' => HmsActivity::JENIS_VIDEO,
                    ]),
                TextColumn::make('judul')
                    ->label('Judul')
                    ->weight('bold')
                    ->searchable()
                    ->wrap()
                    ->limit(70),
                TextColumn::make('tag')
                    ->label('Tag')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('tanggal_label')
                    ->label('Tanggal')
                    ->placeholder('-')
                    ->searchable(),
                IconColumn::make('is_published')
                    ->label('Tayang')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('jenis')
                    ->label('Jenis Konten')
                    ->options(HmsActivity::jenisOptions()),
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
