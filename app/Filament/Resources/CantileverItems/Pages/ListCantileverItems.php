<?php

namespace App\Filament\Resources\CantileverItems\Pages;

use App\Filament\Resources\CantileverItems\CantileverItemResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListCantileverItems extends ListRecords
{
    protected static string $resource = CantileverItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('lihatWeb')
                ->label('Lihat Halaman Publik')
                ->url(route('cantilever'), shouldOpenInNewTab: true)
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray'),
            CreateAction::make(),
        ];
    }
}
