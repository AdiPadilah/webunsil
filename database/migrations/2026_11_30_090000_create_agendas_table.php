<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agendas', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 500);
            $table->string('tanggal_label');
            $table->string('subjudul', 500)->nullable();
            $table->string('lokasi')->nullable();
            $table->string('status')->default('mendatang')->index();
            $table->string('tautan_url', 500)->nullable();
            $table->string('tautan_label')->nullable();
            $table->integer('urutan')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agendas');
    }
};
