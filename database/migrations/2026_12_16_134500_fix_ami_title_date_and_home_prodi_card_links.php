<?php

use App\Models\Article;
use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Article::where('slug', 'audit-mutu-internal-ami-teknik-sipil-lpmpp-unsil-2026')->update([
            'title' => 'Audit Mutu Internal (AMI) Teknik Sipil oleh Lembaga Penjaminan Mutu dan Pengembangan Pelajaran (LPMPP) UNSIL',
        ]);

        $defaults = SiteSetting::defaults();

        SiteSetting::query()->get()->each(function (SiteSetting $setting) use ($defaults): void {
            $setting->forceFill([
                'home_prodi_cards' => $defaults['home_prodi_cards'],
            ])->save();
        });
    }

    public function down(): void
    {
        // Pembaruan judul berita AMI dan tautan Sorotan Utama bersifat final.
    }
};
