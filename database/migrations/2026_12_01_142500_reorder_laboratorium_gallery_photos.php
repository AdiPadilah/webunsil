<?php

use App\Models\FacilityPhoto;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        foreach (FacilityPhoto::defaultCatalog()['laboratorium'] ?? [] as $index => $item) {
            FacilityPhoto::query()
                ->where('facility_key', 'laboratorium')
                ->where('image', $item['image'])
                ->update(['urutan' => $index + 1]);
        }

        FacilityPhoto::clearCache();
    }

    public function down(): void
    {
        // Urutan galeri laboratorium mengikuti urutan 5 unit laboratorium.
    }
};
