<?php

use App\Models\KurikulumItem;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        if (KurikulumItem::query()->exists()) {
            return;
        }

        foreach (KurikulumItem::defaultSeedData() as $item) {
            KurikulumItem::create($item);
        }
    }

    public function down(): void
    {
        KurikulumItem::query()->delete();
    }
};
