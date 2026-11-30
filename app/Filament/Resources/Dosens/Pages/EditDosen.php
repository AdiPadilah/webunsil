<?php

namespace App\Filament\Resources\Dosens\Pages;

use App\Filament\Resources\Dosens\DosenResource;
use App\Models\Buku;
use App\Models\Dosen;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditDosen extends EditRecord
{
    protected static string $resource = DosenResource::class;

    /**
     * @var array<int, int>
     */
    protected array $initialBukuIds = [];

    protected function beforeSave(): void
    {
        /** @var Dosen $record */
        $record = $this->getRecord();
        $this->initialBukuIds = $record->bukus()->pluck('bukus.id')->map(fn ($id): int => (int) $id)->all();
    }

    protected function afterSave(): void
    {
        /** @var Dosen $record */
        $record = $this->getRecord();
        $currentBukuIds = $record->bukus()->pluck('bukus.id')->map(fn ($id): int => (int) $id)->all();
        $detachedIds = array_values(array_diff($this->initialBukuIds, $currentBukuIds));

        if ($detachedIds === []) {
            return;
        }

        $routes = array_values(array_filter([
            filled($record->slug) ? 'dosen.' . $record->slug : null,
            $record->profile_route,
        ]));

        if ($routes !== []) {
            Buku::query()
                ->whereIn('id', $detachedIds)
                ->whereIn('penulis_route', $routes)
                ->update(['penulis_route' => null]);
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('lihatProfil')
                ->label('Lihat Profil di Web')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(function (): ?string {
                    /** @var Dosen $record */
                    $record = $this->getRecord();

                    return $record->profile_url ?: route('dosen.show', $record->slug);
                }, shouldOpenInNewTab: true)
                ->visible(fn (): bool => (bool) $this->getRecord()->is_published),
            DeleteAction::make(),
        ];
    }
}
