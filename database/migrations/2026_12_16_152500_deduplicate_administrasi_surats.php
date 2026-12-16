<?php

use App\Models\AdministrasiSurat;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $seen = [];

        AdministrasiSurat::query()
            ->orderByDesc('id')
            ->get()
            ->each(static function (AdministrasiSurat $surat) use (&$seen): void {
                $key = $surat->recordDeduplicationKey();
                if ($key === null) {
                    return;
                }

                if (isset($seen[$key])) {
                    $surat->delete();

                    return;
                }

                $seen[$key] = $surat;
            });

        foreach ($seen as $keeper) {
            if ($keeper->jenis === AdministrasiSurat::JENIS_UNDANGAN) {
                $keeper->syncDefenseSchedule();
            }
        }
    }

    public function down(): void
    {
        // Pembersihan arsip duplikat surat dipertahankan pada rollback parsial.
    }
};
