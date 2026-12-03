<?php

namespace App\Filament\Resources\KurikulumItems;

use App\Filament\Resources\KurikulumItems\Pages\CreateKurikulumItem;
use App\Filament\Resources\KurikulumItems\Pages\EditKurikulumItem;
use App\Filament\Resources\KurikulumItems\Pages\ListKurikulumItems;
use App\Filament\Resources\KurikulumItems\Schemas\KurikulumItemForm;
use App\Filament\Resources\KurikulumItems\Tables\KurikulumItemTable;
use App\Models\KurikulumItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class KurikulumItemResource extends Resource
{
    protected static ?string $model = KurikulumItem::class;

    protected static ?string $navigationLabel = 'Kurikulum & KBK';

    protected static ?string $modelLabel = 'Bidang Keahlian';

    protected static ?string $pluralModelLabel = 'Kurikulum & Bidang Keahlian';

    protected static string | UnitEnum | null $navigationGroup = 'Layanan Akademik';

    protected static ?int $navigationSort = 6;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedAcademicCap;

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
        return KurikulumItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KurikulumItemTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKurikulumItems::route('/'),
            'create' => CreateKurikulumItem::route('/create'),
            'edit' => EditKurikulumItem::route('/{record}/edit'),
        ];
    }
}
