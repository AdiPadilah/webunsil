<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PesertaKerjaPraktik extends Model
{
    protected $fillable = [
        'nama_mahasiswa',
        'npm',
        'asal_kota',
        'nama_perusahaan',
        'dosen_wali',
        'dosen_pembimbing',
        'waktu_pelaksanaan',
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

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
