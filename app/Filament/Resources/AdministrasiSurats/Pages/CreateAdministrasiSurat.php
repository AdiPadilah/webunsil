<?php

namespace App\Filament\Resources\AdministrasiSurats\Pages;

use App\Filament\Resources\AdministrasiSurats\AdministrasiSuratResource;
use App\Models\AdministrasiSurat;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateAdministrasiSurat extends CreateRecord
{
    protected static string $resource = AdministrasiSuratResource::class;

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordCreation(array $data): Model
    {
        $existing = AdministrasiSurat::findExistingDuplicate($data);
        if ($existing !== null) {
            $existing->update($data);

            return $existing;
        }

        return static::getModel()::create($data);
    }
}
