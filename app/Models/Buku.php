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

    /**
     * @return array<string, string>
     */
    public static function kategoriOptions(): array
    {
        return [
            'non-fiksi' => 'Buku Referensi & Monograf',
            'fiksi' => 'Fiksi / Sastra',
        ];
    }

    public static function normalizeKategori(?string $kategori): string
    {
        return match (mb_strtolower(trim((string) $kategori))) {
            'fiksi' => 'fiksi',
            default => 'non-fiksi',
        };
    }

    protected static function booted(): void
    {
        static::saving(function (self $buku): void {
            if (is_string($buku->penulis)) {
                $buku->penulis = static::normalizePenulis($buku->penulis);
            }
            $buku->kategori = static::normalizeKategori($buku->kategori);
        });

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

    /**
     * Hapus gelar akademik bila penulis lebih dari satu orang.
     */
    public static function normalizePenulis(string $penulis): string
    {
        $raw = trim(preg_replace('/\s+/', ' ', $penulis) ?? $penulis);

        if ($raw === '') {
            return '';
        }

        if (str_contains($raw, ';')) {
            $segments = array_values(array_filter(array_map('trim', explode(';', $raw))));

            if (count($segments) > 1) {
                $cleanNames = array_values(array_filter(array_map(
                    fn (string $segment): string => static::stripSingleAuthorTitles(trim((string) explode(',', $segment)[0])),
                    $segments
                )));

                return implode(', ', $cleanNames);
            }
        }

        $tokens = array_values(array_filter(array_map('trim', explode(',', $raw))));
        $names = [];

        foreach ($tokens as $token) {
            if (static::isAcademicDegreeToken($token)) {
                continue;
            }

            $clean = static::stripSingleAuthorTitles($token);
            if ($clean !== '') {
                $names[] = $clean;
            }
        }

        if (count($names) <= 1) {
            return $raw;
        }

        return implode(', ', $names);
    }

    private static function stripSingleAuthorTitles(string $name): string
    {
        $clean = trim($name);
        $prefixPattern = '/^(?:Prof|Dr|Drs|Dra|Ir|Hj?|KH|Ns|Apt|drg|dr)\.\s*/i';

        while (preg_match($prefixPattern, $clean) === 1) {
            $clean = trim((string) preg_replace($prefixPattern, '', $clean, 1));
        }

        return trim($clean, " \t\n\r\0\x0B,;");
    }

    private static function isAcademicDegreeToken(string $token): bool
    {
        $trimmed = trim($token);

        if ($trimmed === '') {
            return false;
        }

        if (preg_match('/^(?:(?:ASEAN|APEC)\s+Eng\.?|P\.?\s*h\.?\s*D\.?(?:\s*\(Cand\))?\.?|Dr\.?\s*(?:Eng|Phil|Sc)\.?|Dipl\.?\s*Ing\.?)$/i', $trimmed) === 1) {
            return true;
        }

        if (preg_match('/^(?:A\.Md|S|M|B|D|C|Ph|Dr|Ir|Ns|Apt)(?:\.\s*[A-Za-z]{1,6})+\.?$/i', $trimmed) === 1) {
            return true;
        }

        return preg_match('/^(?:ST|MT|MM|SE|SH|SKom|SPd|MPd|MSi|MSc|MA|MBA|PhD|IPM|IPP|IPU)\.?$/', $trimmed) === 1;
    }
}
