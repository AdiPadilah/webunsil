<?php

namespace App\Models;

use App\Models\Concerns\ResolvesPublicImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Buku extends Model
{
    use ResolvesPublicImage;

    protected $fillable = [
        'judul',
        'penulis',
        'penulis_route',
        'kategori',
        'label',
        'tahun',
        'isbn',
        'cover',
        'is_published',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'tahun' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (self $buku): void {
            if (! filled($buku->penulis_route)) {
                return;
            }

            $slug = str_starts_with((string) $buku->penulis_route, 'dosen.')
                ? substr((string) $buku->penulis_route, 6)
                : null;

            $dosenIds = Dosen::query()
                ->where('profile_route', $buku->penulis_route)
                ->when(filled($slug), fn (Builder $query) => $query->orWhere('slug', $slug))
                ->pluck('id')
                ->all();

            if ($dosenIds !== []) {
                $buku->dosens()->syncWithoutDetaching($dosenIds);
            }
        });
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * @return BelongsToMany<Dosen, $this>
     */
    public function dosens(): BelongsToMany
    {
        return $this->belongsToMany(Dosen::class, 'buku_dosen')->withTimestamps();
    }

    public function getCoverUrlAttribute(): ?string
    {
        return static::resolvePublicUrl($this->cover);
    }
}
