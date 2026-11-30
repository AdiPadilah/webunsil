<?php

namespace Database\Seeders;

use App\Models\FacilityPhoto;
use Illuminate\Database\Seeder;

class FacilityPhotoSeeder extends Seeder
{
    public function run(): void
    {
        $legacyPhoto = FacilityPhoto::query()
            ->where('facility_key', 'kelas')
            ->where('image', 'images/kelas-2.jpg')
            ->first();

        if ($legacyPhoto) {
            $alreadyInAula = FacilityPhoto::query()
                ->where('facility_key', 'aula')
                ->where('image', 'images/aula-1.jpg')
                ->exists();

            if ($alreadyInAula) {
                $legacyPhoto->delete();
            } else {
                $legacyPhoto->update([
                    'facility_key' => 'aula',
                    'title' => 'Ruang Aula 1',
                    'image' => 'images/aula-1.jpg',
                    'urutan' => 1,
                ]);
            }
        }

        FacilityPhoto::query()
            ->where('facility_key', 'kelas')
            ->where('image', 'images/kelas-3.jpg')
            ->update(['title' => 'Ruang Kelas 2', 'urutan' => 2]);

        FacilityPhoto::query()
            ->where('facility_key', 'ruang-kbk')
            ->whereIn('image', ['images/ruang-kbk-3.jpg', 'images/ruang-kbk-4.jpg'])
            ->delete();

        FacilityPhoto::query()
            ->where('facility_key', 'ruang-sidang')
            ->where('image', 'images/ruang-sidang-4.jpg')
            ->delete();

        FacilityPhoto::query()
            ->where('facility_key', 'ruang-sidang')
            ->where('image', 'images/ruang-sidang-2.jpg')
            ->update(['title' => 'Ruang Sidang 2', 'urutan' => 2]);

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
