<?php

namespace App\Filament\Resources\ArsipSurats\Pages;

use App\Filament\Resources\ArsipSurats\ArsipSuratResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListArsipSurats extends ListRecords
{
    protected static string $resource = ArsipSuratResource::class;

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('lihatAdministrasiSurat')
                ->label('Administrasi Surat')
                ->url(route('administrasi.surat'), shouldOpenInNewTab: true)
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray'),
            CreateAction::make(),
        ];
    }
}
