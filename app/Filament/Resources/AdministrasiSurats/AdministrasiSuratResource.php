<?php

namespace App\Filament\Resources\AdministrasiSurats;

use App\Filament\Resources\AdministrasiSurats\Pages\CreateAdministrasiSurat;
use App\Filament\Resources\AdministrasiSurats\Pages\EditAdministrasiSurat;
use App\Filament\Resources\AdministrasiSurats\Pages\ListAdministrasiSurats;
use App\Filament\Resources\AdministrasiSurats\Schemas\AdministrasiSuratForm;
use App\Filament\Resources\AdministrasiSurats\Tables\AdministrasiSuratTable;
use App\Models\AdministrasiSurat;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AdministrasiSuratResource extends Resource
{
    protected static ?string $model = AdministrasiSurat::class;

    protected static ?string $navigationLabel = 'Surat Administrasi Prodi';

    protected static ?string $modelLabel = 'Surat Administrasi';

    protected static ?string $pluralModelLabel = 'Surat Administrasi Prodi';

    protected static string | UnitEnum | null $navigationGroup = 'Layanan Akademik';

    protected static ?int $navigationSort = 8;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedDocumentCheck;

    protected static ?string $recordTitleAttribute = 'nomor_surat';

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
        return AdministrasiSuratForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AdministrasiSuratTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAdministrasiSurats::route('/'),
            'create' => CreateAdministrasiSurat::route('/create'),
            'edit' => EditAdministrasiSurat::route('/{record}/edit'),
        ];
    }
}
