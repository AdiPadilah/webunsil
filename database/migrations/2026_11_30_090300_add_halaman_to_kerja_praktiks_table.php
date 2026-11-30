<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kerja_praktiks', function (Blueprint $table) {
            $table->string('halaman')->default('kerja-praktik')->index()->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('kerja_praktiks', function (Blueprint $table) {
            $table->dropColumn('halaman');
        });
    }
};
