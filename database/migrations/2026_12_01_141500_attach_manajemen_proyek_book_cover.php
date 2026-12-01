<?php

use App\Models\Buku;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $source = public_path('images/buku/manajemen-proyek.jpg');
        if (! is_file($source)) {
            return;
        }

        $target = 'buku-covers/manajemen-proyek.jpg';
        if (! Storage::disk('public')->exists($target)) {
            Storage::disk('public')->put($target, file_get_contents($source));
        }

        $book = Buku::query()
            ->where('isbn', '978-623-8722-77-8')
            ->where('penulis_route', 'dosen.hidayanto')
            ->first();

        if ($book && blank($book->cover)) {
            $book->forceFill(['cover' => $target])->save();
        }
    }

    public function down(): void
    {
        // Sampul buku asli Manajemen Proyek tidak perlu dihapus saat rollback.
    }
};
