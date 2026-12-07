<?php

namespace App\Models;

use App\Models\Concerns\ResolvesPublicImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Laboratorium extends Model
{
    use ResolvesPublicImage;

    protected $table = 'laboratoriums';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'alat_uji' => 'array',
            'urutan' => 'integer',
            'tampil_beranda' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeFeaturedHome(Builder $query): Builder
    {
        return $query->published()
            ->orderByDesc('tampil_beranda')
            ->orderBy('urutan')
            ->orderBy('id');
    }

    public function getFotoUrlAttribute(): string
    {
        $url = static::resolvePublicUrl($this->foto)
            ?? $this->fallback_url;

        if (filled($this->foto) && str_starts_with($this->foto, 'images/') && is_file(public_path($this->foto))) {
            return $url . '?v=' . filemtime(public_path($this->foto));
        }

        return $url;
    }

    public function getFallbackUrlAttribute(): string
    {
        return static::resolvePublicUrl($this->fallback_foto)
            ?? asset('images/lab-civil.jpg');
    }

    /**
     * Resolve equipment thumbnails with cache-busting timestamps for local files.
     *
     * @return list<array{judul: string, src: string}>
     */
    public function resolvedTools(): array
    {
        $tools = is_array($this->alat_uji) ? $this->alat_uji : [];
        $resolved = [];

        foreach ($tools as $tool) {
            if (! is_array($tool)) {
                continue;
            }

            $judul = trim((string) ($tool['judul'] ?? ''));
            $gambar = trim((string) ($tool['gambar'] ?? ''));

            if ($judul === '' || $gambar === '') {
                continue;
            }

            $src = static::resolvePublicUrl($gambar);
            if ($src === null) {
                continue;
            }

            if (str_starts_with($gambar, 'images/') && is_file(public_path($gambar))) {
                $src .= '?v=' . filemtime(public_path($gambar));
            }

            $resolved[] = [
                'judul' => $judul,
                'src' => $src,
            ];
        }

        return $resolved;
    }

    /**
     * Default real UNSIL laboratories and equipment photos.
     *
     * @return list<array<string, mixed>>
     */
    public static function defaultSeedData(): array
    {
        return [
            [
                'slug' => 'lab-struktur',
                'nama' => 'Laboratorium Rekayasa Struktur dan Bahan',
                'deskripsi' => 'Pusat praktikum mekanika bahan serta pengujian kekuatan beton, baja tulangan, dan agregat sesuai standar SNI di Kampus 2 Mugarsari. Dilengkapi mesin uji UTM VTS, mesin kuat tekan beton, portal Loading Frame KRS, serta overhead crane untuk pengujian beban komponen struktur.',
                'foto' => 'images/laboratorium/lab-struktur-utm-2.jpg',
                'fallback_foto' => 'images/lab-civil.jpg',
                'alat_uji' => [
                    ['judul' => 'Mesin Uji UTM VTS', 'gambar' => 'images/laboratorium/alat-utm-vts.jpg'],
                    ['judul' => 'Kuat Tekan & Lentur VTS', 'gambar' => 'images/laboratorium/alat-kuat-tekan-vts.jpg'],
                    ['judul' => 'Loading Frame KRS & Crane', 'gambar' => 'images/laboratorium/alat-loading-frame-krs.jpg'],
                    ['judul' => 'Ultrasonic Cleaner', 'gambar' => 'images/laboratorium/alat-ultrasonic-cleaner.jpg'],
                ],
                'urutan' => 1,
                'tampil_beranda' => true,
                'is_published' => true,
            ],
            [
                'slug' => 'lab-sda',
                'nama' => 'Laboratorium Rekayasa Sumber Daya Air',
                'deskripsi' => 'Fasilitas praktikum hidraulika, hidrologi terapan, dan aliran fluida untuk kajian sistem irigasi, drainase, serta pengendalian banjir di Kampus 2 Mugarsari. Dilengkapi saluran terbuka (flume) Armfield beserta panel kendali aliran dan kontrol gelombang.',
                'foto' => 'images/laboratorium/lab-sda-flume-1.jpg',
                'fallback_foto' => 'images/laboratorium/lab-sda-panel.jpg',
                'alat_uji' => [
                    ['judul' => 'Saluran Terbuka (Flume) Armfield', 'gambar' => 'images/laboratorium/alat-flume-armfield.jpg'],
                ],
                'urutan' => 2,
                'tampil_beranda' => false,
                'is_published' => true,
            ],
            [
                'slug' => 'lab-geoteknik',
                'nama' => 'Laboratorium Rekayasa Geoteknik',
                'deskripsi' => 'Ruang pengujian mekanika tanah untuk mengetahui sifat fisis, kuat geser, daya dukung fondasi, serta kestabilan lereng di Kampus 2 Mugarsari. Mendukung praktikum mahasiswa dan penelitian geoteknik terapan melalui pengujian Triaxial, uji sondir, serta penyelidikan karakteristik tanah lapangan.',
                'foto' => 'images/laboratorium/lab-geoteknik-triaxial.jpg',
                'fallback_foto' => 'images/laboratorium/lab-geoteknik-ruang.jpg',
                'alat_uji' => [
                    ['judul' => 'Perangkat Uji Triaxial & Panel Kontrol', 'gambar' => 'images/laboratorium/alat-triaxial-geoteknik.jpg'],
                    ['judul' => 'Alat Uji Sondir Hidrolik (CPT)', 'gambar' => 'images/laboratorium/alat-sondir-hidrolik.jpg'],
                ],
                'urutan' => 3,
                'tampil_beranda' => true,
                'is_published' => true,
            ],
            [
                'slug' => 'lab-transportasi',
                'nama' => 'Laboratorium Rekayasa Transportasi dan Jalan Raya',
                'deskripsi' => 'Pusat praktikum pengujian bahan perkerasan jalan raya, campuran aspal, dan analisis rekayasa lalu lintas di Kampus 2 Mugarsari. Memfasilitasi pengujian mutu perkerasan seperti Marshall Test, survei lalu lintas, serta kajian kinerja geometrik jalan dan transportasi berkelanjutan.',
                'foto' => 'images/laboratorium/lab-transportasi-praktikum.jpg',
                'fallback_foto' => 'images/laboratorium/alat-core-drill.jpg',
                'alat_uji' => [
                    ['judul' => 'Mesin Core Drill Perkerasan Jalan', 'gambar' => 'images/laboratorium/alat-core-drill.jpg'],
                ],
                'urutan' => 4,
                'tampil_beranda' => false,
                'is_published' => true,
            ],
            [
                'slug' => 'lab-mrk',
                'nama' => 'Laboratorium Manajemen Rekayasa Konstruksi',
                'deskripsi' => 'Sarana praktikum manajemen proyek konstruksi, penjadwalan kerja, estimasi anggaran biaya (RAB), dan penerapan K3 konstruksi di Kampus 2 Mugarsari. Terintegrasi dengan studio komputasi berfasilitas smart display untuk perancangan CAD, analisis struktur digital, serta Building Information Modeling (BIM).',
                'foto' => 'images/laboratorium/lab-mrk-bim-kelas.jpg',
                'fallback_foto' => 'images/workshop-obe.jpg',
                'alat_uji' => [],
                'urutan' => 5,
                'tampil_beranda' => false,
                'is_published' => true,
            ],
            [
                'slug' => 'lab-komputasi',
                'nama' => 'Laboratorium Komputasi',
                'deskripsi' => 'Pusat praktikum komputasi teknik sipil dan rekayasa digital yang dilengkapi deretan komputer workstation, layar proyektor, serta ruangan berpenyejuk udara di Kampus 2 Mugarsari. Mendukung pembelajaran pemodelan struktur (SAP2000, ETABS), perancangan CAD dan Building Information Modeling (BIM), serta simulasi numerik ketekniksipilan.',
                'foto' => 'images/laboratorium/lab-komputasi.jpg',
                'fallback_foto' => 'images/laboratorium/lab-mrk-bim-kelas.jpg',
                'alat_uji' => [],
                'urutan' => 6,
                'tampil_beranda' => true,
                'is_published' => true,
            ],
        ];
    }
}
