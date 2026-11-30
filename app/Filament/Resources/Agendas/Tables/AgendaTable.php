<?php

namespace App\Filament\Resources\Agendas\Tables;

use App\Models\Agenda;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AgendaTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul')
                    ->label('Agenda')
                    ->searchable()
                    ->weight('bold')
                    ->wrap(),
                TextColumn::make('tanggal_label')
                    ->label('Tanggal')
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'mendatang' ? 'warning' : 'success')
                    ->formatStateUsing(fn (string $state): string => Agenda::statusOptions()[$state] ?? $state),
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
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(Agenda::statusOptions()),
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
