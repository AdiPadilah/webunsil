<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laboratoriums', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->string('nama');
            $table->text('deskripsi');
            $table->string('foto')->nullable();
            $table->string('fallback_foto')->nullable();
            $table->json('alat_uji')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('tampil_beranda')->default(false);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laboratoriums');
    }
};
