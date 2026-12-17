<?php

namespace App\Filament\Resources\CantileverItems\Pages;

use App\Filament\Resources\CantileverItems\CantileverItemResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCantileverItem extends EditRecord
{
    protected static string $resource = CantileverItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
