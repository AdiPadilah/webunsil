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
            'judul' => 'Tim “Tirta Adhipermana” Juara 1 National Paper Competition 2023',
            'mahasiswa' => 'Ria (Ketua), Farhan, Alfarozi (Pembimbing: Andhy Romdani, S.T., M.Eng., Ph.D.)',
            'kategori' => 'lomba',
            'label_meta' => 'Website Resmi UNSIL • 9 November 2023',
            'tingkat' => 'Juara 1 Nasional',
            'tahun' => 2023,
            'penyelenggara' => 'The 4th AISCE – HMS Universitas Syiah Kuala, Aceh • Sumber: Website Resmi UNSIL',
            'deskripsi' => 'Dilansir dari unsil.ac.id (09/11/2023), tim “Tirta Adhipermana” Jurusan Teknik Sipil Universitas Siliwangi yang beranggotakan Ria (Ketua), Farhan, dan Alfarozi di bawah bimbingan Andhy Romdani, S.T., M.Eng., Ph.D. meraih Juara 1 National Paper Competition (NPC) pada The 4th Aceh International Symposium on Civil Engineering (AISCE 2023), 25–26 Oktober 2023. Mengusung topik “Aplikasi Sumur Artesis Inovatif sebagai Solusi Krisis Air Bersih Pasca-Bencana Gempa Bumi dan Strategi Perwujudan Sustainable Development Goals (SDGs)”, tim ini menyisihkan 81 peserta dari berbagai perguruan tinggi se-Indonesia.',
            'foto' => 'images/unsil-tirta-adhipermana-npc.jpeg',
            'link_url' => 'https://unsil.ac.id/2023/11/09/tim-tirta-adhipermana-jurusan-teknik-sipil-universitas-siliwangi-menyabet-juara-1-national-paper-competition-npc-2023/',
            'is_published' => true,
            'updated_at' => $now,
        ];

        $existing = DB::table('prestasis')
            ->where('judul', 'like', '%Tirta Adhipermana%')
            ->orWhere('mahasiswa', 'like', '%Ria (Ketua)%')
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
