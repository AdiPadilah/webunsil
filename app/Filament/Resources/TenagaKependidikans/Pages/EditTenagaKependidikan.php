<?php

namespace App\Filament\Resources\TenagaKependidikans\Pages;

use App\Filament\Resources\TenagaKependidikans\TenagaKependidikanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTenagaKependidikan extends EditRecord
{
    protected static string $resource = TenagaKependidikanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
