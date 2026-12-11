<?php

declare(strict_types=1);

use App\Models\HmsActivity;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        HmsActivity::query()
            ->where('judul', 'Sipil Apresiasi Jembatan Balsa')
            ->update(['judul' => 'Prakaderisasi Utama HMS: Pembelajaran Desain Jembatan Balsa']);
    }

    public function down(): void
    {
        HmsActivity::query()
            ->where('judul', 'Prakaderisasi Utama HMS: Pembelajaran Desain Jembatan Balsa')
            ->update(['judul' => 'Sipil Apresiasi Jembatan Balsa']);
    }
};
