<?php

namespace Database\Seeders;

use App\Models\KalenderAkademik;
use Illuminate\Database\Seeder;

class KalenderAkademikSeeder extends Seeder
{
    public function run(): void
    {
        if (KalenderAkademik::query()->exists()) {
            return;
        }

        foreach (KalenderAkademik::defaultSeedData() as $item) {
            KalenderAkademik::create($item);
        }
    }
}
