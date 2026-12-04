<?php

use App\Models\Laboratorium;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        if (Laboratorium::query()->exists()) {
            return;
        }

        foreach (Laboratorium::defaultSeedData() as $item) {
            Laboratorium::create($item);
        }
    }

    public function down(): void
    {
        Laboratorium::query()->delete();
    }
};
