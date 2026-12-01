<?php

use App\Models\Buku;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $source = public_path('images/buku/dasar-dasar-survey-dan-pemetaan.jpg');
        if (! is_file($source)) {
            return;
        }

        $target = 'buku-covers/dasar-dasar-survey-dan-pemetaan.jpg';
        if (! Storage::disk('public')->exists($target)) {
            Storage::disk('public')->put($target, file_get_contents($source));
        }

        $book = Buku::query()
            ->where('isbn', '978-634-7214-92-8')
            ->where('penulis_route', 'dosen.hidayanto')
            ->first();

        if ($book && blank($book->cover)) {
            $book->forceFill(['cover' => $target])->save();
        }
    }

    public function down(): void
    {
        // Sampul buku asli Hidayanto tidak perlu dihapus saat rollback.
    }
};
