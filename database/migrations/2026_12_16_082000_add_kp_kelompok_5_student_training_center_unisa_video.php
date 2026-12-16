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

        $file = 'kp-kelompok-5-proyek-gedung-student-training-center-universitas-aisyiyah-yogyakarta.mp4';
        $source = public_path('videos/kp/' . $file);
        $target = 'dokumentasi-kp/' . $file;

        if (is_file($source) && ! Storage::disk('public')->exists($target)) {
            Storage::disk('public')->put($target, file_get_contents($source));
        }

        DokumentasiKerjaPraktik::updateOrCreate(
            ['media_file' => $target],
            [
                'angkatan' => '2023',
                'media_type' => 'video',
                'judul' => "Kelompok 5_Proyek Gedung Student Training Center Universitas 'Aisyiyah Yogyakarta",
                'video_url' => null,
                'caption' => "Video dokumentasi kegiatan Kerja Praktik mahasiswa Program Studi S-1 Teknik Sipil UNSIL Kelompok 5 pada Proyek Gedung Student Training Center Universitas 'Aisyiyah Yogyakarta.",
                'urutan' => ((int) DokumentasiKerjaPraktik::max('urutan')) + 1,
                'is_published' => true,
            ]
        );
    }

    public function down(): void
    {
        DokumentasiKerjaPraktik::query()
            ->where('media_file', 'dokumentasi-kp/kp-kelompok-5-proyek-gedung-student-training-center-universitas-aisyiyah-yogyakarta.mp4')
            ->delete();
    }
};
