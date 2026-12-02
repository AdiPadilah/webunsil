<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proses_publikasis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_mahasiswa');
            $table->string('npm', 50);
            $table->text('judul_artikel');
            $table->string('dosen_pembimbing_1');
            $table->string('dosen_pembimbing_2')->nullable();
            $table->string('dosen_penguji_1')->nullable();
            $table->string('dosen_penguji_2')->nullable();
            $table->string('nomor_surat')->nullable();
            $table->string('progres')->default('Pengajuan Judul');
            $table->string('status')->default('Diproses');
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proses_publikasis');
    }
};
