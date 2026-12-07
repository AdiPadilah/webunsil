<?php

use App\Models\KalenderAkademik;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('kalender_akademiks')) {
            Schema::create('kalender_akademiks', function (Blueprint $table): void {
                $table->id();
                $table->string('kategori', 30)->default(KalenderAkademik::KATEGORI_KALENDER)->index();
                $table->string('tahun_akademik', 30)->nullable();
                $table->string('judul');
                $table->string('nomor_dokumen')->nullable();
                $table->text('keterangan')->nullable();
                $table->string('status_label', 50)->nullable();
                $table->string('file_pdf');
                $table->string('poster_image')->nullable();
                $table->boolean('is_active')->default(false);
                $table->unsignedInteger('urutan')->default(0);
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        }

        if (! KalenderAkademik::query()->exists()) {
            foreach (KalenderAkademik::defaultSeedData() as $item) {
                KalenderAkademik::create($item);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kalender_akademiks');
    }
};
