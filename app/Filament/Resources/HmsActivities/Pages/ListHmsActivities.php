<?php

namespace App\Filament\Resources\HmsActivities\Pages;

use App\Filament\Resources\HmsActivities\HmsActivityResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListHmsActivities extends ListRecords
{
    protected static string $resource = HmsActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('lihatWeb')
                ->label('Lihat di Web')
                ->url(route('himpunan-mahasiswa'), shouldOpenInNewTab: true)
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray'),
            CreateAction::make(),
        ];
    }
}
