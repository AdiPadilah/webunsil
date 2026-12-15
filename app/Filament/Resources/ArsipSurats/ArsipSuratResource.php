<?php

namespace App\Filament\Resources\ArsipSurats;

use App\Filament\Resources\ArsipSurats\Pages\CreateArsipSurat;
use App\Filament\Resources\ArsipSurats\Pages\EditArsipSurat;
use App\Filament\Resources\ArsipSurats\Pages\ListArsipSurats;
use App\Filament\Resources\ArsipSurats\Schemas\ArsipSuratForm;
use App\Filament\Resources\ArsipSurats\Tables\ArsipSuratTable;
use App\Models\ArsipSurat;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ArsipSuratResource extends Resource
{
    protected static ?string $model = ArsipSurat::class;

    protected static ?string $navigationLabel = 'Administrasi Surat';

    protected static ?string $modelLabel = 'Administrasi Surat';

    protected static ?string $pluralModelLabel = 'Administrasi Surat';

    protected static ?string $slug = 'administrasi-surat';

    protected static string | UnitEnum | null $navigationGroup = 'Layanan Akademik';

    protected static ?int $navigationSort = 9;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedArchiveBox;

    protected static ?string $recordTitleAttribute = 'perihal';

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
        return ArsipSuratForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ArsipSuratTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListArsipSurats::route('/'),
            'create' => CreateArsipSurat::route('/create'),
            'edit' => EditArsipSurat::route('/{record}/edit'),
        ];
    }
}
