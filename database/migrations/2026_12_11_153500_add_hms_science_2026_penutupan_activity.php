<?php

use App\Models\HmsActivity;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        HmsActivity::updateOrCreate(
            [
                'jenis' => HmsActivity::JENIS_AKTIVITAS,
                'tautan_url' => 'https://www.instagram.com/share/D8jSFfi5M',
            ],
            [
                'judul' => 'Penutupan Rangkaian Siliwangi Civil Engineering Creativity (SCIENCE) 2026',
                'tag' => 'Kegiatan HMS • SCIENCE 2026',
                'tanggal_label' => '24 Oktober 2026',
                'ringkasan' => "Rangkaian acara Siliwangi Civil Engineering Creativity (SCIENCE) 2026 telah tuntas pada Sabtu, 24 Oktober 2026.\n\nSeluruh mahasiswa Teknik Sipil sudah menunjukkan kesolidan dan kreativitas mereka. Berbagai acara seperti Kompetisi Internal, Seminar Nasional, Lomba Desain Jembatan Nasional, Kunjungan Ilmiah, dan puncaknya Civil Concert telah sukses dilaksanakan oleh Himpunan Mahasiswa Sipil (HMS).\n\nKeberhasilan SCIENCE 2026 tidak lepas dari kerjasama antara Program Studi Teknik Sipil, HMS FT Unsil, dan Fakultas Teknik.\n\nSampai jumpa lagi di SCIENCE 2027! Kibarkan bendera Teknik Sipil di berbagai kancah kompetisi nasional dan internasional. BRAVO~",
                'gambar' => 'images/hms-science-2026-penutupan.jpg',
                'video_file' => null,
                'tautan_label' => 'Lihat di Instagram (@sipilunsil)',
                'urutan' => 0,
                'is_published' => true,
            ]
        );
    }

    public function down(): void
    {
        HmsActivity::query()
            ->where('jenis', HmsActivity::JENIS_AKTIVITAS)
            ->where('tautan_url', 'https://www.instagram.com/share/D8jSFfi5M')
            ->delete();
    }
};
