<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class Agenda extends Model
{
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

    public function getStatusLabelAttribute(): string
    {
        return static::statusOptions()[$this->status] ?? ucfirst((string) $this->status);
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
                'status' => 'mendatang',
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
                    'upcoming' => $rows->where('status', 'mendatang')->values(),
                    'past' => $rows->where('status', 'selesai')->values(),
                ];
            }
        } catch (\Throwable) {
            // Fall back cleanly if the migration has not executed yet.
        }

        $defaults = collect(static::defaultCatalog())->map(fn (array $row): static => new static($row));

        return [
            'upcoming' => $defaults->where('status', 'mendatang')->values(),
            'past' => $defaults->where('status', 'selesai')->values(),
        ];
    }
}
