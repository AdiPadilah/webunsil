<?php

namespace App\Filament\Resources\SkripsiMonitorings\Widgets;

use App\Models\SkripsiMonitoring;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SkripsiMonitoringStatsWidget extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    /**
     * @var int | array<string, ?int> | null
     */
    protected int | array | null $columns = ['default' => 1, 'sm' => 2, 'xl' => 4];

    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        $total = SkripsiMonitoring::count();
        $bimbingan = SkripsiMonitoring::query()
            ->where(function ($query): void {
                $query->whereNotNull('pembimbing_1')->where('pembimbing_1', '!=', '')
                    ->orWhere(function ($sub): void {
                        $sub->whereNotNull('pembimbing_2')->where('pembimbing_2', '!=', '');
                    });
            })
            ->count();
        $pengujian = SkripsiMonitoring::query()
            ->where(function ($query): void {
                $query->whereNotNull('penguji_1')->where('penguji_1', '!=', '')
                    ->orWhere(function ($sub): void {
                        $sub->whereNotNull('penguji_2')->where('penguji_2', '!=', '');
                    });
            })
            ->count();
        $lulus = SkripsiMonitoring::where('status', 'Validasi Kelulusan')->count();

        return [
            Stat::make('Total Mahasiswa', $total)
                ->description('Data Monitoring Skripsi')
                ->icon(Heroicon::OutlinedUsers)
                ->color('primary'),
            Stat::make('Penugasan Bimbingan', $bimbingan)
                ->description('Memiliki Pembimbing 1 / 2')
                ->icon(Heroicon::OutlinedAcademicCap)
                ->color('info'),
            Stat::make('Penugasan Pengujian', $pengujian)
                ->description('Memiliki Penguji 1 / 2')
                ->icon(Heroicon::OutlinedClipboardDocumentList)
                ->color('warning'),
            Stat::make('Validasi Kelulusan', $lulus)
                ->description('Tahap akhir validasi')
                ->icon(Heroicon::OutlinedDocumentCheck)
                ->color('success'),
        ];
    }
}
