<?php

namespace App\Models;

use App\Models\Concerns\ResolvesPublicImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class KerjaPraktik extends Model
{
    use ResolvesPublicImage;

    protected $fillable = [
        'judul',
        'kategori',
        'ringkasan',
        'konten',
        'lampiran_file',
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
            'persyaratan' => 'Persyaratan',
            'alur' => 'Tahapan & Alur',
            'dokumen' => 'Dokumen & Formulir',
            'informasi' => 'Informasi Umum',
        ];
    }

    public function getKategoriLabelAttribute(): string
    {
        return static::kategoriOptions()[$this->kategori] ?? ucfirst((string) $this->kategori);
    }

    public function getLampiranUrlAttribute(): ?string
    {
        return static::resolvePublicUrl($this->lampiran_file);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
