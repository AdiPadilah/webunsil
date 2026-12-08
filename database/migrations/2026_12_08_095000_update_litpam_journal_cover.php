<?php

use App\Models\Penelitian;
use Database\Seeders\PenelitianSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        if (app()->runningUnitTests() && ! Penelitian::query()->exists()) {
            return;
        }

        (new PenelitianSeeder())->run();
    }

    public function down(): void
    {
        // Sampul Journal of Authentic Research tidak dihapus saat rollback.
    }
};
