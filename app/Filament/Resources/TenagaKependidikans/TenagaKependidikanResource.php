<?php

namespace App\Filament\Resources\TenagaKependidikans;

use App\Filament\Resources\TenagaKependidikans\Pages\CreateTenagaKependidikan;
use App\Filament\Resources\TenagaKependidikans\Pages\EditTenagaKependidikan;
use App\Filament\Resources\TenagaKependidikans\Pages\ListTenagaKependidikans;
use App\Filament\Resources\TenagaKependidikans\Schemas\TenagaKependidikanForm;
use App\Filament\Resources\TenagaKependidikans\Tables\TenagaKependidikanTable;
use App\Models\TenagaKependidikan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class TenagaKependidikanResource extends Resource
{
    protected static ?string $model = TenagaKependidikan::class;

    protected static ?string $navigationLabel = 'Tenaga Kependidikan';

    protected static ?string $modelLabel = 'Tenaga Kependidikan';

    protected static ?string $pluralModelLabel = 'Tenaga Kependidikan';

    protected static string | UnitEnum | null $navigationGroup = 'Publikasi & Informasi';

    protected static ?int $navigationSort = 5;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return TenagaKependidikanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TenagaKependidikanTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTenagaKependidikans::route('/'),
            'create' => CreateTenagaKependidikan::route('/create'),
            'edit' => EditTenagaKependidikan::route('/{record}/edit'),
        ];
    }
}
