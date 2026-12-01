<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class Agenda extends Model
{
    private const MONTH_MAP = [
        'januari' => 1, 'jan' => 1, 'january' => 1,
        'februari' => 2, 'feb' => 2, 'february' => 2, 'pebruari' => 2,
        'maret' => 3, 'mar' => 3, 'march' => 3,
        'april' => 4, 'apr' => 4,
        'mei' => 5, 'may' => 5,
        'juni' => 6, 'jun' => 6, 'june' => 6,
        'juli' => 7, 'jul' => 7, 'july' => 7,
        'agustus' => 8, 'agu' => 8, 'ags' => 8, 'aug' => 8, 'august' => 8,
        'september' => 9, 'sep' => 9, 'sept' => 9,
        'oktober' => 10, 'okt' => 10, 'oct' => 10, 'october' => 10,
        'november' => 11, 'nov' => 11, 'nopember' => 11,
        'desember' => 12, 'des' => 12, 'dec' => 12, 'december' => 12,
    ];

    protected $fillable = [
        'judul',
        'tanggal_label',
        'subjudul',
        'lokasi',
        'status',
        'tautan_url',
        'tautan_label',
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
    public static function statusOptions(): array
    {
        return [
            'mendatang' => 'Mendatang',
            'selesai' => 'Telah Selesai',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $agenda): void {
            if ($agenda->isExpired()) {
                $agenda->status = 'selesai';
            }
        });
    }

    public static function parseEndDate(?string $label): ?Carbon
    {
        if (blank($label)) {
            return null;
        }

        $text = mb_strtolower(trim($label));

        if (preg_match('/\b(20\d{2})[-\/](\d{1,2})[-\/](\d{1,2})\b/', $text, $iso)) {
            return Carbon::createSafe((int) $iso[1], (int) $iso[2], (int) $iso[3])?->endOfDay();
        }

        $months = implode('|', array_keys(self::MONTH_MAP));
        preg_match_all('/\b(20\d{2})\b/', $text, $yearMatches);
        $fallbackYear = ! empty($yearMatches[1]) ? (int) end($yearMatches[1]) : null;

        $pattern = '/(?:(?:\d{1,2})\s*[–-]\s*)?(\d{1,2})?\s*\b(' . $months . ')\b(?:\s*(20\d{2}))?/iu';
        if (preg_match_all($pattern, $text, $matches, PREG_SET_ORDER)) {
            $last = end($matches);
            $month = self::MONTH_MAP[mb_strtolower($last[2])] ?? null;
            $year = ! empty($last[3]) ? (int) $last[3] : $fallbackYear;
            if ($month !== null && $year !== null) {
                if (! empty($last[1])) {
                    return Carbon::createSafe($year, $month, (int) $last[1])?->endOfDay();
                }

                return Carbon::createSafe($year, $month, 1)?->endOfMonth()->endOfDay();
            }
        }

        return null;
    }

    public function isExpired(?Carbon $referenceDate = null): bool
    {
        $endDate = static::parseEndDate($this->tanggal_label);
        if ($endDate === null) {
            return false;
        }

        $today = ($referenceDate ?? now())->copy()->startOfDay();

        return $endDate->lt($today);
    }

    public function getEffectiveStatusAttribute(): string
    {
        if ($this->status === 'selesai' || $this->isExpired()) {
            return 'selesai';
        }

        return 'mendatang';
    }

    public function getStatusLabelAttribute(): string
    {
        return static::statusOptions()[$this->effective_status] ?? ucfirst((string) $this->effective_status);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Real UNSIL Teknik Sipil agendas shown in the Berita sidebar before/on seed.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function defaultCatalog(): array
    {
        return [
            [
                'judul' => 'Workshop Kurikulum Berbasis Outcome-Based Education (OBE)',
                'tanggal_label' => '27 November 2026',
                'subjudul' => 'Narasumber: Dr. Eng. Ir. Halwan Alfisa S., ST., MT., IPU. (UNS)',
                'lokasi' => 'Kampus 2 UNSIL',
                'status' => 'selesai',
                'tautan_url' => '/berita/workshop-penguatan-kurikulum-obe-2026',
                'tautan_label' => 'Selengkapnya',
                'urutan' => 1,
                'is_published' => true,
            ],
            [
                'judul' => 'Seminar Internasional Indonesia - Taiwan (NCKU)',
                'tanggal_label' => '12 Oktober 2026',
                'subjudul' => 'Kuliah pakar gempa dan info beasiswa S2/S3 bersama Yanuar Haryanto, Ph.D.',
                'lokasi' => 'Auditorium FT UNSIL',
                'status' => 'selesai',
                'tautan_url' => '/berita/seminar-internasional-indonesia-taiwan-2026',
                'tautan_label' => 'Lihat Dokumentasi',
                'urutan' => 2,
                'is_published' => true,
            ],
            [
                'judul' => 'Civil Expo & Seminar Nasional 2026',
                'tanggal_label' => 'Juni 2026',
                'subjudul' => 'Pameran karya maket rekayasa mahasiswa dan seminar infrastruktur.',
                'lokasi' => 'FT UNSIL',
                'status' => 'selesai',
                'tautan_url' => null,
                'tautan_label' => null,
                'urutan' => 3,
                'is_published' => true,
            ],
            [
                'judul' => 'Pendaftaran Seminar Proposal & Sidang TA',
                'tanggal_label' => '01 – 10 Mei 2026',
                'subjudul' => 'Verifikasi berkas persyaratan sidang skripsi periode kedua.',
                'lokasi' => 'Prodi Teknik Sipil UNSIL',
                'status' => 'selesai',
                'tautan_url' => null,
                'tautan_label' => null,
                'urutan' => 4,
                'is_published' => true,
            ],
            [
                'judul' => 'Ujian Tengah Semester (UTS) Genap',
                'tanggal_label' => '12 – 15 April 2026',
                'subjudul' => 'Pelaksanaan UTS Genap T.A. 2025/2026 seluruh angkatan.',
                'lokasi' => 'Kampus 2 Mugarsari',
                'status' => 'selesai',
                'tautan_url' => null,
                'tautan_label' => null,
                'urutan' => 5,
                'is_published' => true,
            ],
        ];
    }

    /**
     * @return array{upcoming: Collection<int, static>, past: Collection<int, static>}
     */
    public static function groupedForSidebar(): array
    {
        try {
            if (Schema::hasTable('agendas') && static::query()->exists()) {
                $rows = static::published()->orderBy('urutan')->orderBy('id')->get();

                return [
                    'upcoming' => $rows->filter(fn (self $agenda): bool => $agenda->effective_status === 'mendatang')->values(),
                    'past' => $rows->filter(fn (self $agenda): bool => $agenda->effective_status === 'selesai')->values(),
                ];
            }
        } catch (\Throwable) {
            // Fall back cleanly if the migration has not executed yet.
        }

        $defaults = collect(static::defaultCatalog())->map(fn (array $row): static => new static($row));

        return [
            'upcoming' => $defaults->filter(fn (self $agenda): bool => $agenda->effective_status === 'mendatang')->values(),
            'past' => $defaults->filter(fn (self $agenda): bool => $agenda->effective_status === 'selesai')->values(),
        ];
    }
}
