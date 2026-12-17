<?php

namespace App\Filament\Resources\CantileverItems;

use App\Filament\Resources\CantileverItems\Pages\CreateCantileverItem;
use App\Filament\Resources\CantileverItems\Pages\EditCantileverItem;
use App\Filament\Resources\CantileverItems\Pages\ListCantileverItems;
use App\Filament\Resources\CantileverItems\Schemas\CantileverItemForm;
use App\Filament\Resources\CantileverItems\Tables\CantileverItemTable;
use App\Models\CantileverItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CantileverItemResource extends Resource
{
    protected static ?string $model = CantileverItem::class;

    protected static ?string $navigationLabel = 'CANTILEVER (HMS)';

    protected static ?string $modelLabel = 'Konten CANTILEVER';

    protected static ?string $pluralModelLabel = 'CANTILEVER (HMS)';

    protected static ?string $slug = 'cantilever-items';

    protected static string | UnitEnum | null $navigationGroup = 'Mahasiswa dan Alumni';

    protected static ?int $navigationSort = 3;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static ?string $recordTitleAttribute = 'judul';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }

    public static function form(Schema $schema): Schema
    {
        return CantileverItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CantileverItemTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCantileverItems::route('/'),
            'create' => CreateCantileverItem::route('/create'),
            'edit' => EditCantileverItem::route('/{record}/edit'),
        ];
    }
}
