<?php

use App\Models\FacilityPhoto;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        foreach (FacilityPhoto::defaultCatalog()['laboratorium'] ?? [] as $item) {
            FacilityPhoto::query()
                ->where('facility_key', 'laboratorium')
                ->where('image', $item['image'])
                ->update(['title' => $item['title']]);
        }

        FacilityPhoto::clearCache();
    }

    public function down(): void
    {
        // Pembaruan judul galeri laboratorium tanpa tanda strip.
    }
};
