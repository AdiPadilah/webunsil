<?php

namespace App\Filament\Resources\KerjaPraktiks\Pages;

use App\Filament\Resources\KerjaPraktiks\KerjaPraktikResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListKerjaPraktiks extends ListRecords
{
    protected static string $resource = KerjaPraktikResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('lihatAlurKp')
                ->label('Lihat Alur KP')
                ->url(route('alur-pengurusan-kerja-praktik'), shouldOpenInNewTab: true)
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray'),
            Action::make('lihatAlurSkripsi')
                ->label('Lihat Alur Skripsi')
                ->url(route('alur-pengurusan-skripsi'), shouldOpenInNewTab: true)
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray'),
            Action::make('lihatJalurPublikasi')
                ->label('Lihat Jalur Publikasi')
                ->url(route('alur-kelulusan-jalur-publikasi'), shouldOpenInNewTab: true)
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray'),
            CreateAction::make(),
        ];
    }
}
