<?php

namespace App\Models;

use App\Models\Concerns\ResolvesPublicImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class KknActivity extends Model
{
    use ResolvesPublicImage;

    protected $fillable = [
        'periode',
        'meta_info',
        'judul',
        'ringkasan',
        'article_slug',
        'berita_label',
        'photos',
        'videos',
        'urutan',
        'is_published',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'photos' => 'array',
            'videos' => 'array',
            'urutan' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * @return list<array{url: string, alt: string, fit: string, position: string}>
     */
    public function resolvedPhotos(): array
    {
        $items = is_array($this->photos) ? $this->photos : [];
        $resolved = [];

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $url = static::resolvePublicUrl($item['image'] ?? $item['url'] ?? null);
            if ($url === null) {
                continue;
            }

            $fit = ($item['fit'] ?? 'cover') === 'contain' ? 'contain bg-white' : 'cover object-center';
            $position = trim((string) ($item['position'] ?? ''));

            if ($position !== '' && $fit !== 'contain bg-white') {
                $fit = 'cover';
            }

            $resolved[] = [
                'url' => $url,
                'alt' => trim((string) ($item['alt'] ?? '')) ?: $this->judul,
                'fit' => $fit,
                'position' => $position,
            ];
        }

        return $resolved;
    }

    /**
     * @return list<string>
     */
    public function resolvedVideos(): array
    {
        $items = is_array($this->videos) ? $this->videos : [];
        $resolved = [];

        foreach ($items as $item) {
            $path = is_array($item) ? ($item['video'] ?? $item['url'] ?? null) : $item;
            $url = static::resolvePublicUrl(is_string($path) ? $path : null);
            if ($url !== null) {
                $resolved[] = $url;
            }
        }

        return $resolved;
    }

    public function resolvedArticleUrl(): ?string
    {
        $slug = trim((string) $this->article_slug);

        return $slug !== '' ? route('berita.show', $slug) : null;
    }

    /**
     * Exact default data matching public KKN page.
     *
     * @return list<array<string, mixed>>
     */
    public static function defaultSeedData(): array
    {
        return [
            [
                'periode' => 'Periode 1 T.A. 2026/2027',
                'meta_info' => 'Tasikmalaya, 5 Desember 2026 · Daring via Zoom Meeting',
                'judul' => 'UNSIL Lepas Peserta KKN Periode 1 T.A. 2026/2027 Secara Daring, Usung Tema Pemberdayaan Masyarakat Desa di Era Industri 4.0',
                'ringkasan' => 'Rektor Universitas Siliwangi <strong>Prof. Dr. Eng. Ir. Aripin, IPU., ASEAN Eng.</strong> melalui LPPM UNSIL secara resmi melepas ribuan peserta KKN Periode 1 T.A. 2026/2027 kepada Pemerintah Kabupaten Tasikmalaya (diwakili Kabag Tapem Setda <strong>Agianto Ahmad Tahir, S.STP., M.Si.</strong>) dan Pemerintah Kota Tasikmalaya (diwakili Staf Ahli Bidang Kemasyarakatan <strong>dr. Uus Supangat, M.KM.</strong>). Mengusung tema <em>&ldquo;Pemberdayaan Masyarakat Desa Melalui KKN Tematik di Era Industri 4.0 untuk Mendukung Pencapaian Tujuan Pembangunan Berkelanjutan (SDGs)&rdquo;</em>.',
                'article_slug' => 'peluncuran-kkn-unsil-periode-1-tahun-akademik-2026-2027',
                'berita_label' => 'Baca Berita Lengkap',
                'photos' => [
                    [
                        'image' => 'images/kkn-2026/zoom-pimpinan-daerah.jpg',
                        'alt' => 'Dokumentasi Pelepasan KKN Periode 1 T.A. 2026/2027 Universitas Siliwangi',
                        'fit' => 'cover',
                        'position' => '',
                    ],
                    [
                        'image' => 'images/kkn-2026/banner-tema.jpg',
                        'alt' => 'Tema Pelepasan Peserta KKN Periode I T.A. 2026/2027 Universitas Siliwangi',
                        'fit' => 'contain',
                        'position' => '',
                    ],
                    [
                        'image' => 'images/kkn-2026/zoom-pelepasan.jpg',
                        'alt' => 'Zoom Meeting Pelepasan KKN Periode 1 T.A. 2026/2027 Universitas Siliwangi',
                        'fit' => 'cover',
                        'position' => '',
                    ],
                    [
                        'image' => 'images/kkn-2026/zoom-peserta-1.jpg',
                        'alt' => 'Peserta KKN Periode 1 T.A. 2026/2027 Universitas Siliwangi',
                        'fit' => 'cover',
                        'position' => '',
                    ],
                    [
                        'image' => 'images/kkn-2026/zoom-peserta-2.jpg',
                        'alt' => 'Peserta KKN Periode 1 T.A. 2026/2027 Universitas Siliwangi',
                        'fit' => 'cover',
                        'position' => '',
                    ],
                    [
                        'image' => 'images/kkn-2026/zoom-sambutan-lppm.jpg',
                        'alt' => 'Dokumentasi Pelepasan KKN Periode 1 T.A. 2026/2027 Universitas Siliwangi',
                        'fit' => 'cover',
                        'position' => '',
                    ],
                    [
                        'image' => 'images/kkn-2026/zoom-sambutan-irani.jpg',
                        'alt' => 'Dokumentasi Pelepasan KKN Periode 1 T.A. 2026/2027 Universitas Siliwangi',
                        'fit' => 'cover',
                        'position' => '',
                    ],
                    [
                        'image' => 'images/kkn-2026/zoom-lppm-mc.jpg',
                        'alt' => 'Dokumentasi Pelepasan KKN Periode 1 T.A. 2026/2027 Universitas Siliwangi',
                        'fit' => 'cover',
                        'position' => '',
                    ],
                    [
                        'image' => 'images/kkn-2026/poster.jpg',
                        'alt' => 'Poster Peluncuran KKN UNSIL Gelombang ke-1 T.A. 2026/2027',
                        'fit' => 'contain',
                        'position' => '',
                    ],
                    [
                        'image' => 'images/kkn-2026/foto-bimbingan-1.jpg',
                        'alt' => 'Dokumentasi Mahasiswa KKN Teknik Sipil UNSIL',
                        'fit' => 'cover',
                        'position' => '50% 62%',
                    ],
                    [
                        'image' => 'images/kkn-2026/foto-bimbingan-2.jpg',
                        'alt' => 'Dokumentasi Mahasiswa KKN Teknik Sipil UNSIL',
                        'fit' => 'cover',
                        'position' => '',
                    ],
                ],
                'videos' => [
                    ['video' => 'videos/kkn-2026/pelepasan-kkn-1.mp4'],
                    ['video' => 'videos/kkn-2026/pelepasan-kkn-2.mp4'],
                ],
                'urutan' => 1,
                'is_published' => true,
            ],
        ];
    }
}
