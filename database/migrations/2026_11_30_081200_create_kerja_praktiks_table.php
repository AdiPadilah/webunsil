<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kerja_praktiks', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 500);
            $table->string('kategori')->default('informasi');
            $table->text('ringkasan')->nullable();
            $table->longText('konten')->nullable();
            $table->string('lampiran_file')->nullable();
            $table->string('tautan_url', 500)->nullable();
            $table->integer('urutan')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kerja_praktiks');
    }
};
