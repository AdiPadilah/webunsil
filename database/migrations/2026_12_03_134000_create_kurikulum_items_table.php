<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kurikulum_items', function (Blueprint $table): void {
            $table->id();
            $table->string('judul');
            $table->string('ikon', 100)->default('fa-solid fa-building');
            $table->string('warna', 30)->default('blue');
            $table->text('deskripsi');
            $table->string('keahlian_ringkas')->nullable();
            $table->string('lampiran_file')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kurikulum_items');
    }
};
