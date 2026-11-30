<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kemahasiswaan_items', function (Blueprint $table) {
            $table->id();
            $table->string('bagian')->default('hms')->index();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('ikon')->default('fa-solid fa-star');
            $table->string('warna')->default('blue');
            $table->string('tautan_label')->nullable();
            $table->string('tautan_url', 500)->nullable();
            $table->integer('urutan')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kemahasiswaan_items');
    }
};
