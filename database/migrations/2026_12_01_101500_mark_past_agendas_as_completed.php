<?php

use App\Models\Agenda;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        foreach (Agenda::query()->where('status', 'mendatang')->get() as $agenda) {
            if ($agenda->isExpired()) {
                $agenda->forceFill(['status' => 'selesai'])->saveQuietly();
            }
        }
    }

    public function down(): void
    {
        // Agenda yang sudah melewati tanggal tetap berstatus selesai.
    }
};
