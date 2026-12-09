<?php

use App\Models\FacilityPhoto;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        FacilityPhoto::query()
            ->where('facility_key', 'ruang-seminar')
            ->where('image', 'images/ruang-seminar-2.jpg')
            ->delete();

        FacilityPhoto::clearCache();
    }

    public function down(): void
    {
        // Foto ruang seminar 2 sudah dihapus dari public/images sehingga tidak direstore.
    }
};
