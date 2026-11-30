<?php

namespace App\Filament\Resources\KemahasiswaanItems\Pages;

use App\Filament\Resources\KemahasiswaanItems\KemahasiswaanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKemahasiswaanItem extends EditRecord
{
    protected static string $resource = KemahasiswaanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
