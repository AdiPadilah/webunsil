<?php

namespace App\Filament\Resources\KurikulumItems\Pages;

use App\Filament\Resources\KurikulumItems\KurikulumItemResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKurikulumItem extends EditRecord
{
    protected static string $resource = KurikulumItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
