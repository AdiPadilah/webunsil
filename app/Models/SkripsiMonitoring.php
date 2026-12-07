<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SkripsiMonitoring extends Model
{
    use HasFactory;

    public const DEFAULT_CONCENTRATIONS = [
        'Struktur',
        'Geoteknik',
        'Keairan',
        'Transportasi',
        'Manajemen Konstruksi',
        'Lainnya',
    ];

    public const DEFAULT_STATUSES = [
        'Penentuan Pembimbing',
        'Pembimbingan',
        'Seminar Proposal',
        'Seminar Hasil',
        'Sidang Akhir',
        'Revisi',
        'Validasi Kelulusan',
    ];

    protected $guarded = [];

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
     * @return HasMany<AdministrasiSurat, $this>
     */
    public function surats(): HasMany
    {
        return $this->hasMany(AdministrasiSurat::class);
    }

    /**
     * @return array<string, string>
     */
    public static function statusOptions(): array
    {
        return array_combine(self::DEFAULT_STATUSES, self::DEFAULT_STATUSES);
    }

    /**
     * @return array<string, string>
     */
    public static function concentrationOptions(): array
    {
        $items = SiteSetting::current()->resolvedAdministrasiConcentrations();
        $merged = array_values(array_unique(array_filter(array_merge(
            $items,
            self::query()->whereNotNull('konsentrasi')->distinct()->pluck('konsentrasi')->all()
        ))));

        return array_combine($merged, $merged);
    }

    /**
     * @return array<string, string>
     */
    public static function lecturerOptions(): array
    {
        $names = SiteSetting::current()->resolvedAdministrasiLecturers();
        $fromRecords = self::query()
            ->select(['pembimbing_1', 'pembimbing_2', 'penguji_1', 'penguji_2'])
            ->get()
            ->flatMap(fn (self $item): array => [
                $item->pembimbing_1,
                $item->pembimbing_2,
                $item->penguji_1,
                $item->penguji_2,
            ])
            ->filter()
            ->all();

        $merged = collect(array_merge($names, $fromRecords))
            ->map(static fn (mixed $name): string => trim((string) $name))
            ->filter()
            ->unique()
            ->sortBy(static fn (string $name): string => mb_strtolower($name), SORT_NATURAL)
            ->values()
            ->all();

        return array_combine($merged, $merged);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
