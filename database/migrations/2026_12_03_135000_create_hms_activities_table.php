<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hms_activities', function (Blueprint $table): void {
            $table->id();
            $table->string('jenis', 30)->default('aktivitas');
            $table->string('judul');
            $table->string('tag')->nullable();
            $table->string('tanggal_label')->nullable();
            $table->text('ringkasan')->nullable();
            $table->string('gambar')->nullable();
            $table->string('video_file')->nullable();
            $table->string('tautan_label')->nullable();
            $table->string('tautan_url')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hms_activities');
    }
};
