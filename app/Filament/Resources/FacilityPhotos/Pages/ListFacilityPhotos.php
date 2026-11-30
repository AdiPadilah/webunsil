<?php

namespace App\Filament\Resources\FacilityPhotos\Pages;

use App\Filament\Resources\FacilityPhotos\FacilityPhotoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFacilityPhotos extends ListRecords
{
    protected static string $resource = FacilityPhotoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
