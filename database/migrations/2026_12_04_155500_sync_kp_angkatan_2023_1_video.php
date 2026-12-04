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

        $file = 'kp-angkatan-2023-1.mp4';
        $source = public_path('videos/kp/' . $file);
        $target = 'dokumentasi-kp/' . $file;

        if (is_file($source) && ! Storage::disk('public')->exists($target)) {
            Storage::disk('public')->put($target, file_get_contents($source));
        }

        $existing = DokumentasiKerjaPraktik::query()
            ->whereIn('media_file', [
                'dokumentasi-kp/bxyP4VWg5IBLKpt0oO7ToqiL7AsEXs5JH3om9u1f.mp4',
                $target,
            ])
            ->orWhere('judul', 'Dokumentasi kerja praktik angkatan 2023')
            ->orderBy('id')
            ->first();

        if ($existing) {
            $existing->forceFill([
                'media_file' => $target,
                'media_type' => 'video',
                'is_published' => true,
            ])->save();

            return;
        }

        DokumentasiKerjaPraktik::create([
            'angkatan' => '2023',
            'media_type' => 'video',
            'judul' => 'Dokumentasi kerja praktik angkatan 2023',
            'media_file' => $target,
            'video_url' => 'https://www.instagram.com/reel/Dbevt-Rv3qQ/?utm_source=ig_web_copy_link&bqrl=NTc4MTIwNjQ2YQ==',
            'caption' => "Dari teori di kelas, akhirnya turun ke lapangan juga! 👷‍♂️🏗️\n\nSatu babak baru resmi tuntas! Banyak cerita, kebingungan,sampai momen-momen seru selama Kerja Praktik Angkatan 23 ini. Terima kasih untuk semua proses dan pengalaman berharganya.\n\nUcapan terima kasih sebesar-besarnya kami tujukan kepada seluruh Dosen Teknik Sipil yang telah membimbing, mengajar, dan memberikan ilmu berharga untuk kami.\nTerkhusus untuk Ibu Fitriana Sarifah M.T, terima kasih banyak atas waktu, arahan, kesabaran, dan dukungannya yang luar biasa buat kami! 🙏✨\n\nKP done, next step: Bismillah tugas akhir! 🚀\n\nSIPIL?!SIPIL?!SIPIL\n\n#KerjaPraktik #Angkatan23#HMSFT-UNSIL#TeknikSipil #StoryKP",
            'urutan' => 0,
            'is_published' => true,
        ]);
    }

    public function down(): void
    {
        // Pertahankan rekaman dokumentasi KP angkatan 2023 saat rollback.
    }
};
