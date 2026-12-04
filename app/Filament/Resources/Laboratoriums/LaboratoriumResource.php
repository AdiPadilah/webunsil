<?php

namespace App\Filament\Resources\Laboratoriums;

use App\Filament\Resources\Laboratoriums\Pages\CreateLaboratorium;
use App\Filament\Resources\Laboratoriums\Pages\EditLaboratorium;
use App\Filament\Resources\Laboratoriums\Pages\ListLaboratoriums;
use App\Filament\Resources\Laboratoriums\Schemas\LaboratoriumForm;
use App\Filament\Resources\Laboratoriums\Tables\LaboratoriumTable;
use App\Models\Laboratorium;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class LaboratoriumResource extends Resource
{
    protected static ?string $model = Laboratorium::class;

    protected static ?string $slug = 'laboratoriums';

    protected static ?string $navigationLabel = 'Laboratorium & Alat Lab';

    protected static ?string $modelLabel = 'Laboratorium';

    protected static ?string $pluralModelLabel = 'Laboratorium & Alat Lab';

    protected static string | UnitEnum | null $navigationGroup = 'Publikasi & Informasi';

    protected static ?int $navigationSort = 11;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedWrenchScrewdriver;

    protected static ?string $recordTitleAttribute = 'nama';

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
        return LaboratoriumForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LaboratoriumTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLaboratoriums::route('/'),
            'create' => CreateLaboratorium::route('/create'),
            'edit' => EditLaboratorium::route('/{record}/edit'),
        ];
    }
}
