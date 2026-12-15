<?php

namespace App\Models;

use App\Models\Concerns\ResolvesPublicImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArsipSurat extends Model
{
    use HasFactory;
    use ResolvesPublicImage;

    public const KATEGORI_MASUK = 'masuk';

    public const KATEGORI_KELUAR = 'keluar';

    public const KATEGORI_TUGAS = 'surat_tugas';

    public const KATEGORI_KEPUTUSAN = 'surat_keputusan';

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'nomor_urut' => 'integer',
            'tahun' => 'integer',
            'tanggal_surat' => 'date',
            'is_published' => 'boolean',
        ];
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * @return array<string, string>
     */
    public static function kategoriOptions(): array
    {
        return [
            self::KATEGORI_MASUK => 'Surat Masuk',
            self::KATEGORI_KELUAR => 'Surat Keluar',
            self::KATEGORI_TUGAS => 'Surat Tugas',
            self::KATEGORI_KEPUTUSAN => 'Surat Keputusan',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function statusOptions(): array
    {
        return [
            'Selesai' => 'Selesai',
            'Diterima' => 'Diterima',
            'Diajukan' => 'Diajukan',
            'Ditunda' => 'Ditunda',
            'Dikembalikan' => 'Dikembalikan',
        ];
    }

    public function getKategoriLabelAttribute(): string
    {
        return self::kategoriOptions()[$this->kategori] ?? ucfirst((string) $this->kategori);
    }

    public function getDokumenUrlAttribute(): ?string
    {
        return static::resolvePublicUrl($this->file_dokumen);
    }

    public function statusBadgeClass(): string
    {
        return match (mb_strtolower(trim((string) $this->status))) {
            'selesai', 'diterima' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'diajukan' => 'bg-sky-50 text-sky-700 border-sky-200',
            'ditunda' => 'bg-amber-50 text-amber-800 border-amber-200',
            'dikembalikan' => 'bg-rose-50 text-rose-700 border-rose-200',
            default => 'bg-slate-100 text-slate-600 border-slate-200',
        };
    }
}
