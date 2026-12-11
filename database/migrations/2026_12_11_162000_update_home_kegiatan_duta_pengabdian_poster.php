<?php

declare(strict_types=1);

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        $cards = SiteSetting::defaults()['home_kegiatan_cards'];

        SiteSetting::query()->get()->each(function (SiteSetting $setting) use ($cards): void {
            $setting->forceFill([
                'home_kegiatan_cards' => $cards,
            ])->save();
        });
    }

    public function down(): void
    {
        // Biarkan kartu Kegiatan Mahasiswa tetap pada rollback parsial.
    }
};
