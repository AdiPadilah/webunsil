<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        SiteSetting::query()->get()->each(function (SiteSetting $setting): void {
            $items = $setting->misi_items;
            if (! is_array($items)) {
                return;
            }

            $changed = false;
            foreach ($items as $idx => $item) {
                $desc = $item['deskripsi'] ?? null;
                if (! is_string($desc)) {
                    continue;
                }

                $updated = str_replace('(Outcome-Based Education)', 'Outcome-Based Education', $desc);
                if ($updated !== $desc) {
                    $items[$idx]['deskripsi'] = $updated;
                    $changed = true;
                }
            }

            if ($changed) {
                $setting->forceFill(['misi_items' => $items])->save();
            }
        });
    }

    public function down(): void
    {
        // Format italic OBE pada Misi 1 dipertahankan.
    }
};
