<?php

namespace App\Filament\Resources\HmsActivities\Pages;

use App\Filament\Resources\HmsActivities\HmsActivityResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHmsActivity extends EditRecord
{
    protected static string $resource = HmsActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
