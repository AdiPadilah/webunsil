<?php

namespace Database\Seeders;

use App\Models\KurikulumItem;
use Illuminate\Database\Seeder;

class KurikulumItemSeeder extends Seeder
{
    public function run(): void
    {
        if (KurikulumItem::query()->exists()) {
            return;
        }

        foreach (KurikulumItem::defaultSeedData() as $item) {
            KurikulumItem::create($item);
        }
    }
}
