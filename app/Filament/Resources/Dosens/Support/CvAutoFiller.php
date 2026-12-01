<?php

namespace App\Filament\Resources\Dosens\Support;

use App\Models\Buku;
use App\Models\Dosen;
use DOMDocument;
use DOMXPath;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Throwable;
use ZipArchive;

class CvAutoFiller
{
    public function __construct(
        private readonly PdfTextExtractor $pdfExtractor = new PdfTextExtractor,
    ) {}

    /**
     * @return array{
     *     source: string,
     *     text_length: int,
     *     fields: array<string, mixed>,
     *     filled_labels: array<int, string>,
     * }
     */
    public function extractFromUploadedFile(UploadedFile $file): array
    {
        $realPath = $file->getRealPath();
        $mime = $file->getMimeType();

        if (is_string($realPath) && is_file($realPath) && (@filesize($realPath) ?: 0) > 0) {
            return $this->extractFromPath($realPath, $mime);
        }

        $bytes = @file_get_contents($realPath ?: '') ?: (method_exists($file, 'get') ? $file->get() : '');
        if (! is_string($bytes) || $bytes === '') {
            return ['source' => 'empty', 'text_length' => 0, 'fields' => [], 'filled_labels' => []];
        }

        $tmpPath = tempnam(sys_get_temp_dir(), 'cv_');
        if (! is_string($tmpPath)) {
            return ['source' => 'empty', 'text_length' => 0, 'fields' => [], 'filled_labels' => []];
        }

        @file_put_contents($tmpPath, $bytes);

        try {
            return $this->extractFromPath($tmpPath, $mime);
        } finally {
            @unlink($tmpPath);
        }
    }

    /**
     * @return array{
     *     source: string,
     *     text_length: int,
     *     fields: array<string, mixed>,
     *     filled_labels: array<int, string>,
     * }
     */
    public function extractFromPath(string $path, ?string $mimeType = null): array
    {
        if (! is_file($path) || ! is_readable($path)) {
            return ['source' => 'empty', 'text_length' => 0, 'fields' => [], 'filled_labels' => []];
        }

        $detectedMime = $mimeType ?: $this->guessMimeType($path);

        if ($geminiFields = $this->extractWithGemini($path, $detectedMime)) {
            $normalized = $this->normalizeFields($geminiFields);

            return [
                'source' => 'gemini',
                'text_length' => 1000,
                'fields' => $normalized,
                'filled_labels' => $this->summarizeFilled($normalized),
            ];
        }

        $text = $this->extractRawText($path, $detectedMime);
        if (mb_strlen(trim($text)) < 40) {
            return [
                'source' => 'empty',
                'text_length' => mb_strlen(trim($text)),
                'fields' => [],
                'filled_labels' => [],
            ];
        }

        $parsed = $this->parseTextToFields($text);
        $normalized = $this->normalizeFields($parsed);

        return [
            'source' => 'local',
            'text_length' => mb_strlen(trim($text)),
            'fields' => $normalized,
            'filled_labels' => $this->summarizeFilled($normalized),
        ];
    }

    public function extractRawText(string $path, string $mimeType): string
    {
        if (str_contains($mimeType, 'wordprocessingml') || str_ends_with(strtolower($path), '.docx')) {
            return $this->extractDocxText($path);
        }

        if ($mimeType === 'text/plain' || str_ends_with(strtolower($path), '.txt')) {
            return trim((string) @file_get_contents($path));
        }

        return $this->pdfExtractor->extractFromFile($path);
    }

    private function extractDocxText(string $path): string
    {
        if (! class_exists(ZipArchive::class)) {
            return '';
        }

        $zip = new ZipArchive;
        if ($zip->open($path) !== true) {
            return '';
        }

        $xml = $zip->getFromName('word/document.xml');
        $zip->close();

        if (! is_string($xml) || $xml === '') {
            return '';
        }

        $dom = new DOMDocument;
        if (! @$dom->loadXML($xml)) {
            return '';
        }

        $xpath = new DOMXPath($dom);
        $xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');

        $lines = [];
        foreach ($xpath->query('//w:p') ?: [] as $paragraph) {
            $buffer = '';
            foreach ($xpath->query('.//w:t | .//w:br | .//w:cr | .//w:tab', $paragraph) ?: [] as $node) {
                if ($node->localName === 'br' || $node->localName === 'cr') {
                    $buffer .= "\n";
                } elseif ($node->localName === 'tab') {
                    $buffer .= ' ';
                } else {
                    $buffer .= $node->textContent;
                }
            }

            foreach (explode("\n", $buffer) as $segment) {
                $text = trim(preg_replace('/\s+/u', ' ', $segment) ?? '');
                if ($text !== '') {
                    $lines[] = $text;
                }
            }
        }

        return implode("\n", $lines);
    }

    private function guessMimeType(string $path): string
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if ($ext === 'docx') {
            return 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
        }
        if ($ext === 'txt') {
            return 'text/plain';
        }

        $bytes = @file_get_contents($path, false, null, 0, 5);
        if (is_string($bytes) && str_starts_with($bytes, 'PK')) {
            return 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
        }

        return 'application/pdf';
    }

    /**
     * @return array<string, mixed>|null
     */
    private function extractWithGemini(string $path, string $mimeType): ?array
    {
        $apiKey = (string) config('services.gemini.key');
        if ($apiKey === '' || (@filesize($path) ?: 0) > 15 * 1024 * 1024) {
            return null;
        }

        $raw = @file_get_contents($path);
        if (! is_string($raw) || $raw === '') {
            return null;
        }

        $model = (string) (config('services.gemini.model') ?: 'gemini-4-hydrogen');
        $isTextBased = str_contains($mimeType, 'wordprocessingml') || $mimeType === 'text/plain';
        $primaryInput = null;

        if ($isTextBased) {
            $extractedText = trim($this->extractRawText($path, $mimeType));
            if ($extractedText !== '') {
                $primaryInput = [
                    'type' => 'text',
                    'text' => "Isi dokumen CV:\n".$extractedText,
                ];
            }
        }

        $primaryInput ??= [
            'type' => 'document',
            'data' => base64_encode($raw),
            'mime_type' => $mimeType,
        ];

        try {
            $response = Http::timeout(45)
                ->withHeaders(['x-goog-api-key' => $apiKey])
                ->post('https://generativelanguage.googleapis.com/v1/interactions', [
                    'model' => $model,
                    'store' => false,
                    'system_instruction' => 'Ekstrak biodata dosen dari dokumen CV ini sesuai fakta pada CV tanpa mengarang data. Masukkan seluruh riwayat pendidikan, pengalaman kerja, sertifikasi dan pelatihan (ke dalam pelatihan, tanpa perlu foto), penghargaan, pengajaran, publikasi, konferensi, pengabdian, serta daftar karya buku/book chapter/monograf (ke dalam buku, tanpa perlu gambar sampul). Jika CV dwibahasa (Indonesia dan Inggris), ekstrak versi bahasa Indonesia saja tanpa menduplikasi item versi Inggris.',
                    'input' => [
                        $primaryInput,
                        [
                            'type' => 'text',
                            'text' => 'Ekstrak seluruh informasi CV dosen ke JSON terstruktur sesuai schema.',
                        ],
                    ],
                    'response_format' => [
                        'type' => 'text',
                        'mime_type' => 'application/json',
                        'schema' => $this->geminiSchema(),
                    ],
                ]);

            if (! $response->successful()) {
                return null;
            }

            $steps = $response->json('steps') ?? [];
            foreach (array_reverse($steps) as $step) {
                if (($step['type'] ?? null) !== 'model_output') {
                    continue;
                }
                foreach ($step['content'] ?? [] as $content) {
                    if (($content['type'] ?? null) === 'text' && is_string($content['text'] ?? null)) {
                        $decoded = json_decode($content['text'], true);
                        if (is_array($decoded)) {
                            return $decoded;
                        }
                    }
                }
            }
        } catch (Throwable) {
            return null;
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    private function geminiSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'nama' => ['type' => 'string'],
                'kbk' => ['type' => 'string', 'enum' => ['struktur', 'keairan', 'geoteknik', 'transportasi', 'manajemen']],
                'badge_peran' => ['type' => 'string'],
                'jabatan_akademik' => ['type' => 'string'],
                'jabatan_fungsional' => ['type' => 'string'],
                'nidn' => ['type' => 'string'],
                'homebase' => ['type' => 'string'],
                'email' => ['type' => 'string'],
                'telepon' => ['type' => 'string'],
                'biografi' => ['type' => 'string'],
                'fokus_keahlian' => ['type' => 'array', 'items' => ['type' => 'string']],
                'tautan_riset' => [
                    'type' => 'array',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'platform' => ['type' => 'string', 'enum' => ['orcid', 'sinta', 'scholar', 'scopus', 'researchgate', 'linkedin', 'instagram', 'website', 'lainnya']],
                            'label' => ['type' => 'string'],
                            'nilai' => ['type' => 'string'],
                            'url' => ['type' => 'string'],
                        ],
                    ],
                ],
                'pendidikan' => [
                    'type' => 'array',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'jenjang' => ['type' => 'string'],
                            'periode' => ['type' => 'string'],
                            'institusi' => ['type' => 'string'],
                            'prodi' => ['type' => 'string'],
                            'predikat' => ['type' => 'string'],
                        ],
                    ],
                ],
                'pengalaman_kerja' => [
                    'type' => 'array',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'tag' => ['type' => 'string'],
                            'jabatan' => ['type' => 'string'],
                            'instansi' => ['type' => 'string'],
                            'periode' => ['type' => 'string'],
                            'lokasi' => ['type' => 'string'],
                            'deskripsi' => ['type' => 'string'],
                        ],
                    ],
                ],
                'penghargaan' => [
                    'type' => 'array',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'meta' => ['type' => 'string'],
                            'judul' => ['type' => 'string'],
                            'deskripsi' => ['type' => 'string'],
                        ],
                    ],
                ],
                'pelatihan' => [
                    'type' => 'array',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'nama' => ['type' => 'string'],
                            'penyelenggara' => ['type' => 'string'],
                            'tahun' => ['type' => 'string'],
                        ],
                    ],
                ],
                'pengajaran' => [
                    'type' => 'array',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'semester' => ['type' => 'string'],
                            'mata_kuliah' => ['type' => 'array', 'items' => ['type' => 'string']],
                        ],
                    ],
                ],
                'publikasi' => [
                    'type' => 'array',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'jenis' => ['type' => 'string'],
                            'tahun' => ['type' => 'string'],
                            'judul' => ['type' => 'string'],
                            'penulis' => ['type' => 'string'],
                            'jurnal' => ['type' => 'string'],
                            'volume' => ['type' => 'string'],
                            'badge_label' => ['type' => 'string'],
                            'doi_label' => ['type' => 'string'],
                            'doi_url' => ['type' => 'string'],
                        ],
                    ],
                ],
                'konferensi' => [
                    'type' => 'array',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'acara' => ['type' => 'string'],
                            'tahun' => ['type' => 'string'],
                            'judul' => ['type' => 'string'],
                            'penulis' => ['type' => 'string'],
                            'lokasi' => ['type' => 'string'],
                        ],
                    ],
                ],
                'pengabdian_list' => [
                    'type' => 'array',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'tahun' => ['type' => 'string'],
                            'judul' => ['type' => 'string'],
                            'keterangan' => ['type' => 'string'],
                        ],
                    ],
                ],
                'buku' => [
                    'type' => 'array',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'judul' => ['type' => 'string'],
                            'penulis' => ['type' => 'string'],
                            'tahun' => ['type' => 'string'],
                            'isbn' => ['type' => 'string'],
                            'penerbit' => ['type' => 'string'],
                            'kategori' => ['type' => 'string'],
                            'label' => ['type' => 'string'],
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function parseTextToFields(string $text): array
    {
        $text = str_replace(["\r\n", "\r"], "\n", $text);
        $lines = array_values(array_filter(array_map(
            fn (string $line): string => trim(preg_replace('/\s+/u', ' ', $line) ?? ''),
            explode("\n", $text),
        ), fn (string $line): bool => $line !== ''));

        $sections = $this->splitSections($lines);
        $headerLines = $sections['__header'] ?? array_slice($lines, 0, 12);
        $fullText = implode("\n", $lines);

        $nama = $this->extractName($headerLines, $fullText);
        $email = $this->extractEmail($fullText);
        $telepon = $this->extractPhone($fullText);
        $nidn = $this->extractNidn($fullText);
        $jabatanFungsional = $this->extractFunctionalRank($fullText);
        $jabatanAkademik = $this->extractAcademicRole($headerLines, $fullText);
        $homebase = $this->extractHomebase($headerLines, $fullText);
        $tautanRiset = $this->extractResearchLinks($fullText);
        $biografi = $this->extractBiography($sections['biografi'] ?? []);

        [$combinedEduLines, $combinedFocusTags] = $this->splitCombinedEducationAndFocus($sections['pendidikan_dan_keahlian'] ?? []);
        $fokusKeahlian = array_values(array_unique(array_merge(
            $this->extractFocusTags($sections['keahlian'] ?? []),
            $combinedFocusTags,
        )));
        $keahlianGrup = $this->extractSoftwareGroups($sections['software'] ?? []);
        $pendidikan = $this->extractEducation(array_merge($sections['pendidikan'] ?? [], $combinedEduLines));
        $pengalaman = $this->extractExperience($sections['pengalaman'] ?? []);
        $penghargaan = $this->extractAwards($sections['penghargaan'] ?? []);
        $pelatihan = array_merge(
            $this->extractTrainings($sections['sertifikasi'] ?? [], true),
            $this->extractTrainings($sections['pelatihan'] ?? [], false),
        );
        $pengajaran = $this->extractTeaching($sections['pengajaran'] ?? []);
        [$publikasi, $konferensi, $pengabdian, $inlineBooks] = $this->extractPublicationsAndOthers(
            $sections['publikasi'] ?? [],
            $sections['konferensi'] ?? [],
            $sections['pengabdian'] ?? [],
        );
        $buku = $this->mergeBooks(
            $this->extractBooks($sections['buku'] ?? []),
            $inlineBooks,
        );

        $kbk = $this->inferKbk($fullText);

        return array_filter([
            'nama' => $nama,
            'kbk' => $kbk,
            'badge_peran' => $jabatanAkademik
                ? (str_contains(strtolower($jabatanAkademik), 'ketua')
                    ? 'Ketua Program Studi'
                    : (preg_match('/\b(dosen|lektor|guru besar|asisten ahli|pengajar)\b/i', $fullText) ? 'Dosen Tetap' : $jabatanAkademik))
                : null,
            'jabatan_akademik' => $jabatanAkademik,
            'jabatan_fungsional' => $jabatanFungsional,
            'nidn' => $nidn,
            'homebase' => $homebase,
            'email' => $email,
            'telepon' => $telepon,
            'tautan_riset' => $tautanRiset,
            'biografi' => $biografi,
            'fokus_keahlian' => $fokusKeahlian,
            'keahlian_grup' => $keahlianGrup,
            'pendidikan' => $pendidikan,
            'pengalaman_kerja' => $pengalaman,
            'penghargaan' => $penghargaan,
            'pelatihan' => $pelatihan,
            'pengajaran' => $pengajaran,
            'publikasi' => $publikasi,
            'konferensi' => $konferensi,
            'pengabdian_list' => $pengabdian,
            'buku' => $buku,
        ], fn (mixed $val): bool => $val !== null && $val !== '' && $val !== []);
    }

    /**
     * @param  array<int, string>  $lines
     * @return array<string, array<int, string>>
     */
    private function splitSections(array $lines): array
    {
        $sections = ['__header' => []];
        $current = '__header';
        $headerName = null;

        foreach ($lines as $line) {
            $detected = $this->detectSectionKey($line);
            if ($detected === '__ignore') {
                continue;
            }
            if ($detected !== null) {
                if ($detected === 'biografi' && ! empty($sections['biografi']) && preg_match('/\b(academic biography|biography)\b/iu', $line)) {
                    break;
                }

                $current = $detected;
                $sections[$current] ??= [];

                continue;
            }

            if ($current === '__header' && $headerName === null && ! str_contains($line, ':') && ! str_contains($line, '|') && ! str_contains($line, '@') && mb_strlen($line) >= 4) {
                $headerName = mb_strtolower(trim($line));
            }

            // Hentikan ketika CV dwibahasa mulai mengulang blok header atau identitas berbahasa Inggris di tengah isi.
            if ($current !== '__header' && ! empty($sections['biografi'])) {
                if ($headerName !== null && mb_strtolower(trim($line)) === $headerName) {
                    break;
                }
                if (preg_match('/^Lecturer\s*,/i', $line)) {
                    break;
                }
                if (preg_match('/\bEmail\s*:/i', $line) && preg_match('/\b(?:SINTA|ORCID|Google\s+Scholar)\b/i', $line)) {
                    break;
                }
            }

            $sections[$current][] = $line;
        }

        return $sections;
    }

    private function detectSectionKey(string $line): ?string
    {
        $clean = trim(preg_replace('/^[\W\d.]+|[:\s]+$/u', '', $line) ?? '');
        if ($clean === '' || mb_strlen($clean) > 70) {
            return null;
        }

        $lower = mb_strtolower($clean);
        $isHeadingStyle = ($line === mb_strtoupper($line, 'UTF-8') && preg_match('/[A-Z]/', $line))
            || mb_strlen($clean) <= 55;

        if (! $isHeadingStyle) {
            return null;
        }

        if (preg_match('/^(?:riwayat pendidikan\s*(?:&\s*)?bidang keahlian(?:\s*\/\s*minat riset)?|education\s*(?:&\s*)?research interests?)$/u', $lower)) {
            return 'pendidikan_dan_keahlian';
        }
        if (preg_match('/^(identitas akademik|data pribadi|informasi kontak|personal details|identitas diri|kontak|contact)$/u', $lower)) {
            return 'identitas';
        }
        if (preg_match('/^(profil akademik|profil singkat|profil|biografi|academic biography|biography|tentang saya|tentang|ringkasan profil|summary|about|about me|profile)$/u', $lower)) {
            return 'biografi';
        }
        if (preg_match('/^(riwayat pendidikan|pendidikan formal|pendidikan|education|latar belakang pendidikan)$/u', $lower)) {
            return 'pendidikan';
        }
        if (preg_match('/^(bidang keahlian.*|fokus keilmuan.*|minat riset.*|kompetensi utama|keahlian|kemampuan|skills|research interests?)$/u', $lower)) {
            return 'keahlian';
        }
        if (preg_match('/^(keahlian perangkat lunak.*|tools|perangkat lunak|software|keterampilan teknis|technical skills)$/u', $lower)) {
            return 'software';
        }
        if (preg_match('/^(?:pengalaman akademik.*|pengal[ae]?m[an]*\s+kerja.*|riwayat pekerjaan.*|pengalaman profesional|pengalaman|work experience|experience|career history|proyek|projects?)$/u', $lower)) {
            return 'pengalaman';
        }
        if (preg_match('/^(penghargaan.*|prestasi.*|awards?|honors?)$/u', $lower)) {
            return 'penghargaan';
        }
        if (preg_match('/^(?:sertifikasi\s*(?:&|dan)\s*pelatihan.*|pelatihan.*|kursus.*|training(?:\s*&\s*certifications?)?)$/u', $lower)) {
            return 'pelatihan';
        }
        if (preg_match('/^(?:sertifikasi(?:\s+(?:kompetensi|profesi|keahlian))?|certifications?)$/u', $lower)) {
            return 'sertifikasi';
        }
        if (preg_match('/^(?:karya buku|buku ajar.*|buku referensi.*|daftar buku|publikasi buku|buku|books?|monograf)$/u', $lower)) {
            return 'buku';
        }
        if (preg_match('/^(riwayat pengajaran|pengajaran|mata kuliah.*|courses taught|teaching)$/u', $lower)) {
            return 'pengajaran';
        }
        if (preg_match('/^(?:publikasi ilmiah|daftar publikasi|karya ilmiah|selected publications|publications?|publikasi|penelitian)(?:[\s,:&].*)?$/u', $lower)) {
            return 'publikasi';
        }
        if (preg_match('/^(konferensi.*|seminar ilmiah.*|conferences?)$/u', $lower)) {
            return 'konferensi';
        }
        if (preg_match('/^(?:pengabdian|selected community service|community service)(?:[\s,:&].*)?$/u', $lower)) {
            return 'pengabdian';
        }

        return null;
    }

    /**
     * @param  array<int, string>  $headerLines
     */
    private function extractName(array $headerLines, string $fullText): ?string
    {
        if (preg_match('/^Nama(?:\s+Lengkap)?\s*:\s*(.+)$/mi', $fullText, $match)) {
            return $this->formatPersonName(trim($match[1]));
        }

        $candidates = [];
        foreach ($headerLines as $line) {
            $lower = mb_strtolower($line);
            if (preg_match('/^(curriculum vitae|daftar riwayat hidup|cv|profil dosen|biodata|identitas|kontak|email|telepon|hp|nidn|nip|nuptk)/i', $lower)) {
                continue;
            }
            if (str_contains($line, '@') || str_contains($line, '&') || str_contains($line, '|') || preg_match('/^\+?\d[\d\s-]{6,}$/', $line)) {
                continue;
            }
            if (preg_match('/\b(kab\.?|kabupaten|kota|kec\.?|provinsi|jawa|jl\.|jalan|developer|engineer|dosen|ketua|fakultas|universitas|program studi)\b/i', $lower)) {
                continue;
            }
            if (preg_match('/^(?:Prof\.|Dr\.|Ir\.|H\.|Hj\.)|,\s*(?:S\.T\.|S\.Pd\.|M\.T\.|M\.Eng\.|M\.Sc\.|M\.Si\.|Ph\.D\.|IPM|IPU)/i', $line)) {
                return $this->formatPersonName($line);
            }
            if (mb_strlen($line) >= 2 && mb_strlen($line) <= 90 && ! str_contains($line, ':')) {
                $candidates[] = $line;
            }
        }

        if ($candidates !== []) {
            // Gabungkan nama multi-baris huruf kapital di bagian paling atas CV (mis. Canva header).
            $first = $candidates[0];
            if (isset($candidates[1]) && preg_match('/^[A-Z.\s]+$/u', $first) && preg_match('/^[A-Z.\s]+$/u', $candidates[1])) {
                $first = trim($first.' '.$candidates[1]);
            }

            return $this->formatPersonName($first);
        }

        return null;
    }

    private function formatPersonName(string $name): string
    {
        $trimmed = trim($name);
        if ($trimmed === '') {
            return '';
        }

        $parts = explode(',', $trimmed, 2);
        $base = trim($parts[0]);
        if ($base !== '' && preg_match('/\p{Lu}/u', $base) === 1 && preg_match('/\p{Ll}/u', $base) === 0) {
            $base = mb_convert_case(mb_strtolower($base), MB_CASE_TITLE, 'UTF-8');
        }

        return isset($parts[1]) ? $base.', '.trim($parts[1]) : $base;
    }

    private function extractEmail(string $text): ?string
    {
        if (preg_match('/[A-Z0-9._%+-]+@unsil\.ac\.id/i', $text, $match)) {
            return strtolower($match[0]);
        }
        if (preg_match('/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i', $text, $match)) {
            return strtolower($match[0]);
        }

        return null;
    }

    private function extractPhone(string $text): ?string
    {
        if (preg_match('/(?:Telepon|Telp|HP|WA|WhatsApp|Phone)\s*[:\-]?\s*(\+?62[\d\s\-]{8,15}|08[\d\s\-]{8,14})/i', $text, $match)) {
            return preg_replace('/\s+/', '', trim($match[1]));
        }
        if (preg_match('/(?<!\d)(08\d{8,11}|\+62\d{8,12})(?!\d)/', $text, $match)) {
            return $match[1];
        }

        return null;
    }

    private function extractNidn(string $text): ?string
    {
        if (preg_match('/\b(?:NIDN|NUPTK|NIP)\b\s*[:\-]?\s*([0-9][0-9\s\-]{6,22}[0-9])/i', $text, $match)) {
            return preg_replace('/[\s\-]+/', '', trim($match[1]));
        }

        return null;
    }

    private function extractFunctionalRank(string $text): ?string
    {
        if (preg_match('/\b(Guru Besar|Profesor|Lektor Kepala|Lektor|Asisten Ahli|Tenaga Pengajar)\b/i', $text, $match)) {
            return ucwords(strtolower($match[1]));
        }

        return null;
    }

    /**
     * @param  array<int, string>  $headerLines
     */
    private function extractAcademicRole(array $headerLines, string $text): ?string
    {
        if (preg_match('/(?:Jabatan(?:\s+Akademik|\s+Struktural)?)\s*:\s*(.+)$/mi', $text, $match)) {
            return trim($match[1]);
        }

        foreach ($headerLines as $line) {
            if (preg_match('/(Ketua Program Studi[^|•]*|Dosen(?:\s+Tetap)?\s+Program Studi[^|•]*)/i', $line, $match)) {
                return trim($match[1]);
            }
        }

        foreach ($headerLines as $line) {
            if (preg_match('/\b(Developer|Engineer|Designer|Analyst|Manager|Consultant|Arsitek|Peneliti)\b/i', $line) && ! str_contains($line, '@')) {
                return trim($line);
            }
        }

        if (preg_match('/\b(Dosen(?:\s+[A-Z][a-zA-Z]+){0,3})(?:,|\s+di|\s*[-–]|\s+pada)?[^.]{0,120}?\bUniversitas\s+Siliwangi\b/iu', $text, $match)) {
            return trim($match[1], ' ,:-');
        }

        return null;
    }

    /**
     * @param  array<int, string>  $headerLines
     */
    private function extractHomebase(array $headerLines, string $text): ?string
    {
        if (preg_match('/Homebase\s*:\s*(.+)$/mi', $text, $match)) {
            return trim($match[1]);
        }

        if (str_contains(mb_strtolower($text), 'universitas siliwangi')) {
            return 'Fakultas Teknik • Universitas Siliwangi';
        }

        foreach ($headerLines as $line) {
            if (preg_match('/(Fakultas\s+[^|\n]+)/i', $line, $match)) {
                return trim($match[1]);
            }
        }

        return null;
    }

    private function inferKbk(string $text): ?string
    {
        $lower = mb_strtolower($text);

        $scores = [
            'keairan' => preg_match_all('/\b(sumber daya air|hidrolika|hidrologi|sungai|banjir|pantai|pesisir|sanitasi|air bersih|air limbah|drainase|irigasi|swmm|hec-ras|hec-hms)\b/i', $lower),
            'struktur' => preg_match_all('/\b(struktur|jembatan|beton|baja|gempa|seismic|retrofit|etabs|sap2000|bahan bangunan|konstruksi gedung)\b/i', $lower),
            'geoteknik' => preg_match_all('/\b(geoteknik|mekanika tanah|pondasi|fondasi|lereng|plaxis|timbunan|penahan tanah)\b/i', $lower),
            'transportasi' => preg_match_all('/\b(transportasi|jalan raya|perkerasan|aspal|lalu lintas|geometrik jalan|pelabuhan|bandara)\b/i', $lower),
            'manajemen' => preg_match_all('/\b(manajemen konstruksi|rab|estimasi biaya|supply chain|bim|cubicost|jadwal proyek|kontrak konstruksi)\b/i', $lower),
        ];

        arsort($scores);
        $topKey = array_key_first($scores);

        return ($topKey !== null && $scores[$topKey] > 0) ? $topKey : null;
    }

    /**
     * @return array<int, array{platform: string, label: string, nilai: string, url: ?string}>
     */
    private function extractResearchLinks(string $text): array
    {
        $links = [];

        if (preg_match('/(?:orcid\.org\/|ORCID(?:\s*iD)?\s*[:\-]?\s*)(\d{4}-\d{4}-\d{4}-[\dX]{4})/i', $text, $m)) {
            $id = strtoupper($m[1]);
            $links[] = ['platform' => 'orcid', 'label' => 'ORCID ID', 'nilai' => $id, 'url' => 'https://orcid.org/'.$id];
        }

        if (preg_match('/SINTA(?:\s*ID)?\s*[:\-]?\s*(\d{5,9})/i', $text, $m)) {
            $id = $m[1];
            $links[] = ['platform' => 'sinta', 'label' => 'SINTA ID', 'nilai' => $id, 'url' => 'https://sinta.kemdikbud.go.id/authors/profile/'.$id];
        }

        if (preg_match('/https?:\/\/scholar\.google\.[^\s)]+/i', $text, $m)) {
            $url = rtrim($m[0], '.,)');
            parse_str((string) parse_url($url, PHP_URL_QUERY), $q);
            $links[] = ['platform' => 'scholar', 'label' => 'Google Scholar', 'nilai' => $q['user'] ?? 'Profil Scholar', 'url' => $url];
        } elseif (preg_match('/Google\s+Scholar\s*[:\-]?\s*([A-Za-z0-9_-]{8,20})/i', $text, $m)) {
            $id = $m[1];
            $links[] = ['platform' => 'scholar', 'label' => 'Google Scholar', 'nilai' => $id, 'url' => 'https://scholar.google.com/citations?user='.$id];
        }

        if (preg_match('/Scopus(?:\s*ID)?\s*[:\-]?\s*(\d{8,14})/i', $text, $m)) {
            $id = $m[1];
            $links[] = ['platform' => 'scopus', 'label' => 'Scopus ID', 'nilai' => $id, 'url' => 'https://www.scopus.com/authid/detail.uri?authorId='.$id];
        }

        if (preg_match('/https?:\/\/(?:www\.)?researchgate\.net\/profile\/[^\s)]+/i', $text, $m)) {
            $url = rtrim($m[0], '.,)');
            $links[] = ['platform' => 'researchgate', 'label' => 'ResearchGate', 'nilai' => basename($url), 'url' => $url];
        }

        if (preg_match('/https?:\/\/(?:[a-z]+\.)?linkedin\.com\/in\/[^\s)]+/i', $text, $m)) {
            $url = rtrim($m[0], '.,)');
            $links[] = ['platform' => 'linkedin', 'label' => 'LinkedIn', 'nilai' => basename($url), 'url' => $url];
        }

        return $links;
    }

    /**
     * @param  array<int, string>  $lines
     */
    private function extractBiography(array $lines): ?string
    {
        $cleaned = array_values(array_filter(array_map(
            fn (string $l): string => $this->stripBullet($l),
            $lines,
        )));

        if ($cleaned === []) {
            return null;
        }

        // Gabungkan baris yang terpotong margin PDF ke dalam satu paragraf utuh, pecah hanya pada kalimat penuh + baris baru yang panjang.
        $paragraphs = [];
        $current = '';
        foreach ($cleaned as $line) {
            if ($current === '') {
                $current = $line;

                continue;
            }

            if (preg_match('/[.!?]$/u', $current) && mb_strlen($current) > 220) {
                $paragraphs[] = $current;
                $current = $line;
            } else {
                $current .= ' '.$line;
            }
        }

        if ($current !== '') {
            $paragraphs[] = $current;
        }

        return implode("\n\n", $paragraphs);
    }

    /**
     * @param  array<int, string>  $lines
     * @return array<int, string>
     */
    private function extractFocusTags(array $lines): array
    {
        $tags = [];
        foreach ($lines as $line) {
            $clean = $this->stripBullet($line);
            if ($clean === '') {
                continue;
            }

            if (str_contains($clean, '•')) {
                foreach (explode('•', $clean) as $part) {
                    $part = trim($part);
                    if ($part !== '') {
                        $tags[] = $part;
                    }
                }

                continue;
            }

            if (str_contains($clean, ',') && mb_strlen($clean) > 40) {
                foreach (explode(',', $clean) as $part) {
                    $part = trim($part);
                    if ($part !== '') {
                        $tags[] = $part;
                    }
                }
            } else {
                $tags[] = $clean;
            }
        }

        return array_values(array_unique($tags));
    }

    /**
     * @param  array<int, string>  $lines
     * @return array<int, array<string, mixed>>
     */
    private function extractSoftwareGroups(array $lines): array
    {
        $items = $this->extractFocusTags($lines);
        if ($items === []) {
            return [];
        }

        return [[
            'kategori' => 'Engineering Software',
            'judul' => 'Perangkat Lunak & Kompetensi Teknis',
            'warna' => 'blue',
            'items' => $items,
        ]];
    }

    /**
     * Memisahkan blok tabel 2-kolom (pendidikan di kiri, keahlian berpoin • di kanan).
     *
     * @param  array<int, string>  $lines
     * @return array{0: array<int, string>, 1: array<int, string>}
     */
    private function splitCombinedEducationAndFocus(array $lines): array
    {
        $eduLines = [];
        $focusTags = [];

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || preg_match('/^(?:riwayat pendidikan\s+bidang keahlian.*|education\s+research interests?)$/iu', $trimmed)) {
                continue;
            }

            if (str_contains($trimmed, '•')) {
                [$left, $right] = array_pad(explode('•', $trimmed, 2), 2, '');
                $left = trim($left);
                $right = trim($right);
                if ($left !== '') {
                    $eduLines[] = $left;
                }
                if ($right !== '') {
                    foreach (explode('•', $right) as $tag) {
                        $tag = trim($tag);
                        if ($tag !== '') {
                            $focusTags[] = $tag;
                        }
                    }
                }

                continue;
            }

            $eduLines[] = $trimmed;
        }

        return [$eduLines, $focusTags];
    }

    /**
     * @param  array<int, string>  $lines
     * @return array<int, array{jenjang: string, periode: ?string, institusi: string, prodi: ?string, predikat: ?string}>
     */
    private function extractEducation(array $lines): array
    {
        $items = [];
        foreach ($this->joinEducationEntries($lines) as $line) {
            $clean = $this->stripBullet($line);
            if ($clean === '') {
                continue;
            }

            $isDetailLine = preg_match('/^(?:Keterangan|Program\s+Keahlian|Jurusan|Konsentrasi|Fakultas|IPK|Predikat)\s*:/i', $clean)
                || ($items !== [] && ! preg_match('/\b(19\d{2}|20\d{2}|Doktor|Ph\.?D|Magister|Master|Sarjana|S-?[123]|Profesi|Universitas|Institut|Politeknik|University|SMKN?|SMAN?|SMPN?|SDN?|MI|MTs|MA)\b/iu', $clean));

            if ($isDetailLine && $items !== []) {
                $lastIdx = count($items) - 1;
                if (preg_match('/^Keterangan\s*:\s*(.+)$/i', $clean, $km)) {
                    $items[$lastIdx]['predikat'] = trim($km[1]);
                } elseif (preg_match('/^(?:Program\s+Keahlian|Jurusan|Konsentrasi)\s*:\s*(.*)$/i', $clean, $pm)) {
                    $val = trim($pm[1]);
                    $items[$lastIdx]['prodi'] = $val !== '' ? $val : null;
                } else {
                    $items[$lastIdx]['prodi'] = trim(implode(' ', array_filter([$items[$lastIdx]['prodi'], $clean])));
                }

                continue;
            }

            if ($items !== [] && ! preg_match('/^(?:Doktor|Ph\.?D|Magister|Master|Sarjana|S-?[123]|Profesi)\b/iu', $clean) && preg_match('/^(?:Universitas|Institut|Politeknik)\b|\bUniversity\b/iu', $clean)) {
                $lastIdx = count($items) - 1;
                if ($items[$lastIdx]['prodi'] === null && ! preg_match('/\b(Universitas|Institut|Politeknik|University|SMKN?|SMAN?|SMPN?|SDN?)\b/iu', (string) $items[$lastIdx]['institusi'])) {
                    $items[$lastIdx]['prodi'] = $items[$lastIdx]['institusi'];
                    $items[$lastIdx]['institusi'] = $clean;

                    continue;
                }
            }

            $periode = null;
            if (preg_match('/^((?:19|20)\d{2}(?:\s*[–—-]\s*(?:(?:19|20)\d{2}|Sekarang|Present))?)\s*(?::|[–—-])\s*(.+)$/ui', $clean, $m)) {
                $periode = trim($m[1]);
                $clean = trim($m[2]);
            } elseif (preg_match('/\((?:Lulus\s*)?(\d{4}(?:\s*[–\-]\s*(?:\d{4}|Sekarang|Present))?)\)\s*$/ui', $clean, $m)) {
                $periode = trim($m[1]);
                $clean = trim(substr($clean, 0, -strlen($m[0])));
            } elseif (preg_match('/\s+((?:19|20)\d{2}(?:\s*[–\-]\s*(?:(?:19|20)\d{2}|Sekarang|Present))?)\s*$/ui', $clean, $m)) {
                $periode = trim($m[1]);
                $clean = trim(substr($clean, 0, -strlen($m[0])));
            } elseif (preg_match('/\b(19\d{2}|20\d{2}(?:\s*[–\-]\s*(?:20\d{2}|Sekarang|Present))?)\b/u', $clean, $m)) {
                $periode = trim($m[1]);
            }

            $jenjang = 'Pendidikan';
            $prodi = null;
            $institusi = '';

            if (preg_match('/^(?:Program\s+)?(Doktor(?:al)?(?:\s*\([^)]+\))?|Ph\.?D\.?)\b/iu', $clean)) {
                $jenjang = 'Doktor (S3)';
            } elseif (preg_match('/^(?:Program\s+)?(Magister(?:\s*\([^)]+\))?|Master)\b/iu', $clean)) {
                $jenjang = 'Magister (S2)';
            } elseif (preg_match('/^(?:Program\s+)?(Sarjana(?:\s*\([^)]+\))?)\b/iu', $clean)) {
                $jenjang = 'Sarjana (S1)';
            }

            if (preg_match('/\s+[–—-]\s+/u', $clean) && ! str_contains($clean, 'Prog. Studi')) {
                $parts = preg_split('/\s+[–—-]\s+/u', $clean, 2) ?: [$clean];
                $left = trim($parts[0]);
                $institusi = trim($parts[1] ?? '');

                if (preg_match('/^(Doktor(?:al)?\s*\([^)]+\)|Ph\.D\.|Magister\s*\([^)]+\)|Master[^–-]*|Sarjana\s*\([^)]+\)|S-?[123]|Profesi)\s*(.*)$/iu', $left, $jm)) {
                    $jenjang = trim($jm[1]);
                    $prodi = trim($jm[2], ' ,:-') ?: null;
                } elseif (preg_match('/\b(SMKN?|SMAN?|MA)\b/i', $clean)) {
                    $jenjang = 'SMK / SMA';
                } elseif (preg_match('/\b(SMPN?|MTs)\b/i', $clean)) {
                    $jenjang = 'SMP';
                } elseif (preg_match('/\b(SDN?|MI)\b/i', $clean)) {
                    $jenjang = 'Sekolah Dasar';
                }

                if ($institusi === '' && preg_match('/((?:Universitas|Institut|Politeknik|University|SMKN?|SMAN?|SMPN?|SDN?)[^,;]+)/iu', $clean, $im)) {
                    $institusi = trim($im[1]);
                }

                $items[] = [
                    'jenjang' => $jenjang,
                    'periode' => $periode,
                    'institusi' => $institusi !== '' ? $institusi : $left,
                    'prodi' => $prodi !== $institusi ? $prodi : null,
                    'predikat' => null,
                ];

                continue;
            }

            if ($jenjang === 'Pendidikan') {
                if (preg_match('/^(S-?[123]|Profesi)\s+([^,;]+)/iu', $clean, $jm)) {
                    $jenjang = trim($jm[1]);
                    $prodi = trim($jm[2], ' ,:-') ?: null;
                } elseif (! preg_match('/\b(Magister|Master|Doktor|S-?[23]|Ph\.?D|SMK|SMA|SMP|SD)\b/i', $clean) && preg_match('/\b(Fakultas|Jurusan|Program\s+Studi)\b/i', $clean)) {
                    $jenjang = 'Sarjana (S1)';
                }
            }

            if (preg_match('/\b((?:Universitas|Institut|Politeknik)\s+[^,;]+|[^,;]+\bUniversity)\b/iu', $clean, $im)) {
                $institusi = trim($im[1], ' .,');
            }
            if ($prodi === null && preg_match('/(?:Prog(?:ram)?\.?\s*Studi|Jurusan|Konsentrasi)\s+([^,;]+)/iu', $clean, $pm)) {
                $prodi = trim($pm[1], ' .,');
            }

            $items[] = [
                'jenjang' => $jenjang,
                'periode' => $periode,
                'institusi' => $institusi !== '' ? $institusi : trim($clean, ' .,'),
                'prodi' => $prodi !== $institusi ? $prodi : null,
                'predikat' => null,
            ];
        }

        return $items;
    }

    /**
     * @param  array<int, string>  $lines
     * @return array<int, string>
     */
    private function joinEducationEntries(array $lines): array
    {
        $entries = [];
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '') {
                continue;
            }

            $clean = $this->stripBullet($trimmed);
            $startsBullet = preg_match('/^(?:[\x{2022}\x{25AA}\x{25AB}\x{25CF}\x{25CB}\x{25A0}\-\*]|\d+\.)\s+/u', $trimmed) === 1;
            $startsDetail = preg_match('/^(?:Keterangan|Program\s+Keahlian|Jurusan|Konsentrasi|Fakultas|IPK|Predikat)\s*:/i', $clean) === 1;
            $startsNewEdu = preg_match('/^(?:Doktor(?:al)?|Ph\.?D|Magister|Master|Sarjana|S-?[123]|Profesi|Universitas|Institut|Politeknik|SMKN?|SMAN?|SMPN?|SDN?|(?:19|20)\d{2}\b)/iu', $clean) === 1;

            $last = $entries !== [] ? $entries[count($entries) - 1] : '';
            $lastHasTrailingYear = $last !== '' && preg_match('/(?:\([^)]*\d{4}[^)]*\)|\b(?:19|20)\d{2}(?:\s*[–-]\s*(?:\d{4}|Sekarang|Present))?)\.?$/ui', $last) === 1;

            if ($entries === [] || $startsBullet || $startsDetail || $startsNewEdu || $lastHasTrailingYear) {
                $entries[] = $trimmed;

                continue;
            }

            $entries[count($entries) - 1] = $last.(str_ends_with($last, '-') ? '' : ' ').$trimmed;
        }

        return $entries;
    }

    /**
     * @param  array<int, string>  $lines
     * @return array<int, array<string, ?string>>
     */
    private function extractExperience(array $lines): array
    {
        $items = [];
        foreach ($this->joinExperienceEntries($lines) as $line) {
            $hadBullet = preg_match('/^(?:[\x{2022}\x{25AA}\x{25AB}\x{25CF}\x{25CB}\x{25A0}\-\*]|\d+\.)\s+/u', trim($line)) === 1;
            $clean = $this->stripBullet($line);
            if ($clean === '') {
                continue;
            }

            $lastDesc = $items !== [] ? ($items[count($items) - 1]['deskripsi'] ?? null) : null;
            $isNarrativeLine = $items !== [] && ! $hadBullet && (
                preg_match('/^(?:Membuat|Mengembangkan|Bertanggung|Mendesain|Merancang|Mengelola|Menyusun|Melakukan|Menganalisis|Bekerja|Mengawasi|Membantu)\b/i', $clean)
                || preg_match('/^[a-z]/u', $clean)
                || ($lastDesc !== null && ! preg_match('/[.!?]$/u', $lastDesc) && preg_match('/^[0-9]/u', $clean))
                || ($lastDesc !== null && preg_match('/\b(?:dan|atau|serta|berbasis|menggunakan|untuk|dalam|pada|dengan|yang|di|ke|dari)$/iu', $lastDesc))
                || str_ends_with($clean, '.')
                || mb_strlen($clean) > 75
            );

            if ($isNarrativeLine) {
                $lastIdx = count($items) - 1;
                $items[$lastIdx]['deskripsi'] = trim(implode(' ', array_filter([$items[$lastIdx]['deskripsi'], $clean])));

                continue;
            }

            $periode = null;
            if (preg_match('/^((?:19|20)\d{2}(?:\s*[–—-]\s*(?:(?:19|20)\d{2}|Sekarang|Present))?)\s*(?::|[–—-])\s*(.+)$/ui', $clean, $m)) {
                $periode = trim($m[1]);
                $clean = trim($m[2]);
            } elseif (preg_match('/\(([^()]*\d{4}[^()]*)\)\s*$/u', $clean, $m)) {
                $periode = trim($m[1]);
                $clean = trim(substr($clean, 0, -strlen($m[0])));
            }

            $jabatan = '';
            $instansi = '';
            $lokasi = null;
            $deskripsi = null;

            $cleanBody = trim($clean, ' .');
            if (preg_match('/\s+[–—-]\s+/u', $cleanBody)) {
                $parts = preg_split('/\s+[–—-]\s+/u', $cleanBody, 2) ?: [$cleanBody];
                $jabatan = trim($parts[0]);
                $instansi = trim($parts[1] ?? '');
            } elseif (preg_match('/^(.+?)\s+di\s+(.+)$/iu', $cleanBody, $dm)) {
                $jabatan = trim($dm[1], ' ,');
                $segments = array_values(array_filter(array_map('trim', explode(',', trim($dm[2])))));
                $instansi = $segments[0] ?? '';
                if (count($segments) >= 3) {
                    $lastSeg = $segments[count($segments) - 1];
                    $prevSeg = $segments[count($segments) - 2];
                    if (preg_match('/\b(Jawa|Sumatra|Sumatera|Kalimantan|Sulawesi|Papua|Bali|Indonesia|Banten)\b/i', $lastSeg)) {
                        $lokasi = $prevSeg.', '.$lastSeg;
                        $middle = array_slice($segments, 1, -2);
                    } else {
                        $lokasi = $lastSeg;
                        $middle = array_slice($segments, 1, -1);
                    }
                    $deskripsi = $middle !== [] ? implode(', ', $middle) : null;
                } elseif (count($segments) === 2) {
                    $lokasi = $segments[1];
                }
            } elseif (preg_match('/^(.+?)(?:,\s*|\s+)((?:PT\.?|CV\.?|Universitas|Institut|Politeknik|Kementerian)\s*[^,]+)(?:,\s*(.+))?$/iu', $cleanBody, $om)) {
                $jabatan = trim($om[1], ' ,');
                $instansi = trim($om[2], ' ,.');
                $tail = trim((string) ($om[3] ?? ''), ' .');
                if (preg_match('/\b(Jurusan|Fakultas|Departemen|Program Studi|Unit|Bagian|Divisi)\b/i', $jabatan) && str_contains($jabatan, ',')) {
                    $commaSplit = explode(',', $jabatan, 2);
                    $jabatan = trim($commaSplit[0]);
                    $instansi = trim($commaSplit[1].', '.$instansi, ' ,');
                }
                if ($tail !== '') {
                    $lokasi = $tail;
                }
            } else {
                $jabatan = $cleanBody;
            }

            $tag = match (true) {
                preg_match('/\b(dosen|akademik|pengajar|asisten|rektorat|spi|satuan pengawas)\b/i', $jabatan.' '.$instansi) === 1 => 'Akademisi',
                preg_match('/\b(pelaksana|proyek|kontraktor|konstruksi|site)\b/i', $jabatan) === 1 => 'Konstruksi',
                preg_match('/\b(engineer|konsultan|pt\.|cv\.)\b/i', $jabatan.' '.$instansi) === 1 => 'Industri / Konsultan',
                default => 'Pengalaman / Proyek',
            };

            $items[] = [
                'tag' => $tag,
                'jabatan' => $jabatan,
                'instansi' => $instansi !== '' ? $instansi : 'Mandiri / Tim',
                'periode' => $periode,
                'lokasi' => $lokasi,
                'deskripsi' => $deskripsi,
            ];
        }

        return $items;
    }

    /**
     * @param  array<int, string>  $lines
     * @return array<int, string>
     */
    private function joinExperienceEntries(array $lines): array
    {
        $entries = [];
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '') {
                continue;
            }

            $clean = $this->stripBullet($trimmed);
            $startsBullet = preg_match('/^(?:[\x{2022}\x{25AA}\x{25AB}\x{25CF}\x{25CB}\x{25A0}\-\*]|\d+\.)\s+/u', $trimmed) === 1;
            $startsNarrative = preg_match('/^(?:Membuat|Mengembangkan|Bertanggung|Mendesain|Merancang|Mengelola|Menyusun|Melakukan|Menganalisis|Bekerja|Mengawasi|Membantu)\b/i', $clean) === 1;
            $last = $entries !== [] ? $entries[count($entries) - 1] : '';
            $lastClosed = $last !== '' && (str_ends_with($last, '.') || preg_match('/\([^)]*\d{4}[^)]*\)\s*$/u', $last) === 1);

            if ($entries !== [] && ! $startsBullet && ! $startsNarrative && ! $lastClosed && preg_match('/^(?:[\x{2022}\x{25AA}\x{25AB}\x{25CF}\x{25CB}\x{25A0}\-\*]|\d+\.)\s+/u', $last) === 1) {
                $entries[count($entries) - 1] = $last.(str_ends_with($last, '-') ? '' : ' ').$trimmed;

                continue;
            }

            $entries[] = $trimmed;
        }

        return $entries;
    }

    /**
     * @param  array<int, string>  $lines
     * @return array<int, array<string, ?string>>
     */
    private function extractAwards(array $lines): array
    {
        $items = [];
        foreach ($lines as $line) {
            $clean = $this->stripBullet($line);
            if ($clean === '') {
                continue;
            }

            $meta = '';
            if (preg_match('/\(([^()]*\d{4}[^()]*)\)\s*$/u', $clean, $m)) {
                $meta = trim($m[1]);
                $clean = trim(substr($clean, 0, -strlen($m[0])));
            }

            $parts = preg_split('/\s+[–—-]\s+/u', $clean, 2) ?: [$clean];
            $judul = trim($parts[0]);
            $pemberi = trim($parts[1] ?? '');

            $items[] = [
                'meta' => trim(implode(' • ', array_filter([$meta, $pemberi]))),
                'judul' => $judul,
                'deskripsi' => null,
            ];
        }

        return $items;
    }

    /**
     * @param  array<int, string>  $lines
     * @return array<int, array<string, ?string>>
     */
    private function extractTrainings(array $lines, bool $isCertification = false): array
    {
        $items = [];
        foreach ($this->joinWrappedEntries($lines) as $line) {
            $clean = $this->stripBullet($line);
            if ($clean === '') {
                continue;
            }

            $tahun = null;
            if (preg_match('/^((?:19|20)\d{2}(?:\s*[–—-]\s*(?:(?:19|20)\d{2}|Sekarang|Present))?)\s*(?::|[–—-])\s*(.+)$/ui', $clean, $m)) {
                $tahun = trim($m[1]);
                $clean = trim($m[2]);
            } elseif (preg_match('/\((\d{4})\)\s*$/u', $clean, $m)) {
                $tahun = $m[1];
                $clean = trim(substr($clean, 0, -strlen($m[0])));
            } elseif (preg_match('/\b(20\d{2}|19\d{2})\b/', $clean, $m)) {
                $tahun = $m[1];
            }

            $parts = preg_split('/\s+[–—-]\s+/u', trim($clean, ' .'), 2) ?: [trim($clean, ' .')];
            $penyelenggara = isset($parts[1]) ? trim($parts[1], ' .') : ($isCertification ? 'Sertifikasi' : 'Pelatihan');

            $items[] = [
                'nama' => trim($parts[0], ' .'),
                'penyelenggara' => $penyelenggara,
                'tahun' => $tahun,
            ];
        }

        return $items;
    }

    /**
     * @param  array<int, string>  $lines
     * @return array<int, array{semester: string, mata_kuliah: array<int, string>}>
     */
    private function extractTeaching(array $lines): array
    {
        if ($lines === []) {
            return [];
        }

        $joinedLines = [];
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '') {
                continue;
            }
            if ($joinedLines !== [] && (str_starts_with($trimmed, '&') || str_starts_with($trimmed, 'dan ') || preg_match('/^[a-z]/u', $trimmed))) {
                $joinedLines[count($joinedLines) - 1] .= ' ' . $trimmed;
            } else {
                $joinedLines[] = $trimmed;
            }
        }

        $grouped = [];
        $currentSemester = 'Mata Kuliah Diampu';

        foreach ($joinedLines as $line) {
            $clean = $this->stripBullet($line);
            if ($clean === '') {
                continue;
            }

            if (preg_match('/^(?:Semester\s+)?(\d{4}\/\d{4}[^:]*|Ganjil\s+\d{4}|Genap\s+\d{4}|Semester\s+\w+(?:\s+\d{4})?)\s*:?\s*(.*)$/i', $clean, $m)) {
                $currentSemester = trim($m[1]);
                $grouped[$currentSemester] ??= [];
                if (trim($m[2]) !== '') {
                    foreach (preg_split('/\s*[;,]\s*/', trim($m[2])) ?: [] as $mk) {
                        if ($mk !== '') {
                            $grouped[$currentSemester][] = $mk;
                        }
                    }
                }

                continue;
            }

            $grouped[$currentSemester] ??= [];
            if (str_contains($clean, '•')) {
                foreach (explode('•', $clean) as $mk) {
                    $mk = trim($mk);
                    if ($mk !== '') {
                        $grouped[$currentSemester][] = $mk;
                    }
                }
            } else {
                $grouped[$currentSemester][] = $clean;
            }
        }

        $result = [];
        foreach ($grouped as $semester => $courses) {
            $courses = array_values(array_unique(array_filter($courses)));
            if ($courses !== []) {
                $result[] = ['semester' => $semester, 'mata_kuliah' => $courses];
            }
        }

        return $result;
    }

    /**
     * @param  array<int, string>  $pubLines
     * @param  array<int, string>  $confLines
     * @param  array<int, string>  $pkmLines
     * @return array{
     *     0: array<int, array<string, ?string>>,
     *     1: array<int, array<string, ?string>>,
     *     2: array<int, array<string, ?string>>,
     *     3: array<int, array<string, ?string>>,
     * }
     */
    private function extractPublicationsAndOthers(array $pubLines, array $confLines, array $pkmLines): array
    {
        $publikasi = [];
        $konferensi = [];
        $pengabdian = [];
        $bookLines = [];
        $subMode = 'publikasi';

        $pubLines = $this->joinWrappedEntries($pubLines);
        $confLines = $this->joinWrappedEntries($confLines);
        $pkmLines = $this->joinWrappedEntries($pkmLines);

        foreach ($pubLines as $line) {
            $cleanBullet = $this->stripBullet($line);
            $lower = mb_strtolower($cleanBullet);
            if (preg_match('/^(prosiding|konferensi)/i', $lower) && mb_strlen($lower) <= 50) {
                $subMode = 'konferensi';

                continue;
            }
            if (preg_match('/^(karya buku|buku|book chapter)/i', $lower) && mb_strlen($lower) <= 50 && ! str_contains($lower, ':')) {
                $subMode = 'buku';

                continue;
            }
            if (preg_match('/^(jurnal|artikel)/i', $lower) && mb_strlen($lower) <= 50) {
                $subMode = 'publikasi';

                continue;
            }
            if (preg_match('/^pengabdian/i', $lower) && mb_strlen($lower) <= 50) {
                $subMode = 'pengabdian';

                continue;
            }

            if ($subMode === 'buku' || preg_match('/^(?:Buku Referensi|Reference Book|Book Chapter|Monograf|Buku Ajar|Karya Buku)\s*(?:\(\d{4}\))?\s*:/iu', $cleanBullet) === 1) {
                $bookLines[] = $line;

                continue;
            }
            if ($subMode === 'konferensi') {
                $confLines[] = $line;

                continue;
            }
            if ($subMode === 'pengabdian') {
                $pkmLines[] = $line;

                continue;
            }

            $parsed = $this->parseCitationLine($line);
            if ($parsed !== null) {
                if (preg_match('/^(?:prosiding|konferensi|international conference)/iu', (string) ($parsed['jenis'] ?? ''))) {
                    $konferensi[] = [
                        'acara' => $parsed['jurnal'] ?: ($parsed['jenis'] ?? 'Prosiding Konferensi'),
                        'tahun' => $parsed['tahun'],
                        'judul' => $parsed['judul'],
                        'penulis' => $parsed['penulis'],
                        'lokasi' => null,
                    ];

                    continue;
                }

                $publikasi[] = $parsed;
            }
        }

        foreach ($confLines as $line) {
            $parsed = $this->parseCitationLine($line, true);
            if ($parsed !== null) {
                $konferensi[] = [
                    'acara' => $parsed['jurnal'] ?: 'Konferensi Ilmiah',
                    'tahun' => $parsed['tahun'],
                    'judul' => $parsed['judul'],
                    'penulis' => $parsed['penulis'],
                    'lokasi' => null,
                ];
            }
        }

        foreach ($pkmLines as $line) {
            $clean = $this->stripBullet($line);
            if ($clean === '' || preg_match('/^(?:email\s*:|orcid\s*:|sinta(?:\s*id)?\s*:|lecturer\b|dosen(?:\s+tetap)?\s+program studi)/i', $clean)) {
                continue;
            }

            $tahun = null;
            if (preg_match('/^\(?(20\d{2}|19\d{2})\)?\s*:\s*(.+)$/u', $clean, $ym)) {
                $tahun = $ym[1];
                $clean = trim($ym[2]);
            } elseif (preg_match('/\(?(20\d{2}|19\d{2})\)?/', $clean, $m)) {
                $tahun = $m[1];
            }

            $pengabdian[] = [
                'tahun' => $tahun,
                'judul' => $clean,
                'keterangan' => null,
            ];
        }

        return [$publikasi, $konferensi, $pengabdian, $this->extractBooks($bookLines)];
    }

    /**
     * @param  array<int, string>  $lines
     * @return array<int, array<string, ?string>>
     */
    private function extractBooks(array $lines): array
    {
        $items = [];
        foreach ($this->joinWrappedEntries($lines) as $line) {
            $clean = $this->stripBullet($line);
            if ($clean === '' || mb_strlen($clean) < 6) {
                continue;
            }

            $isbn = null;
            if (preg_match('/\bISBN\s*[:\-]?\s*([0-9][0-9\-\s]{8,20}[0-9X])\b/i', $clean, $im)) {
                $isbn = preg_replace('/\s+/', '', trim($im[1]));
                $clean = trim((string) preg_replace('/[,.\s]*\bISBN\s*[:\-]?\s*[0-9][0-9\-\s]{8,20}[0-9X]\.?/i', '', $clean));
                $clean = trim((string) preg_replace('/\s*\(\s*\)\.?$/', '', $clean));
            }

            $label = 'Buku Referensi';
            $kategori = 'non-fiksi';
            if (preg_match('/^(Buku Referensi|Reference Book|Book Chapter|Monograf|Buku Ajar|Novel(?:\s+Fiksi)?)\s*(?:\((\d{4})\))?\s*:\s*(.+)$/iu', $clean, $lm)) {
                $rawLabel = trim($lm[1]);
                $label = strcasecmp($rawLabel, 'Reference Book') === 0 ? 'Buku Referensi' : $rawLabel;
                if (preg_match('/novel|fiksi/i', $label)) {
                    $kategori = 'fiksi';
                }
                $tahun = $lm[2] !== '' ? $lm[2] : null;
                $clean = trim($lm[3]);
            } else {
                $tahun = null;
            }

            if ($tahun === null && preg_match('/^((?:19|20)\d{2})\s*(?::|[–—-])\s*(.+)$/u', $clean, $ym)) {
                $tahun = $ym[1];
                $clean = trim($ym[2]);
            } elseif ($tahun === null && preg_match('/\b((?:19|20)\d{2})\b/', $clean, $ym)) {
                $tahun = $ym[1];
            }

            $penerbit = null;
            if (preg_match('/\s*\(([^()]*(?:Publishing|Penerbit|Press|Penulis Bersama|Co-author)[^()]*)\)?\s*\.?$/iu', $clean, $pm)) {
                $penerbit = trim($pm[1], ' ,)');
                $clean = trim(substr($clean, 0, -strlen($pm[0])));
            } elseif (preg_match('/\.\s+[A-Z][^.:]{2,35}:\s*([^.]+?)\.?\s*$/u', $clean, $pm)) {
                $penerbit = trim($pm[1]);
                $clean = trim(substr($clean, 0, -strlen($pm[0])));
            }

            $judul = trim($clean, " \t\n\r\0\x0B.,:");
            if ($judul === '') {
                continue;
            }

            $items[] = [
                'judul' => $judul,
                'penulis' => null,
                'tahun' => $tahun,
                'isbn' => $isbn,
                'penerbit' => $penerbit,
                'kategori' => $kategori,
                'label' => $label,
            ];
        }

        return $items;
    }

    /**
     * @param  array<int, array<string, ?string>>  $primary
     * @param  array<int, array<string, ?string>>  $secondary
     * @return array<int, array<string, ?string>>
     */
    private function mergeBooks(array $primary, array $secondary): array
    {
        $seen = [];
        $merged = [];
        foreach (array_merge($primary, $secondary) as $book) {
            $judul = trim((string) ($book['judul'] ?? ''));
            if ($judul === '') {
                continue;
            }
            $digits = preg_replace('/\D+/', '', (string) ($book['isbn'] ?? '')) ?: '';
            $key = $digits !== '' ? 'isbn:'.$digits : 'judul:'.mb_strtolower($judul);
            if (isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;
            $merged[] = $book;
        }

        return $merged;
    }

    /**
     * Menggabungkan baris lanjutan akibat batas margin PDF menjadi satu entri utuh.
     *
     * @param  array<int, string>  $lines
     * @return array<int, string>
     */
    private function joinWrappedEntries(array $lines): array
    {
        $entries = [];
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '') {
                continue;
            }

            $isSubHeading = preg_match('/^(?:prosiding|konferensi|karya buku|buku|book chapter|jurnal|artikel|pengabdian)$/iu', $this->stripBullet($trimmed)) === 1;
            $startsBullet = preg_match('/^(?:[\x{2022}\x{25AA}\x{25AB}\x{25CF}\x{25CB}\x{25A0}\-\*]|\d+\.)\s+/u', $trimmed) === 1;
            $startsLabeledEntry = preg_match('/^(?:\(?(?:19|20)\d{2}\)?\s*:|[^:()]{3,55}\(\d{4}\)\s*:|[A-Z][^()]{2,80}\(\d{4}(?:\/\d{4})?\)\.)/u', $this->stripBullet($trimmed)) === 1;

            if ($entries === [] || $isSubHeading || $startsBullet || $startsLabeledEntry) {
                $entries[] = $trimmed;

                continue;
            }

            $last = $entries[count($entries) - 1];
            $lastClean = $this->stripBullet($last);
            $lastWasSubHeading = preg_match('/^(?:prosiding|konferensi|karya buku|buku|book chapter|jurnal|artikel|pengabdian)$/iu', $lastClean) === 1;
            if ($lastWasSubHeading) {
                $entries[] = $trimmed;

                continue;
            }

            $entries[count($entries) - 1] = $last . (str_ends_with($last, '-') ? '' : ' ') . $trimmed;
        }

        return $entries;
    }

    /**
     * @return array<string, ?string>|null
     */
    private function parseCitationLine(string $line, bool $isConference = false): ?array
    {
        $clean = $this->stripBullet($line);
        if (mb_strlen($clean) < 12) {
            return null;
        }

        $doiUrl = null;
        $doiLabel = null;
        if (preg_match('/https?:\/\/(?:dx\.)?doi\.org\/([^\s),]+)/i', $clean, $dm)) {
            $doiLabel = rtrim($dm[1], '.');
            $doiUrl = 'https://doi.org/'.$doiLabel;
            $clean = trim(str_replace($dm[0], '', $clean));
        }

        $jenis = $isConference ? 'Prosiding Konferensi' : 'Publikasi Ilmiah';
        $tahun = null;
        $penulis = null;
        $rest = $clean;
        if (preg_match('/^([^:()]{3,55}?)\s*\((\d{4})\)\s*:\s*(.+)$/u', $clean, $lm)) {
            $jenis = trim($lm[1]);
            $tahun = $lm[2];
            $rest = trim($lm[3]);
        } elseif (preg_match('/^(.+?)\s*\((\d{4}(?:\/\d{4})?)\)\.\s*(.+)$/u', $clean, $cm)) {
            $penulis = trim($cm[1]);
            $tahun = substr($cm[2], 0, 4);
            $rest = trim($cm[3]);
        } elseif (preg_match('/\b(20\d{2}|19\d{2})\b/', $clean, $ym)) {
            $tahun = $ym[1];
        }

        $judul = $rest;
        $jurnal = null;
        if (preg_match('/^(.{10,}?(?<!\bDr)(?<!\bIr)(?<!\bMr)(?<!\bMs)(?<!\bSt)(?<!\bal)(?<!\bNo)(?<!\bCV)(?<!\bPT)(?<!\d)[.?])\s+([A-Z"\(].+)$/u', $rest, $rm)) {
            $judul = trim($rm[1], '. ');
            $jurnal = trim($rm[2], '. ');
        }

        return [
            'jenis' => $jenis,
            'tahun' => $tahun,
            'judul' => $judul,
            'penulis' => $penulis,
            'jurnal' => $jurnal,
            'volume' => null,
            'badge_label' => null,
            'doi_label' => $doiLabel,
            'doi_url' => $doiUrl,
        ];
    }

    private function stripBullet(string $line): string
    {
        return trim(preg_replace('/^(?:[\x{2022}\x{25AA}\x{25AB}\x{25CF}\x{25CB}\x{25A0}\-\*]+|\d+\.)\s*/u', '', trim($line)) ?? '');
    }

    /**
     * @param  array<string, mixed>  $fields
     * @return array<string, mixed>
     */
    private function normalizeFields(array $fields): array
    {
        $validKbk = array_keys(Dosen::kbkOptions());
        if (isset($fields['kbk']) && ! in_array($fields['kbk'], $validKbk, true)) {
            unset($fields['kbk']);
        }

        $repeaterKeys = [
            'tautan_riset',
            'pendidikan',
            'keahlian_grup',
            'pengalaman_kerja',
            'penghargaan',
            'pelatihan',
            'pengajaran',
            'publikasi',
            'konferensi',
            'pengabdian_list',
            'buku',
        ];

        foreach ($repeaterKeys as $key) {
            if (! isset($fields[$key]) || ! is_array($fields[$key])) {
                unset($fields[$key]);

                continue;
            }
            $fields[$key] = array_values(array_filter($fields[$key], fn (mixed $item): bool => is_array($item) && array_filter($item, fn (mixed $v): bool => filled($v)) !== []));
            if ($fields[$key] === []) {
                unset($fields[$key]);
            }
        }

        return array_filter($fields, fn (mixed $v): bool => filled($v) && $v !== []);
    }

    /**
     * Cocokkan atau buat record Buku otomatis dari hasil ekstraksi CV tanpa mewajibkan cover.
     *
     * @param  array<int, array<string, mixed>>  $extractedBooks
     * @param  array<int, mixed>  $existingSelectedIds
     * @return array<int, int>
     */
    public function syncExtractedBooks(array $extractedBooks, string $authorName, ?string $authorSlug = null, array $existingSelectedIds = []): array
    {
        $resolvedIds = array_values(array_filter(array_map('intval', $existingSelectedIds)));
        $existingCatalog = Buku::query()->get(['id', 'judul', 'isbn']);
        $penulisRoute = filled($authorSlug) ? 'dosen.'.$authorSlug : null;

        foreach ($extractedBooks as $book) {
            if (! is_array($book)) {
                continue;
            }

            $judul = trim((string) ($book['judul'] ?? ''));
            if ($judul === '') {
                continue;
            }

            $isbn = filled($book['isbn'] ?? null) ? trim((string) $book['isbn'], " \t\n\r\0\x0B.;") : null;
            $isbnDigits = $isbn !== null ? (preg_replace('/\D+/', '', $isbn) ?: '') : '';
            $tahun = isset($book['tahun']) && preg_match('/\d{4}/', (string) $book['tahun'], $ym) ? (int) $ym[0] : null;
            $kategori = Buku::normalizeKategori(is_string($book['kategori'] ?? null) ? $book['kategori'] : null);
            $label = trim((string) ($book['label'] ?? ''));
            if ($label === '') {
                $label = $kategori === 'fiksi' ? 'Novel Fiksi' : 'Buku Referensi';
            }

            $matched = $existingCatalog->first(function (Buku $existing) use ($isbnDigits, $judul): bool {
                $existingDigits = preg_replace('/\D+/', '', (string) ($existing->isbn ?? '')) ?: '';
                if (strlen($isbnDigits) >= 10 && $existingDigits === $isbnDigits) {
                    return true;
                }

                return mb_strtolower(trim($existing->judul)) === mb_strtolower($judul);
            });

            if (! $matched) {
                $matched = Buku::create([
                    'judul' => $judul,
                    'penulis' => trim((string) ($book['penulis'] ?? '')) ?: $authorName,
                    'penulis_route' => $penulisRoute,
                    'kategori' => $kategori,
                    'label' => $label,
                    'tahun' => $tahun,
                    'isbn' => $isbn,
                    'cover' => null,
                    'is_published' => true,
                ]);
                $existingCatalog->push($matched);
            }

            $resolvedIds[] = (int) $matched->getKey();
        }

        return array_values(array_unique($resolvedIds));
    }

    /**
     * @param  array<string, mixed>  $fields
     * @return array<int, string>
     */
    private function summarizeFilled(array $fields): array
    {
        $labels = [];
        if (filled($fields['nama'] ?? null) || filled($fields['email'] ?? null) || filled($fields['nidn'] ?? null)) {
            $labels[] = 'Identitas';
        }
        if (filled($fields['biografi'] ?? null)) {
            $labels[] = 'Biografi';
        }
        foreach ([
            'fokus_keahlian' => 'Fokus Keahlian',
            'keahlian_grup' => 'Perangkat Lunak',
            'pendidikan' => 'Pendidikan',
            'pengalaman_kerja' => 'Pengalaman Kerja',
            'penghargaan' => 'Penghargaan',
            'pelatihan' => 'Pelatihan',
            'pengajaran' => 'Pengajaran',
            'publikasi' => 'Publikasi',
            'konferensi' => 'Konferensi',
            'pengabdian_list' => 'Pengabdian',
            'buku' => 'Buku',
        ] as $key => $label) {
            $count = is_array($fields[$key] ?? null) ? count($fields[$key]) : 0;
            if ($count > 0) {
                $labels[] = "{$label} ({$count})";
            }
        }

        return $labels;
    }
}
