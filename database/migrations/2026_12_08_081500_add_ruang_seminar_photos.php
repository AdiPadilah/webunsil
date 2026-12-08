<?php

use App\Models\FacilityPhoto;
use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        SiteSetting::query()->get()->each(function (SiteSetting $setting): void {
            $rooms = $setting->fasilitas_ruangan;
            if (! is_array($rooms)) {
                return;
            }

            $changed = false;
            foreach ($rooms as $index => $room) {
                if (! is_array($room) || ($room['key'] ?? null) !== 'ruang-seminar') {
                    continue;
                }

                if (blank($room['fallback'] ?? null)) {
                    $rooms[$index]['fallback'] = 'images/ruang-seminar-1.jpg';
                    $changed = true;
                }
            }

            if ($changed) {
                $setting->update(['fasilitas_ruangan' => $rooms]);
            }
        });

        if (! (app()->runningUnitTests() && ! FacilityPhoto::query()->exists())) {
            foreach (FacilityPhoto::defaultCatalog()['ruang-seminar'] ?? [] as $index => $item) {
                FacilityPhoto::firstOrCreate(
                    [
                        'facility_key' => 'ruang-seminar',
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

        FacilityPhoto::clearCache();
        SiteSetting::clearCache();
    }

    public function down(): void
    {
        FacilityPhoto::query()
            ->where('facility_key', 'ruang-seminar')
            ->whereIn('image', ['images/ruang-seminar-1.jpg', 'images/ruang-seminar-2.jpg'])
            ->delete();

        FacilityPhoto::clearCache();
    }
};
