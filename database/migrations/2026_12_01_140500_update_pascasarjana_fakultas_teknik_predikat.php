<?php

use App\Models\Dosen;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $this->replacePredikat(
            'Lulusan Terbaik Program Pascasarjana Teknik',
            'Lulusan Terbaik Program Pascasarjana Fakultas Teknik',
        );
    }

    public function down(): void
    {
        $this->replacePredikat(
            'Lulusan Terbaik Program Pascasarjana Fakultas Teknik',
            'Lulusan Terbaik Program Pascasarjana Teknik',
        );
    }

    private function replacePredikat(string $from, string $to): void
    {
        Dosen::query()->get()->each(function (Dosen $dosen) use ($from, $to): void {
            if (! is_array($dosen->pendidikan)) {
                return;
            }

            $changed = false;
            $updated = array_map(static function (mixed $item) use ($from, $to, &$changed): mixed {
                if (is_array($item) && ($item['predikat'] ?? null) === $from) {
                    $item['predikat'] = $to;
                    $changed = true;
                }

                return $item;
            }, $dosen->pendidikan);

            if ($changed) {
                $dosen->forceFill(['pendidikan' => $updated])->save();
            }
        });
    }
};
