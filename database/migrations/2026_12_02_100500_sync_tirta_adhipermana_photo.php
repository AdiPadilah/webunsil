<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $source = public_path('images/unsil-tirta-adhipermana-npc.jpeg');

        if (is_file($source)) {
            Storage::disk('public')->put('prestasi/unsil-tirta-adhipermana-npc.jpeg', file_get_contents($source));
        }
    }

    public function down(): void
    {
        // Non-destructive media sync
    }
};
