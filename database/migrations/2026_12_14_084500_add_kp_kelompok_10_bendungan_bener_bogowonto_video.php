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

        $file = 'kp-kelompok-10-bendungan-bener-bogowonto.mp4';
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
                'judul' => 'Kelompok 10_Proyek Pembangunan Bendungan Bener S. Bogowonto',
                'video_url' => null,
                'caption' => 'Video dokumentasi kegiatan Kerja Praktik mahasiswa Program Studi S-1 Teknik Sipil UNSIL Kelompok 10 pada Proyek Pembangunan Bendungan Bener S. Bogowonto.',
                'urutan' => ((int) DokumentasiKerjaPraktik::max('urutan')) + 1,
                'is_published' => true,
            ]
        );
    }

    public function down(): void
    {
        DokumentasiKerjaPraktik::query()
            ->where('media_file', 'dokumentasi-kp/kp-kelompok-10-bendungan-bener-bogowonto.mp4')
            ->delete();
    }
};
