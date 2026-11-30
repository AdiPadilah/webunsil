<?php

namespace App\Filament\Resources\KemahasiswaanItems\Pages;

use App\Filament\Resources\KemahasiswaanItems\KemahasiswaanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKemahasiswaanItems extends ListRecords
{
    protected static string $resource = KemahasiswaanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
