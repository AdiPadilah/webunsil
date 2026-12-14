<?php

declare(strict_types=1);

use App\Models\Dosen;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $dosen = Dosen::where('slug', 'andhy-romdani')->first();
        if (! $dosen) {
            return;
        }

        $links = is_array($dosen->tautan_riset) ? array_values($dosen->tautan_riset) : [];
        $hasSinta = collect($links)->contains(
            fn (mixed $item): bool => is_array($item) && strtolower((string) ($item['platform'] ?? '')) === 'sinta'
        );

        if (! $hasSinta) {
            $links[] = [
                'platform' => 'sinta',
                'label' => 'SINTA ID',
                'nilai' => '6021788',
                'url' => 'https://sinta.kemdiktisaintek.go.id/authors/profile/6021788',
            ];

            $dosen->forceFill(['tautan_riset' => $links])->save();
        }
    }

    public function down(): void
    {
        $dosen = Dosen::where('slug', 'andhy-romdani')->first();
        if (! $dosen || ! is_array($dosen->tautan_riset)) {
            return;
        }

        $filtered = array_values(array_filter(
            $dosen->tautan_riset,
            fn (mixed $item): bool => ! is_array($item)
                || strtolower((string) ($item['platform'] ?? '')) !== 'sinta'
                || (string) ($item['nilai'] ?? '') !== '6021788'
        ));

        $dosen->forceFill(['tautan_riset' => $filtered])->save();
    }
};
