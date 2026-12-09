<?php

use App\Models\FacilityPhoto;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        foreach (FacilityPhoto::defaultCatalog()['ruang-komunal'] ?? [] as $index => $item) {
            FacilityPhoto::updateOrCreate(
                [
                    'facility_key' => 'ruang-komunal',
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
        FacilityPhoto::query()
            ->where('facility_key', 'ruang-komunal')
            ->whereIn('image', [
                'images/ruang-komunal-8.jpg',
                'images/ruang-komunal-9.jpg',
                'images/ruang-komunal-10.jpg',
            ])
            ->delete();

        FacilityPhoto::clearCache();
    }
};
