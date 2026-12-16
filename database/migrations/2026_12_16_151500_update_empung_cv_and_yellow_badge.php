<?php

use App\Models\Dosen;
use Database\Seeders\DosenBiodataSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $profile = DosenBiodataSeeder::profiles()['empung'] ?? null;
        if (! is_array($profile)) {
            return;
        }

        $dosen = Dosen::where('slug', 'empung')->first();
        if (! $dosen) {
            return;
        }

        $dosen->forceFill($profile)->save();
    }

    public function down(): void
    {
        // Biodata resmi Dr. Ir. Empung, M.T. dipertahankan pada rollback parsial.
    }
};
