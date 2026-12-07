<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdministrasiSurat extends Model
{
    use HasFactory;

    public const JENIS_UMUM = 'umum';

    public const JENIS_UNDANGAN = 'undangan';

    public const KEGIATAN_OPTIONS = [
        'Ujian Proposal Penelitian' => 'Ujian Proposal Penelitian',
        'Ujian Hasil Penelitian' => 'Ujian Hasil Penelitian',
        'Ujian Sidang Skripsi' => 'Ujian Sidang Skripsi',
        'Seminar Proposal' => 'Seminar Proposal',
        'Seminar Hasil' => 'Seminar Hasil',
        'Sidang Akhir' => 'Sidang Akhir',
    ];

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_surat' => 'date',
            'tanggal_kegiatan' => 'date',
            'penerima_dosen' => 'array',
        ];
    }

    /**
     * @return BelongsTo<SkripsiMonitoring, $this>
     */
    public function skripsiMonitoring(): BelongsTo
    {
        return $this->belongsTo(SkripsiMonitoring::class);
    }

    /**
     * @return array<string, string>
     */
    public static function jenisOptions(): array
    {
        return [
            self::JENIS_UMUM => 'Surat Prodi Teknik Sipil (Umum)',
            self::JENIS_UNDANGAN => 'Surat Undangan Seminar / Sidang',
        ];
    }

    /**
     * Format stored recipients cleanly for frontend preview and table badges.
     *
     * @return list<array{name: string, roles: list<string>}>
     */
    public function resolvedRecipients(): array
    {
        $raw = is_array($this->penerima_dosen) ? $this->penerima_dosen : [];
        $items = [];

        foreach ($raw as $entry) {
            if (is_string($entry) && trim($entry) !== '') {
                $items[] = ['name' => trim($entry), 'roles' => []];
            } elseif (is_array($entry) && filled($entry['name'] ?? null)) {
                $roles = array_values(array_filter(array_map(
                    static fn (mixed $r): string => trim((string) $r),
                    is_array($entry['roles'] ?? null) ? $entry['roles'] : []
                )));
                $items[] = [
                    'name' => trim((string) $entry['name']),
                    'roles' => $roles,
                ];
            }
        }

        return $items;
    }
}
