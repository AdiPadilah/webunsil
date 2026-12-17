<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('cantilever_items')) {
            Schema::create('cantilever_items', function (Blueprint $table): void {
                $table->id();
                $table->string('judul');
                $table->string('kategori')->default('edisi');
                $table->string('tag')->nullable();
                $table->string('tanggal_label')->nullable();
                $table->text('ringkasan')->nullable();
                $table->text('konten')->nullable();
                $table->string('gambar')->nullable();
                $table->string('lampiran_file')->nullable();
                $table->string('tautan_label')->nullable();
                $table->string('tautan_url')->nullable();
                $table->integer('urutan')->default(0);
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('site_settings')) {
            Schema::table('site_settings', function (Blueprint $table): void {
                if (! Schema::hasColumn('site_settings', 'vmts_detail')) {
                    $table->json('vmts_detail')->nullable();
                }
                if (! Schema::hasColumn('site_settings', 'alur_pengurusan')) {
                    $table->json('alur_pengurusan')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('cantilever_items');

        if (Schema::hasTable('site_settings')) {
            Schema::table('site_settings', function (Blueprint $table): void {
                $cols = array_values(array_filter([
                    Schema::hasColumn('site_settings', 'vmts_detail') ? 'vmts_detail' : null,
                    Schema::hasColumn('site_settings', 'alur_pengurusan') ? 'alur_pengurusan' : null,
                ]));
                if ($cols !== []) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
