<?php

use Database\Seeders\ArsipSuratSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('arsip_surats')) {
            Schema::create('arsip_surats', function (Blueprint $table): void {
                $table->id();
                $table->string('kategori', 30)->index();
                $table->unsignedInteger('nomor_urut')->nullable();
                $table->unsignedSmallInteger('tahun')->default(2026)->index();
                $table->date('tanggal_surat')->nullable()->index();
                $table->string('nomor_surat')->nullable()->index();
                $table->string('perihal', 500);
                $table->string('atas_nama')->nullable();
                $table->string('tujuan')->nullable();
                $table->string('status', 60)->nullable()->index();
                $table->text('keterangan')->nullable();
                $table->string('nama_dokumen')->nullable();
                $table->string('file_dokumen')->nullable();
                $table->boolean('is_published')->default(true)->index();
                $table->timestamps();
            });
        }

        ArsipSuratSeeder::syncInitialRecords();
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_surats');
    }
};
