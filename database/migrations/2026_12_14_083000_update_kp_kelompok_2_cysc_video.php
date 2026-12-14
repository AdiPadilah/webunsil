<?php

use App\Models\DokumentasiKerjaPraktik;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $sourcePath = public_path('videos/kp/kp-angkatan-2023-3.mp4');
        $storagePath = 'dokumentasi-kp/kp-angkatan-2023-3.mp4';

        if (! app()->runningUnitTests() && is_file($sourcePath)) {
            $contents = file_get_contents($sourcePath);
            if ($contents !== false) {
                Storage::disk('public')->put($storagePath, $contents);
            }
        }

        if (app()->runningUnitTests()) {
            return;
        }

        DokumentasiKerjaPraktik::query()
            ->where('media_file', $storagePath)
            ->orWhere('judul', 'Kelompok 2_Proyek CYSC')
            ->update([
                'judul' => 'Kelompok 2_Proyek Pembangunan Asrama Atlet dan Prasarana Pendukung CYSC',
                'caption' => 'Video dokumentasi kegiatan Kerja Praktik mahasiswa Program Studi S-1 Teknik Sipil UNSIL Kelompok 2 pada Proyek Pembangunan Asrama Atlet dan Prasarana Pendukung CYSC.',
                'media_type' => 'video',
                'is_published' => true,
            ]);
    }

    public function down(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        DokumentasiKerjaPraktik::query()
            ->where('media_file', 'dokumentasi-kp/kp-angkatan-2023-3.mp4')
            ->update([
                'judul' => 'Kelompok 2_Proyek CYSC',
                'caption' => 'Rekaman dokumentasi aktivitas Kerja Praktik mahasiswa Teknik Sipil Universitas Siliwangi Angkatan 2023.',
            ]);
    }
};
