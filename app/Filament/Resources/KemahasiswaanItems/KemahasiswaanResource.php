<?php

namespace App\Filament\Resources\KemahasiswaanItems;

use App\Filament\Resources\KemahasiswaanItems\Pages\CreateKemahasiswaanItem;
use App\Filament\Resources\KemahasiswaanItems\Pages\EditKemahasiswaanItem;
use App\Filament\Resources\KemahasiswaanItems\Pages\ListKemahasiswaanItems;
use App\Filament\Resources\KemahasiswaanItems\Schemas\KemahasiswaanItemForm;
use App\Filament\Resources\KemahasiswaanItems\Tables\KemahasiswaanItemTable;
use App\Models\KemahasiswaanItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class KemahasiswaanResource extends Resource
{
    protected static ?string $model = KemahasiswaanItem::class;

    protected static ?string $slug = 'kemahasiswaan-alumni';

    protected static ?string $navigationLabel = 'HMS & Ikatan Alumni';

    protected static ?string $modelLabel = 'Program Kemahasiswaan / Alumni';

    protected static ?string $pluralModelLabel = 'HMS & Ikatan Alumni';

    protected static string | UnitEnum | null $navigationGroup = 'Publikasi & Informasi';

    protected static ?int $navigationSort = 9;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $recordTitleAttribute = 'judul';

    public static function form(Schema $schema): Schema
    {
        return KemahasiswaanItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KemahasiswaanItemTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKemahasiswaanItems::route('/'),
            'create' => CreateKemahasiswaanItem::route('/create'),
            'edit' => EditKemahasiswaanItem::route('/{record}/edit'),
        ];
    }
}
