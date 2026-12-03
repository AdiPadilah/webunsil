<?php

use App\Models\Dosen;
use Database\Seeders\DosenBiodataSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        if (app()->runningUnitTests() && ! Dosen::where('slug', 'indrajathie-aziz')->exists()) {
            return;
        }

        $profile = DosenBiodataSeeder::profiles()['indrajathie-aziz'] ?? null;
        if (! is_array($profile)) {
            return;
        }

        $source = public_path('images/dosen/indrajathie-aziz.jpg');
        $target = 'dosen/indrajathie-aziz.jpg';
        if (is_file($source) && (! Storage::disk('public')->exists($target) || Storage::disk('public')->size($target) !== filesize($source))) {
            Storage::disk('public')->put($target, file_get_contents($source));
        }

        $dosen = Dosen::firstOrNew(['slug' => 'indrajathie-aziz']);
        $dosen->forceFill(array_merge($profile, [
            'slug' => 'indrajathie-aziz',
            'profile_route' => 'dosen.indrajathie-aziz',
            'foto' => is_file($source) ? $target : $dosen->foto,
            'urutan' => $dosen->urutan ?: 12,
            'is_published' => true,
        ]));
        $dosen->save();
    }

    public function down(): void
    {
        // Biodata Indrajathie Aziz tidak perlu dihapus saat rollback.
    }
};
