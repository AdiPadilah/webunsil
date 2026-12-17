<?php

namespace App\Models;

use App\Models\Concerns\ResolvesPublicImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ProsesPublikasi extends Model
{
    use ResolvesPublicImage;

    protected $fillable = [
        'nama_mahasiswa',
        'npm',
        'judul_artikel',
        'dosen_pembimbing_1',
        'dosen_pembimbing_2',
        'dosen_penguji_1',
        'dosen_penguji_2',
        'konten_berita',
        'nama_jurnal',
        'sinta',
        'scopus',
        'tanggal_terbit',
        'link',
        'progres',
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
            'Diproses' => 'Diproses',
            'Revisi' => 'Revisi',
            'Disetujui' => 'Disetujui',
            'Selesai' => 'Selesai',
            'Ditunda' => 'Ditunda',
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function progresSuggestions(): array
    {
        return [
            'Pengajuan Judul',
            'Penyusunan Naskah',
            'Submit Jurnal',
            'Under Review',
            'Revisi Naskah',
            'Accepted / LoA',
            'Published',
        ];
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Diproses' => 'bg-blue-50 text-blue-700 border border-blue-200',
            'Revisi' => 'bg-amber-50 text-amber-700 border border-amber-200',
            'Disetujui' => 'bg-cyan-50 text-cyan-800 border border-cyan-200',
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
            'tanggal_terbit' => 'date',
            'urutan' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function getKontenBeritaUrlAttribute(): ?string
    {
        return static::resolvePublicUrl($this->konten_berita);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
