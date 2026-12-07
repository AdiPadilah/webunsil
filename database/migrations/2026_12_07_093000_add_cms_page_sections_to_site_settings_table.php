<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->string('hero_foto')->nullable();
            $table->string('hero_judul')->nullable();
            $table->string('hero_judul_sorotan')->nullable();
            $table->string('hero_subjudul')->nullable();
            $table->text('hero_deskripsi')->nullable();
            $table->json('home_prodi_cards')->nullable();
            $table->json('home_kegiatan_cards')->nullable();

            $table->string('lokasi_judul')->nullable();
            $table->string('lokasi_subjudul')->nullable();
            $table->text('lokasi_alamat')->nullable();
            $table->string('lokasi_maps_url')->nullable();
            $table->text('lokasi_maps_embed')->nullable();
            $table->json('lokasi_transportasi')->nullable();

            $table->text('footer_deskripsi')->nullable();
            $table->string('footer_alamat')->nullable();

            $table->string('tentang_sejarah_foto')->nullable();
            $table->string('tentang_dosen_foto')->nullable();

            $table->json('akademik_menu_cards')->nullable();
            $table->text('akademik_bidang_intro')->nullable();
            $table->json('akademik_bidang_cards')->nullable();

            $table->json('fasilitas_items')->nullable();

            $table->string('riset_kolaborasi_foto')->nullable();
            $table->string('riset_kolaborasi_judul')->nullable();
            $table->text('riset_kolaborasi_deskripsi')->nullable();
            $table->json('riset_kolaborasi_cards')->nullable();
            $table->string('riset_penelitian_foto')->nullable();
            $table->json('riset_penelitian_poin')->nullable();
            $table->string('riset_pkm_foto')->nullable();
            $table->json('riset_pkm_poin')->nullable();

            $table->text('mahasiswa_alumni_hms_deskripsi')->nullable();
            $table->text('mahasiswa_alumni_hms_sorotan')->nullable();
            $table->text('mahasiswa_alumni_alumni_deskripsi')->nullable();
            $table->text('mahasiswa_alumni_alumni_sorotan')->nullable();

            $table->string('alumni_foto')->nullable();
            $table->string('alumni_label')->nullable();
            $table->string('alumni_judul')->nullable();
            $table->text('alumni_deskripsi')->nullable();
            $table->string('alumni_berita_url')->nullable();
        });

        $defaults = SiteSetting::defaults();
        $columns = [
            'hero_foto',
            'hero_judul',
            'hero_judul_sorotan',
            'hero_subjudul',
            'hero_deskripsi',
            'home_prodi_cards',
            'home_kegiatan_cards',
            'lokasi_judul',
            'lokasi_subjudul',
            'lokasi_alamat',
            'lokasi_maps_url',
            'lokasi_maps_embed',
            'lokasi_transportasi',
            'footer_deskripsi',
            'footer_alamat',
            'tentang_sejarah_foto',
            'tentang_dosen_foto',
            'akademik_menu_cards',
            'akademik_bidang_intro',
            'akademik_bidang_cards',
            'fasilitas_items',
            'riset_kolaborasi_foto',
            'riset_kolaborasi_judul',
            'riset_kolaborasi_deskripsi',
            'riset_kolaborasi_cards',
            'riset_penelitian_foto',
            'riset_penelitian_poin',
            'riset_pkm_foto',
            'riset_pkm_poin',
            'mahasiswa_alumni_hms_deskripsi',
            'mahasiswa_alumni_hms_sorotan',
            'mahasiswa_alumni_alumni_deskripsi',
            'mahasiswa_alumni_alumni_sorotan',
            'alumni_foto',
            'alumni_label',
            'alumni_judul',
            'alumni_deskripsi',
            'alumni_berita_url',
        ];

        SiteSetting::query()->each(function (SiteSetting $setting) use ($defaults, $columns): void {
            $payload = [];
            foreach ($columns as $column) {
                $payload[$column] = $setting->getAttribute($column) ?: $defaults[$column];
            }
            $setting->forceFill($payload)->saveQuietly();
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->dropColumn([
                'hero_foto',
                'hero_judul',
                'hero_judul_sorotan',
                'hero_subjudul',
                'hero_deskripsi',
                'home_prodi_cards',
                'home_kegiatan_cards',
                'lokasi_judul',
                'lokasi_subjudul',
                'lokasi_alamat',
                'lokasi_maps_url',
                'lokasi_maps_embed',
                'lokasi_transportasi',
                'footer_deskripsi',
                'footer_alamat',
                'tentang_sejarah_foto',
                'tentang_dosen_foto',
                'akademik_menu_cards',
                'akademik_bidang_intro',
                'akademik_bidang_cards',
                'fasilitas_items',
                'riset_kolaborasi_foto',
                'riset_kolaborasi_judul',
                'riset_kolaborasi_deskripsi',
                'riset_kolaborasi_cards',
                'riset_penelitian_foto',
                'riset_penelitian_poin',
                'riset_pkm_foto',
                'riset_pkm_poin',
                'mahasiswa_alumni_hms_deskripsi',
                'mahasiswa_alumni_hms_sorotan',
                'mahasiswa_alumni_alumni_deskripsi',
                'mahasiswa_alumni_alumni_sorotan',
                'alumni_foto',
                'alumni_label',
                'alumni_judul',
                'alumni_deskripsi',
                'alumni_berita_url',
            ]);
        });
    }
};
