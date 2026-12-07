<?php

namespace App\Filament\Resources\SkripsiMonitorings;

use App\Filament\Resources\SkripsiMonitorings\Pages\CreateSkripsiMonitoring;
use App\Filament\Resources\SkripsiMonitorings\Pages\EditSkripsiMonitoring;
use App\Filament\Resources\SkripsiMonitorings\Pages\ListSkripsiMonitorings;
use App\Filament\Resources\SkripsiMonitorings\Schemas\SkripsiMonitoringForm;
use App\Filament\Resources\SkripsiMonitorings\Tables\SkripsiMonitoringTable;
use App\Models\SkripsiMonitoring;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SkripsiMonitoringResource extends Resource
{
    protected static ?string $model = SkripsiMonitoring::class;

    protected static ?string $navigationLabel = 'Monitoring Skripsi';

    protected static ?string $modelLabel = 'Data Skripsi Mahasiswa';

    protected static ?string $pluralModelLabel = 'Monitoring Skripsi';

    protected static string | UnitEnum | null $navigationGroup = 'Layanan Akademik';

    protected static ?int $navigationSort = 7;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $recordTitleAttribute = 'nama_mahasiswa';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'primary';
    }

    public static function form(Schema $schema): Schema
    {
        return SkripsiMonitoringForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SkripsiMonitoringTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSkripsiMonitorings::route('/'),
            'create' => CreateSkripsiMonitoring::route('/create'),
            'edit' => EditSkripsiMonitoring::route('/{record}/edit'),
        ];
    }
}
