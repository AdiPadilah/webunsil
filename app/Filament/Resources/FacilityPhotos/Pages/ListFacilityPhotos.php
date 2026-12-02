<?php

namespace App\Filament\Resources\FacilityPhotos\Pages;

use App\Filament\Resources\FacilityPhotos\FacilityPhotoResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListFacilityPhotos extends ListRecords
{
    protected static string $resource = FacilityPhotoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('lihatWeb')
                ->label('Lihat di Web')
                ->url(route('fasilitas'), shouldOpenInNewTab: true)
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray'),
            CreateAction::make(),
        ];
    }
}
