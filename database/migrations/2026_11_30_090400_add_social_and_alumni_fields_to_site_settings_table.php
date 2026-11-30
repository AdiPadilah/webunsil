<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('instagram_url')
                ->default('https://instagram.com/sipilunsil')
                ->after('layanan_portal_url');
            $table->string('alumni_tracer_url', 500)
                ->nullable()
                ->after('instagram_url');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['instagram_url', 'alumni_tracer_url']);
        });
    }
};
