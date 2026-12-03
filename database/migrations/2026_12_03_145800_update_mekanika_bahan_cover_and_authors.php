<?php

use App\Models\Buku;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $source = public_path('images/buku/mekanika-bahan.jpg');
        $target = 'buku-covers/mekanika-bahan.jpg';

        if (is_file($source) && ! Storage::disk('public')->exists($target)) {
            Storage::disk('public')->put($target, file_get_contents($source));
        }

        Buku::query()
            ->where('isbn', '978-634-7214-53-9')
            ->update([
                'penulis' => 'Sri Agustin, Sary Shandy, Anhar Khalid, Arina Fatharani, Intan Nuriskha Rachma, Firda Herlina, Akbar Ela Heka',
                'cover' => is_file($source) ? $target : null,
            ]);
    }

    public function down(): void
    {
        // Perubahan cover dan daftar penulis Mekanika Bahan tetap dipertahankan saat rollback.
    }
};
