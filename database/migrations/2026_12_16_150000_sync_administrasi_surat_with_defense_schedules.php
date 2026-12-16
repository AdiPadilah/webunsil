<?php

use App\Models\AdministrasiSurat;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('defense_schedules', 'administrasi_surat_id')) {
            Schema::table('defense_schedules', function (Blueprint $table): void {
                $table->foreignId('administrasi_surat_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('administrasi_surats')
                    ->cascadeOnDelete();
            });
        }

        AdministrasiSurat::query()
            ->where('jenis', AdministrasiSurat::JENIS_UNDANGAN)
            ->orderBy('id')
            ->get()
            ->each(static function (AdministrasiSurat $surat): void {
                $surat->syncDefenseSchedule();
            });
    }

    public function down(): void
    {
        if (Schema::hasColumn('defense_schedules', 'administrasi_surat_id')) {
            DB::table('defense_schedules')
                ->whereNotNull('administrasi_surat_id')
                ->delete();

            Schema::table('defense_schedules', function (Blueprint $table): void {
                $table->dropConstrainedForeignId('administrasi_surat_id');
            });
        }
    }
};
