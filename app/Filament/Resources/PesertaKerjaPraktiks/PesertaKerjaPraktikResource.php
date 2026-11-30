<?php

namespace App\Filament\Resources\PesertaKerjaPraktiks;

use App\Filament\Resources\PesertaKerjaPraktiks\Pages\CreatePesertaKerjaPraktik;
use App\Filament\Resources\PesertaKerjaPraktiks\Pages\EditPesertaKerjaPraktik;
use App\Filament\Resources\PesertaKerjaPraktiks\Pages\ListPesertaKerjaPraktiks;
use App\Filament\Resources\PesertaKerjaPraktiks\Schemas\PesertaKerjaPraktikForm;
use App\Filament\Resources\PesertaKerjaPraktiks\Tables\PesertaKerjaPraktikTable;
use App\Models\PesertaKerjaPraktik;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PesertaKerjaPraktikResource extends Resource
{
    protected static ?string $model = PesertaKerjaPraktik::class;

    protected static ?string $navigationLabel = 'Peserta Kerja Praktik';

    protected static ?string $modelLabel = 'Peserta Kerja Praktik';

    protected static ?string $pluralModelLabel = 'Peserta Kerja Praktik';

    protected static string | UnitEnum | null $navigationGroup = 'Layanan Akademik';

    protected static ?int $navigationSort = 3;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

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
        return PesertaKerjaPraktikForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PesertaKerjaPraktikTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPesertaKerjaPraktiks::route('/'),
            'create' => CreatePesertaKerjaPraktik::route('/create'),
            'edit' => EditPesertaKerjaPraktik::route('/{record}/edit'),
        ];
    }
}
