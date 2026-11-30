<?php

namespace App\Filament\Resources\FacilityPhotos\Pages;

use App\Filament\Resources\FacilityPhotos\FacilityPhotoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFacilityPhoto extends EditRecord
{
    protected static string $resource = FacilityPhotoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
