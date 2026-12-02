<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('prestasis')) {
            return;
        }

        $now = now();
        $payload = [
            'judul' => 'Muhammad Raka El Ghifari: Lulusan Teknik Sipil Unsil Taklukkan Dua Jurnal Internasional Bereputasi Scopus',
            'mahasiswa' => 'Muhammad Raka El Ghifari (Pembimbing: Andhy Romdani, S.T., M.Eng., Ph.D.)',
            'kategori' => 'publikasi',
            'label_meta' => 'Website Resmi UNSIL • 22 Agustus 2025',
            'tingkat' => 'Scopus Q2, Sinta 1 & Sinta 3',
            'tahun' => 2025,
            'penyelenggara' => 'Program Studi S-1 Teknik Sipil UNSIL • Sumber: Website Resmi UNSIL',
            'deskripsi' => 'Dilansir dari unsil.ac.id (22/08/2025), Muhammad Raka El Ghifari, lulusan Teknik Sipil Universitas Siliwangi kelahiran Garut di bawah bimbingan Andhy Romdani, S.T., M.Eng., Ph.D., menembus dua jurnal internasional bereputasi Scopus: The International Journal of River Basin Management (Q2, Taylor & Francis, UK) dan Journal of Civil Engineering Forum (Scopus & Sinta 1, UGM), serta satu artikel lintas disiplin di Jurnal Medica Hospitalia (Sinta 3, RS Kariadi) menjelang wisuda 21 Agustus 2025.',
            'foto' => 'images/unsil-muhammad-raka.jpeg',
            'link_url' => 'https://unsil.ac.id/2025/08/22/muhammad-raka-el-ghifari-lulusan-teknik-sipil-unsil-taklukkan-dua-jurnal-internasional-bereputasi-scopus/',
            'is_published' => true,
            'updated_at' => $now,
        ];

        $existing = DB::table('prestasis')
            ->where('mahasiswa', 'like', 'Muhammad Raka El Ghifari%')
            ->orWhere('judul', 'like', '%Muhammad Raka El Ghifari%')
            ->first();

        if ($existing) {
            DB::table('prestasis')->where('id', $existing->id)->update($payload);
        } else {
            DB::table('prestasis')->insert(array_merge($payload, ['created_at' => $now]));
        }
    }

    public function down(): void
    {
        // Non-destructive data update
    }
};
