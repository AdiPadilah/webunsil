<?php

namespace App\Filament\Resources\PesertaKerjaPraktiks\Pages;

use App\Filament\Resources\PesertaKerjaPraktiks\PesertaKerjaPraktikResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPesertaKerjaPraktik extends EditRecord
{
    protected static string $resource = PesertaKerjaPraktikResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
