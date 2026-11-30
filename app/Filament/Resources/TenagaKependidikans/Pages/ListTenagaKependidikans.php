<?php

namespace App\Filament\Resources\TenagaKependidikans\Pages;

use App\Filament\Resources\TenagaKependidikans\TenagaKependidikanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTenagaKependidikans extends ListRecords
{
    protected static string $resource = TenagaKependidikanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
