<?php

use App\Models\KalenderAkademik;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        KalenderAkademik::query()
            ->where('kategori', KalenderAkademik::KATEGORI_PEDOMAN)
            ->where('judul', 'Peraturan Rektor UNSIL Nomor 8 Tahun 2026 tentang Pedoman Akademik di Universitas Siliwangi')
            ->update([
                'keterangan' => 'Ditetapkan 11 September 2026 (69 halaman, 22 Bab, 140 Pasal).',
            ]);
    }

    public function down(): void
    {
        KalenderAkademik::query()
            ->where('kategori', KalenderAkademik::KATEGORI_PEDOMAN)
            ->where('judul', 'Peraturan Rektor UNSIL Nomor 8 Tahun 2026 tentang Pedoman Akademik di Universitas Siliwangi')
            ->update([
                'keterangan' => 'Ditetapkan 11 September 2026 (69 halaman, 22 Bab, 140 Pasal). Menggantikan Peraturan Rektor Nomor 7 dan Nomor 8 Tahun 2023.',
            ]);
    }
};
