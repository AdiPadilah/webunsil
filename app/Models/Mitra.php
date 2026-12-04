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
                    'caption' => $caption !== '' ? $caption : ($this->nama . ' — Foto ' . ($index + 1)),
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
                    'caption' => 'Delegasi Prodi Teknik Sipil FT UNSIL tiba di Fakultas Teknik Universitas Sebelas Maret (UNS), Surakarta.',
                ],
                [
                    'gambar' => 'images/kolaborasi/pks-ft-unsil-ft-uns/foto-2.jpg',
                    'caption' => 'Pembukaan agenda Penandatanganan Perjanjian Kerja Sama (PKS) antara FT UNS dan FT UNSIL.',
                ],
                [
                    'gambar' => 'images/kolaborasi/pks-ft-unsil-ft-uns/foto-3.jpg',
                    'caption' => 'Penandatanganan dan penelaahan dokumen Perjanjian Kerja Sama (PKS) antara FT UNSIL dan FT UNS.',
                ],
                [
                    'gambar' => 'images/kolaborasi/pks-ft-unsil-ft-uns/foto-4.jpg',
                    'caption' => 'Rapat koordinasi kerja sama akademik dan riset bersama pimpinan Fakultas Teknik UNS.',
                ],
                [
                    'gambar' => 'images/kolaborasi/pks-ft-unsil-ft-uns/foto-5.jpg',
                    'caption' => 'Kunjungan delegasi FT UNSIL ke fasilitas Ruang Iklim dan laboratorium di Fakultas Teknik UNS.',
                ],
                [
                    'gambar' => 'images/kolaborasi/pks-ft-unsil-ft-uns/foto-6.jpg',
                    'caption' => 'Peninjauan peralatan pengujian material dan struktur di laboratorium Fakultas Teknik UNS.',
                ],
                [
                    'gambar' => 'images/kolaborasi/pks-ft-unsil-ft-uns/foto-7.jpg',
                    'caption' => 'Diskusi teknis dan kunjungan bengkel laboratorium bersama sivitas akademika Fakultas Teknik UNS.',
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
                    'caption' => 'Promovendus Sri Wanto, S.T., M.T. memaparkan disertasi di hadapan dewan penguji Program Studi Pascasarjana Teknik Sipil FT UNS.',
                ],
                [
                    'gambar' => 'images/kolaborasi/implementasi-pks-sidang-s3-uns/foto-2.jpg',
                    'caption' => 'Foto bersama Promovendus Sri Wanto dengan tim promotor, ko-promotor, penguji internal, dan penguji eksternal dari FT UNSIL.',
                ],
                [
                    'gambar' => 'images/kolaborasi/implementasi-pks-sidang-s3-uns/foto-3.jpg',
                    'caption' => 'Sesi dokumentasi bersama jajaran dewan penguji Sidang Akhir Program Doktor (S-3) Teknik Sipil FT UNS.',
                ],
                [
                    'gambar' => 'images/kolaborasi/implementasi-pks-sidang-s3-uns/foto-4.jpg',
                    'caption' => 'Penguji Eksternal dari FT UNSIL Andhy Romdani, S.T., M.Eng., Ph.D. bersama Promovendus Sri Wanto, S.T., M.T. usai sidang.',
                ],
                [
                    'gambar' => 'images/kolaborasi/implementasi-pks-sidang-s3-uns/foto-5.jpg',
                    'caption' => 'Andhy Romdani, S.T., M.Eng., Ph.D. bertugas sebagai Penguji Eksternal pada Sidang Akhir Program S-3 Teknik Sipil FT UNS.',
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
