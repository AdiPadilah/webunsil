<?php

namespace App\Models;

use App\Models\Concerns\ResolvesPublicImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TenagaKependidikan extends Model
{
    use ResolvesPublicImage;

    protected $fillable = [
        'nama',
        'nip',
        'jabatan',
        'bidang',
        'email',
        'telepon',
        'foto',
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
    public static function bidangOptions(): array
    {
        return [
            'administrasi' => 'Administrasi & Akademik',
            'laboratorium' => 'Pranata Laboratorium',
            'umum' => 'Sarana & Layanan Umum',
        ];
    }

    public function getBidangLabelAttribute(): string
    {
        return static::bidangOptions()[$this->bidang] ?? ucfirst((string) $this->bidang);
    }

    public function getFotoUrlAttribute(): ?string
    {
        return static::resolvePublicUrl($this->foto);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
