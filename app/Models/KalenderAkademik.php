<?php

namespace App\Models;

use App\Models\Concerns\ResolvesPublicImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class KalenderAkademik extends Model
{
    use ResolvesPublicImage;

    public const KATEGORI_KALENDER = 'kalender';

    public const KATEGORI_PEDOMAN = 'pedoman';

    protected $fillable = [
        'kategori',
        'tahun_akademik',
        'judul',
        'nomor_dokumen',
        'keterangan',
        'status_label',
        'file_pdf',
        'poster_image',
        'is_active',
        'urutan',
        'is_published',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'urutan' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function kategoriOptions(): array
    {
        return [
            self::KATEGORI_KALENDER => 'Kalender Akademik',
            self::KATEGORI_PEDOMAN => 'Pedoman Akademik',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeKalender(Builder $query): Builder
    {
        return $query->where('kategori', self::KATEGORI_KALENDER);
    }

    public function scopePedoman(Builder $query): Builder
    {
        return $query->where('kategori', self::KATEGORI_PEDOMAN);
    }

    public function getKategoriLabelAttribute(): string
    {
        return static::kategoriOptions()[$this->kategori] ?? ucfirst((string) $this->kategori);
    }

    public function getFilePdfUrlAttribute(): ?string
    {
        return static::resolvePublicUrl($this->file_pdf);
    }

    public function getPosterImageUrlAttribute(): ?string
    {
        return static::resolvePublicUrl($this->poster_image);
    }

    public function getFileSizeLabelAttribute(): string
    {
        $path = static::resolvePublicLocalPath($this->file_pdf);

        if ($path !== null && is_file($path)) {
            $bytes = filesize($path);
            if (is_int($bytes) && $bytes > 0) {
                return number_format($bytes / 1048576, 1) . ' MB';
            }
        }

        return 'PDF';
    }

    /**
     * Exact UNSIL academic calendar SKs and Pedoman Akademik documents.
     *
     * @return list<array<string, mixed>>
     */
    public static function defaultSeedData(): array
    {
        return [
            [
                'kategori' => self::KATEGORI_KALENDER,
                'tahun_akademik' => '2026/2027',
                'judul' => 'Kalender Akademik UNSIL TA 2026/2027',
                'nomor_dokumen' => 'Keputusan Rektor Nomor 964/UN58/P/2026 (28 April 2026)',
                'keterangan' => null,
                'status_label' => 'Berlaku',
                'file_pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2026-2027.pdf',
                'poster_image' => 'documents/kalender-akademik/poster-kalender-akademik-2026-2027.png',
                'is_active' => true,
                'urutan' => 1,
                'is_published' => true,
            ],
            [
                'kategori' => self::KATEGORI_KALENDER,
                'tahun_akademik' => '2025/2026',
                'judul' => 'Kalender Akademik UNSIL TA 2025/2026',
                'nomor_dokumen' => 'Keputusan Rektor Nomor 686 Tahun 2025',
                'keterangan' => null,
                'status_label' => null,
                'file_pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2025-2026.pdf',
                'poster_image' => 'documents/kalender-akademik/poster-kalender-akademik-2025-2026.png',
                'is_active' => false,
                'urutan' => 2,
                'is_published' => true,
            ],
            [
                'kategori' => self::KATEGORI_KALENDER,
                'tahun_akademik' => '2024/2025',
                'judul' => 'Kalender Akademik UNSIL TA 2024/2025',
                'nomor_dokumen' => 'Surat Pengantar & SK Kalender Akademik TA 2024/2025',
                'keterangan' => null,
                'status_label' => null,
                'file_pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2024-2025.pdf',
                'poster_image' => null,
                'is_active' => false,
                'urutan' => 3,
                'is_published' => true,
            ],
            [
                'kategori' => self::KATEGORI_KALENDER,
                'tahun_akademik' => '2023/2024',
                'judul' => 'Kalender Akademik UNSIL TA 2023/2024',
                'nomor_dokumen' => 'SK Rektor tentang Kalender Akademik TA 2023/2024',
                'keterangan' => null,
                'status_label' => null,
                'file_pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2023-2024.pdf',
                'poster_image' => null,
                'is_active' => false,
                'urutan' => 4,
                'is_published' => true,
            ],
            [
                'kategori' => self::KATEGORI_KALENDER,
                'tahun_akademik' => '2022/2023',
                'judul' => 'Kalender Akademik UNSIL TA 2022/2023',
                'nomor_dokumen' => 'Dokumen Kalender Akademik TA 2022/2023',
                'keterangan' => null,
                'status_label' => null,
                'file_pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2022-2023.pdf',
                'poster_image' => null,
                'is_active' => false,
                'urutan' => 5,
                'is_published' => true,
            ],
            [
                'kategori' => self::KATEGORI_KALENDER,
                'tahun_akademik' => '2021/2022',
                'judul' => 'Kalender Akademik UNSIL TA 2021/2022',
                'nomor_dokumen' => 'Dokumen Kalender Akademik TA 2021/2022',
                'keterangan' => null,
                'status_label' => null,
                'file_pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2021-2022.pdf',
                'poster_image' => null,
                'is_active' => false,
                'urutan' => 6,
                'is_published' => true,
            ],
            [
                'kategori' => self::KATEGORI_KALENDER,
                'tahun_akademik' => '2020/2021',
                'judul' => 'Kalender Akademik UNSIL TA 2020/2021',
                'nomor_dokumen' => 'Dokumen Kalender Akademik TA 2020/2021',
                'keterangan' => null,
                'status_label' => null,
                'file_pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2020-2021.pdf',
                'poster_image' => null,
                'is_active' => false,
                'urutan' => 7,
                'is_published' => true,
            ],
            [
                'kategori' => self::KATEGORI_KALENDER,
                'tahun_akademik' => '2019/2020',
                'judul' => 'Kalender Akademik UNSIL TA 2019/2020',
                'nomor_dokumen' => 'SK Kalender Akademik TA 2019/2020',
                'keterangan' => null,
                'status_label' => null,
                'file_pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2019-2020.pdf',
                'poster_image' => null,
                'is_active' => false,
                'urutan' => 8,
                'is_published' => true,
            ],
            [
                'kategori' => self::KATEGORI_KALENDER,
                'tahun_akademik' => '2018/2019',
                'judul' => 'Kalender Akademik UNSIL TA 2018/2019',
                'nomor_dokumen' => 'SK Kalender Akademik TA 2018/2019',
                'keterangan' => null,
                'status_label' => null,
                'file_pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2018-2019.pdf',
                'poster_image' => null,
                'is_active' => false,
                'urutan' => 9,
                'is_published' => true,
            ],
            [
                'kategori' => self::KATEGORI_KALENDER,
                'tahun_akademik' => '2017/2018',
                'judul' => 'Kalender Akademik UNSIL TA 2017/2018',
                'nomor_dokumen' => 'SK Kalender Akademik TA 2017/2018',
                'keterangan' => null,
                'status_label' => null,
                'file_pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2017-2018.pdf',
                'poster_image' => null,
                'is_active' => false,
                'urutan' => 10,
                'is_published' => true,
            ],
            [
                'kategori' => self::KATEGORI_KALENDER,
                'tahun_akademik' => '2016/2017',
                'judul' => 'Kalender Akademik UNSIL TA 2016/2017',
                'nomor_dokumen' => 'SK Kalender Akademik TA 2016/2017',
                'keterangan' => null,
                'status_label' => null,
                'file_pdf' => 'documents/kalender-akademik/sk-kalender-akademik-2016-2017.pdf',
                'poster_image' => null,
                'is_active' => false,
                'urutan' => 11,
                'is_published' => true,
            ],
            [
                'kategori' => self::KATEGORI_PEDOMAN,
                'tahun_akademik' => null,
                'judul' => 'Peraturan Rektor UNSIL Nomor 8 Tahun 2026 tentang Pedoman Akademik di Universitas Siliwangi',
                'nomor_dokumen' => null,
                'keterangan' => 'Ditetapkan 11 September 2026 (69 halaman, 22 Bab, 140 Pasal). Menggantikan Peraturan Rektor Nomor 7 dan Nomor 8 Tahun 2023.',
                'status_label' => 'Berlaku',
                'file_pdf' => 'documents/pedoman-akademik/peraturan-rektor-8-tahun-2026-pedoman-akademik-unsil.pdf',
                'poster_image' => null,
                'is_active' => true,
                'urutan' => 1,
                'is_published' => true,
            ],
        ];
    }
}
