<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        SiteSetting::query()->get()->each(function (SiteSetting $setting): void {
            $stripYearWord = static fn (?string $text): ?string => $text === null
                ? null
                : preg_replace('/\b[Tt]ahun\s+(?=\d{4}\b)/', '', $text);

            $visiTeks = $stripYearWord($setting->visi_teks);
            $visiDeskripsi = $stripYearWord($setting->visi_deskripsi);

            $updates = [];
            if ($visiTeks !== $setting->visi_teks) {
                $updates['visi_teks'] = $visiTeks;
            }
            if ($visiDeskripsi !== $setting->visi_deskripsi) {
                $updates['visi_deskripsi'] = $visiDeskripsi;
            }

            if ($updates !== []) {
                $setting->update($updates);
            }
        });
    }

    public function down(): void
    {
        // Penyesuaian redaksi Visi & Misi dipertahankan pada rollback parsial.
    }
};
