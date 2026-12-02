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
            'judul' => 'Kolaborasi Riset Teknik Sipil UNSIL dalam Penanganan Sedimentasi Segara Anakan',
            'mahasiswa' => 'Dosen & Mahasiswa Keairan Teknik Sipil FT UNSIL',
            'kategori' => 'publikasi',
            'label_meta' => 'Website Resmi UNSIL • 22 Maret 2024',
            'tingkat' => 'Kolaborasi Nasional',
            'tahun' => 2024,
            'penyelenggara' => 'BBWS Citanduy & HATHI Cabang Banjar • Sumber: Website Resmi UNSIL',
            'deskripsi' => 'Dilansir dari unsil.ac.id (22/03/2024), Balai Besar Wilayah Sungai (BBWS) Citanduy berkolaborasi dengan Jurusan Teknik Sipil Universitas Siliwangi dan HATHI Cabang Banjar menggelar Pelantikan Pengurus HATHI 2024–2027 dan Focus Group Discussion (FGD) “Penanganan Sedimentasi Segara Anakan” dalam rangka Hari Air Dunia ke-32 di Auditorium Gedung Data Center FT UNSIL, termasuk pengusulannya sebagai pilot project 10th World Water Forum 2024.',
            'foto' => 'images/unsil-hathi-segara-anakan.png',
            'link_url' => 'https://unsil.ac.id/2024/03/22/pelantikan-pengurus-hathi-cabang-banjar-periode-2024-2027-dan-fgd-penanganan-sedimentasi-segara-anakan-dalam-rangka-hari-air-dunia-ke-32-kerjasama-bbws-citanduy-dengan-jurusan-teknik-sipil-unsil/',
            'is_published' => true,
            'updated_at' => $now,
        ];

        $existing = DB::table('prestasis')
            ->where('judul', 'like', '%Segara Anakan%')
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
