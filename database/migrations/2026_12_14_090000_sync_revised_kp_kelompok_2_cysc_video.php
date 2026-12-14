<?php

use App\Models\DokumentasiKerjaPraktik;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        $sourcePath = public_path('videos/kp/kp-angkatan-2023-3.mp4');
        $storagePath = 'dokumentasi-kp/kp-angkatan-2023-3.mp4';

        if (is_file($sourcePath)) {
            $contents = file_get_contents($sourcePath);
            if ($contents !== false) {
                Storage::disk('public')->put($storagePath, $contents);
            }
        }

        DokumentasiKerjaPraktik::updateOrCreate(
            ['media_file' => $storagePath],
            [
                'angkatan' => '2023',
                'media_type' => 'video',
                'judul' => 'Kelompok 2_Proyek Pembangunan Asrama Atlet dan Prasarana Pendukung CYSC',
                'video_url' => null,
                'caption' => 'Video dokumentasi kegiatan Kerja Praktik mahasiswa Program Studi S-1 Teknik Sipil UNSIL Kelompok 2 pada Proyek Pembangunan Asrama Atlet dan Prasarana Pendukung CYSC.',
                'is_published' => true,
            ]
        );
    }

    public function down(): void
    {
        // Video revisi tetap dipertahankan pada rollback parsial.
    }
};
