<?php

namespace Database\Seeders;

use App\Models\HmsActivity;
use Illuminate\Database\Seeder;

class HmsActivitySeeder extends Seeder
{
    public function run(): void
    {
        if (HmsActivity::query()->exists()) {
            return;
        }

        foreach (HmsActivity::defaultSeedData() as $item) {
            HmsActivity::create($item);
        }
    }
}
