<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! \Illuminate\Support\Facades\Schema::hasTable('prestasis')) {
            return;
        }

        $now = now();
        $payload = [
            'judul' => 'Fahmi Rahmat Amanulloh, Mahasiswa Unsil Berhasil Terbitkan Tiga Jurnal Internasional',
            'mahasiswa' => 'Fahmi Rahmat Amanulloh (Pembimbing: Andhy Romdani, S.T., M.Eng., Ph.D.)',
            'kategori' => 'publikasi',
            'label_meta' => 'Radar Tasik • 26 Oktober 2025',
            'tingkat' => 'Scopus Q1, Q2, Q4 & Sinta',
            'tahun' => 2025,
            'penyelenggara' => 'Program Studi S-1 Teknik Sipil UNSIL • Sumber: Radar Tasik',
            'deskripsi' => 'Dilansir dari Radar Tasik (26/10/2025), Fahmi Rahmat Amanulloh (24), mahasiswa semester 7 Teknik Sipil Universitas Siliwangi penerima beasiswa KIP Kuliah sekaligus anggota tim riset Sumber Daya Air di bawah bimbingan Andhy Romdani, S.T., M.Eng., Ph.D., berhasil menerbitkan tiga artikel di jurnal internasional bereputasi Scopus Q1 (Journal of Natural Hazards Research), Q2 (Journal of Water and Climate Change), dan Q4 (Journal of the Civil Engineering Forum), serta dua artikel jurnal nasional terindeks Sinta (Journal of Medica Hospitalia dan Journal of Omni-Akuatika).',
            'foto' => 'images/unsil-fahmi-rahmat.jpeg',
            'link_url' => 'https://radartasik.id/2025/10/26/fahmi-rahmat-amanulloh-mahasiswa-unsil-berhasil-terbitkan-tiga-jurnal-internasional/',
            'is_published' => true,
            'updated_at' => $now,
        ];

        $existing = DB::table('prestasis')
            ->where('mahasiswa', 'like', 'Fahmi Rahmat Amanulloh%')
            ->orWhere('judul', 'like', '%Fahmi Rahmat Amanulloh%')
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
