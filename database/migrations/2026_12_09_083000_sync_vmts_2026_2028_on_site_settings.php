<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $defaults = SiteSetting::defaults();

        SiteSetting::query()->each(function (SiteSetting $setting) use ($defaults): void {
            $setting->forceFill([
                'visi_teks' => $defaults['visi_teks'],
                'visi_deskripsi' => $defaults['visi_deskripsi'],
                'misi_items' => $defaults['misi_items'],
            ])->saveQuietly();
        });
    }

    public function down(): void
    {
        // Pembaruan rumusan VMTS 2026-2028 dipertahankan saat rollback.
    }
};
