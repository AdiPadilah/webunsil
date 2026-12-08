<?php

use App\Models\Laboratorium;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $this->renameToolTitle('Shaking Table');
    }

    public function down(): void
    {
        $this->renameToolTitle('Ultrasonic Cleaner');
    }

    private function renameToolTitle(string $newTitle): void
    {
        $lab = Laboratorium::query()->where('slug', 'lab-struktur')->first();
        if (! $lab || ! is_array($lab->alat_uji)) {
            return;
        }

        $tools = $lab->alat_uji;
        $changed = false;

        foreach ($tools as $index => $tool) {
            if (! is_array($tool)) {
                continue;
            }

            if (($tool['gambar'] ?? null) === 'images/laboratorium/alat-ultrasonic-cleaner.jpg') {
                $tools[$index]['judul'] = $newTitle;
                $changed = true;
            }
        }

        if ($changed) {
            $lab->forceFill(['alat_uji' => $tools])->save();
        }
    }
};
