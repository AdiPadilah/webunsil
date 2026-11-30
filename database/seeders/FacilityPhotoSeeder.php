<?php

namespace Database\Seeders;

use App\Models\FacilityPhoto;
use Illuminate\Database\Seeder;

class FacilityPhotoSeeder extends Seeder
{
    public function run(): void
    {
        foreach (FacilityPhoto::defaultCatalog() as $facilityKey => $items) {
            foreach ($items as $index => $item) {
                FacilityPhoto::firstOrCreate(
                    [
                        'facility_key' => $facilityKey,
                        'image' => $item['image'],
                    ],
                    [
                        'title' => $item['title'],
                        'urutan' => $index + 1,
                        'is_published' => true,
                    ]
                );
            }
        }
    }
}
