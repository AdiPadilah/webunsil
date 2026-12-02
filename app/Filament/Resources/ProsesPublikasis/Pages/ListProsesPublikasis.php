<?php

namespace App\Filament\Resources\ProsesPublikasis\Pages;

use App\Filament\Resources\ProsesPublikasis\ProsesPublikasiResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListProsesPublikasis extends ListRecords
{
    protected static string $resource = ProsesPublikasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('lihatWeb')
                ->label('Lihat di Web')
                ->url(route('informasi-proses-publikasi'), shouldOpenInNewTab: true)
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray'),
            CreateAction::make(),
        ];
    }
}
