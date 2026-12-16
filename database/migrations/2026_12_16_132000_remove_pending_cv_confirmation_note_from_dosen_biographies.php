<?php

declare(strict_types=1);

use App\Models\Dosen;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const NEEDLE = ' (Detail perguruan tinggi pendidikan formal masih menunggu konfirmasi CV resmi.)';

    public function up(): void
    {
        if (! Schema::hasTable('dosens')) {
            return;
        }

        Dosen::query()
            ->where('biografi', 'like', '%menunggu konfirmasi CV resmi%')
            ->get()
            ->each(function (Dosen $dosen): void {
                $updated = str_replace(
                    [self::NEEDLE, trim(self::NEEDLE)],
                    '',
                    (string) $dosen->biografi
                );

                $dosen->forceFill([
                    'biografi' => trim($updated),
                ])->save();
            });
    }

    public function down(): void
    {
        // Catatan konfirmasi CV resmi tidak dipulihkan otomatis.
    }
};
