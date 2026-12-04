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

        $videos = [
            [
                'file' => 'kp-angkatan-2023-2.mp4',
                'judul' => 'Dokumentasi Kerja Praktik Angkatan 2023 (Bagian 2)',
                'caption' => 'Video dokumentasi kegiatan lapangan Kerja Praktik mahasiswa Program Studi S-1 Teknik Sipil UNSIL Angkatan 2023.',
                'urutan' => 1,
            ],
            [
                'file' => 'kp-angkatan-2023-3.mp4',
                'judul' => 'Dokumentasi Kerja Praktik Angkatan 2023 (Bagian 3)',
                'caption' => 'Rekaman dokumentasi aktivitas Kerja Praktik mahasiswa Teknik Sipil Universitas Siliwangi Angkatan 2023.',
                'urutan' => 2,
            ],
        ];

        foreach ($videos as $row) {
            $source = public_path('videos/kp/' . $row['file']);
            $target = 'dokumentasi-kp/' . $row['file'];

            if (is_file($source) && ! Storage::disk('public')->exists($target)) {
                Storage::disk('public')->put($target, file_get_contents($source));
            }

            DokumentasiKerjaPraktik::updateOrCreate(
                ['media_file' => $target],
                [
                    'angkatan' => '2023',
                    'media_type' => 'video',
                    'judul' => $row['judul'],
                    'video_url' => null,
                    'caption' => $row['caption'],
                    'urutan' => $row['urutan'],
                    'is_published' => true,
                ]
            );
        }
    }

    public function down(): void
    {
        DokumentasiKerjaPraktik::query()
            ->whereIn('media_file', [
                'dokumentasi-kp/kp-angkatan-2023-2.mp4',
                'dokumentasi-kp/kp-angkatan-2023-3.mp4',
            ])
            ->delete();
    }
};
