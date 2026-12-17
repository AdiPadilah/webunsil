<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('site_settings', 'kurikulum_detail')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $table->json('kurikulum_detail')->nullable()->after('alur_pengurusan');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('site_settings', 'kurikulum_detail')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $table->dropColumn('kurikulum_detail');
            });
        }
    }
};
