<?php

namespace App\Models;

use App\Models\Concerns\ResolvesPublicImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HmsActivity extends Model
{
    use ResolvesPublicImage;

    public const JENIS_AKTIVITAS = 'aktivitas';

    public const JENIS_VIDEO = 'video';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeVideo(Builder $query): Builder
    {
        return $query->where('jenis', self::JENIS_VIDEO);
    }

    public function scopeAktivitas(Builder $query): Builder
    {
        return $query->where('jenis', self::JENIS_AKTIVITAS);
    }

    /**
     * @return array<string, string>
     */
    public static function jenisOptions(): array
    {
        return [
            self::JENIS_AKTIVITAS => 'Aktivitas / Berita HMS',
            self::JENIS_VIDEO => 'Video Dokumentasi HMS',
        ];
    }

    public function getGambarUrlAttribute(): ?string
    {
        return static::resolvePublicUrl($this->gambar);
    }

    public function getVideoUrlAttribute(): ?string
    {
        $path = trim((string) $this->video_file);
        if ($path === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $clean = ltrim(str_replace('\\', '/', $path), '/');
        if (str_starts_with($clean, 'videos/') || is_file(public_path($clean))) {
            return asset($clean);
        }

        if (Storage::disk('public')->exists($clean) && (app()->runningUnitTests() || is_file(public_path('storage/' . $clean)))) {
            return asset('storage/' . $clean);
        }

        return static::resolvePublicUrl($clean);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function defaultSeedData(): array
    {
        return [
            [
                'jenis' => self::JENIS_VIDEO,
                'judul' => 'Prakaderisasi Utama HMS: Pembelajaran Desain Jembatan Balsa',
                'tag' => 'Video Kegiatan • @hmsft_unsil',
                'tanggal_label' => null,
                'ringkasan' => 'Dokumentasi kegiatan Prakaderisasi Utama oleh Departemen Pengembangan Sumber Daya Mahasiswa (PSDM) HMS FT-UNSIL bersama Angkatan 2024. Mahasiswa merancang dan merakit model jembatan berbahan kayu balsa untuk menguji konsep struktur, gaya, kestabilan, ketelitian, dan efisiensi material.',
                'gambar' => 'images/hms-jembatan-balsa-poster.jpg',
                'video_file' => 'videos/hms/sipil-apresiasi-jembatan-balsa.mp4',
                'tautan_label' => 'Tonton di Instagram (@hmsft_unsil)',
                'tautan_url' => 'https://www.instagram.com/reel/DKQwpd1ocAm/',
                'urutan' => 1,
                'is_published' => true,
            ],
            [
                'jenis' => self::JENIS_VIDEO,
                'judul' => 'Abutment Himpunan Mahasiswa Siliwangi (HMS), Pengabdian kepada Masyarakat',
                'tag' => 'Video Kegiatan • Pengabdian Masyarakat',
                'tanggal_label' => null,
                'ringkasan' => 'Dokumentasi video kegiatan Abutment Himpunan Mahasiswa Siliwangi (HMS) dalam program Pengabdian kepada Masyarakat.',
                'gambar' => null,
                'video_file' => 'videos/hms/abutment-hms-pengabdian-masyarakat.mp4',
                'tautan_label' => null,
                'tautan_url' => null,
                'urutan' => 2,
                'is_published' => true,
            ],
            [
                'jenis' => self::JENIS_AKTIVITAS,
                'judul' => 'Penutupan Rangkaian Siliwangi Civil Engineering Creativity (SCIENCE) 2026',
                'tag' => 'Kegiatan HMS • SCIENCE 2026',
                'tanggal_label' => '24 Oktober 2026',
                'ringkasan' => "Rangkaian acara Siliwangi Civil Engineering Creativity (SCIENCE) 2026 telah tuntas pada Sabtu, 24 Oktober 2026.\n\nSeluruh mahasiswa Teknik Sipil sudah menunjukkan kesolidan dan kreativitas mereka. Berbagai acara seperti Kompetisi Internal, Seminar Nasional, Lomba Desain Jembatan Nasional, Kunjungan Ilmiah, dan puncaknya Civil Concert telah sukses dilaksanakan oleh Himpunan Mahasiswa Sipil (HMS).\n\nKeberhasilan SCIENCE 2026 tidak lepas dari kerjasama antara Program Studi Teknik Sipil, HMS FT Unsil, dan Fakultas Teknik.\n\nSampai jumpa lagi di SCIENCE 2027! Kibarkan bendera Teknik Sipil di berbagai kancah kompetisi nasional dan internasional. BRAVO~",
                'gambar' => 'images/hms-science-2026-penutupan.jpg',
                'video_file' => null,
                'tautan_label' => 'Lihat di Instagram (@sipilunsil)',
                'tautan_url' => 'https://www.instagram.com/share/D8jSFfi5M',
                'urutan' => 0,
                'is_published' => true,
            ],
            [
                'jenis' => self::JENIS_AKTIVITAS,
                'judul' => 'Himpunan Mahasiswa Sipil Universitas Siliwangi Perluas Wawasan Keteknikan melalui Kunjungan Ilmiah ke Bendungan Leuwikeris',
                'tag' => 'Kunjungan Ilmiah • SCIENCE 2026',
                'tanggal_label' => '23 Oktober 2026',
                'ringkasan' => 'HMS UNSIL yang dipimpin Ketua HMS Muhammad Naufal Alwan dan Ketua Pelaksana Restu Ramadhan bersama empat dosen Teknik Sipil meninjau Bendungan Leuwikeris (22/10/2026) bersama Kepala UPB Soni Senjaya Efendi, S.T., M.T. guna mempelajari konstruksi, instrumentasi, deformasi, rembesan, dan bangunan pelimpah.',
                'gambar' => 'images/unsil-kunjungan-leuwikeris.jpeg',
                'video_file' => null,
                'tautan_label' => 'Baca di Website UNSIL',
                'tautan_url' => 'https://unsil.ac.id/2026/10/23/himpunan-mahasiswa-sipil-universitas-siliwangi-perluas-wawasan-keteknikan-melalui-kunjungan-ilmiah-ke-bendungan-leuwikeris/',
                'urutan' => 1,
                'is_published' => true,
            ],
            [
                'jenis' => self::JENIS_AKTIVITAS,
                'judul' => 'Seminar Nasional SCIENCE 2026 Himpunan Mahasiswa Sipil UNSIL Angkat Strategi Pembangunan Jalan Tol Berkelanjutan',
                'tag' => 'Seminar Nasional • SCIENCE 2026',
                'tanggal_label' => '20 Oktober 2026',
                'ringkasan' => 'Digelar di Auditorium Rektorat UNSIL (20/10/2026) dengan tema “Sustainable Strategies for Toll Road Construction and Planning”, menghadirkan Wakil Dekan I Dr. Ir. Yusep Ramdani, Kaprodi Andhy Romdani, Ph.D., dan narasumber Ir. Darmawan Adi Susanto, S.T., M.T., IPU, ASEAN Eng. dari PT Adhi Karya (Persero) Tbk.',
                'gambar' => 'images/unsil-seminar-jalan-tol.jpeg',
                'video_file' => null,
                'tautan_label' => 'Baca di Website UNSIL',
                'tautan_url' => 'https://unsil.ac.id/2026/10/20/seminar-nasional-science-2026-himpunan-mahasiswa-sipil-unsil-angkat-strategi-pembangunan-jalan-tol-berkelanjutan/',
                'urutan' => 2,
                'is_published' => true,
            ],
            [
                'jenis' => self::JENIS_AKTIVITAS,
                'judul' => 'Himpunan Mahasiswa Sipil FT-Unsil Selenggarakan Babak Final National Bridge Design Competition dalam Ajang Bergengsi SCIENCE 2026',
                'tag' => 'Kompetisi Nasional • SCIENCE 2026',
                'tanggal_label' => '20 Oktober 2026',
                'ringkasan' => 'Berlangsung di Aula Gedung Teknik Sipil UNSIL (19/10/2026) bersama juri dosen Teknik Sipil UNSIL, babak final kompetisi rancang jembatan nasional ini menobatkan Tim Joetata (UNDIP) sebagai Juara 1, Tim Eljatar Closingan (UNTIDAR) Juara 2, dan Tim Circle Zenith (UNDIP) Juara 3.',
                'gambar' => 'images/unsil-final-bridge-competition.jpeg',
                'video_file' => null,
                'tautan_label' => 'Baca di Website UNSIL',
                'tautan_url' => 'https://unsil.ac.id/2026/10/20/himpunan-mahasiswa-sipil-ft-unsil-selenggarakan-babak-final-national-bridge-design-competition-dalam-ajang-bergengsi-science-2026/',
                'urutan' => 3,
                'is_published' => true,
            ],
        ];
    }
}
