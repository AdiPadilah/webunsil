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

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
