<?php

use App\Models\Penelitian;
use App\Models\Pengabdian;
use Database\Seeders\PenelitianSeeder;
use Database\Seeders\PengabdianSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        if (app()->runningUnitTests() && ! Penelitian::query()->exists() && ! Pengabdian::query()->exists()) {
            return;
        }

        (new PenelitianSeeder())->run();
        (new PengabdianSeeder())->run();
    }

    public function down(): void
    {
        // Sampul jurnal tidak dihapus saat rollback.
    }
};
