<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('proses_publikasis', 'konten_berita')) {
            Schema::table('proses_publikasis', function (Blueprint $table) {
                $table->string('konten_berita', 500)->nullable()->after('dosen_penguji_2');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('proses_publikasis', 'konten_berita')) {
            Schema::table('proses_publikasis', function (Blueprint $table) {
                $table->dropColumn('konten_berita');
            });
        }
    }
};
