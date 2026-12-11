<?php

namespace App\Filament\Resources\HmsActivities;

use App\Filament\Resources\HmsActivities\Pages\CreateHmsActivity;
use App\Filament\Resources\HmsActivities\Pages\EditHmsActivity;
use App\Filament\Resources\HmsActivities\Pages\ListHmsActivities;
use App\Filament\Resources\HmsActivities\Schemas\HmsActivityForm;
use App\Filament\Resources\HmsActivities\Tables\HmsActivityTable;
use App\Models\HmsActivity;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class HmsActivityResource extends Resource
{
    protected static ?string $model = HmsActivity::class;

    protected static ?string $navigationLabel = 'Himpunan Mahasiswa Sipil (HMS)';

    protected static ?string $modelLabel = 'Kegiatan HMS';

    protected static ?string $pluralModelLabel = 'Himpunan Mahasiswa Sipil (HMS)';

    protected static string | UnitEnum | null $navigationGroup = 'Publikasi & Informasi';

    protected static ?int $navigationSort = 10;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedMegaphone;

    protected static ?string $recordTitleAttribute = 'judul';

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
        return HmsActivityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HmsActivityTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHmsActivities::route('/'),
            'create' => CreateHmsActivity::route('/create'),
            'edit' => EditHmsActivity::route('/{record}/edit'),
        ];
    }
}
