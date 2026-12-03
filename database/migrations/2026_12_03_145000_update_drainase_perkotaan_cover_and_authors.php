<?php

use App\Models\Buku;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $source = public_path('images/buku/drainase-perkotaan.jpg');
        $target = 'buku-covers/drainase-perkotaan.jpg';

        if (is_file($source) && ! Storage::disk('public')->exists($target)) {
            Storage::disk('public')->put($target, file_get_contents($source));
        }

        Buku::query()
            ->where('isbn', '978-634-7526-35-9')
            ->update([
                'penulis' => 'Intan Nuriskha Rachma, Effy Hidayaty, Muh. Taufik Iqbal, Muji Listyo Widodo, Miskar Maini, Ahmad Syapawi, Erni Yuniarti, Tera Melya Patrice Sihombing, Anna Rosytha, Eris Nur Dirman',
                'cover' => is_file($source) ? $target : null,
            ]);
    }

    public function down(): void
    {
        // Perubahan cover dan daftar penulis Drainase Perkotaan tetap dipertahankan saat rollback.
    }
};
