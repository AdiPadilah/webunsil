<?php

use App\Models\Article;
use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        Article::where('slug', 'pelepasan-calon-wisudawan-teknik-sipil')->delete();

        Article::where('slug', 'kuliah-tamu-bim-infrastruktur-modern')->update([
            'thumbnail' => 'images/kuliah-tamu-bim-2026.jpg',
        ]);

        SiteSetting::where('alumni_berita_url', '/berita/pelepasan-calon-wisudawan-teknik-sipil')
            ->update(['alumni_berita_url' => '/berita']);

        Storage::disk('public')->delete([
            'articles/wisuda-unsil.jpg',
            'articles/lab-civil.jpg',
        ]);
    }

    public function down(): void
    {
        // Perubahan penghapusan berita lama dan pembaruan foto BIM bersifat final.
    }
};
