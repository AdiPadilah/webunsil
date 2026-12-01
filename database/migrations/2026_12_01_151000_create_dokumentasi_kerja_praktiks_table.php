<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumentasi_kerja_praktiks', function (Blueprint $table) {
            $table->id();
            $table->string('angkatan', 20)->index();
            $table->string('media_type', 20)->default('foto')->index();
            $table->string('judul')->nullable();
            $table->string('media_file')->nullable();
            $table->string('video_url', 500)->nullable();
            $table->string('caption', 500)->nullable();
            $table->integer('urutan')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumentasi_kerja_praktiks');
    }
};
