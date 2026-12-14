<?php

use App\Models\Dosen;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TARGET_SLUGS = [
        'pengki-irawan',
        'novia-komala-sari',
        'hendra',
        'fitriana-sarifah',
    ];

    public function up(): void
    {
        if (! Schema::hasTable('dosens')) {
            return;
        }

        $payload = [
            'badge_peran' => null,
            'jabatan_akademik' => null,
            'jabatan_fungsional' => null,
            'nidn' => null,
            'homebase' => null,
            'email' => null,
            'telepon' => null,
            'profile_route' => null,
            'cv_file' => null,
            'meta_description' => null,
            'biografi' => null,
            'fokus_label_style' => null,
            'tautan_riset' => null,
            'ringkasan_statistik' => null,
            'fokus_keahlian' => null,
            'pendidikan' => null,
            'keahlian_grup' => null,
            'pengalaman_kerja' => null,
            'penghargaan' => null,
            'pelatihan' => null,
            'pengajaran' => null,
            'publikasi' => null,
            'konferensi' => null,
            'pengabdian_list' => null,
            'roadmap' => null,
            'bagian_tambahan' => null,
            'urutan_bagian' => null,
            'kata_kunci_riset' => null,
            'sinkron_penelitian' => false,
            'sinkron_pengabdian' => false,
        ];

        if (Schema::hasColumn('dosens', 'is_biodata_sementara')) {
            $payload['is_biodata_sementara'] = false;
        }

        Dosen::whereIn('slug', self::TARGET_SLUGS)->update($payload);
    }

    public function down(): void
    {
        // Biodata sementara yang telah dikosongkan tidak dipulihkan otomatis.
    }
};
