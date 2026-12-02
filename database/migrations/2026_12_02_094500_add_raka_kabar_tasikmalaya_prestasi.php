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
        $judul = 'M. Raka El Ghifari, Wisudawan Unsil Tasikmalaya Sukses Tembus Panggung Akademik Dunia';
        $payload = [
            'judul' => $judul,
            'mahasiswa' => 'Muhammad Raka El Ghifari (Pembimbing: Andhy Romdani, S.T., M.Eng., Ph.D.)',
            'kategori' => 'publikasi',
            'label_meta' => 'Kabar Tasikmalaya • 22 Agustus 2025',
            'tingkat' => 'Scopus Q2, Sinta 1 & Sinta 3',
            'tahun' => 2025,
            'penyelenggara' => 'Program Studi S-1 Teknik Sipil UNSIL • Sumber: Kabar Tasikmalaya',
            'deskripsi' => 'Dilansir dari Kabar Tasikmalaya (22/08/2025), wisudawan S-1 Teknik Sipil UNSIL berusia 22 tahun di Kampus 1 UNSIL (21/08/2025), Muhammad Raka El Ghifari, dibimbing Andhy Romdani, S.T., M.Eng., Ph.D. dalam riset keairan serta proteksi sungai dan pantai hingga menembus dua jurnal internasional Scopus dan satu jurnal Sinta 3 lintas disiplin kedokteran klinis.',
            'foto' => 'images/unsil-raka-kabar-tasikmalaya.jpg',
            'link_url' => 'https://kabartasikmalaya.pikiran-rakyat.com/kabar-tasikmalaya/pr-3259590696/m-raka-el-ghifari-wisudawan-unsil-tasikmalaya-sukses-tembus-panggung-akademik-dunia',
            'is_published' => true,
            'updated_at' => $now,
        ];

        $existing = DB::table('prestasis')
            ->where('link_url', $payload['link_url'])
            ->orWhere('judul', $judul)
            ->first();

        if ($existing) {
            DB::table('prestasis')->where('id', $existing->id)->update($payload);
        } else {
            DB::table('prestasis')->insert(array_merge($payload, ['created_at' => $now]));
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('prestasis')) {
            DB::table('prestasis')
                ->where('link_url', 'https://kabartasikmalaya.pikiran-rakyat.com/kabar-tasikmalaya/pr-3259590696/m-raka-el-ghifari-wisudawan-unsil-tasikmalaya-sukses-tembus-panggung-akademik-dunia')
                ->delete();
        }
    }
};
