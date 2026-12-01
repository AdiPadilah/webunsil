<?php

use App\Models\FacilityPhoto;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        FacilityPhoto::query()
            ->where('facility_key', 'laboratorium')
            ->where('image', 'images/laboratorium/lab-mrk-bim-revit.jpg')
            ->delete();

        FacilityPhoto::clearCache();
    }

    public function down(): void
    {
        // Foto lab-mrk-bim-revit.jpg sudah dihapus atas permintaan user.
    }
};
