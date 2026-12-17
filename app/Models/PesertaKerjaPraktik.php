<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PesertaKerjaPraktik extends Model
{
    protected $fillable = [
        'nama_mahasiswa',
        'npm',
        'angkatan',
        'nama_perusahaan',
        'dosen_wali',
        'dosen_penguji',
        'dosen_pembimbing_lapangan',
        'waktu_pelaksanaan',
        'status',
        'urutan',
        'is_published',
    ];

    /**
     * @return array<string, string>
     */
    public static function statusOptions(): array
    {
        return [
            'Terjadwal' => 'Terjadwal',
            'Berlangsung' => 'Berlangsung',
            'Selesai' => 'Selesai',
            'Ditunda' => 'Ditunda',
        ];
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Terjadwal' => 'bg-blue-50 text-blue-700 border border-blue-200',
            'Berlangsung' => 'bg-amber-50 text-amber-700 border border-amber-200',
            'Selesai' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
            'Ditunda' => 'bg-rose-50 text-rose-700 border border-rose-200',
            default => 'bg-slate-100 text-slate-600 border border-slate-200',
        };
    }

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

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * @return array<string, int|string>
     */
    public function toAdministrasiPayload(): array
    {
        return [
            'id' => (int) $this->id,
            'nama' => (string) $this->nama_mahasiswa,
            'npm' => (string) $this->npm,
            'angkatan' => (string) $this->angkatan,
            'perusahaan' => (string) $this->nama_perusahaan,
            'dosen_wali' => (string) $this->dosen_wali,
            'dosen_penguji' => (string) $this->dosen_penguji,
            'dosen_pembimbing_lapangan' => (string) ($this->dosen_pembimbing_lapangan ?? ''),
            'waktu' => (string) $this->waktu_pelaksanaan,
            'status' => (string) ($this->status ?: 'Terjadwal'),
        ];
    }

    /**
     * @return list<array<string, int|string>>
     */
    public static function serializeAllForAdministrasi(): array
    {
        return self::published()
            ->orderBy('urutan')
            ->orderBy('id')
            ->get()
            ->map(static fn (self $item): array => $item->toAdministrasiPayload())
            ->values()
            ->all();
    }
}
