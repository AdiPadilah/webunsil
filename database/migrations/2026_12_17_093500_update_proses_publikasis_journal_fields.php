<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('proses_publikasis', 'nomor_surat')) {
            Schema::table('proses_publikasis', function (Blueprint $table) {
                $table->dropColumn('nomor_surat');
            });
        }

        Schema::table('proses_publikasis', function (Blueprint $table) {
            $table->string('nama_jurnal')->nullable()->after('dosen_penguji_2');
            $table->string('sinta', 100)->nullable()->after('nama_jurnal');
            $table->string('scopus', 100)->nullable()->after('sinta');
            $table->date('tanggal_terbit')->nullable()->after('scopus');
            $table->string('link', 500)->nullable()->after('tanggal_terbit');
        });
    }

    public function down(): void
    {
        Schema::table('proses_publikasis', function (Blueprint $table) {
            $table->dropColumn(['nama_jurnal', 'sinta', 'scopus', 'tanggal_terbit', 'link']);
        });

        Schema::table('proses_publikasis', function (Blueprint $table) {
            $table->string('nomor_surat')->nullable()->after('dosen_penguji_2');
        });
    }
};
