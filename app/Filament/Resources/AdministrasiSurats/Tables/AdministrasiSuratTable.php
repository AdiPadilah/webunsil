<?php

namespace App\Filament\Resources\AdministrasiSurats\Tables;

use App\Models\AdministrasiSurat;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AdministrasiSuratTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nomor_surat')
                    ->label('Nomor Surat')
                    ->placeholder('(Belum bernomor)')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('jenis')
                    ->label('Jenis Surat')
                    ->badge()
                    ->formatStateUsing(static fn (?string $state): string => $state === AdministrasiSurat::JENIS_UNDANGAN ? 'Undangan' : 'Surat Umum')
                    ->colors([
                        'info' => AdministrasiSurat::JENIS_UNDANGAN,
                        'primary' => AdministrasiSurat::JENIS_UMUM,
                    ]),

                TextColumn::make('ringkasan')
                    ->label('Perihal / Mahasiswa')
                    ->getStateUsing(static function (AdministrasiSurat $record): string {
                        if ($record->jenis === AdministrasiSurat::JENIS_UNDANGAN) {
                            return trim(implode(' · ', array_filter([
                                $record->jenis_kegiatan,
                                $record->nama_mahasiswa,
                                $record->npm,
                            ]))) ?: '-';
                        }

                        return (string) ($record->perihal ?: '-');
                    })
                    ->wrap()
                    ->searchable(['perihal', 'nama_mahasiswa', 'npm', 'kepada']),

                TextColumn::make('tanggal_surat')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->placeholder('-')
                    ->sortable(),

                TextColumn::make('penandatangan_nama')
                    ->label('Penandatangan')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('jenis')
                    ->label('Jenis Surat')
                    ->options(AdministrasiSurat::jenisOptions()),
            ])
            ->defaultSort('id', 'desc')
            ->recordActions([
                Action::make('pratinjau')
                    ->label('Pratinjau')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->color('info')
                    ->url(static fn (AdministrasiSurat $record): string => route('administrasi', [
                        'tab' => 'prodi',
                        'template' => $record->jenis === AdministrasiSurat::JENIS_UNDANGAN ? 'seminar_sidang' : 'undangan',
                        'surat_id' => $record->id,
                    ]), shouldOpenInNewTab: true),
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
