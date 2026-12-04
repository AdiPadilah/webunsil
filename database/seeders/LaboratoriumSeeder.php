<?php

namespace Database\Seeders;

use App\Models\Laboratorium;
use Illuminate\Database\Seeder;

class LaboratoriumSeeder extends Seeder
{
    public function run(): void
    {
        if (Laboratorium::query()->exists()) {
            return;
        }

        foreach (Laboratorium::defaultSeedData() as $item) {
            Laboratorium::create($item);
        }
    }
}
