<?php

use App\Models\AdministrasiSurat;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('administrasi_surats')) {
            return;
        }

        AdministrasiSurat::query()
            ->where('jenis', AdministrasiSurat::JENIS_UMUM)
            ->where(function ($query): void {
                $query->where(function ($sub): void {
                    $sub->where('nomor_surat', '289/UN.58.13.02/UN/2026')
                        ->where('perihal', 'Undangan Ujian Hasil Penelitian')
                        ->where('isi_surat', 'like', '%Didan Ramdani%');
                })->orWhere(function ($sub): void {
                    $sub->where('nomor_surat', '3569/UN.58.13/OK.01.00/2026')
                        ->where('perihal', 'Undangan')
                        ->where('isi_surat', 'like', '%Lokakarya Penyusunan Visi dan Misi Fakultas%');
                });
            })
            ->delete();
    }

    public function down(): void
    {
        // Template draft rows are intentionally removed.
    }
};
