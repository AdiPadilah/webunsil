<?php

use App\Models\Mitra;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $seed = Mitra::defaultSidangS3UnsSeedData();

        Mitra::updateOrCreate(
            ['nama' => $seed['nama']],
            $seed
        );
    }

    public function down(): void
    {
        Mitra::query()
            ->where('nama', 'Implementasi PKS antara FT UNSIL dan FT UNS: Penguji Eksternal untuk Sidang Akhir Program S3 UNS (Promovendus Sri Wanto)')
            ->delete();
    }
};
