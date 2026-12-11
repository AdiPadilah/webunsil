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

        $defaults = SiteSetting::defaults();

        SiteSetting::query()->get()->each(function (SiteSetting $setting) use ($defaults): void {
            $setting->forceFill([
                'home_prodi_cards' => $defaults['home_prodi_cards'],
                'home_kegiatan_cards' => $defaults['home_kegiatan_cards'],
            ])->save();
        });
    }

    public function down(): void
    {
        // Biarkan konfigurasi kartu beranda tersimpan pada rollback parsial.
    }
};
