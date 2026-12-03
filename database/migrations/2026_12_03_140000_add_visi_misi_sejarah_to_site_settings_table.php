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
            $table->text('visi_teks')->nullable();
            $table->text('visi_deskripsi')->nullable();
            $table->json('misi_items')->nullable();
            $table->text('sejarah_kutipan')->nullable();
            $table->longText('sejarah_narasi')->nullable();
            $table->string('sejarah_foto')->nullable();
            $table->json('sejarah_stats')->nullable();
            $table->json('sejarah_tonggak')->nullable();
        });

        $defaults = SiteSetting::defaults();
        SiteSetting::query()->each(function (SiteSetting $setting) use ($defaults): void {
            $setting->forceFill([
                'visi_teks' => $setting->visi_teks ?: $defaults['visi_teks'],
                'visi_deskripsi' => $setting->visi_deskripsi ?: $defaults['visi_deskripsi'],
                'misi_items' => $setting->misi_items ?: $defaults['misi_items'],
                'sejarah_kutipan' => $setting->sejarah_kutipan ?: $defaults['sejarah_kutipan'],
                'sejarah_narasi' => $setting->sejarah_narasi ?: $defaults['sejarah_narasi'],
                'sejarah_foto' => $setting->sejarah_foto ?: $defaults['sejarah_foto'],
                'sejarah_stats' => $setting->sejarah_stats ?: $defaults['sejarah_stats'],
                'sejarah_tonggak' => $setting->sejarah_tonggak ?: $defaults['sejarah_tonggak'],
            ])->saveQuietly();
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table): void {
            $table->dropColumn([
                'visi_teks',
                'visi_deskripsi',
                'misi_items',
                'sejarah_kutipan',
                'sejarah_narasi',
                'sejarah_foto',
                'sejarah_stats',
                'sejarah_tonggak',
            ]);
        });
    }
};
