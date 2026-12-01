<?php

use App\Models\Buku;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Buku::query()
            ->where('isbn', '978-623-8722-77-8')
            ->update([
                'penulis' => 'Sandra Melly, Iranita Haryono, Ely Mulyati, Dyah Setyawati, Andi Ibrahim Yunus, Hidayanto, Eddy Jajang Jaya Atmaja, Ulmardi',
            ]);
    }

    public function down(): void
    {
        Buku::query()
            ->where('isbn', '978-623-8722-77-8')
            ->update([
                'penulis' => 'Hidayanto, S.T., M.T.',
            ]);
    }
};
