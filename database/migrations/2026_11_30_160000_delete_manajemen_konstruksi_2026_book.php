<?php

use App\Models\Buku;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Buku::query()
            ->where('judul', 'Manajemen Konstruksi')
            ->where('penulis_route', 'dosen.shanti-astri-noviani')
            ->where('tahun', 2026)
            ->whereNull('isbn')
            ->each(function (Buku $buku): void {
                $buku->dosens()->detach();
                $buku->delete();
            });
    }

    public function down(): void
    {
        // Penghapusan entri duplikat tidak perlu di-rollback.
    }
};
