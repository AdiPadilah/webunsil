<?php

use App\Models\Dosen;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $dosen = Dosen::where('slug', 'andhy-romdani')->first();

        if (! $dosen) {
            return;
        }

        $urutanBagian = is_array($dosen->urutan_bagian) ? $dosen->urutan_bagian : [];
        $hasPengabdianKey = collect($urutanBagian)->contains(
            fn (mixed $item): bool => is_array($item) && ($item['key'] ?? null) === 'pengabdian'
        );

        if (! $hasPengabdianKey) {
            $urutanBagian[] = [
                'key' => 'pengabdian',
                'judul' => 'Pengabdian pada Masyarakat',
                'subjudul' => 'Hilirisasi keilmuan dan pemberdayaan masyarakat tersinkron dengan menu Pengabdian Admin',
                'tampil' => true,
            ];
        }

        $dosen->forceFill([
            'sinkron_pengabdian' => true,
            'urutan_bagian' => array_values($urutanBagian),
        ])->save();
    }

    public function down(): void
    {
        $dosen = Dosen::where('slug', 'andhy-romdani')->first();

        if (! $dosen) {
            return;
        }

        $urutanBagian = collect(is_array($dosen->urutan_bagian) ? $dosen->urutan_bagian : [])
            ->reject(fn (mixed $item): bool => is_array($item) && ($item['key'] ?? null) === 'pengabdian')
            ->values()
            ->all();

        $dosen->forceFill([
            'sinkron_pengabdian' => false,
            'urutan_bagian' => $urutanBagian,
        ])->save();
    }
};
