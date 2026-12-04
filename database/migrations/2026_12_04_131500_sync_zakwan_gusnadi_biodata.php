<?php

use App\Models\Dosen;
use Database\Seeders\DosenBiodataSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        if (app()->runningUnitTests() && ! Dosen::where('slug', 'zakwan-gusnadi')->exists()) {
            return;
        }

        $profile = DosenBiodataSeeder::profiles()['zakwan-gusnadi'] ?? null;
        if (! is_array($profile)) {
            return;
        }

        $source = public_path('images/dosen/zakwan-gusnadi.jpg');
        $target = 'dosen/zakwan-gusnadi.jpg';
        if (is_file($source) && (! Storage::disk('public')->exists($target) || Storage::disk('public')->size($target) !== filesize($source))) {
            Storage::disk('public')->put($target, file_get_contents($source));
        }

        $dosen = Dosen::firstOrNew(['slug' => 'zakwan-gusnadi']);
        $dosen->forceFill(array_merge($profile, [
            'slug' => 'zakwan-gusnadi',
            'foto' => is_file($source) ? $target : $dosen->foto,
            'urutan' => $dosen->urutan ?: 21,
            'is_published' => true,
        ]));
        $dosen->save();
    }

    public function down(): void
    {
        // Biodata Zakwan Gusnadi tidak perlu dihapus saat rollback.
    }
};
