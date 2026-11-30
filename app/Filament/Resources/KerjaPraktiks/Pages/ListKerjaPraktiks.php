<?php

namespace App\Filament\Resources\KerjaPraktiks\Pages;

use App\Filament\Resources\KerjaPraktiks\KerjaPraktikResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKerjaPraktiks extends ListRecords
{
    protected static string $resource = KerjaPraktikResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
