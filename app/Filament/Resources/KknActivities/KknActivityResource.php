<?php

namespace App\Filament\Resources\KknActivities;

use App\Filament\Resources\KknActivities\Pages\CreateKknActivity;
use App\Filament\Resources\KknActivities\Pages\EditKknActivity;
use App\Filament\Resources\KknActivities\Pages\ListKknActivities;
use App\Filament\Resources\KknActivities\Schemas\KknActivityForm;
use App\Filament\Resources\KknActivities\Tables\KknActivityTable;
use App\Models\KknActivity;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class KknActivityResource extends Resource
{
    protected static ?string $model = KknActivity::class;

    protected static ?string $navigationLabel = 'Program KKN';

    protected static ?string $modelLabel = 'Kegiatan KKN';

    protected static ?string $pluralModelLabel = 'Program KKN';

    protected static string | UnitEnum | null $navigationGroup = 'Publikasi & Informasi';

    protected static ?int $navigationSort = 11;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedGlobeAlt;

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
        return KknActivityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KknActivityTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKknActivities::route('/'),
            'create' => CreateKknActivity::route('/create'),
            'edit' => EditKknActivity::route('/{record}/edit'),
        ];
    }
}
