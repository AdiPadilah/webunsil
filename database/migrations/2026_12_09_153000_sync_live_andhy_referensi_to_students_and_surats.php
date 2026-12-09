<?php

declare(strict_types=1);

use App\Models\AdministrasiSurat;
use App\Models\SiteSetting;
use App\Models\SkripsiMonitoring;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        $setting = SiteSetting::current();
        $lecturers = $setting->getAttribute('administrasi_lecturers');

        if (! is_array($lecturers) || ! in_array('Andhy Romdani, Ph.D.', $lecturers, true)) {
            return;
        }

        $legacyVariants = [
            'Andhy Romdani, S.T., M.Eng., Ph.D.',
            'Andhy Romdani, S.T., Ph.D.',
        ];

        $missingLegacy = array_values(array_filter(
            $legacyVariants,
            static fn (string $legacy): bool => ! in_array($legacy, $lecturers, true)
        ));

        if ($missingLegacy === []) {
            return;
        }

        if (Schema::hasTable('skripsi_monitorings')) {
            foreach ($missingLegacy as $oldName) {
                foreach (['pembimbing_1', 'pembimbing_2', 'penguji_1', 'penguji_2'] as $column) {
                    SkripsiMonitoring::query()
                        ->where($column, $oldName)
                        ->update([$column => 'Andhy Romdani, Ph.D.']);
                }
            }
        }

        if (Schema::hasTable('administrasi_surats')) {
            foreach ($missingLegacy as $oldName) {
                AdministrasiSurat::query()
                    ->where('penandatangan_nama', $oldName)
                    ->update(['penandatangan_nama' => 'Andhy Romdani, Ph.D.']);
            }

            AdministrasiSurat::query()
                ->whereNotNull('penerima_dosen')
                ->get()
                ->each(static function (AdministrasiSurat $surat) use ($missingLegacy): void {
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
                        if (in_array($name, $missingLegacy, true)) {
                            $recipients[$idx]['name'] = 'Andhy Romdani, Ph.D.';
                            $changed = true;
                        }
                    }

                    if ($changed) {
                        $surat->forceFill(['penerima_dosen' => $recipients])->save();
                    }
                });
        }
    }

    public function down(): void
    {
        // Data synchronization from edited Referensi entries does not auto-revert.
    }
};
