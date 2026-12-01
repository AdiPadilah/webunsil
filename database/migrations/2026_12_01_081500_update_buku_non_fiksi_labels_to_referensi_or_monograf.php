<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $monografIsbns = [
            '978-623-8221-10-3', // Manajemen Sungai dan Banjir
            '978-623-8267-23-4', // Hidrodinamika Pantai dan Proteksi Kawasan Pesisir
            '978-623-8221-67-7', // Mekanisme Pendangkalan di Alur Pelayaran Pelabuhan
            '978-623-8313-56-1', // Estuari: Konsep Dasar dan Pengembangan Potensi Muara Sungai
            '978-623-8496-78-5', // Transpor Sedimen: Proses, Efek, dan Morfodinamika Pantai
            '978-624-226-450-8', // Compound Flooding
        ];

        DB::table('bukus')
            ->where('label', 'Non-Fiksi')
            ->whereIn('isbn', $monografIsbns)
            ->update(['label' => 'Monograf']);

        DB::table('bukus')
            ->where('label', 'Non-Fiksi')
            ->update(['label' => 'Buku Referensi']);
    }

    public function down(): void
    {
        // Biarkan label referensi/monograf tetap terklasifikasi.
    }
};
