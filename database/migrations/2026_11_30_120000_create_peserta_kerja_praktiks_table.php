<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peserta_kerja_praktiks', function (Blueprint $table): void {
            $table->id();
            $table->string('nama_mahasiswa');
            $table->string('npm', 50);
            $table->string('asal_kota');
            $table->string('nama_perusahaan');
            $table->string('dosen_wali');
            $table->string('dosen_pembimbing');
            $table->string('waktu_pelaksanaan');
            $table->integer('urutan')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peserta_kerja_praktiks');
    }
};
