<?php

namespace App\Models;

use App\Models\Concerns\ResolvesPublicImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class TenagaKependidikan extends Model
{
    use ResolvesPublicImage;

    protected $fillable = [
        'slug',
        'nama',
        'nip',
        'jabatan',
        'bidang',
        'homebase',
        'email',
        'telepon',
        'foto',
        'biografi',
        'pendidikan',
        'pengalaman_kerja',
        'keahlian',
        'urutan',
        'is_published',
    ];

    protected static function booted(): void
    {
        static::saving(function (TenagaKependidikan $tendik): void {
            if (filled($tendik->slug)) {
                return;
            }

            $base = Str::slug((string) $tendik->nama);
            $base = $base !== '' ? $base : 'tenaga-kependidikan';
            $slug = $base;
            $counter = 2;

            while (static::query()
                ->where('slug', $slug)
                ->when($tendik->exists, fn (Builder $q) => $q->whereKeyNot($tendik->getKey()))
                ->exists()) {
                $slug = $base . '-' . $counter;
                $counter++;
            }

            $tendik->slug = $slug;
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'pendidikan' => 'array',
            'pengalaman_kerja' => 'array',
            'keahlian' => 'array',
            'urutan' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /**
     * @return array<string, array{label: string, badge: string}>
     */
    public static function bidangMeta(): array
    {
        return [
            'administrasi' => [
                'label' => 'Administrasi & Akademik',
                'badge' => 'text-blue-800 bg-blue-50 border-blue-100',
            ],
            'laboratorium' => [
                'label' => 'Pranata Laboratorium',
                'badge' => 'text-cyan-800 bg-cyan-50 border-cyan-100',
            ],
            'umum' => [
                'label' => 'Sarana & Layanan Umum',
                'badge' => 'text-emerald-800 bg-emerald-50 border-emerald-100',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function bidangOptions(): array
    {
        return array_map(
            fn (array $meta): string => $meta['label'],
            static::bidangMeta(),
        );
    }

    public function getBidangLabelAttribute(): string
    {
        return static::bidangMeta()[$this->bidang]['label'] ?? ucfirst((string) $this->bidang);
    }

    public function getBadgeClassAttribute(): string
    {
        return static::bidangMeta()[$this->bidang]['badge'] ?? 'text-blue-800 bg-blue-50 border-blue-100';
    }

    public function getProfileUrlAttribute(): ?string
    {
        return filled($this->slug) ? route('tenaga-kependidikan.show', $this->slug) : null;
    }

    public function getFotoUrlAttribute(): ?string
    {
        return static::resolvePublicUrl($this->foto);
    }

    /**
     * @return array<int, mixed>
     */
    public function cleanList(?array $items): array
    {
        if (! is_array($items)) {
            return [];
        }

        return array_values(array_filter($items, function ($item): bool {
            if (is_array($item)) {
                return count(array_filter($item, fn ($v): bool => filled($v))) > 0;
            }

            return filled($item);
        }));
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
