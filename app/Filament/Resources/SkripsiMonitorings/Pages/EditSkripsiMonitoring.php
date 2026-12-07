<?php

namespace App\Filament\Resources\SkripsiMonitorings\Pages;

use App\Filament\Resources\SkripsiMonitorings\SkripsiMonitoringResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSkripsiMonitoring extends EditRecord
{
    protected static string $resource = SkripsiMonitoringResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
