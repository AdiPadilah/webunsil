<?php

use App\Models\Buku;
use App\Models\Dosen;
use Database\Seeders\DosenBiodataSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $profile = DosenBiodataSeeder::profiles()['hidayanto'] ?? null;
        if (! is_array($profile)) {
            return;
        }

        $dosen = Dosen::firstOrNew(['slug' => 'hidayanto']);
        $dosen->forceFill(array_merge($profile, [
            'slug' => 'hidayanto',
            'urutan' => $dosen->urutan ?: 22,
            'is_published' => true,
        ]));
        $dosen->save();

        $books = [
            [
                'judul' => 'Dasar-Dasar Survey dan Pemetaan',
                'penulis' => 'Hidayanto, S.T., M.T.',
                'penulis_route' => 'dosen.hidayanto',
                'kategori' => 'non-fiksi',
                'label' => 'Buku Referensi',
                'tahun' => 2025,
                'isbn' => '978-634-7214-92-8',
                'cover' => null,
                'is_published' => true,
            ],
            [
                'judul' => 'Manajemen Proyek',
                'penulis' => 'Hidayanto, S.T., M.T.',
                'penulis_route' => 'dosen.hidayanto',
                'kategori' => 'non-fiksi',
                'label' => 'Buku Referensi',
                'tahun' => 2024,
                'isbn' => '978-623-8722-77-8',
                'cover' => null,
                'is_published' => true,
            ],
        ];

        $bookIds = [];
        foreach ($books as $row) {
            $book = Buku::updateOrCreate(
                ['isbn' => $row['isbn'], 'penulis_route' => 'dosen.hidayanto'],
                $row
            );
            $bookIds[] = $book->getKey();
        }

        $dosen->bukus()->syncWithoutDetaching($bookIds);
    }

    public function down(): void
    {
        // Perbaikan biodata & buku Hidayanto tidak perlu rollback otomatis.
    }
};
