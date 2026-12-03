<?php

use App\Models\Buku;
use App\Models\Dosen;
use Database\Seeders\DosenBiodataSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        if (app()->runningUnitTests() && ! Dosen::where('slug', 'intan-nuriskha')->exists()) {
            return;
        }

        $profile = DosenBiodataSeeder::profiles()['intan-nuriskha'] ?? null;
        if (! is_array($profile)) {
            return;
        }

        $source = public_path('images/dosen/intan-nuriskha.jpg');
        $target = 'dosen/intan-nuriskha.jpg';
        if (is_file($source) && ! Storage::disk('public')->exists($target)) {
            Storage::disk('public')->put($target, file_get_contents($source));
        }

        $dosen = Dosen::firstOrNew(['slug' => 'intan-nuriskha']);
        $dosen->forceFill(array_merge($profile, [
            'slug' => 'intan-nuriskha',
            'foto' => is_file($source) ? $target : $dosen->foto,
            'urutan' => $dosen->urutan ?: 17,
            'is_published' => true,
        ]));
        $dosen->save();

        $coverSource = public_path('images/buku/drainase-perkotaan.jpg');
        $coverTarget = 'buku-covers/drainase-perkotaan.jpg';
        if (is_file($coverSource) && ! Storage::disk('public')->exists($coverTarget)) {
            Storage::disk('public')->put($coverTarget, file_get_contents($coverSource));
        }

        $betonSource = public_path('images/buku/teknologi-beton.jpg');
        $betonTarget = 'buku-covers/teknologi-beton.jpg';
        if (is_file($betonSource) && ! Storage::disk('public')->exists($betonTarget)) {
            Storage::disk('public')->put($betonTarget, file_get_contents($betonSource));
        }

        $mekanikaSource = public_path('images/buku/mekanika-bahan.jpg');
        $mekanikaTarget = 'buku-covers/mekanika-bahan.jpg';
        if (is_file($mekanikaSource) && ! Storage::disk('public')->exists($mekanikaTarget)) {
            Storage::disk('public')->put($mekanikaTarget, file_get_contents($mekanikaSource));
        }

        $books = [
            [
                'judul' => 'Drainase Perkotaan',
                'penulis' => 'Intan Nuriskha Rachma, Effy Hidayaty, Muh. Taufik Iqbal, Muji Listyo Widodo, Miskar Maini, Ahmad Syapawi, Erni Yuniarti, Tera Melya Patrice Sihombing, Anna Rosytha, Eris Nur Dirman',
                'penulis_route' => 'dosen.intan-nuriskha',
                'kategori' => 'non-fiksi',
                'label' => 'Buku Referensi',
                'tahun' => 2026,
                'isbn' => '978-634-7526-35-9',
                'cover' => is_file($coverSource) ? $coverTarget : null,
                'is_published' => true,
            ],
            [
                'judul' => 'Teknologi Beton',
                'penulis' => 'Intan Nuriskha Rachma, Hermon Frederik Tambunan, Euis Kania Kurniawati, Sari Utama Dewi, Budwi Harsono, Siska Apriwelni, Anni Susilowati, Rizki Prasetiya, Fransisca Maria Farida, Rifkah, Bernaditha Catur Marina',
                'penulis_route' => 'dosen.intan-nuriskha',
                'kategori' => 'non-fiksi',
                'label' => 'Buku Referensi',
                'tahun' => 2026,
                'isbn' => '978-634-7905-78-9',
                'cover' => is_file($betonSource) ? $betonTarget : null,
                'is_published' => true,
            ],
            [
                'judul' => 'Mekanika Bahan',
                'penulis' => 'Sri Agustin, Sary Shandy, Anhar Khalid, Arina Fatharani, Intan Nuriskha Rachma, Firda Herlina, Akbar Ela Heka',
                'penulis_route' => 'dosen.intan-nuriskha',
                'kategori' => 'non-fiksi',
                'label' => 'Buku Ajar',
                'tahun' => 2025,
                'isbn' => '978-634-7214-53-9',
                'cover' => is_file($mekanikaSource) ? $mekanikaTarget : null,
                'is_published' => true,
            ],
        ];

        $bookIds = [];
        foreach ($books as $row) {
            $book = Buku::updateOrCreate(
                ['isbn' => $row['isbn'], 'penulis_route' => 'dosen.intan-nuriskha'],
                $row
            );
            $bookIds[] = $book->getKey();
        }

        $coAuthoredId = Buku::where('isbn', '978-634-7310-03-3')->value('id');
        if ($coAuthoredId !== null) {
            $bookIds[] = $coAuthoredId;
        }

        $dosen->bukus()->syncWithoutDetaching(array_values(array_unique($bookIds)));
    }

    public function down(): void
    {
        // Biodata & buku Intan Nuriskha Rachma tidak perlu dihapus saat rollback.
    }
};
