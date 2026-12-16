<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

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
     * @return HasOne<DefenseSchedule, $this>
     */
    public function defenseSchedule(): HasOne
    {
        return $this->hasOne(DefenseSchedule::class);
    }

    protected static function booted(): void
    {
        static::saved(static function (self $surat): void {
            $surat->syncDefenseSchedule();
        });

        static::deleting(static function (self $surat): void {
            if (Schema::hasColumn('defense_schedules', 'administrasi_surat_id')) {
                DefenseSchedule::where('administrasi_surat_id', $surat->id)->delete();
            }
        });

        static::deleted(static function (self $surat): void {
            if (Schema::hasColumn('defense_schedules', 'administrasi_surat_id')) {
                DefenseSchedule::where('administrasi_surat_id', $surat->id)->delete();
            }
        });
    }

    /**
     * Synchronize invitation letters with the live thesis defense calendar.
     */
    public function syncDefenseSchedule(): void
    {
        if (! Schema::hasColumn('defense_schedules', 'administrasi_surat_id')) {
            return;
        }

        $type = self::resolveDefenseScheduleType($this->jenis_kegiatan);

        if (
            $this->jenis !== self::JENIS_UNDANGAN
            || blank($this->nama_mahasiswa)
            || $this->tanggal_kegiatan === null
            || $type === null
        ) {
            DefenseSchedule::where('administrasi_surat_id', $this->id)->delete();

            return;
        }

        $monitoring = $this->skripsi_monitoring_id
            ? SkripsiMonitoring::find($this->skripsi_monitoring_id)
            : null;

        $studentName = trim((string) $this->nama_mahasiswa);
        $studentId = filled($this->npm)
            ? trim((string) $this->npm)
            : (filled($monitoring?->npm) ? trim((string) $monitoring->npm) : '-');
        $title = filled($this->judul_skripsi)
            ? trim((string) $this->judul_skripsi)
            : (filled($monitoring?->judul_skripsi) ? trim((string) $monitoring->judul_skripsi) : '-');
        $room = filled($this->tempat_kegiatan) ? trim((string) $this->tempat_kegiatan) : 'FT UNSIL';
        $dateTime = self::buildScheduleDateTime($this->tanggal_kegiatan, $this->waktu_kegiatan);
        $council = $this->extractCouncilMembers($monitoring);

        $existing = DefenseSchedule::where('administrasi_surat_id', $this->id)->first();

        if ($existing === null) {
            $existing = DefenseSchedule::query()
                ->whereNotNull('administrasi_surat_id')
                ->where('type', $type)
                ->whereDate('date_time', $dateTime->toDateString())
                ->where(function ($query) use ($studentId, $studentName): void {
                    if ($studentId !== '-') {
                        $query->where('student_id', $studentId);
                    } else {
                        $query->where('student_name', $studentName);
                    }
                })
                ->first();
        }

        $payload = [
            'administrasi_surat_id' => $this->id,
            'student_name' => $studentName,
            'student_id' => $studentId,
            'type' => $type,
            'title' => $title,
            'supervisor_1' => $council['supervisor_1'],
            'supervisor_2' => $council['supervisor_2'],
            'examiner_1' => $council['examiner_1'],
            'examiner_2' => $council['examiner_2'],
            'room' => $room,
            'date_time' => $dateTime,
            'status' => $existing?->status ?: 'Terjadwal',
        ];

        if ($existing !== null) {
            $existing->update($payload);

            return;
        }

        DefenseSchedule::create($payload);
    }

    public static function resolveDefenseScheduleType(?string $kegiatan): ?string
    {
        $normalized = mb_strtolower(trim((string) $kegiatan));

        if ($normalized === '' || str_contains($normalized, 'proposal')) {
            return 'Seminar Proposal';
        }

        if (str_contains($normalized, 'hasil')) {
            return 'Seminar Hasil';
        }

        if (str_contains($normalized, 'sidang') || str_contains($normalized, 'akhir')) {
            return 'Sidang Akhir Skripsi';
        }

        return null;
    }

    private static function buildScheduleDateTime(Carbon $date, ?string $time): Carbon
    {
        $hour = 9;
        $minute = 0;

        if (preg_match('/(\d{1,2})[:.](\d{2})/', (string) $time, $match) === 1) {
            $hour = max(0, min(23, (int) $match[1]));
            $minute = max(0, min(59, (int) $match[2]));
        }

        return Carbon::createFromFormat(
            'Y-m-d H:i',
            sprintf('%s %02d:%02d', $date->format('Y-m-d'), $hour, $minute),
        );
    }

    /**
     * @return array{supervisor_1: string, supervisor_2: ?string, examiner_1: ?string, examiner_2: ?string}
     */
    private function extractCouncilMembers(?SkripsiMonitoring $monitoring): array
    {
        $supervisor1 = null;
        $supervisor2 = null;
        $examiner1 = null;
        $examiner2 = null;
        $extraSupervisors = [];
        $extraExaminers = [];

        foreach ($this->resolvedRecipients() as $recipient) {
            $name = $recipient['name'];
            $roles = array_map(static fn (string $r): string => mb_strtolower($r), $recipient['roles']);

            foreach ($roles as $role) {
                if (str_contains($role, 'pembimbing 1')) {
                    $supervisor1 ??= $name;
                } elseif (str_contains($role, 'pembimbing 2')) {
                    $supervisor2 ??= $name;
                } elseif (str_contains($role, 'pembimbing')) {
                    $extraSupervisors[] = $name;
                } elseif (str_contains($role, 'penguji utama') || str_contains($role, 'penguji 1') || str_contains($role, 'ketua')) {
                    $examiner1 ??= $name;
                } elseif (str_contains($role, 'penguji 2')) {
                    $examiner2 ??= $name;
                } elseif (str_contains($role, 'penguji')) {
                    $extraExaminers[] = $name;
                }
            }
        }

        foreach ($extraSupervisors as $name) {
            if ($supervisor1 === null) {
                $supervisor1 = $name;
            } elseif ($supervisor2 === null && $name !== $supervisor1) {
                $supervisor2 = $name;
            }
        }

        foreach ($extraExaminers as $name) {
            if ($examiner1 === null) {
                $examiner1 = $name;
            } elseif ($examiner2 === null && $name !== $examiner1) {
                $examiner2 = $name;
            }
        }

        return [
            'supervisor_1' => $supervisor1 ?? (filled($monitoring?->pembimbing_1) ? trim((string) $monitoring->pembimbing_1) : '-'),
            'supervisor_2' => $supervisor2 ?? (filled($monitoring?->pembimbing_2) ? trim((string) $monitoring->pembimbing_2) : null),
            'examiner_1' => $examiner1 ?? (filled($monitoring?->penguji_1) ? trim((string) $monitoring->penguji_1) : null),
            'examiner_2' => $examiner2 ?? (filled($monitoring?->penguji_2) ? trim((string) $monitoring->penguji_2) : null),
        ];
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
     * Find an existing letter serving the exact same purpose so repeated saves do not duplicate rows.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function findExistingDuplicate(array $attributes, ?int $ignoreId = null): ?self
    {
        $targetKey = self::deduplicationKey($attributes);
        if ($targetKey === null) {
            return null;
        }

        $jenis = (string) ($attributes['jenis'] ?? self::JENIS_UMUM);

        return self::query()
            ->where('jenis', $jenis)
            ->when($ignoreId !== null, static fn ($q) => $q->where('id', '!=', $ignoreId))
            ->orderByDesc('id')
            ->get()
            ->first(static fn (self $candidate): bool => $candidate->recordDeduplicationKey() === $targetKey);
    }

    public function recordDeduplicationKey(): ?string
    {
        return self::deduplicationKey([
            'jenis' => $this->jenis,
            'nama_mahasiswa' => $this->nama_mahasiswa,
            'npm' => $this->npm,
            'jenis_kegiatan' => $this->jenis_kegiatan,
            'tanggal_kegiatan' => $this->tanggal_kegiatan?->format('Y-m-d'),
            'perihal' => $this->perihal,
            'kepada' => $this->kepada,
            'isi_surat' => $this->isi_surat,
        ]);
    }

    /**
     * Build a semantic uniqueness key per purpose; different student/stage/date or general content keeps separate rows.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function deduplicationKey(array $attributes): ?string
    {
        $jenis = (string) ($attributes['jenis'] ?? self::JENIS_UMUM);
        $collapse = static fn (mixed $v): string => mb_strtolower(trim((string) preg_replace('/\s+/u', ' ', (string) ($v ?? ''))));

        if ($jenis === self::JENIS_UNDANGAN) {
            $npm = $collapse($attributes['npm'] ?? null);
            $nama = $collapse($attributes['nama_mahasiswa'] ?? null);
            $studentKey = ($npm !== '' && $npm !== '-') ? 'npm:' . $npm : ($nama !== '' ? 'nama:' . $nama : '');
            if ($studentKey === '') {
                return null;
            }

            $rawStage = (string) ($attributes['jenis_kegiatan'] ?? 'Seminar Proposal');
            $stageKey = mb_strtolower(self::resolveDefenseScheduleType($rawStage) ?? $collapse($rawStage));

            $rawDate = $attributes['tanggal_kegiatan'] ?? null;
            $dateKey = filled($rawDate)
                ? Carbon::parse($rawDate)->format('Y-m-d')
                : 'none';

            return implode('|', ['undangan', $studentKey, $stageKey, $dateKey]);
        }

        $perihal = $collapse($attributes['perihal'] ?? null);
        $kepada = $collapse($attributes['kepada'] ?? null);
        $isi = $collapse($attributes['isi_surat'] ?? null);

        if ($perihal === '' && $isi === '') {
            return null;
        }

        return implode('|', ['umum', sha1($perihal), sha1($kepada), sha1($isi)]);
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
