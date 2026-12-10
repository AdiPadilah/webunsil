<?php

declare(strict_types=1);

use App\Models\SkripsiMonitoring;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('skripsi_monitorings')) {
            return;
        }

        if (! Schema::hasColumn('skripsi_monitorings', 'tahun')) {
            Schema::table('skripsi_monitorings', function (Blueprint $table): void {
                $table->string('tahun', 10)->default(now()->format('Y'))->after('angkatan')->index();
            });
        }

        $fallbackYear = now()->format('Y');

        SkripsiMonitoring::query()->get()->each(static function (SkripsiMonitoring $record) use ($fallbackYear): void {
            $year = $record->created_at?->format('Y') ?: $fallbackYear;
            $record->forceFill(['tahun' => $year])->saveQuietly();
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('skripsi_monitorings') || ! Schema::hasColumn('skripsi_monitorings', 'tahun')) {
            return;
        }

        Schema::table('skripsi_monitorings', function (Blueprint $table): void {
            $table->dropIndex(['tahun']);
            $table->dropColumn('tahun');
        });
    }
};
