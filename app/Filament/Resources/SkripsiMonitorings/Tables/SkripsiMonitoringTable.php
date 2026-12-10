<?php

namespace App\Filament\Resources\SkripsiMonitorings\Tables;

use App\Models\SkripsiMonitoring;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SkripsiMonitoringTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_mahasiswa')
                    ->label('Mahasiswa')
                    ->description(fn (SkripsiMonitoring $record): string => 'NPM: ' . $record->npm)
                    ->weight('bold')
                    ->searchable(['nama_mahasiswa', 'npm'])
                    ->sortable(),

                TextColumn::make('angkatan')
                    ->label('Angkatan')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('tahun')
                    ->label('Tahun')
                    ->badge()
                    ->color('info')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('konsentrasi')
                    ->label('Konsentrasi')
                    ->badge()
                    ->color('gray')
                    ->placeholder('-')
                    ->searchable(),

                TextColumn::make('judul_skripsi')
                    ->label('Judul Skripsi')
                    ->limit(55)
                    ->wrap()
                    ->placeholder('-')
                    ->searchable(),

                TextColumn::make('pembimbing_1')
                    ->label('Pembimbing')
                    ->formatStateUsing(fn (?string $state): string => $state ? '1. ' . $state : '-')
                    ->description(fn (SkripsiMonitoring $record): string => $record->pembimbing_2 ? '2. ' . $record->pembimbing_2 : '')
                    ->searchable(['pembimbing_1', 'pembimbing_2'])
                    ->toggleable(),

                TextColumn::make('penguji_1')
                    ->label('Penguji')
                    ->formatStateUsing(fn (?string $state): string => $state ? '1. ' . $state : '-')
                    ->description(fn (SkripsiMonitoring $record): string => $record->penguji_2 ? '2. ' . $record->penguji_2 : '')
                    ->searchable(['penguji_1', 'penguji_2'])
                    ->toggleable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'gray' => 'Penentuan Pembimbing',
                        'primary' => 'Pembimbingan',
                        'info' => 'Seminar Proposal',
                        'warning' => fn (?string $state): bool => in_array($state, ['Seminar Hasil', 'Sidang Akhir', 'Revisi'], true),
                        'success' => 'Validasi Kelulusan',
                    ])
                    ->sortable(),

                IconColumn::make('is_published')
                    ->label('Tayang')
                    ->boolean()
                    ->alignCenter(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(SkripsiMonitoring::statusOptions()),
                SelectFilter::make('konsentrasi')
                    ->label('Konsentrasi')
                    ->options(static fn (): array => SkripsiMonitoring::concentrationOptions()),
                SelectFilter::make('tahun')
                    ->label('Tahun Monitoring')
                    ->options(static fn (): array => SkripsiMonitoring::yearOptions()),
                SelectFilter::make('angkatan')
                    ->label('Angkatan')
                    ->options(static fn (): array => SkripsiMonitoring::query()
                        ->whereNotNull('angkatan')
                        ->distinct()
                        ->orderByDesc('angkatan')
                        ->pluck('angkatan', 'angkatan')
                        ->all()),
            ])
            ->defaultSort('urutan', 'asc')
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
