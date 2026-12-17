<?php

namespace App\Filament\Resources\KurikulumItems\Pages;

use App\Filament\Pages\KelolaKurikulum;
use App\Filament\Resources\KurikulumItems\KurikulumItemResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListKurikulumItems extends ListRecords
{
    protected static string $resource = KurikulumItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('kelolaKurikulum')
                ->label('Edit Mata Kuliah & CPL')
                ->url(KelolaKurikulum::getUrl())
                ->icon(Heroicon::OutlinedBookOpen)
                ->color('info'),
            Action::make('lihatWeb')
                ->label('Lihat di Web')
                ->url(route('kurikulum'), shouldOpenInNewTab: true)
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray'),
            CreateAction::make(),
        ];
    }
}
