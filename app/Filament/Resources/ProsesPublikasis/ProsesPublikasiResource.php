<?php

namespace App\Filament\Resources\ProsesPublikasis;

use App\Filament\Resources\ProsesPublikasis\Pages\CreateProsesPublikasi;
use App\Filament\Resources\ProsesPublikasis\Pages\EditProsesPublikasi;
use App\Filament\Resources\ProsesPublikasis\Pages\ListProsesPublikasis;
use App\Filament\Resources\ProsesPublikasis\Schemas\ProsesPublikasiForm;
use App\Filament\Resources\ProsesPublikasis\Tables\ProsesPublikasiTable;
use App\Models\ProsesPublikasi;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ProsesPublikasiResource extends Resource
{
    protected static ?string $model = ProsesPublikasi::class;

    protected static ?string $navigationLabel = 'Informasi Proses Publikasi';

    protected static ?string $modelLabel = 'Proses Publikasi';

    protected static ?string $pluralModelLabel = 'Informasi Proses Publikasi';

    protected static string | UnitEnum | null $navigationGroup = 'Layanan Akademik';

    protected static ?int $navigationSort = 5;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedDocumentCheck;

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
        return ProsesPublikasiForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProsesPublikasiTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProsesPublikasis::route('/'),
            'create' => CreateProsesPublikasi::route('/create'),
            'edit' => EditProsesPublikasi::route('/{record}/edit'),
        ];
    }
}
