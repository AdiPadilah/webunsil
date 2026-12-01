<?php

use App\Models\Dosen;
use Database\Seeders\DosenBiodataSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        if (app()->runningUnitTests() && ! Dosen::where('slug', 'galih-rahmat-jatnika')->exists()) {
            return;
        }

        $profile = DosenBiodataSeeder::profiles()['galih-rahmat-jatnika'] ?? null;
        if (! is_array($profile)) {
            return;
        }

        $source = public_path('images/dosen/galih-rahmat-jatnika.jpg');
        $target = 'dosen/galih-rahmat-jatnika.jpg';
        if (is_file($source) && ! Storage::disk('public')->exists($target)) {
            Storage::disk('public')->put($target, file_get_contents($source));
        }

        $dosen = Dosen::firstOrNew(['slug' => 'galih-rahmat-jatnika']);
        $dosen->forceFill(array_merge($profile, [
            'slug' => 'galih-rahmat-jatnika',
            'foto' => is_file($source) ? $target : $dosen->foto,
            'urutan' => $dosen->urutan ?: 5,
            'is_published' => true,
        ]));
        $dosen->save();
    }

    public function down(): void
    {
        // Biodata Galih Rahmat Jatnika tidak perlu dihapus saat rollback.
    }
};
