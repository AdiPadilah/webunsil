<?php

namespace App\Filament\Resources\DokumentasiKerjaPraktiks\Pages;

use App\Filament\Resources\DokumentasiKerjaPraktiks\DokumentasiKerjaPraktikResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListDokumentasiKerjaPraktiks extends ListRecords
{
    protected static string $resource = DokumentasiKerjaPraktikResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('lihatWeb')
                ->label('Lihat di Web')
                ->url(route('dokumentasi-kerja-praktik'), shouldOpenInNewTab: true)
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray'),
            CreateAction::make(),
        ];
    }
}
