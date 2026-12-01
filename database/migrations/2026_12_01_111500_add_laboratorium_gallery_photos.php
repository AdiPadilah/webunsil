<?php

use App\Models\FacilityPhoto;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        if (app()->runningUnitTests() && ! FacilityPhoto::query()->exists()) {
            return;
        }

        foreach (FacilityPhoto::defaultCatalog()['laboratorium'] ?? [] as $index => $item) {
            FacilityPhoto::firstOrCreate(
                [
                    'facility_key' => 'laboratorium',
                    'image' => $item['image'],
                ],
                [
                    'title' => $item['title'],
                    'urutan' => $index + 1,
                    'is_published' => true,
                ]
            );
        }

        FacilityPhoto::clearCache();
    }

    public function down(): void
    {
        // Foto dokumentasi laboratorium tetap disimpan.
    }
};
