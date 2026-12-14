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

        $dosen->forceFill([
            'nidn' => '0003088007',
        ])->save();
    }

    public function down(): void
    {
        $dosen = Dosen::where('slug', 'andhy-romdani')->first();
        if (! $dosen) {
            return;
        }

        if ($dosen->nidn === '0003088007') {
            $dosen->forceFill(['nidn' => null])->save();
        }
    }
};
