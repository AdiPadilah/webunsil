<?php

namespace App\Models;

use App\Models\Concerns\ResolvesPublicImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CantileverItem extends Model
{
    use ResolvesPublicImage;

    protected $fillable = [
        'judul',
        'kategori',
        'tag',
        'tanggal_label',
        'ringkasan',
        'konten',
        'gambar',
        'lampiran_file',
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
    public static function kategoriOptions(): array
    {
        return [
            'edisi' => 'Edisi Majalah / Buletin',
            'artikel' => 'Artikel & Karya Ilmiah',
            'dokumentasi' => 'Dokumentasi & Liputan',
            'informasi' => 'Informasi Umum',
        ];
    }

    public function getKategoriLabelAttribute(): string
    {
        return static::kategoriOptions()[$this->kategori] ?? ucfirst((string) $this->kategori);
    }

    public function getGambarUrlAttribute(): ?string
    {
        return static::resolvePublicUrl($this->gambar);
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
