<?php

namespace App\Models;

use App\Models\Concerns\ResolvesPublicImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Mitra extends Model
{
    use ResolvesPublicImage;

    protected $fillable = [
        'nama',
        'kategori',
        'logo',
        'galeri',
        'deskripsi',
        'periode',
        'tautan_url',
        'urutan',
        'is_published',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'galeri' => 'array',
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
            'industri' => 'Industri & BUMN Karya',
            'pemerintah' => 'Pemerintah & Instansi',
            'akademik' => 'Perguruan Tinggi & Riset',
            'asosiasi' => 'Asosiasi Profesi',
        ];
    }

    public function getKategoriLabelAttribute(): string
    {
        return static::kategoriOptions()[$this->kategori] ?? ucfirst((string) $this->kategori);
    }

    public function getLogoUrlAttribute(): ?string
    {
        return static::resolvePublicUrl($this->logo);
    }

    /**
     * Normalize stored gallery items into public image URLs and captions.
     *
     * @return array<int, array{url: string, caption: string}>
     */
    public function resolvedGallery(): array
    {
        return collect($this->galeri ?? [])
            ->map(function (mixed $item, int $index): ?array {
                $path = is_array($item) ? ($item['gambar'] ?? $item['image'] ?? null) : $item;
                $url = is_string($path) ? static::resolvePublicUrl($path) : null;
                if ($url === null) {
                    return null;
                }

                $caption = is_array($item) ? trim((string) ($item['caption'] ?? $item['judul'] ?? '')) : '';

                return [
                    'url' => $url,
                    'caption' => $caption,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultPksSeedData(): array
    {
        return [
            'nama' => 'Perjanjian Kerja Sama (PKS) antara FT UNSIL dan FT UNS',
            'kategori' => 'akademik',
            'logo' => null,
            'galeri' => [
                [
                    'gambar' => 'images/kolaborasi/pks-ft-unsil-ft-uns/foto-1.jpg',
                    'caption' => '',
                ],
                [
                    'gambar' => 'images/kolaborasi/pks-ft-unsil-ft-uns/foto-4.jpg',
                    'caption' => '',
                ],
                [
                    'gambar' => 'images/kolaborasi/pks-ft-unsil-ft-uns/foto-6.jpg',
                    'caption' => '',
                ],
                [
                    'gambar' => 'images/kolaborasi/pks-ft-unsil-ft-uns/foto-7.jpg',
                    'caption' => '',
                ],
            ],
            'deskripsi' => 'Penandatanganan Perjanjian Kerja Sama (PKS) serta kunjungan fasilitas laboratorium dan kolaborasi riset antara Fakultas Teknik Universitas Siliwangi (FT UNSIL) dan Fakultas Teknik Universitas Sebelas Maret (FT UNS), Surakarta.',
            'periode' => '15 Oktober 2026',
            'tautan_url' => null,
            'urutan' => 1,
            'is_published' => true,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultSidangS3UnsSeedData(): array
    {
        return [
            'nama' => 'Implementasi PKS antara FT UNSIL dan FT UNS: Penguji Eksternal untuk Sidang Akhir Program S3 UNS (Promovendus Sri Wanto)',
            'kategori' => 'akademik',
            'logo' => null,
            'galeri' => [
                [
                    'gambar' => 'images/kolaborasi/implementasi-pks-sidang-s3-uns/foto-1.jpg',
                    'caption' => '',
                ],
                [
                    'gambar' => 'images/kolaborasi/implementasi-pks-sidang-s3-uns/foto-3.jpg',
                    'caption' => '',
                ],
                [
                    'gambar' => 'images/kolaborasi/implementasi-pks-sidang-s3-uns/foto-4.jpg',
                    'caption' => '',
                ],
                [
                    'gambar' => 'images/kolaborasi/implementasi-pks-sidang-s3-uns/foto-5.jpg',
                    'caption' => '',
                ],
            ],
            'deskripsi' => 'Implementasi Perjanjian Kerja Sama (PKS) antara Fakultas Teknik Universitas Siliwangi (FT UNSIL) dan Fakultas Teknik Universitas Sebelas Maret (FT UNS) melalui penugasan dosen Teknik Sipil UNSIL sebagai Penguji Eksternal pada Sidang Akhir Program Doktor (S-3) Pascasarjana Teknik Sipil FT UNS bagi Promovendus Sri Wanto, S.T., M.T.',
            'periode' => '29 Oktober 2026',
            'tautan_url' => null,
            'urutan' => 2,
            'is_published' => true,
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
