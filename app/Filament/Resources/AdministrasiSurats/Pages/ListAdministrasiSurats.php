<?php

namespace App\Filament\Resources\AdministrasiSurats\Pages;

use App\Filament\Resources\AdministrasiSurats\AdministrasiSuratResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListAdministrasiSurats extends ListRecords
{
    protected static string $resource = AdministrasiSuratResource::class;

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('bukaGeneratorProdi')
                ->label('Buka Generator Surat')
                ->url(route('administrasi', ['tab' => 'prodi']), shouldOpenInNewTab: true)
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray'),
            CreateAction::make(),
        ];
    }
}
