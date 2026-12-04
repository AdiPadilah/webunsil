<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('articles')) {
            return;
        }

        $article = DB::table('articles')
            ->where('slug', 'dosen-penguji-eksternal-seminar-hasil-disertasi-uns-2026')
            ->first();

        if (! $article || ! is_string($article->content)) {
            return;
        }

        $updated = strtr($article->content, [
            'Dosen Teknik Sipil UNSIL selaku Penguji Eksternal bersama kandidat doktor usai sesi seminar hasil disertasi.' =>
                'Dosen Teknik Sipil UNSIL selaku Penguji Eksternal (Andhy Romdani, S.T., M.Eng., Ph.D.) bersama kandidat doktor (Promovendus Sri Wanto, S.T., M.T.) usai sesi seminar hasil disertasi.',
            'Penguji Eksternal dari UNSIL sedang menelaah naskah disertasi sebelum sesi pertanyaan dimulai.' =>
                'Penguji Eksternal dari UNSIL (Andhy Romdani, S.T., M.Eng., Ph.D.) sedang menelaah naskah disertasi sebelum sesi pertanyaan dimulai.',
        ]);

        if ($updated !== $article->content) {
            DB::table('articles')
                ->where('id', $article->id)
                ->update([
                    'content' => $updated,
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        // Pembaruan keterangan foto tidak perlu di-rollback.
    }
};
