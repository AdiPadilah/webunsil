<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $this->updateProdiCardPhotos([
            'Capaian Pembelajaran Lulusan' => [
                'foto' => 'images/laboratorium/lab-mrk-bim-kelas.jpg',
                'fallback' => 'images/laboratorium/lab-transportasi-praktikum.jpg',
            ],
            'Profil Profesional Mandiri' => [
                'foto' => 'images/unsil-kunjungan-leuwikeris.jpeg',
                'fallback' => 'images/lab-civil.jpg',
            ],
        ]);
    }

    public function down(): void
    {
        $this->updateProdiCardPhotos([
            'Capaian Pembelajaran Lulusan' => [
                'foto' => 'images/unsil-campus-hd.jpg',
                'fallback' => 'https://images.unsplash.com/photo-1541888946425-d0fbb18615f8?q=80&w=600',
            ],
            'Profil Profesional Mandiri' => [
                'foto' => 'images/wisuda-unsil.jpg',
                'fallback' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=600',
            ],
        ]);
    }

    /**
     * @param  array<string, array{foto: string, fallback: string}>  $updates
     */
    private function updateProdiCardPhotos(array $updates): void
    {
        SiteSetting::query()->each(function (SiteSetting $setting) use ($updates): void {
            $cards = $setting->home_prodi_cards;
            if (! is_array($cards) || $cards === []) {
                return;
            }

            $changed = false;
            foreach ($cards as $index => $card) {
                if (! is_array($card)) {
                    continue;
                }

                $title = trim((string) ($card['judul'] ?? ''));
                if (! isset($updates[$title])) {
                    continue;
                }

                $cards[$index]['foto'] = $updates[$title]['foto'];
                $cards[$index]['fallback'] = $updates[$title]['fallback'];
                $changed = true;
            }

            if ($changed) {
                $setting->forceFill(['home_prodi_cards' => $cards])->save();
            }
        });

        SiteSetting::clearCache();
    }
};
