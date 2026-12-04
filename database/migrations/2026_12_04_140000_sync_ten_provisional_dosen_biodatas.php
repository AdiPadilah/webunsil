<?php

use App\Models\Dosen;
use Database\Seeders\DosenBiodataSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    private const PROVISIONAL_SLUGS = [
        'pengki-irawan',
        'novia-komala-sari',
        'nina-herlina',
        'herianto',
        'hendra',
        'yusep-ramdani',
        'rosi-nursani',
        'syarif-al-huseiny',
        'iman-handiman',
        'fitriana-sarifah',
    ];

    public function up(): void
    {
        $profiles = DosenBiodataSeeder::profiles();

        foreach (self::PROVISIONAL_SLUGS as $slug) {
            if (app()->runningUnitTests() && ! Dosen::where('slug', $slug)->exists()) {
                continue;
            }

            $profile = $profiles[$slug] ?? null;
            if (! is_array($profile)) {
                continue;
            }

            $source = public_path('images/dosen/' . $slug . '.jpg');
            $target = 'dosen/' . $slug . '.jpg';
            if (is_file($source) && ! Storage::disk('public')->exists($target)) {
                Storage::disk('public')->put($target, file_get_contents($source));
            }

            $dosen = Dosen::firstOrNew(['slug' => $slug]);
            $dosen->forceFill(array_merge($profile, [
                'slug' => $slug,
                'foto' => is_file($source) ? $target : ($dosen->foto ?: $target),
                'is_biodata_sementara' => true,
                'is_published' => true,
            ]));
            $dosen->save();
        }
    }

    public function down(): void
    {
        // Biodata sementara 10 dosen tidak dihapus saat rollback.
    }
};
