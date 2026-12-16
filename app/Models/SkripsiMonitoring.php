<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class SkripsiMonitoring extends Model
{
    use HasFactory;

    public const DEFAULT_CONCENTRATIONS = [
        'Struktur',
        'Geoteknik',
        'Keairan',
        'Transportasi',
        'Manajemen Konstruksi',
        'Lainnya',
    ];

    public const DEFAULT_STATUSES = [
        'Penentuan Pembimbing',
        'Pembimbingan',
        'Seminar Proposal',
        'Seminar Hasil',
        'Sidang Akhir',
        'Revisi',
        'Validasi Kelulusan',
    ];

    protected $guarded = [];

    protected static function booted(): void
    {
        static::saved(static function (self $student): void {
            $student->surats()
                ->where('jenis', AdministrasiSurat::JENIS_UNDANGAN)
                ->get()
                ->each(static function (AdministrasiSurat $surat): void {
                    $surat->syncDefenseSchedule();
                });
        });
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

    /**
     * @return HasMany<AdministrasiSurat, $this>
     */
    public function surats(): HasMany
    {
        return $this->hasMany(AdministrasiSurat::class);
    }

    /**
     * @return array<string, string>
     */
    public static function statusOptions(): array
    {
        return array_combine(self::DEFAULT_STATUSES, self::DEFAULT_STATUSES);
    }

    /**
     * @return array<string, string>
     */
    public static function concentrationOptions(): array
    {
        $items = SiteSetting::current()->resolvedAdministrasiConcentrations();

        return $items === [] ? [] : array_combine($items, $items);
    }

    /**
     * @return array<string, string>
     */
    public static function lecturerOptions(): array
    {
        $names = SiteSetting::current()->resolvedAdministrasiLecturers();

        return $names === [] ? [] : array_combine($names, $names);
    }

    public static function resolvedTahun(?string $tahun = null, ?self $existing = null): string
    {
        $clean = trim((string) $tahun);
        if ($clean !== '') {
            return $clean;
        }

        $existingYear = trim((string) ($existing?->tahun ?? ''));
        if ($existingYear !== '') {
            return $existingYear;
        }

        return $existing?->created_at?->format('Y') ?: now()->format('Y');
    }

    /**
     * @return list<string>
     */
    public static function yearList(): array
    {
        $currentYear = now()->format('Y');
        $savedYears = SiteSetting::current()->resolvedAdministrasiYears();
        $recordYears = self::query()
            ->whereNotNull('tahun')
            ->where('tahun', '!=', '')
            ->distinct()
            ->pluck('tahun')
            ->all();

        $years = collect(array_merge([$currentYear], $savedYears, $recordYears))
            ->map(static fn (mixed $y): string => trim((string) $y))
            ->filter(static fn (string $y): bool => preg_match('/^\d{4}$/', $y) === 1)
            ->unique()
            ->sortByDesc(static fn (string $y): string => $y, SORT_NATURAL)
            ->values()
            ->all();

        return $years === [] ? [$currentYear] : $years;
    }

    /**
     * @return array<string, string>
     */
    public static function yearOptions(): array
    {
        $years = self::yearList();

        return array_combine($years, $years);
    }

    /**
     * @return array<string, int|string>
     */
    public function toAdministrasiPayload(): array
    {
        return [
            'id' => (int) $this->id,
            'nama' => $this->nama_mahasiswa,
            'npm' => $this->npm,
            'angkatan' => $this->angkatan,
            'tahun' => self::resolvedTahun($this->tahun, $this),
            'judul' => (string) ($this->judul_skripsi ?? ''),
            'konsentrasi' => (string) ($this->konsentrasi ?? ''),
            'p1' => (string) ($this->pembimbing_1 ?? ''),
            'p2' => (string) ($this->pembimbing_2 ?? ''),
            'u1' => (string) ($this->penguji_1 ?? ''),
            'u2' => (string) ($this->penguji_2 ?? ''),
            'status' => (string) ($this->status ?: 'Penentuan Pembimbing'),
            'catatan' => (string) ($this->catatan ?? ''),
            'created_at' => $this->created_at?->toISOString() ?? '',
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

    /**
     * Save Referensi lists to SiteSetting and propagate renames to related records.
     *
     * @param  ?array<int, string>  $lecturers
     * @param  ?array<int, string>  $concentrations
     * @param  array<string, string>  $lecturerRenames
     * @param  array<string, string>  $concentrationRenames
     * @param  ?array<int, string>  $years
     * @return array{
     *     students: list<array<string, int|string>>,
     *     lecturers: list<string>,
     *     concentrations: list<string>,
     *     years: list<string>,
     *     kp_participants: list<array<string, int|string>>,
     *     default_signer: string
     * }
     */
    public static function syncReferensi(
        ?array $lecturers = null,
        ?array $concentrations = null,
        array $lecturerRenames = [],
        array $concentrationRenames = [],
        ?array $years = null,
    ): array {
        DB::transaction(function () use ($lecturers, $concentrations, $lecturerRenames, $concentrationRenames, $years): void {
            $setting = SiteSetting::current();
            $updates = [];
            $resolvedLecturerRenames = [];
            $resolvedConcRenames = [];

            if ($lecturers !== null) {
                $oldLecturers = $setting->resolvedAdministrasiLecturers();
                $cleanLecturers = self::normalizeReferensiLines($lecturers);
                $resolvedLecturerRenames = self::resolveReferensiRenames($oldLecturers, $cleanLecturers, $lecturerRenames);
                $updates['administrasi_lecturers'] = $cleanLecturers;
            }

            if ($concentrations !== null) {
                $oldConcentrations = $setting->resolvedAdministrasiConcentrations();
                $cleanConcentrations = self::normalizeReferensiLines($concentrations);
                if ($cleanConcentrations === []) {
                    $cleanConcentrations = self::DEFAULT_CONCENTRATIONS;
                }
                $resolvedConcRenames = self::resolveReferensiRenames($oldConcentrations, $cleanConcentrations, $concentrationRenames);
                $updates['administrasi_concentrations'] = $cleanConcentrations;
            }

            if ($years !== null) {
                $updates['administrasi_years'] = collect($years)
                    ->map(static fn (mixed $y): string => trim((string) $y))
                    ->filter(static fn (string $y): bool => preg_match('/^\d{4}$/', $y) === 1)
                    ->unique()
                    ->sortByDesc(static fn (string $y): string => $y, SORT_NATURAL)
                    ->values()
                    ->all();
            }

            if ($updates !== []) {
                $setting->forceFill($updates)->save();
                SiteSetting::clearCache();
            }

            foreach ($resolvedLecturerRenames as $oldName => $newName) {
                foreach (['pembimbing_1', 'pembimbing_2', 'penguji_1', 'penguji_2'] as $column) {
                    self::query()->where($column, $oldName)->update([$column => $newName]);
                }

                AdministrasiSurat::query()
                    ->where('penandatangan_nama', $oldName)
                    ->update(['penandatangan_nama' => $newName]);

                foreach (['dosen_wali', 'dosen_pembimbing'] as $kpColumn) {
                    PesertaKerjaPraktik::query()->where($kpColumn, $oldName)->update([$kpColumn => $newName]);
                }
            }

            if ($resolvedLecturerRenames !== []) {
                AdministrasiSurat::query()
                    ->whereNotNull('penerima_dosen')
                    ->get()
                    ->each(static function (AdministrasiSurat $surat) use ($resolvedLecturerRenames): void {
                        $recipients = $surat->penerima_dosen;
                        if (! is_array($recipients) || $recipients === []) {
                            return;
                        }

                        $changed = false;
                        foreach ($recipients as $idx => $entry) {
                            if (! is_array($entry)) {
                                continue;
                            }
                            $name = trim((string) ($entry['name'] ?? ''));
                            if ($name !== '' && isset($resolvedLecturerRenames[$name])) {
                                $recipients[$idx]['name'] = $resolvedLecturerRenames[$name];
                                $changed = true;
                            }
                        }

                        if ($changed) {
                            $surat->forceFill(['penerima_dosen' => $recipients])->save();
                        }
                    });
            }

            foreach ($resolvedConcRenames as $oldConc => $newConc) {
                self::query()->where('konsentrasi', $oldConc)->update(['konsentrasi' => $newConc]);
            }
        });

        $freshSetting = SiteSetting::current();

        return [
            'students' => self::serializeAllForAdministrasi(),
            'lecturers' => $freshSetting->resolvedAdministrasiLecturers(),
            'concentrations' => $freshSetting->resolvedAdministrasiConcentrations(),
            'years' => self::yearList(),
            'kp_participants' => PesertaKerjaPraktik::serializeAllForAdministrasi(),
            'default_signer' => $freshSetting->resolvedAdministrasiSignerName(),
        ];
    }

    /**
     * @param  array<int, mixed>  $values
     * @return list<string>
     */
    private static function normalizeReferensiLines(array $values): array
    {
        return array_values(array_unique(array_filter(array_map(
            static fn (mixed $v): string => trim((string) $v),
            $values
        ))));
    }

    /**
     * @param  list<string>  $oldList
     * @param  list<string>  $newList
     * @param  array<string, string>  $explicitRenames
     * @return array<string, string>
     */
    private static function resolveReferensiRenames(array $oldList, array $newList, array $explicitRenames): array
    {
        $cleanExplicit = [];
        foreach ($explicitRenames as $from => $to) {
            $oldName = trim((string) $from);
            $newName = trim((string) $to);
            if ($oldName !== '' && $newName !== '' && $oldName !== $newName && in_array($newName, $newList, true)) {
                $cleanExplicit[$oldName] = $newName;
            }
        }

        $removed = array_values(array_diff($oldList, $newList));
        $added = array_values(array_diff($newList, $oldList));
        $inferred = [];

        if (count($removed) === 1 && count($added) === 1) {
            $inferred[$removed[0]] = $added[0];
        } elseif (count($oldList) === count($newList)) {
            foreach ($oldList as $index => $oldName) {
                $newName = $newList[$index];
                if ($oldName !== $newName && in_array($oldName, $removed, true) && in_array($newName, $added, true)) {
                    $inferred[$oldName] = $newName;
                }
            }
        } elseif ($removed !== [] && count($removed) === count($added)) {
            foreach ($removed as $index => $oldName) {
                $inferred[$oldName] = $added[$index];
            }
        }

        return $cleanExplicit + $inferred;
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
