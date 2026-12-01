<?php

namespace App\Filament\Resources\DokumentasiKerjaPraktiks\Pages;

use App\Filament\Resources\DokumentasiKerjaPraktiks\DokumentasiKerjaPraktikResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDokumentasiKerjaPraktik extends EditRecord
{
    protected static string $resource = DokumentasiKerjaPraktikResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
