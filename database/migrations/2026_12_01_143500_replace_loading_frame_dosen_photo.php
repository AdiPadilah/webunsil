<?php

use App\Models\FacilityPhoto;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        FacilityPhoto::query()
            ->where('facility_key', 'laboratorium')
            ->where('image', 'images/laboratorium/lab-struktur-loading-frame-dosen.jpg')
            ->update(['image' => 'images/laboratorium/lab-struktur-loading-frame-wide.jpg']);

        FacilityPhoto::clearCache();
    }

    public function down(): void
    {
        FacilityPhoto::query()
            ->where('facility_key', 'laboratorium')
            ->where('image', 'images/laboratorium/lab-struktur-loading-frame-wide.jpg')
            ->update(['image' => 'images/laboratorium/lab-struktur-loading-frame-dosen.jpg']);

        FacilityPhoto::clearCache();
    }
};
