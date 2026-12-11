<?php

use App\Models\HmsActivity;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        HmsActivity::updateOrCreate(
            [
                'jenis' => HmsActivity::JENIS_VIDEO,
                'video_file' => 'videos/hms/abutment-hms-pengabdian-masyarakat.mp4',
            ],
            [
                'judul' => 'Abutment Himpunan Mahasiswa Siliwangi (HMS), Pengabdian kepada Masyarakat',
                'tag' => 'Video Kegiatan • Pengabdian Masyarakat',
                'tanggal_label' => null,
                'ringkasan' => 'Dokumentasi video kegiatan Abutment Himpunan Mahasiswa Siliwangi (HMS) dalam program Pengabdian kepada Masyarakat.',
                'gambar' => null,
                'tautan_label' => null,
                'tautan_url' => null,
                'urutan' => 2,
                'is_published' => true,
            ]
        );
    }

    public function down(): void
    {
        HmsActivity::query()
            ->where('jenis', HmsActivity::JENIS_VIDEO)
            ->where('video_file', 'videos/hms/abutment-hms-pengabdian-masyarakat.mp4')
            ->delete();
    }
};
