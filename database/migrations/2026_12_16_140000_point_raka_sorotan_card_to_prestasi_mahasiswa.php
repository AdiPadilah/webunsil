<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $cards = SiteSetting::defaults()['home_prodi_cards'];

        SiteSetting::query()->get()->each(function (SiteSetting $setting) use ($cards): void {
            $setting->forceFill([
                'home_prodi_cards' => $cards,
            ])->save();
        });
    }

    public function down(): void
    {
        // Penyesuaian tautan kartu Muhammad Raka ke /prestasi-mahasiswa dipertahankan.
    }
};
