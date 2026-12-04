<?php

use App\Models\Dosen;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dosens', function (Blueprint $table): void {
            $table->boolean('is_biodata_sementara')->default(false)->after('is_published');
        });

        Dosen::query()
            ->where('slug', 'empung')
            ->update(['is_biodata_sementara' => true]);
    }

    public function down(): void
    {
        Schema::table('dosens', function (Blueprint $table): void {
            $table->dropColumn('is_biodata_sementara');
        });
    }
};
