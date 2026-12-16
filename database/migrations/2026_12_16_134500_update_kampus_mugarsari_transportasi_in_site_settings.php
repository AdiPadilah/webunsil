<?php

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

        SiteSetting::query()->each(function (SiteSetting $setting): void {
            $items = is_array($setting->lokasi_transportasi) ? $setting->lokasi_transportasi : [];

            $updated = array_map(static function (mixed $item): mixed {
                if (! is_array($item)) {
                    return $item;
                }

                $poin = trim((string) ($item['poin'] ?? ''));

                if ($poin === '±3 km dari Stasiun Tasikmalaya') {
                    $item['poin'] = '±7 km dari Stasiun Tasikmalaya';
                } elseif ($poin === '±1 km dari Terminal Indihiang') {
                    $item['poin'] = '±12 km dari Terminal Indihiang';
                }

                return $item;
            }, $items);

            if ($updated !== $items) {
                $setting->update(['lokasi_transportasi' => $updated]);
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        SiteSetting::query()->each(function (SiteSetting $setting): void {
            $items = is_array($setting->lokasi_transportasi) ? $setting->lokasi_transportasi : [];

            $reverted = array_map(static function (mixed $item): mixed {
                if (! is_array($item)) {
                    return $item;
                }

                $poin = trim((string) ($item['poin'] ?? ''));

                if ($poin === '±7 km dari Stasiun Tasikmalaya') {
                    $item['poin'] = '±3 km dari Stasiun Tasikmalaya';
                } elseif ($poin === '±12 km dari Terminal Indihiang') {
                    $item['poin'] = '±1 km dari Terminal Indihiang';
                }

                return $item;
            }, $items);

            if ($reverted !== $items) {
                $setting->update(['lokasi_transportasi' => $reverted]);
            }
        });
    }
};
