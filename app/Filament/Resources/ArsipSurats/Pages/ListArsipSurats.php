<?php

namespace App\Filament\Resources\ArsipSurats\Pages;

use App\Filament\Resources\ArsipSurats\ArsipSuratResource;
use App\Models\ArsipSurat;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class ListArsipSurats extends ListRecords
{
    protected static string $resource = ArsipSuratResource::class;

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('lihatAdministrasiSurat')
                ->label('Lihat Halaman Publik')
                ->url(route('administrasi.surat'), shouldOpenInNewTab: true)
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray'),
            CreateAction::make()
                ->label('Tambah Surat'),
        ];
    }

    /**
     * @return array<string, Tab>
     */
    public function getTabs(): array
    {
        $counts = ArsipSurat::query()
            ->selectRaw('kategori, count(*) as total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori');

        return [
            'semua' => Tab::make('Semua')
                ->badge((int) $counts->sum()),
            'masuk' => Tab::make('Surat Masuk')
                ->badge((int) ($counts[ArsipSurat::KATEGORI_MASUK] ?? 0))
                ->modifyQueryUsing(static fn (Builder $query): Builder => $query->where('kategori', ArsipSurat::KATEGORI_MASUK)),
            'keluar' => Tab::make('Surat Keluar')
                ->badge((int) ($counts[ArsipSurat::KATEGORI_KELUAR] ?? 0))
                ->modifyQueryUsing(static fn (Builder $query): Builder => $query->where('kategori', ArsipSurat::KATEGORI_KELUAR)),
            'tugas' => Tab::make('Surat Tugas')
                ->badge((int) ($counts[ArsipSurat::KATEGORI_TUGAS] ?? 0))
                ->modifyQueryUsing(static fn (Builder $query): Builder => $query->where('kategori', ArsipSurat::KATEGORI_TUGAS)),
            'keputusan' => Tab::make('Surat Keputusan')
                ->badge((int) ($counts[ArsipSurat::KATEGORI_KEPUTUSAN] ?? 0))
                ->modifyQueryUsing(static fn (Builder $query): Builder => $query->where('kategori', ArsipSurat::KATEGORI_KEPUTUSAN)),
        ];
    }
}
