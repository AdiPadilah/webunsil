<?php

use App\Models\DokumentasiKerjaPraktik;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        DokumentasiKerjaPraktik::query()
            ->where('media_file', 'dokumentasi-kp/kp-angkatan-2023-3.mp4')
            ->orWhere('judul', 'Dokumentasi Kerja Praktik Angkatan 2023 (Bagian 3)')
            ->update([
                'judul' => 'Kelompok 2_Proyek CYSC',
            ]);
    }

    public function down(): void
    {
        DokumentasiKerjaPraktik::query()
            ->where('media_file', 'dokumentasi-kp/kp-angkatan-2023-3.mp4')
            ->update([
                'judul' => 'Dokumentasi Kerja Praktik Angkatan 2023 (Bagian 3)',
            ]);
    }
};
