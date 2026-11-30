<?php

namespace App\Filament\Resources\PesertaKerjaPraktiks\Tables;

use App\Models\PesertaKerjaPraktik;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PesertaKerjaPraktikTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_mahasiswa')
                    ->label('Mahasiswa')
                    ->description(fn (PesertaKerjaPraktik $record): string => 'NPM: ' . $record->npm)
                    ->weight('bold')
                    ->searchable(['nama_mahasiswa', 'npm'])
                    ->sortable(),
                TextColumn::make('asal_kota')
                    ->label('Asal Kota')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('nama_perusahaan')
                    ->label('Nama Perusahaan')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('dosen_wali')
                    ->label('Dosen Wali')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('dosen_pembimbing')
                    ->label('Dosen Pembimbing')
                    ->searchable(),
                TextColumn::make('waktu_pelaksanaan')
                    ->label('Waktu Pelaksanaan')
                    ->searchable(),
                TextColumn::make('urutan')
                    ->label('Urutan')
                    ->sortable()
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true),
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
