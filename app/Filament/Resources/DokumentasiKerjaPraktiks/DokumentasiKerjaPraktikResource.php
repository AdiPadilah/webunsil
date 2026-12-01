<?php

namespace App\Filament\Resources\DokumentasiKerjaPraktiks;

use App\Filament\Resources\DokumentasiKerjaPraktiks\Pages\CreateDokumentasiKerjaPraktik;
use App\Filament\Resources\DokumentasiKerjaPraktiks\Pages\EditDokumentasiKerjaPraktik;
use App\Filament\Resources\DokumentasiKerjaPraktiks\Pages\ListDokumentasiKerjaPraktiks;
use App\Filament\Resources\DokumentasiKerjaPraktiks\Schemas\DokumentasiKerjaPraktikForm;
use App\Filament\Resources\DokumentasiKerjaPraktiks\Tables\DokumentasiKerjaPraktikTable;
use App\Models\DokumentasiKerjaPraktik;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class DokumentasiKerjaPraktikResource extends Resource
{
    protected static ?string $model = DokumentasiKerjaPraktik::class;

    protected static ?string $navigationLabel = 'Dokumentasi Kerja Praktik';

    protected static ?string $modelLabel = 'Dokumentasi Kerja Praktik';

    protected static ?string $pluralModelLabel = 'Dokumentasi Kerja Praktik';

    protected static string | UnitEnum | null $navigationGroup = 'Layanan Akademik';

    protected static ?int $navigationSort = 4;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedPhoto;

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
        return DokumentasiKerjaPraktikForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DokumentasiKerjaPraktikTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDokumentasiKerjaPraktiks::route('/'),
            'create' => CreateDokumentasiKerjaPraktik::route('/create'),
            'edit' => EditDokumentasiKerjaPraktik::route('/{record}/edit'),
        ];
    }
}
