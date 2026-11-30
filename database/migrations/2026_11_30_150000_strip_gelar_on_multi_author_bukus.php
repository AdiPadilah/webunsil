<?php

use App\Models\Buku;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Buku::query()
            ->select(['id', 'penulis'])
            ->eachById(function (Buku $buku): void {
                $normalized = Buku::normalizePenulis((string) $buku->penulis);

                if ($normalized !== (string) $buku->penulis) {
                    DB::table('bukus')
                        ->where('id', $buku->id)
                        ->update(['penulis' => $normalized]);
                }
            });
    }

    public function down(): void
    {
        // Pembersihan gelar multi-penulis bersifat idempoten dan tidak perlu rollback.
    }
};
