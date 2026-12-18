<?php

namespace App\Filament\Resources\AdministrasiSurats\Pages;

use App\Filament\Resources\AdministrasiSurats\AdministrasiSuratResource;
use App\Models\AdministrasiSurat;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditAdministrasiSurat extends EditRecord
{
    protected static string $resource = AdministrasiSuratResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('pratinjau')
                ->label('Pratinjau / Cetak A4')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('info')
                ->url(fn (): string => route('administrasi', [
                    'tab' => 'prodi',
                    'template' => $this->record->jenis === AdministrasiSurat::JENIS_UNDANGAN ? 'seminar_sidang' : 'undangan',
                    'surat_id' => $this->record->id,
                ]), shouldOpenInNewTab: true),
            DeleteAction::make(),
        ];
    }
}
