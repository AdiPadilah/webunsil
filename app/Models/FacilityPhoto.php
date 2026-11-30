<?php

namespace App\Models;

use App\Models\Concerns\ResolvesPublicImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class FacilityPhoto extends Model
{
    use ResolvesPublicImage;

    protected $fillable = [
        'facility_key',
        'title',
        'image',
        'caption',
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
    public static function categoryOptions(): array
    {
        return [
            'kantin' => 'Kantin',
            'ruang-kbk' => 'Ruang Konsentrasi Keahlian (KBK)',
            'ruang-komunal' => 'Ruang Komunal Mahasiswa',
            'kelas' => 'Ruang Kelas & Perkuliahan',
            'ruang-sidang' => 'Ruang Sidang',
            'ruang-rapat' => 'Ruang Rapat',
            'aula' => 'Ruang Aula',
            'auditorium' => 'Auditorium',
            'laboratorium' => 'Laboratorium',
        ];
    }

    public function getCategoryLabelAttribute(): string
    {
        return static::categoryOptions()[$this->facility_key] ?? ucfirst((string) $this->facility_key);
    }

    public function getImageUrlAttribute(): ?string
    {
        return static::resolvePublicUrl($this->image);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Real UNSIL facility image defaults keyed by facility category.
     *
     * @return array<string, array<int, array{title: string, image: string}>>
     */
    public static function defaultCatalog(): array
    {
        return [
            'kantin' => [
                ['title' => 'Kantin FT UNSIL 1', 'image' => 'images/kantin-1.jpg'],
                ['title' => 'Kantin FT UNSIL 3', 'image' => 'images/kantin-3.jpg'],
                ['title' => 'Kantin FT UNSIL 4', 'image' => 'images/kantin-4.jpg'],
                ['title' => 'Kantin FT UNSIL 7', 'image' => 'images/kantin-7.jpg'],
                ['title' => 'Kantin FT UNSIL 8', 'image' => 'images/kantin-8.jpg'],
                ['title' => 'Kantin FT UNSIL 9', 'image' => 'images/kantin-9.jpg'],
            ],
            'ruang-kbk' => [
                ['title' => 'Ruang KBK 1', 'image' => 'images/ruang-kbk-1.jpg'],
                ['title' => 'Ruang KBK 2', 'image' => 'images/ruang-kbk-2.jpg'],
                ['title' => 'Ruang KBK 3', 'image' => 'images/ruang-kbk-3.jpg'],
                ['title' => 'Ruang KBK 4', 'image' => 'images/ruang-kbk-4.jpg'],
            ],
            'ruang-komunal' => [
                ['title' => 'Ruang Komunal Mahasiswa 1', 'image' => 'images/ruang-komunal-1.jpg'],
                ['title' => 'Ruang Komunal Mahasiswa 2', 'image' => 'images/ruang-komunal-2.jpg'],
                ['title' => 'Ruang Komunal Mahasiswa 3', 'image' => 'images/ruang-komunal-4.jpg'],
                ['title' => 'Ruang Komunal Mahasiswa 4', 'image' => 'images/ruang-komunal-5.jpg'],
                ['title' => 'Ruang Komunal Mahasiswa 5', 'image' => 'images/ruang-komunal-6.jpg'],
                ['title' => 'Ruang Komunal Mahasiswa 6', 'image' => 'images/ruang-komunal-7.jpg'],
            ],
            'kelas' => [
                ['title' => 'Ruang Kelas 1', 'image' => 'images/kelas-1.jpg'],
                ['title' => 'Ruang Kelas 2', 'image' => 'images/kelas-3.jpg'],
            ],
            'ruang-sidang' => [
                ['title' => 'Ruang Sidang 1', 'image' => 'images/ruang-sidang-1.jpg'],
                ['title' => 'Ruang Sidang 2', 'image' => 'images/ruang-sidang-4.jpg'],
                ['title' => 'Ruang Sidang 3', 'image' => 'images/ruang-sidang-2.jpg'],
            ],
            'ruang-rapat' => [
                ['title' => 'Ruang Rapat 1', 'image' => 'images/ruang-rapat-1.jpg'],
                ['title' => 'Ruang Rapat 2', 'image' => 'images/ruang-rapat-2.jpg'],
                ['title' => 'Ruang Rapat 3', 'image' => 'images/ruang-rapat-3.jpg'],
                ['title' => 'Ruang Rapat 4', 'image' => 'images/ruang-rapat-4.jpg'],
            ],
            'aula' => [
                ['title' => 'Ruang Aula 1', 'image' => 'images/aula-1.jpg'],
            ],
            'auditorium' => [
                ['title' => 'Auditorium FT UNSIL 1', 'image' => 'images/auditorium-1.jpg'],
                ['title' => 'Auditorium FT UNSIL 2', 'image' => 'images/auditorium-2.jpg'],
                ['title' => 'Auditorium FT UNSIL 3', 'image' => 'images/auditorium-3.jpg'],
                ['title' => 'Auditorium FT UNSIL 4', 'image' => 'images/auditorium-4.jpg'],
                ['title' => 'Auditorium FT UNSIL 5', 'image' => 'images/auditorium-5.jpg'],
            ],
        ];
    }

    /**
     * Resolve gallery items for a facility page, falling back cleanly when unseeded.
     *
     * @return Collection<int, static>
     */
    public static function galleryFor(string $facilityKey): Collection
    {
        try {
            if (Schema::hasTable('facility_photos') && static::query()->exists()) {
                return static::query()
                    ->where('facility_key', $facilityKey)
                    ->published()
                    ->orderBy('urutan')
                    ->orderBy('id')
                    ->get();
            }
        } catch (\Throwable) {
            // Fall back cleanly if the migration has not executed yet.
        }

        return collect(static::defaultCatalog()[$facilityKey] ?? [])
            ->values()
            ->map(fn (array $item, int $idx): static => new static([
                'facility_key' => $facilityKey,
                'title' => $item['title'],
                'image' => $item['image'],
                'urutan' => $idx + 1,
                'is_published' => true,
            ]));
    }
}
