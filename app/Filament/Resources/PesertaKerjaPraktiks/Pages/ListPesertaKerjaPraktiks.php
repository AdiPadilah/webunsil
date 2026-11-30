<?php

namespace App\Filament\Resources\PesertaKerjaPraktiks\Pages;

use App\Filament\Resources\PesertaKerjaPraktiks\PesertaKerjaPraktikResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListPesertaKerjaPraktiks extends ListRecords
{
    protected static string $resource = PesertaKerjaPraktikResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('lihatWeb')
                ->label('Lihat di Web')
                ->url(route('daftar-kerja-praktik'), shouldOpenInNewTab: true)
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray'),
            CreateAction::make(),
        ];
    }
}
