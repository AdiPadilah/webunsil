<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        Schema::table('site_settings', function (Blueprint $table): void {
            if (! Schema::hasColumn('site_settings', 'mahasiswa_laki_laki')) {
                $table->unsignedInteger('mahasiswa_laki_laki')->default(375)->after('mahasiswa_aktif');
            }
            if (! Schema::hasColumn('site_settings', 'mahasiswa_perempuan')) {
                $table->unsignedInteger('mahasiswa_perempuan')->default(192)->after('mahasiswa_laki_laki');
            }
        });

        DB::table('site_settings')->update([
            'mahasiswa_aktif' => 567,
            'mahasiswa_laki_laki' => 375,
            'mahasiswa_perempuan' => 192,
            'total_lulusan' => 1191,
        ]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        Schema::table('site_settings', function (Blueprint $table): void {
            $columns = array_values(array_filter([
                Schema::hasColumn('site_settings', 'mahasiswa_laki_laki') ? 'mahasiswa_laki_laki' : null,
                Schema::hasColumn('site_settings', 'mahasiswa_perempuan') ? 'mahasiswa_perempuan' : null,
            ]));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });

        DB::table('site_settings')->update([
            'total_lulusan' => 1186,
        ]);
    }
};
