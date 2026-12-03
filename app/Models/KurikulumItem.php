<?php

namespace App\Models;

use App\Models\Concerns\ResolvesPublicImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class KurikulumItem extends Model
{
    use ResolvesPublicImage;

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

    /**
     * @return array<string, string>
     */
    public static function warnaOptions(): array
    {
        return [
            'blue' => 'Biru Utama',
            'cyan' => 'Biru Cyan',
            'amber' => 'Emas / Amber',
            'emerald' => 'Hijau Zamrud',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function ikonOptions(): array
    {
        return [
            'fa-solid fa-building' => 'Gedung / Struktur',
            'fa-solid fa-water' => 'Air / Hidrologi & SDA',
            'fa-solid fa-mountain' => 'Tanah / Geoteknik',
            'fa-solid fa-road' => 'Jalan / Transportasi',
            'fa-solid fa-helmet-safety' => 'Konstruksi / MRK',
            'fa-solid fa-compass-drafting' => 'Perancangan / CAD',
            'fa-solid fa-book-open' => 'Mata Kuliah / Kurikulum',
            'fa-solid fa-layer-group' => 'Material / Infrastruktur',
        ];
    }

    /**
     * @return array{badge: string, accent: string}
     */
    public function themeClasses(): array
    {
        return match ($this->warna) {
            'cyan' => ['badge' => 'bg-cyan-100 text-cyan-700', 'accent' => 'text-cyan-700'],
            'amber' => ['badge' => 'bg-amber-100 text-amber-700', 'accent' => 'text-amber-700'],
            'emerald' => ['badge' => 'bg-emerald-100 text-emerald-700', 'accent' => 'text-emerald-700'],
            default => ['badge' => 'bg-blue-100 text-blue-700', 'accent' => 'text-blue-700'],
        };
    }

    public function getLampiranUrlAttribute(): ?string
    {
        return static::resolvePublicUrl($this->lampiran_file);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function defaultSeedData(): array
    {
        return [
            [
                'judul' => 'Struktur',
                'ikon' => 'fa-solid fa-building',
                'warna' => 'blue',
                'deskripsi' => 'Analisis struktur gedung tahan gempa, beton bertulang dan prategang, jembatan baja, mekanika bahan, serta inovasi material konstruksi masa depan.',
                'keahlian_ringkas' => 'SAP2000 • ETABS • SNI Gempa',
                'urutan' => 1,
                'is_published' => true,
            ],
            [
                'judul' => 'Sumber Daya Air',
                'ikon' => 'fa-solid fa-water',
                'warna' => 'cyan',
                'deskripsi' => 'Hidrologi terapan, sistem drainase ramah lingkungan, rekayasa bendungan, saluran irigasi pertanian, pemodelan hidraulik sungai, dan mitigasi banjir.',
                'keahlian_ringkas' => 'HEC-RAS • Saluran Terbuka',
                'urutan' => 2,
                'is_published' => true,
            ],
            [
                'judul' => 'Geoteknik',
                'ikon' => 'fa-solid fa-mountain',
                'warna' => 'amber',
                'deskripsi' => 'Mekanika tanah, kestabilan lereng, perkuatan tanah lunak, daya dukung pondasi dangkal dan dalam, serta mitigasi bencana geologi dan tanah longsor.',
                'keahlian_ringkas' => 'Uji Sondir • Geoteknik Terapan',
                'urutan' => 3,
                'is_published' => true,
            ],
            [
                'judul' => 'Transportasi',
                'ikon' => 'fa-solid fa-road',
                'warna' => 'emerald',
                'deskripsi' => 'Perencanaan geometrik jalan raya, teknologi perkerasan aspal dan kaku, manajemen rekayasa lalu lintas perkotaan, serta sistem transportasi berkelanjutan.',
                'keahlian_ringkas' => 'Marshall Test • Survei Lalin',
                'urutan' => 4,
                'is_published' => true,
            ],
            [
                'judul' => 'Manajemen Rekayasa Konstruksi',
                'ikon' => 'fa-solid fa-helmet-safety',
                'warna' => 'blue',
                'deskripsi' => 'Perencanaan dan penjadwalan proyek, estimasi anggaran biaya (RAB), manajemen mutu dan risiko K3 konstruksi, metode pelaksanaan lapangan, serta Building Information Modelling (BIM).',
                'keahlian_ringkas' => 'MS Project • RAB • BIM',
                'urutan' => 5,
                'is_published' => true,
            ],
        ];
    }
}
