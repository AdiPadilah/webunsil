<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('peserta_kerja_praktiks', 'dosen_pembimbing') && ! Schema::hasColumn('peserta_kerja_praktiks', 'dosen_penguji')) {
            Schema::table('peserta_kerja_praktiks', function (Blueprint $table): void {
                $table->renameColumn('dosen_pembimbing', 'dosen_penguji');
            });
        }

        if (! Schema::hasColumn('peserta_kerja_praktiks', 'dosen_pembimbing_lapangan')) {
            Schema::table('peserta_kerja_praktiks', function (Blueprint $table): void {
                $table->string('dosen_pembimbing_lapangan')->nullable()->after('dosen_penguji');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('peserta_kerja_praktiks', 'dosen_pembimbing_lapangan')) {
            Schema::table('peserta_kerja_praktiks', function (Blueprint $table): void {
                $table->dropColumn('dosen_pembimbing_lapangan');
            });
        }

        if (Schema::hasColumn('peserta_kerja_praktiks', 'dosen_penguji') && ! Schema::hasColumn('peserta_kerja_praktiks', 'dosen_pembimbing')) {
            Schema::table('peserta_kerja_praktiks', function (Blueprint $table): void {
                $table->renameColumn('dosen_penguji', 'dosen_pembimbing');
            });
        }
    }
};
