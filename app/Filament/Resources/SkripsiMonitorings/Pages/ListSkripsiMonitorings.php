<?php

namespace App\Filament\Resources\SkripsiMonitorings\Pages;

use App\Filament\Resources\SkripsiMonitorings\SkripsiMonitoringResource;
use App\Filament\Resources\SkripsiMonitorings\Widgets\SkripsiMonitoringStatsWidget;
use App\Models\SiteSetting;
use App\Models\SkripsiMonitoring;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListSkripsiMonitorings extends ListRecords
{
    protected static string $resource = SkripsiMonitoringResource::class;

    /**
     * @return array<class-string>
     */
    protected function getHeaderWidgets(): array
    {
        return [
            SkripsiMonitoringStatsWidget::class,
        ];
    }

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('lihatWeb')
                ->label('Buka Administrasi Web')
                ->url(route('administrasi'), shouldOpenInNewTab: true)
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray'),

            Action::make('aturReferensi')
                ->label('Atur Referensi')
                ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                ->color('info')
                ->modalHeading('Referensi Dosen & Konsentrasi Monitoring Skripsi')
                ->modalDescription('Daftar ini otomatis tersinkron ke dropdown Referensi di halaman /administrasi dan form Monitoring Skripsi.')
                ->fillForm(static function (): array {
                    return [
                        'lecturers_text' => implode("\n", array_keys(SkripsiMonitoring::lecturerOptions())),
                        'concentrations_text' => implode("\n", array_keys(SkripsiMonitoring::concentrationOptions())),
                    ];
                })
                ->schema([
                    Textarea::make('lecturers_text')
                        ->label('Daftar Dosen (satu nama per baris)')
                        ->rows(10)
                        ->required(),
                    Textarea::make('concentrations_text')
                        ->label('Daftar Konsentrasi (satu konsentrasi per baris)')
                        ->rows(6)
                        ->required(),
                ])
                ->action(static function (array $data): void {
                    $parseLines = static fn (string $raw): array => array_values(array_unique(array_filter(array_map(
                        static fn (string $line): string => trim($line),
                        preg_split("/\r\n|\n|\r/", $raw) ?: []
                    ))));

                    $lecturers = $parseLines((string) ($data['lecturers_text'] ?? ''));
                    $concentrations = $parseLines((string) ($data['concentrations_text'] ?? ''));

                    SiteSetting::current()->forceFill([
                        'administrasi_lecturers' => $lecturers,
                        'administrasi_concentrations' => $concentrations !== []
                            ? $concentrations
                            : SkripsiMonitoring::DEFAULT_CONCENTRATIONS,
                    ])->save();

                    Notification::make()
                        ->title('Referensi Monitoring Skripsi diperbarui')
                        ->success()
                        ->send();
                }),

            CreateAction::make(),
        ];
    }
}
