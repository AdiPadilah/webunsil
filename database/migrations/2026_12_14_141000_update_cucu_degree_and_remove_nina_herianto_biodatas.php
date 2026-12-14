<?php

declare(strict_types=1);

use App\Models\Dosen;
use App\Models\TenagaKependidikan;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const CLEAR_SLUGS = ['nina-herlina', 'herianto'];

    public function up(): void
    {
        TenagaKependidikan::query()
            ->where('slug', 'cucu-saepudin')
            ->update(['nama' => 'Cucu Saepudin, S.T.']);

        Dosen::query()
            ->whereIn('slug', self::CLEAR_SLUGS)
            ->get()
            ->each(function (Dosen $dosen): void {
                $dosen->forceFill([
                    'badge_peran' => null,
                    'jabatan_akademik' => null,
                    'jabatan_fungsional' => null,
                    'nidn' => null,
                    'homebase' => null,
                    'email' => null,
                    'telepon' => null,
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
                    'is_biodata_sementara' => false,
                ])->save();
            });
    }

    public function down(): void
    {
        TenagaKependidikan::query()
            ->where('slug', 'cucu-saepudin')
            ->update(['nama' => 'Cucu Saepudin']);
    }
};
