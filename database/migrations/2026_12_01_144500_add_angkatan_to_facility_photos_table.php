<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('facility_photos', function (Blueprint $table) {
            $table->string('angkatan', 20)->nullable()->index()->after('facility_key');
        });
    }

    public function down(): void
    {
        Schema::table('facility_photos', function (Blueprint $table) {
            $table->dropIndex(['angkatan']);
            $table->dropColumn('angkatan');
        });
    }
};
