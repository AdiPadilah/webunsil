<?php

use App\Models\Mitra;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $seed = Mitra::defaultPksSeedData();

        Mitra::updateOrCreate(
            ['nama' => $seed['nama']],
            ['galeri' => $seed['galeri']]
        );
    }

    public function down(): void
    {
        // Keep seeded gallery state reversible only via prior migration.
    }
};
