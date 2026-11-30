<?php

namespace App\Filament\Resources\FacilityPhotos;

use App\Filament\Resources\FacilityPhotos\Pages\CreateFacilityPhoto;
use App\Filament\Resources\FacilityPhotos\Pages\EditFacilityPhoto;
use App\Filament\Resources\FacilityPhotos\Pages\ListFacilityPhotos;
use App\Filament\Resources\FacilityPhotos\Schemas\FacilityPhotoForm;
use App\Filament\Resources\FacilityPhotos\Tables\FacilityPhotoTable;
use App\Models\FacilityPhoto;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class FacilityPhotoResource extends Resource
{
    protected static ?string $model = FacilityPhoto::class;

    protected static ?string $slug = 'galeri-fasilitas';

    protected static ?string $navigationLabel = 'Galeri Fasilitas';

    protected static ?string $modelLabel = 'Foto Fasilitas';

    protected static ?string $pluralModelLabel = 'Galeri Fasilitas';

    protected static string | UnitEnum | null $navigationGroup = 'Publikasi & Informasi';

    protected static ?int $navigationSort = 6;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return FacilityPhotoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FacilityPhotoTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFacilityPhotos::route('/'),
            'create' => CreateFacilityPhoto::route('/create'),
            'edit' => EditFacilityPhoto::route('/{record}/edit'),
        ];
    }
}
