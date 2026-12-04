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
            $seed
        );
    }

    public function down(): void
    {
        Mitra::query()
            ->where('nama', 'Perjanjian Kerja Sama (PKS) antara FT UNSIL dan FT UNS')
            ->delete();
    }
};
