<?php

namespace App\Filament\Resources\ProsesPublikasis\Pages;

use App\Filament\Resources\ProsesPublikasis\ProsesPublikasiResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProsesPublikasi extends EditRecord
{
    protected static string $resource = ProsesPublikasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
