<?php

use App\Models\HmsActivity;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        if (HmsActivity::query()->exists()) {
            return;
        }

        foreach (HmsActivity::defaultSeedData() as $item) {
            HmsActivity::create($item);
        }
    }

    public function down(): void
    {
        HmsActivity::query()->delete();
    }
};
