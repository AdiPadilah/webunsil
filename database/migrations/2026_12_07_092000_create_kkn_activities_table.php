<?php

use App\Models\KknActivity;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('kkn_activities')) {
            Schema::create('kkn_activities', function (Blueprint $table): void {
                $table->id();
                $table->string('periode');
                $table->string('meta_info')->nullable();
                $table->string('judul');
                $table->longText('ringkasan');
                $table->string('article_slug')->nullable();
                $table->string('berita_label')->nullable();
                $table->json('photos')->nullable();
                $table->json('videos')->nullable();
                $table->unsignedInteger('urutan')->default(0);
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        }

        if (! KknActivity::query()->exists()) {
            foreach (KknActivity::defaultSeedData() as $item) {
                KknActivity::create($item);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kkn_activities');
    }
};
