<?php

use App\Models\AdministrasiSurat;
use App\Models\SkripsiMonitoring;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $correctionsByNpm = [
            '227011056' => '2022', // Vibby Madido (was 2008)
            '237011059' => '2023', // Razi Alfa Azkia (was 2015)
            '237011022' => '2023', // Silva Darma Yunani (was 2010)
            '237011054' => '2023', // Ardiansyah Pritzi (was 2031)
        ];

        $badValues = ['2008', '2010', '2015', '2031'];

        if (Schema::hasTable('skripsi_monitorings')) {
            foreach ($correctionsByNpm as $npm => $correctYear) {
                SkripsiMonitoring::query()
                    ->where('npm', $npm)
                    ->whereIn('angkatan', $badValues)
                    ->update(['angkatan' => $correctYear]);
            }
        }

        if (Schema::hasTable('administrasi_surats')) {
            foreach ($correctionsByNpm as $npm => $correctYear) {
                AdministrasiSurat::query()
                    ->where('npm', $npm)
                    ->whereIn('angkatan', $badValues)
                    ->update(['angkatan' => $correctYear]);
            }
        }
    }

    public function down(): void
    {
        // Corrupted cohort values should stay corrected.
    }
};
