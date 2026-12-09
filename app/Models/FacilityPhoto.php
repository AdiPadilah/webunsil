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
            'ruang-kbk' => 'Konsentrasi Bidang Keahlian (KBK)',
            'ruang-komunal' => 'Ruang Komunal Mahasiswa',
            'kelas' => 'Ruang Kelas',
            'ruang-sidang' => 'Ruang Sidang',
            'ruang-rapat' => 'Ruang Rapat',
            'aula' => 'Ruang Aula',
            'auditorium' => 'Ruang Auditorium',
            'ruang-seminar' => 'Ruang Seminar',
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
            ],
            'ruang-komunal' => [
                ['title' => 'Ruang Komunal Mahasiswa 1', 'image' => 'images/ruang-komunal-2.jpg'],
                ['title' => 'Ruang Komunal Mahasiswa 2', 'image' => 'images/ruang-komunal-4.jpg'],
                ['title' => 'Ruang Komunal Mahasiswa 3', 'image' => 'images/ruang-komunal-5.jpg'],
                ['title' => 'Ruang Komunal Mahasiswa 4', 'image' => 'images/ruang-komunal-8.jpg'],
                ['title' => 'Ruang Komunal Mahasiswa 5', 'image' => 'images/ruang-komunal-9.jpg'],
                ['title' => 'Ruang Komunal Mahasiswa 6', 'image' => 'images/ruang-komunal-10.jpg'],
            ],
            'kelas' => [
                ['title' => 'Ruang Kelas 1', 'image' => 'images/kelas-1.jpg'],
                ['title' => 'Ruang Kelas 2', 'image' => 'images/kelas-3.jpg'],
            ],
            'ruang-sidang' => [
                ['title' => 'Ruang Sidang 1', 'image' => 'images/ruang-sidang-1.jpg'],
                ['title' => 'Ruang Sidang 2', 'image' => 'images/ruang-sidang-2.jpg'],
            ],
            'ruang-rapat' => [
                ['title' => 'Ruang Rapat 1', 'image' => 'images/ruang-rapat-1.jpg'],
                ['title' => 'Ruang Rapat 2', 'image' => 'images/ruang-rapat-3.jpg'],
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
            'ruang-seminar' => [
                ['title' => 'Ruang Seminar 1', 'image' => 'images/ruang-seminar-1.jpg'],
            ],
            'laboratorium' => [
                ['title' => 'Lab Rekayasa Struktur & Bahan: Mesin Uji UTM VTS', 'image' => 'images/laboratorium/lab-struktur-utm-2.jpg'],
                ['title' => 'Lab Rekayasa Struktur & Bahan: Uji Material & Konsol PC', 'image' => 'images/laboratorium/lab-struktur-utm-1.jpg'],
                ['title' => 'Lab Rekayasa Struktur & Bahan: Area Mesin Kuat Tekan Beton', 'image' => 'images/laboratorium/lab-struktur-utm-wide.jpg'],
                ['title' => 'Lab Rekayasa Struktur & Bahan: Loading Frame', 'image' => 'images/laboratorium/lab-struktur-loading-frame-wide.jpg'],
                ['title' => 'Lab Rekayasa Struktur & Bahan: Overhead Crane & Portal Uji', 'image' => 'images/laboratorium/lab-struktur-loading-frame-1.jpg'],
                ['title' => 'Lab Rekayasa Struktur & Bahan: Penjelasan Loading Frame KRS', 'image' => 'images/laboratorium/lab-struktur-loading-frame-2.jpg'],
                ['title' => 'Lab Rekayasa Struktur & Bahan: Ruang Alat Uji Struktur', 'image' => 'images/laboratorium/lab-struktur-ruang.jpg'],
                ['title' => 'Lab Rekayasa Sumber Daya Air: Flume Armfield', 'image' => 'images/laboratorium/lab-sda-flume-1.jpg'],
                ['title' => 'Lab Rekayasa Sumber Daya Air: Praktikum Saluran Terbuka', 'image' => 'images/laboratorium/lab-sda-flume-2.jpg'],
                ['title' => 'Lab Rekayasa Sumber Daya Air: Pengamatan Aliran Fluida', 'image' => 'images/laboratorium/lab-sda-flume-3.jpg'],
                ['title' => 'Lab Rekayasa Sumber Daya Air: Panel Kendali Flume', 'image' => 'images/laboratorium/lab-sda-panel.jpg'],
                ['title' => 'Lab Rekayasa Sumber Daya Air: Demonstrasi Kontrol Gelombang', 'image' => 'images/laboratorium/lab-sda-flume-panel.jpg'],
                ['title' => 'Lab Rekayasa Geoteknik: Pengujian Triaxial', 'image' => 'images/laboratorium/lab-geoteknik-triaxial.jpg'],
                ['title' => 'Lab Rekayasa Geoteknik: Ruang Praktikum Tanah', 'image' => 'images/laboratorium/lab-geoteknik-ruang.jpg'],
                ['title' => 'Lab Rekayasa Transportasi & Jalan Raya: Ruang Uji Perkerasan & Agregat', 'image' => 'images/laboratorium/lab-transportasi-praktikum.jpg'],
                ['title' => 'Studio Komputasi & BIM: Ruang Kuliah Smart Display', 'image' => 'images/laboratorium/lab-mrk-bim-kelas.jpg'],
            ],
        ];
    }

    /** @var array<string, Collection<int, static>> */
    private static array $cachedGrouped = [];

    /** @var array<string, bool> */
    private static array $existingKeys = [];

    private static bool $hasLoadedGrouped = false;

    private static ?int $cachedRequestId = null;

    protected static function booted(): void
    {
        $flush = static function (): void {
            static::clearCache();
        };

        static::saved($flush);
        static::deleted($flush);
    }

    public static function clearCache(): void
    {
        static::$cachedRequestId = null;
        static::$hasLoadedGrouped = false;
        static::$cachedGrouped = [];
        static::$existingKeys = [];
    }

    /**
     * Resolve gallery items for a facility page, falling back cleanly when unseeded.
     *
     * @return Collection<int, static>
     */
    public static function galleryFor(string $facilityKey): Collection
    {
        $requestId = app()->bound('request') ? spl_object_id(request()) : 0;

        if (! static::$hasLoadedGrouped || static::$cachedRequestId !== $requestId) {
            try {
                if (Schema::hasTable('facility_photos')) {
                    $rows = static::query()
                        ->orderBy('urutan')
                        ->orderBy('id')
                        ->get();

                    static::$cachedRequestId = $requestId;
                    static::$hasLoadedGrouped = true;
                    static::$existingKeys = $rows
                        ->pluck('facility_key')
                        ->flip()
                        ->map(static fn (): bool => true)
                        ->all();
                    static::$cachedGrouped = $rows
                        ->where('is_published', true)
                        ->groupBy('facility_key')
                        ->all();
                }
            } catch (\Throwable) {
                // Fall back cleanly if the migration has not executed yet.
            }
        }

        if (static::$existingKeys[$facilityKey] ?? false) {
            return static::$cachedGrouped[$facilityKey] ?? collect();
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
