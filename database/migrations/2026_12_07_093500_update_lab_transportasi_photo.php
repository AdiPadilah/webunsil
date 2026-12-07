<?php

use App\Models\FacilityPhoto;
use App\Models\Laboratorium;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $image = 'images/laboratorium/lab-transportasi-praktikum.jpg';

        Laboratorium::query()
            ->where('slug', 'lab-transportasi')
            ->update([
                'foto' => $image,
                'fallback_foto' => 'images/laboratorium/alat-core-drill.jpg',
            ]);

        if (app()->runningUnitTests() && ! FacilityPhoto::query()->exists()) {
            FacilityPhoto::clearCache();

            return;
        }

        if (! FacilityPhoto::query()
            ->where('facility_key', 'laboratorium')
            ->where('image', $image)
            ->exists()) {
            $maxOrder = (int) FacilityPhoto::query()
                ->where('facility_key', 'laboratorium')
                ->max('urutan');

            FacilityPhoto::create([
                'facility_key' => 'laboratorium',
                'title' => 'Lab Rekayasa Transportasi & Jalan Raya: Ruang Uji Perkerasan & Agregat',
                'image' => $image,
                'urutan' => $maxOrder + 1,
                'is_published' => true,
            ]);
        }

        FacilityPhoto::clearCache();
    }

    public function down(): void
    {
        Laboratorium::query()
            ->where('slug', 'lab-transportasi')
            ->update([
                'foto' => 'images/unsil-seminar-jalan-tol.jpeg',
                'fallback_foto' => 'images/gedung-unsil.jpg',
            ]);

        FacilityPhoto::query()
            ->where('facility_key', 'laboratorium')
            ->where('image', 'images/laboratorium/lab-transportasi-praktikum.jpg')
            ->delete();

        FacilityPhoto::clearCache();
    }
};
