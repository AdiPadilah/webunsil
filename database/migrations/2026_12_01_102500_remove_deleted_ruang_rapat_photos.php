<?php

use App\Models\FacilityPhoto;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        FacilityPhoto::query()
            ->where('facility_key', 'ruang-rapat')
            ->whereIn('image', ['images/ruang-rapat-2.jpg', 'images/ruang-rapat-4.jpg'])
            ->delete();

        FacilityPhoto::query()
            ->where('facility_key', 'ruang-rapat')
            ->where('image', 'images/ruang-rapat-3.jpg')
            ->update(['title' => 'Ruang Rapat 2', 'urutan' => 2]);

        FacilityPhoto::clearCache();
    }

    public function down(): void
    {
        // Foto ruang kantor sudah dihapus dari public/images sehingga tidak direstore.
    }
};
