<?php

namespace App\Models;

use App\Models\Concerns\ResolvesPublicImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    use ResolvesPublicImage;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'mahasiswa_aktif' => 'integer',
            'total_lulusan' => 'integer',
            'prestasi_mahasiswa' => 'integer',
            'aktivitas_dosen' => 'integer',
            'misi_items' => 'array',
            'sejarah_stats' => 'array',
            'sejarah_tonggak' => 'array',
        ];
    }

    /**
     * Default real UNSIL program study profile values.
     *
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'mahasiswa_aktif' => 567,
            'total_lulusan' => 1186,
            'prestasi_mahasiswa' => 80,
            'aktivitas_dosen' => 264,
            'kaprodi_nama' => 'Andhy Romdani, S.T., M.Eng., Ph.D.',
            'kaprodi_jabatan' => 'Ketua Program Studi Teknik Sipil',
            'kaprodi_foto' => 'images/koordinator-prodi.jpg',
            'kaprodi_kutipan' => null,
            'kaprodi_sambutan' => "Perkembangan teknologi, transformasi digital, dan tantangan lingkungan terus mengubah wajah dunia teknik sipil. Kondisi ini membuka peluang baru bagi pengembangan ilmu pengetahuan, inovasi rekayasa, dan solusi infrastruktur yang lebih cerdas, tangguh, serta berkelanjutan. Teknik Sipil Universitas Siliwangi hadir sebagai ruang akademik untuk mengeksplorasi potensi tersebut melalui pendidikan, penelitian, dan pengembangan teknologi.\n\nKe depan, pengembangan program studi diarahkan pada penguatan kualitas pendidikan, riset inovatif, pemanfaatan teknologi, serta kolaborasi dengan berbagai mitra di tingkat nasional dan internasional. Lingkungan akademik yang terbuka dan kolaboratif menjadi fondasi untuk mendorong lahirnya gagasan, karya, dan kontribusi yang relevan dengan perkembangan dunia rekayasa. Peningkatan mutu dan daya saing akademik menjadi bagian penting dalam perjalanan menuju program studi yang semakin progresif dan berwawasan global.\n\nMasa depan Teknik Sipil Universitas Siliwangi dibangun melalui semangat untuk terus belajar, berinovasi, berkolaborasi, dan memberikan dampak nyata. Setiap gagasan, penelitian, prestasi, dan kontribusi sivitas akademika merupakan bagian dari perjalanan tersebut. Mari menjadi bagian dari perjalanan Teknik Sipil UNSIL dalam membangun pengetahuan, menciptakan inovasi, dan menghadirkan masa depan infrastruktur yang lebih baik.",
            'akreditasi_peringkat' => 'BAIK',
            'akreditasi_lembaga' => 'LAM Teknik (Keteknikan)',
            'akreditasi_sk' => '0182/SK/LAM Teknik/AS/VIII/2023',
            'akreditasi_berlaku' => '21 Agustus 2023 - 20 Agustus 2028',
            'kontak_email' => 'sipil@unsil.ac.id',
            'jam_layanan' => 'Senin s.d. Jumat, 07.30 - 16.00 WIB',
            'layanan_portal_url' => 'https://s.id/Tugas-akhir-TSipil',
            'instagram_url' => 'https://instagram.com/sipilunsil',
            'alumni_tracer_url' => null,
            'visi_teks' => '"Menjadi pusat keunggulan dalam pengembangan ilmu Teknik Sipil yang berwawasan kebangsaan, berkarakter wirausaha, dan inovatif di tingkat nasional pada tahun 2030."',
            'visi_deskripsi' => 'Visi ini mencerminkan tekad Program Studi Teknik Sipil FT UNSIL untuk melahirkan insinyur berdaya saing tinggi yang tidak hanya mahir dalam perencanaan dan pelaksanaan konstruksi, tetapi juga berintegritas dan siap berwirausaha secara mandiri.',
            'misi_items' => [
                [
                    'judul' => 'Pendidikan & Pengajaran Berkualitas',
                    'deskripsi' => 'Menyelenggarakan pendidikan dan pembelajaran yang mampu menghasilkan lulusan yang unggul, berwawasan kebangsaan, berjiwa wirausaha dan berinovasi teknologi di bidang Teknik Sipil.',
                ],
                [
                    'judul' => 'Riset & Inovasi Teknologi',
                    'deskripsi' => 'Melaksanakan penelitian yang berkualitas, inovatif, dan berdaya saing global untuk menjawab tantangan infrastruktur berkelanjutan.',
                ],
                [
                    'judul' => 'Pengabdian Kepada Masyarakat (PKM)',
                    'deskripsi' => 'Melaksanakan pengabdian kepada masyarakat untuk penerapan dan hilirisasi inovasi teknologi di bidang Teknik Sipil demi kemaslahatan publik.',
                ],
                [
                    'judul' => 'Kemitraan & Kolaborasi Strategis',
                    'deskripsi' => 'Menyelenggarakan kerja sama yang produktif dan berkelanjutan di tingkat lokal, nasional, dan internasional dengan industri, asosiasi profesi, dan lembaga riset.',
                ],
            ],
            'sejarah_kutipan' => '“Fakultas Teknik resmi didirikan melalui Surat Keputusan Yayasan Pembina Universitas Siliwangi (YUS) Nomor: 05/Kep/I-1/YUS/1984 pada tanggal 31 Desember 1984. Program Studi Teknik Sipil menjadi program studi rekayasa pertama dan tertua yang melandasi berdirinya fakultas ini.”',
            'sejarah_narasi' => "Kebutuhan mendesak akan tenaga ahli rekayasa infrastruktur di kawasan Priangan Timur (yang mencakup Tasikmalaya, Ciamis, Garut, Banjar, dan Pangandaran) menjadi latar belakang historis berdirinya pendidikan teknik di Universitas Siliwangi. Para pendiri universitas yang diprakarsai oleh pejuang dan tokoh Kodam Siliwangi memandang penting hadirnya institusi keteknikan yang sanggup menjawab tantangan pembangunan fisik daerah.\n\nPada dekade 1980-an hingga 1990-an, perkuliahan berpusat di Kampus 1 Jalan Siliwangi No. 24 Kahuripan, Kota Tasikmalaya. Dengan fasilitas perintisan, civitas akademika mendirikan Laboratorium Pengujian Bahan Konstruksi dan Mekanika Tanah pertama di wilayah Priangan Timur. Laboratorium ini tidak hanya menjadi kawah candradimuka praktikum mahasiswa, tetapi juga rujukan pengujian mutu beton, agregat, dan daya dukung tanah bagi proyek-proyek strategis dinas pekerjaan umum setempat.\n\nPerjalanan berlanjut dengan pencapaian akreditasi nasional dari Badan Akreditasi Nasional Perguruan Tinggi (BAN-PT) pada era 2000-an. Kurikulum secara berkesinambungan diselaraskan dengan standar Badan Kerja Sama Jurusan Teknik Sipil (BKS-TS) Indonesia dan kebutuhan industri jasa konstruksi nasional.\n\nTitik tolak paling monumental dalam sejarah institusi terjadi pada tanggal 2 April 2014, ketika Presiden Republik Indonesia Dr. H. Susilo Bambang Yudhoyono menetapkan Peraturan Presiden (Perpres) Nomor 24 Tahun 2014 tentang Pendirian Universitas Siliwangi sebagai Perguruan Tinggi Negeri (PTN). Penegerian ini membuka babak baru akselerasi mutu: rekrutmen dosen-dosen bergelar Doktor (S-3) lulusan kampus top nasional dan mancanegara, perluasan riset terapan, serta pembiayaan sarana prasarana modern dari APBN.\n\nKini, memasuki era industri konstruksi cerdas dan digital, Program Studi Teknik Sipil UNSIL telah memusatkan perkuliahan dan pusat laboratorium terpadu di Kampus 2 Mugarsari, Tamansari, Kota Tasikmalaya. Dengan perolehan akreditasi “Baik Sekali” dari Lembaga Akreditasi Mandiri Teknik (LAM Teknik), program studi terus bertransformasi mengimplementasikan kurikulum Outcome-Based Education (OBE) berstandar IABEE demi mewujudkan Visi 2030 sebagai pusat keunggulan keteknikan sipil yang berwawasan kebangsaan dan berkarakter wirausaha.",
            'sejarah_foto' => 'images/arsip-unsil-1984.jpg',
            'sejarah_stats' => [
                ['label' => 'Tahun Berdiri', 'nilai' => '1984', 'keterangan' => 'SK Pembina YUS 31 Des 1984'],
                ['label' => 'Status Negeri (PTN)', 'nilai' => '2014', 'keterangan' => 'Perpres RI No. 24 Tahun 2014'],
                ['label' => 'Masa Pengabdian', 'nilai' => '40+ Tahun', 'keterangan' => 'Membangun Bangsa'],
                ['label' => 'Kiprah Alumni', 'nilai' => '3.500+', 'keterangan' => 'Insinyur & Praktisi'],
            ],
            'sejarah_tonggak' => [
                [
                    'periode' => '31 Des 1984',
                    'fase' => 'Fase Perintisan',
                    'judul' => 'Pendirian Jurusan Teknik Sipil',
                    'deskripsi' => 'SK Yayasan No. 05/Kep/I-1/YUS/1984. Program studi rekayasa perdana Fakultas Teknik untuk mencetak insinyur sipil di Priangan Timur.',
                    'ikon' => 'fa-solid fa-flag',
                    'gaya' => 'navy',
                ],
                [
                    'periode' => 'Dekade 1990-an',
                    'fase' => 'Standardisasi Lab',
                    'judul' => 'Perintisan Laboratorium & Kurikulum',
                    'deskripsi' => 'Kurikulum Konsorsium Keteknikan Nasional. Lab Uji Bahan & Mekanika Tanah pertama di Priangan Timur.',
                    'ikon' => 'fa-solid fa-flask',
                    'gaya' => 'blue',
                ],
                [
                    'periode' => 'Dekade 2000-an',
                    'fase' => 'Pengakuan Nasional',
                    'judul' => 'Akreditasi BAN-PT & Prestasi Mahasiswa',
                    'deskripsi' => 'Akreditasi resmi BAN-PT. Mahasiswa berprestasi kompetisi jembatan, karya ilmiah, dan pengabdian kebencanaan Jawa Barat.',
                    'ikon' => 'fa-solid fa-award',
                    'gaya' => 'emerald',
                ],
                [
                    'periode' => '2 April 2014',
                    'fase' => 'Tonggak Bersejarah',
                    'judul' => 'Penegerian UNSIL Menjadi PTN',
                    'deskripsi' => 'Perpres RI No. 24 Tahun 2014 oleh Presiden SBY. UNSIL resmi menjadi PTN sehingga fasilitas, riset, dan kuota nasional meningkat drastis.',
                    'ikon' => 'fa-solid fa-star',
                    'gaya' => 'amber',
                ],
                [
                    'periode' => 'Tahun 2019',
                    'fase' => 'Fasilitas Baru',
                    'judul' => 'Kampus 2 Mugarsari & Labtek Terpadu',
                    'deskripsi' => 'Gedung perkuliahan & Labtek terpadu di Mugarsari, Tamansari, Tasikmalaya dengan peralatan uji modern berstandar SNI.',
                    'ikon' => 'fa-solid fa-building',
                    'gaya' => 'indigo',
                ],
                [
                    'periode' => '2023 — Kini',
                    'fase' => 'Visi 2030',
                    'judul' => 'LAM Teknik & Kurikulum OBE',
                    'deskripsi' => 'Akreditasi "Baik Sekali" LAM Teknik. OBE, MBKM dengan BUMN Karya & PUPR, riset NCKU Taiwan menuju akreditasi IABEE.',
                    'ikon' => 'fa-solid fa-graduation-cap',
                    'gaya' => 'gold',
                ],
            ],
        ];
    }

    public function instagramUrl(): string
    {
        $url = trim((string) $this->instagram_url);

        return $url !== '' ? $url : (string) static::defaults()['instagram_url'];
    }

    public function instagramHandle(): string
    {
        $path = trim((string) (parse_url($this->instagramUrl(), PHP_URL_PATH) ?? ''), '/');

        return $path !== '' ? '@' . explode('/', $path)[0] : '@sipilunsil';
    }

    public function portalUrl(): string
    {
        $url = trim((string) $this->layanan_portal_url);

        if ($url !== '') {
            return $url;
        }

        return (string) static::defaults()['layanan_portal_url'];
    }

    public function portalHost(): string
    {
        $url = $this->portalUrl();
        $host = parse_url($url, PHP_URL_HOST) ?? '';
        $path = parse_url($url, PHP_URL_PATH) ?? '';
        $formatted = trim($host . $path, '/');

        return $formatted !== '' ? $formatted : $url;
    }

    private static ?int $cachedRequestId = null;

    private static ?self $cachedCurrent = null;

    protected static function booted(): void
    {
        $flush = static function (): void {
            static::$cachedRequestId = null;
            static::$cachedCurrent = null;
        };

        static::saved($flush);
        static::deleted($flush);
    }

    public static function clearCache(): void
    {
        static::$cachedRequestId = null;
        static::$cachedCurrent = null;
    }

    public static function current(): self
    {
        $requestId = app()->bound('request') ? spl_object_id(request()) : 0;

        if (static::$cachedCurrent !== null && static::$cachedRequestId === $requestId) {
            return static::$cachedCurrent;
        }

        try {
            if (Schema::hasTable('site_settings')) {
                $existing = static::query()->latest('id')->first();
                if ($existing) {
                    static::$cachedRequestId = $requestId;
                    static::$cachedCurrent = $existing;

                    return $existing;
                }
            }
        } catch (\Throwable) {
            // Fallback gracefully before migrations run.
        }

        return new self(static::defaults());
    }

    public function getKaprodiFotoUrlAttribute(): string
    {
        return static::resolvePublicUrl($this->kaprodi_foto) ?? asset('images/koordinator-prodi.jpg');
    }

    public function visiTeks(): string
    {
        $value = trim((string) $this->visi_teks);

        return $value !== '' ? $value : (string) static::defaults()['visi_teks'];
    }

    public function visiDeskripsi(): string
    {
        $value = trim((string) $this->visi_deskripsi);

        return $value !== '' ? $value : (string) static::defaults()['visi_deskripsi'];
    }

    /**
     * @return list<array{judul: string, deskripsi: string}>
     */
    public function misiItems(): array
    {
        $items = $this->misi_items;

        if (! is_array($items) || $items === []) {
            return static::defaults()['misi_items'];
        }

        return array_values(array_filter(
            $items,
            static fn ($item): bool => is_array($item) && trim((string) ($item['judul'] ?? '')) !== ''
        ));
    }

    public function sejarahKutipan(): string
    {
        $value = trim((string) $this->sejarah_kutipan);

        return $value !== '' ? $value : (string) static::defaults()['sejarah_kutipan'];
    }

    /**
     * @return list<string>
     */
    public function sejarahNarasiParagraphs(): array
    {
        $raw = trim((string) $this->sejarah_narasi);
        if ($raw === '') {
            $raw = (string) static::defaults()['sejarah_narasi'];
        }

        $parts = preg_split("/\r?\n\s*\r?\n/", $raw) ?: [];

        return array_values(array_filter(array_map('trim', $parts), static fn (string $p): bool => $p !== ''));
    }

    public function sejarahFotoUrl(): string
    {
        return static::resolvePublicUrl($this->sejarah_foto) ?? asset('images/arsip-unsil-1984.jpg');
    }

    /**
     * @return list<array{label: string, nilai: string, keterangan: string}>
     */
    public function sejarahStats(): array
    {
        $items = $this->sejarah_stats;

        if (! is_array($items) || $items === []) {
            return static::defaults()['sejarah_stats'];
        }

        return array_values(array_filter(
            $items,
            static fn ($item): bool => is_array($item) && trim((string) ($item['nilai'] ?? '')) !== ''
        ));
    }

    /**
     * @return list<array{periode: string, fase: string, judul: string, deskripsi: string, ikon: string, gaya: string}>
     */
    public function sejarahTonggak(): array
    {
        $items = $this->sejarah_tonggak;

        if (! is_array($items) || $items === []) {
            return static::defaults()['sejarah_tonggak'];
        }

        return array_values(array_filter(
            $items,
            static fn ($item): bool => is_array($item) && trim((string) ($item['judul'] ?? '')) !== ''
        ));
    }
}
