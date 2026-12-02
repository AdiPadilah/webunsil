<?php

namespace App\Filament\Resources\KerjaPraktiks;

use App\Filament\Resources\KerjaPraktiks\Pages\CreateKerjaPraktik;
use App\Filament\Resources\KerjaPraktiks\Pages\EditKerjaPraktik;
use App\Filament\Resources\KerjaPraktiks\Pages\ListKerjaPraktiks;
use App\Filament\Resources\KerjaPraktiks\Schemas\KerjaPraktikForm;
use App\Filament\Resources\KerjaPraktiks\Tables\KerjaPraktikTable;
use App\Models\KerjaPraktik;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class KerjaPraktikResource extends Resource
{
    protected static ?string $model = KerjaPraktik::class;

    protected static ?string $navigationLabel = 'Panduan KP, Skripsi & Publikasi';

    protected static ?string $modelLabel = 'Panduan KP, Skripsi & Publikasi';

    protected static ?string $pluralModelLabel = 'Panduan KP, Skripsi & Publikasi';

    protected static string | UnitEnum | null $navigationGroup = 'Layanan Akademik';

    protected static ?int $navigationSort = 2;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static ?string $recordTitleAttribute = 'judul';

    public static function form(Schema $schema): Schema
    {
        return KerjaPraktikForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KerjaPraktikTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKerjaPraktiks::route('/'),
            'create' => CreateKerjaPraktik::route('/create'),
            'edit' => EditKerjaPraktik::route('/{record}/edit'),
        ];
    }
}
