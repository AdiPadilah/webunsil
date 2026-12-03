<?php

use App\Models\TenagaKependidikan;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('tenaga_kependidikans') || ! Schema::hasColumn('tenaga_kependidikans', 'slug')) {
            return;
        }

        TenagaKependidikan::where('slug', 'cucu-saepudin')
            ->update(['foto' => 'images/tendik/cucu-saepudin.jpg']);
    }

    public function down(): void
    {
        if (! Schema::hasTable('tenaga_kependidikans') || ! Schema::hasColumn('tenaga_kependidikans', 'slug')) {
            return;
        }

        TenagaKependidikan::where('slug', 'cucu-saepudin')
            ->update(['foto' => null]);
    }
};
