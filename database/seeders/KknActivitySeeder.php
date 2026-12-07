<?php

namespace Database\Seeders;

use App\Models\KknActivity;
use Illuminate\Database\Seeder;

class KknActivitySeeder extends Seeder
{
    public function run(): void
    {
        if (KknActivity::query()->exists()) {
            return;
        }

        foreach (KknActivity::defaultSeedData() as $item) {
            KknActivity::create($item);
        }
    }
}
