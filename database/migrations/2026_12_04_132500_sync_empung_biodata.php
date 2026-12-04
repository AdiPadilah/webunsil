<?php

use App\Models\Dosen;
use Database\Seeders\DosenBiodataSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        if (app()->runningUnitTests() && ! Dosen::where('slug', 'empung')->exists()) {
            return;
        }

        $profile = DosenBiodataSeeder::profiles()['empung'] ?? null;
        if (! is_array($profile)) {
            return;
        }

        $source = public_path('images/dosen/empung.jpg');
        $target = 'dosen/empung.jpg';
        if (is_file($source) && ! Storage::disk('public')->exists($target)) {
            Storage::disk('public')->put($target, file_get_contents($source));
        }

        $dosen = Dosen::firstOrNew(['slug' => 'empung']);
        $dosen->forceFill(array_merge($profile, [
            'slug' => 'empung',
            'foto' => is_file($source) ? $target : ($dosen->foto ?: 'dosen/empung.jpg'),
            'urutan' => $dosen->urutan ?: 1,
            'is_published' => true,
        ]));
        $dosen->save();
    }

    public function down(): void
    {
        // Biodata Dr. Ir. Empung, S.T., M.T. tidak perlu dihapus saat rollback.
    }
};
