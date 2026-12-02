<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class KemahasiswaanItem extends Model
{
    protected $fillable = [
        'bagian',
        'judul',
        'deskripsi',
        'ikon',
        'warna',
        'tautan_label',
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
            'urutan' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function bagianOptions(): array
    {
        return [
            'alumni' => 'Ikatan Alumni (IKATSI)',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function warnaOptions(): array
    {
        return [
            'blue' => 'Biru UNSIL',
            'amber' => 'Emas / Amber',
            'emerald' => 'Hijau Emerald',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function ikonOptions(): array
    {
        return [
            'fa-solid fa-bridge' => 'Jembatan / Teknik Sipil',
            'fa-solid fa-medal' => 'Medali / Kompetisi',
            'fa-solid fa-water' => 'Kunjungan / Sumber Air',
            'fa-solid fa-chart-line' => 'Tracer Study / Grafik',
            'fa-solid fa-handshake-angle' => 'Jejaring / Mentoring',
            'fa-solid fa-users' => 'Organisasi / Komunitas',
            'fa-solid fa-star' => 'Program Unggulan',
        ];
    }

    public function getBagianLabelAttribute(): string
    {
        return static::bagianOptions()[$this->bagian] ?? ucfirst((string) $this->bagian);
    }

    public function badgeClasses(): string
    {
        return match ($this->warna) {
            'amber' => 'bg-amber-50 text-amber-600',
            'emerald' => 'bg-emerald-50 text-emerald-700',
            default => 'bg-blue-50 text-[#0070BA]',
        };
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function defaultCatalog(): array
    {
        return [
            [
                'bagian' => 'alumni',
                'judul' => 'Tracer Study & Umpan Balik Pengguna',
                'deskripsi' => 'Pendataan masa tunggu kerja lulusan dan umpan balik pengguna alumni untuk mendukung evaluasi serta penyelarasan kurikulum Program Studi S-1 Teknik Sipil dengan kebutuhan industri konstruksi modern.',
                'ikon' => 'fa-solid fa-chart-line',
                'warna' => 'blue',
                'tautan_label' => null,
                'tautan_url' => null,
                'urutan' => 1,
                'is_published' => true,
            ],
            [
                'bagian' => 'alumni',
                'judul' => 'Mentoring & Transisi Dunia Kerja',
                'deskripsi' => 'Perwakilan IKATSI UNSIL turut menyambut calon wisudawan, memaparkan peluang jenjang karier, serta mendukung program mentoring alumni untuk mempercepat transisi lulusan ke dunia kerja industri.',
                'ikon' => 'fa-solid fa-handshake-angle',
                'warna' => 'amber',
                'tautan_label' => null,
                'tautan_url' => null,
                'urutan' => 2,
                'is_published' => true,
            ],
        ];
    }

    /**
     * @return Collection<int, static>
     */
    public static function itemsFor(string $bagian): Collection
    {
        try {
            if (Schema::hasTable('kemahasiswaan_items') && static::query()->exists()) {
                return static::query()
                    ->where('bagian', $bagian)
                    ->published()
                    ->orderBy('urutan')
                    ->orderBy('id')
                    ->get();
            }
        } catch (\Throwable) {
            // Fall back cleanly if the migration has not executed yet.
        }

        return collect(static::defaultCatalog())
            ->where('bagian', $bagian)
            ->values()
            ->map(fn (array $item): static => new static($item));
    }
}
