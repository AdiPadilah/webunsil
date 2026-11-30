<?php

namespace App\Filament\Resources\KerjaPraktiks\Pages;

use App\Filament\Resources\KerjaPraktiks\KerjaPraktikResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKerjaPraktik extends EditRecord
{
    protected static string $resource = KerjaPraktikResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
