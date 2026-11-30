<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peserta_kerja_praktiks', function (Blueprint $table): void {
            $table->renameColumn('asal_kota', 'angkatan');
        });

        Schema::table('peserta_kerja_praktiks', function (Blueprint $table): void {
            $table->string('status', 50)->default('Terjadwal')->after('waktu_pelaksanaan');
        });
    }

    public function down(): void
    {
        Schema::table('peserta_kerja_praktiks', function (Blueprint $table): void {
            $table->dropColumn('status');
        });

        Schema::table('peserta_kerja_praktiks', function (Blueprint $table): void {
            $table->renameColumn('angkatan', 'asal_kota');
        });
    }
};
