<?php

namespace App\Filament\Resources\KknActivities\Pages;

use App\Filament\Resources\KknActivities\KknActivityResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKknActivity extends EditRecord
{
    protected static string $resource = KknActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
