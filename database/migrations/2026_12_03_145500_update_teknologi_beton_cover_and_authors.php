<?php

use App\Models\Buku;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $source = public_path('images/buku/teknologi-beton.jpg');
        $target = 'buku-covers/teknologi-beton.jpg';

        if (is_file($source) && ! Storage::disk('public')->exists($target)) {
            Storage::disk('public')->put($target, file_get_contents($source));
        }

        Buku::query()
            ->where('isbn', '978-634-7905-78-9')
            ->update([
                'penulis' => 'Intan Nuriskha Rachma, Hermon Frederik Tambunan, Euis Kania Kurniawati, Sari Utama Dewi, Budwi Harsono, Siska Apriwelni, Anni Susilowati, Rizki Prasetiya, Fransisca Maria Farida, Rifkah, Bernaditha Catur Marina',
                'cover' => is_file($source) ? $target : null,
            ]);
    }

    public function down(): void
    {
        // Perubahan cover dan daftar penulis Teknologi Beton tetap dipertahankan saat rollback.
    }
};
