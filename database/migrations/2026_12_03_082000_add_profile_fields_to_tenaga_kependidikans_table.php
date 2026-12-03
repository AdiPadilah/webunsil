<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenaga_kependidikans', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('id');
            $table->string('homebase')->nullable()->after('bidang');
            $table->text('biografi')->nullable()->after('foto');
            $table->json('pendidikan')->nullable()->after('biografi');
            $table->json('pengalaman_kerja')->nullable()->after('pendidikan');
            $table->json('keahlian')->nullable()->after('pengalaman_kerja');
        });
    }

    public function down(): void
    {
        Schema::table('tenaga_kependidikans', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn([
                'slug',
                'homebase',
                'biografi',
                'pendidikan',
                'pengalaman_kerja',
                'keahlian',
            ]);
        });
    }
};
