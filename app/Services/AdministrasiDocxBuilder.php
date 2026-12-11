<?php

namespace App\Services;

use RuntimeException;
use ZipArchive;

class AdministrasiDocxBuilder
{
    private const PAGE_WIDTH_TWIPS = 11906;

    private const PAGE_HEIGHT_TWIPS = 16838;

    private const MARGIN_TOP_TWIPS = 737;

    private const MARGIN_BOTTOM_TWIPS = 907;

    private const MARGIN_SIDE_TWIPS = 1077;

    private const CONTENT_WIDTH_TWIPS = 9752;

    /**
     * Bangun file Word (.docx) resmi UNSIL dari daftar halaman terstruktur.
     *
     * @param  list<array{blocks: list<array<string, mixed>>}>  $pages
     */
    public function build(array $pages, ?string $kopImagePath = null): string
    {
        $hasKop = $kopImagePath !== null && is_file($kopImagePath);
        $kopDimensions = $hasKop ? @getimagesize($kopImagePath) : false;
        if (! is_array($kopDimensions) || ($kopDimensions[0] ?? 0) <= 0 || ($kopDimensions[1] ?? 0) <= 0) {
            $hasKop = false;
        }

        $bodyXml = '';
        $totalPages = count($pages);
        foreach ($pages as $index => $page) {
            if ($index > 0) {
                $bodyXml .= '<w:p><w:r><w:br w:type="page"/></w:r></w:p>';
            }
            $blocks = is_array($page['blocks'] ?? null) ? $page['blocks'] : [];
            foreach ($blocks as $block) {
                if (! is_array($block)) {
                    continue;
                }
                $bodyXml .= $this->renderBlock($block, $hasKop ? $kopDimensions : null);
            }
        }

        if ($totalPages === 0) {
            $bodyXml = '<w:p/>';
        }

        $tempBase = tempnam(sys_get_temp_dir(), 'unsil_docx_');
        if ($tempBase === false) {
            throw new RuntimeException('Gagal membuat berkas sementara DOCX.');
        }

        $outputPath = $tempBase . '.docx';
        @unlink($tempBase);

        $zip = new ZipArchive();
        if ($zip->open($outputPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Gagal membuka arsip DOCX.');
        }

        $zip->addFromString('[Content_Types].xml', $this->contentTypesXml($hasKop));
        $zip->addFromString('_rels/.rels', $this->rootRelsXml());
        $zip->addFromString('word/_rels/document.xml.rels', $this->documentRelsXml($hasKop));
        $zip->addFromString('word/styles.xml', $this->stylesXml());
        $zip->addFromString('word/document.xml', $this->documentXml($bodyXml));

        if ($hasKop && $kopImagePath !== null) {
            $zip->addFile($kopImagePath, 'word/media/kop-surat-unsil.png');
        }

        $zip->close();

        return $outputPath;
    }

    /**
     * @param  array<string, mixed>  $block
     * @param  array<int, int|string>|null  $kopDimensions
     */
    private function renderBlock(array $block, ?array $kopDimensions): string
    {
        return match ((string) ($block['type'] ?? '')) {
            'kop' => $this->renderKopBlock($kopDimensions),
            'center_note' => $this->renderCenterNoteBlock((string) ($block['text'] ?? '')),
            'meta' => $this->renderMetaBlock($block),
            'recipient' => $this->renderRecipientBlock($block),
            'paragraph' => $this->renderParagraphBlock($block),
            'list' => $this->renderListBlock($block),
            'detail_table' => $this->renderDetailTableBlock($block),
            'signature' => $this->renderSignatureBlock($block),
            'catatan' => $this->renderCatatanBlock($block),
            default => '',
        };
    }

    /**
     * @param  array<int, int|string>|null  $kopDimensions
     */
    private function renderKopBlock(?array $kopDimensions): string
    {
        if (! is_array($kopDimensions)) {
            return '';
        }

        // 1 twip = 635 EMU; skala mengikuti lebar penuh area isi A4 (9752 twips)
        $widthEmu = self::CONTENT_WIDTH_TWIPS * 635;
        $heightEmu = (int) round($widthEmu * ((int) $kopDimensions[1] / (int) $kopDimensions[0]));

        return '<w:p><w:pPr><w:jc w:val="center"/><w:spacing w:before="0" w:after="120"/></w:pPr>'
            . '<w:r><w:drawing><wp:inline distT="0" distB="0" distL="0" distR="0">'
            . '<wp:extent cx="' . $widthEmu . '" cy="' . $heightEmu . '"/>'
            . '<wp:effectExtent l="0" t="0" r="0" b="0"/>'
            . '<wp:docPr id="1" name="Kop Surat UNSIL"/>'
            . '<wp:cNvGraphicFramePr><a:graphicFrameLocks noChangeAspect="1"/></wp:cNvGraphicFramePr>'
            . '<a:graphic><a:graphicData uri="http://schemas.openxmlformats.org/drawingml/2006/picture">'
            . '<pic:pic><pic:nvPicPr><pic:cNvPr id="1" name="kop-surat-unsil.png"/><pic:cNvPicPr/></pic:nvPicPr>'
            . '<pic:blipFill><a:blip r:embed="rId2"/><a:stretch><a:fillRect/></a:stretch></pic:blipFill>'
            . '<pic:spPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="' . $widthEmu . '" cy="' . $heightEmu . '"/></a:xfrm>'
            . '<a:prstGeom prst="rect"><a:avLst/></a:prstGeom></pic:spPr>'
            . '</pic:pic></a:graphicData></a:graphic></wp:inline></w:drawing></w:r></w:p>';
    }

    private function renderCenterNoteBlock(string $text): string
    {
        if (trim($text) === '') {
            return '';
        }

        return '<w:p><w:pPr><w:jc w:val="center"/><w:spacing w:before="0" w:after="120"/></w:pPr>'
            . $this->buildRun($text, false, false, false, 21, '333333')
            . '</w:p>';
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function renderMetaBlock(array $block): string
    {
        $rows = is_array($block['rows'] ?? null) ? $block['rows'] : [];
        $dateText = (string) ($block['date_text'] ?? '');
        if ($rows === []) {
            return '';
        }

        $widths = [950, 200, 5402, 3200];
        $rowsXml = '';
        foreach (array_values($rows) as $idx => $row) {
            if (! is_array($row)) {
                continue;
            }
            $label = (string) ($row['label'] ?? '');
            $value = (string) ($row['value'] ?? '');
            $dateCell = $idx === 0
                ? $this->buildTableCell($widths[3], $this->buildSimpleParagraph($dateText, 'right', 0, 20), true, 'restart')
                : $this->buildTableCell($widths[3], '<w:p><w:pPr><w:spacing w:before="0" w:after="0"/></w:pPr></w:p>', true, 'continue');

            $rowsXml .= '<w:tr>'
                . $this->buildTableCell($widths[0], $this->buildSimpleParagraph($label, 'left', 0, 20))
                . $this->buildTableCell($widths[1], $this->buildSimpleParagraph(':', 'left', 0, 20))
                . $this->buildTableCell($widths[2], $this->buildSimpleParagraph($value, 'left', 0, 20))
                . $dateCell
                . '</w:tr>';
        }

        return $this->wrapBorderlessTable($widths, $rowsXml, 0, 140);
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function renderRecipientBlock(array $block): string
    {
        $items = is_array($block['items'] ?? null) ? $block['items'] : [];
        $out = '';
        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }
            if (($item['kind'] ?? 'line') === 'list') {
                $listItems = is_array($item['items'] ?? null) ? $item['items'] : [];
                $out .= $this->renderNumberedLines($listItems, 520, 20, 20);
                continue;
            }
            $segments = $this->normalizeSegments($item);
            $out .= '<w:p><w:pPr><w:spacing w:before="0" w:after="20" w:line="276" w:lineRule="auto"/></w:pPr>'
                . $this->buildRunsFromSegments($segments)
                . '</w:p>';
        }

        return $out . '<w:p><w:pPr><w:spacing w:before="0" w:after="80"/></w:pPr></w:p>';
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function renderParagraphBlock(array $block): string
    {
        $segments = $this->normalizeSegments($block);
        if ($segments === []) {
            return '';
        }

        $align = (bool) ($block['justify'] ?? false) ? 'both' : 'left';

        return '<w:p><w:pPr><w:jc w:val="' . $align . '"/><w:spacing w:before="0" w:after="100" w:line="276" w:lineRule="auto"/></w:pPr>'
            . $this->buildRunsFromSegments($segments)
            . '</w:p>';
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function renderListBlock(array $block): string
    {
        $items = is_array($block['items'] ?? null) ? $block['items'] : [];

        return $this->renderNumberedLines($items, 640, 20, 100);
    }

    /**
     * @param  list<array<string, mixed>>  $items
     */
    private function renderNumberedLines(array $items, int $leftIndentTwips, int $betweenAfterTwips, int $finalAfterTwips): string
    {
        $total = count($items);
        if ($total === 0) {
            return '';
        }

        $xml = '';
        foreach (array_values($items) as $idx => $item) {
            if (! is_array($item)) {
                continue;
            }
            $after = ($idx === $total - 1) ? $finalAfterTwips : $betweenAfterTwips;
            $segments = $this->normalizeSegments($item);
            $xml .= '<w:p><w:pPr><w:ind w:left="' . $leftIndentTwips . '" w:hanging="260"/><w:spacing w:before="0" w:after="' . $after . '" w:line="276" w:lineRule="auto"/></w:pPr>'
                . $this->buildRun(($idx + 1) . '. ')
                . $this->buildRunsFromSegments($segments)
                . '</w:p>';
        }

        return $xml;
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function renderDetailTableBlock(array $block): string
    {
        $rows = is_array($block['rows'] ?? null) ? $block['rows'] : [];
        if ($rows === []) {
            return '';
        }

        $colCount = 3;
        foreach ($rows as $row) {
            if (is_array($row) && count($row) >= 4) {
                $colCount = 4;
                break;
            }
        }

        $indentTwips = 460;
        $widths = $colCount === 4
            ? [360, 2450, 200, 6282]
            : [1850, 200, 7242];

        $rowsXml = '';
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }
            $cellsXml = '';
            for ($c = 0; $c < $colCount; $c++) {
                $cell = $row[$c] ?? '';
                $segments = is_array($cell) ? $this->normalizeSegments($cell) : [['text' => (string) $cell]];
                $pXml = '<w:p><w:pPr><w:spacing w:before="0" w:after="20" w:line="270" w:lineRule="auto"/></w:pPr>'
                    . $this->buildRunsFromSegments($segments)
                    . '</w:p>';
                $cellsXml .= $this->buildTableCell($widths[$c], $pXml);
            }
            $rowsXml .= '<w:tr>' . $cellsXml . '</w:tr>';
        }

        return $this->wrapBorderlessTable($widths, $rowsXml, $indentTwips, 120);
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function renderSignatureBlock(array $block): string
    {
        $position = trim((string) ($block['position'] ?? 'Ketua Program Studi Teknik Sipil'));
        $signer = trim((string) ($block['signer'] ?? ''));
        $nip = trim((string) ($block['nip'] ?? ''));

        $widths = [5152, 4600];
        $rightContent = '<w:p><w:pPr><w:spacing w:before="160" w:after="0" w:line="270" w:lineRule="auto"/></w:pPr>'
            . $this->buildRun($position)
            . '</w:p>';

        // Jarak 24mm (1360 twips) sesuai standar ruang tanda tangan perusahaan pada .letter-page .sign-space
        $rightContent .= '<w:p><w:pPr><w:spacing w:before="1360" w:after="0" w:line="270" w:lineRule="auto"/></w:pPr>'
            . $this->buildRun($signer, true, false, true)
            . '</w:p>';

        if ($nip !== '') {
            $nipLine = str_starts_with(strtoupper($nip), 'NIP') ? $nip : 'NIP. ' . $nip;
            $rightContent .= '<w:p><w:pPr><w:spacing w:before="0" w:after="0" w:line="270" w:lineRule="auto"/></w:pPr>'
                . $this->buildRun($nipLine)
                . '</w:p>';
        }

        $rowXml = '<w:tr><w:trPr><w:cantSplit/></w:trPr>'
            . $this->buildTableCell($widths[0], '<w:p><w:pPr><w:spacing w:before="0" w:after="0"/></w:pPr></w:p>')
            . $this->buildTableCell($widths[1], $rightContent)
            . '</w:tr>';

        return $this->wrapBorderlessTable($widths, $rowXml, 0, 140);
    }

    /**
     * @param  array<string, mixed>  $block
     */
    private function renderCatatanBlock(array $block): string
    {
        $rows = is_array($block['rows'] ?? null) ? $block['rows'] : [];
        $extra = is_array($block['extra'] ?? null) ? $block['extra'] : [];

        $xml = '<w:p><w:pPr><w:spacing w:before="140" w:after="40"/></w:pPr>'
            . $this->buildRun('CATATAN:', true, true, true, 20)
            . '</w:p>';

        if ($rows !== []) {
            $widths = [200, 1180, 180, 820, 7372];
            $rowsXml = '';
            foreach ($rows as $row) {
                if (! is_array($row)) {
                    continue;
                }
                $cellsXml = '';
                for ($c = 0; $c < 5; $c++) {
                    $cellsXml .= $this->buildTableCell(
                        $widths[$c],
                        $this->buildSimpleParagraph((string) ($row[$c] ?? ''), 'left', 0, 10, 20)
                    );
                }
                $rowsXml .= '<w:tr>' . $cellsXml . '</w:tr>';
            }
            $xml .= $this->wrapBorderlessTable($widths, $rowsXml, 0, 60);
        }

        foreach ($extra as $line) {
            $lineStr = trim((string) $line);
            if ($lineStr === '') {
                continue;
            }
            $xml .= '<w:p><w:pPr><w:spacing w:before="40" w:after="40"/></w:pPr>'
                . $this->buildRun($lineStr, false, false, false, 20)
                . '</w:p>';
        }

        return $xml;
    }

    /**
     * @param  array<string, mixed>  $item
     * @return list<array{text: string, bold?: bool, italic?: bool, underline?: bool}>
     */
    private function normalizeSegments(array $item): array
    {
        if (is_array($item['segments'] ?? null) && $item['segments'] !== []) {
            $clean = [];
            foreach ($item['segments'] as $seg) {
                if (! is_array($seg)) {
                    continue;
                }
                $text = (string) ($seg['text'] ?? '');
                if ($text === '') {
                    continue;
                }
                $clean[] = [
                    'text' => $text,
                    'bold' => (bool) ($seg['bold'] ?? false),
                    'italic' => (bool) ($seg['italic'] ?? false),
                    'underline' => (bool) ($seg['underline'] ?? false),
                ];
            }
            if ($clean !== []) {
                return $clean;
            }
        }

        $text = (string) ($item['text'] ?? '');

        return $text !== '' ? [['text' => $text]] : [];
    }

    /**
     * @param  list<array{text: string, bold?: bool, italic?: bool, underline?: bool}>  $segments
     */
    private function buildRunsFromSegments(array $segments, int $sizeHalfPt = 23): string
    {
        $xml = '';
        foreach ($segments as $seg) {
            $xml .= $this->buildRun(
                $seg['text'],
                (bool) ($seg['bold'] ?? false),
                (bool) ($seg['italic'] ?? false),
                (bool) ($seg['underline'] ?? false),
                $sizeHalfPt
            );
        }

        return $xml;
    }

    private function buildRun(
        string $text,
        bool $bold = false,
        bool $italic = false,
        bool $underline = false,
        int $sizeHalfPt = 23,
        string $color = '111111'
    ): string {
        $rPr = '<w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman" w:cs="Times New Roman"/>'
            . '<w:color w:val="' . $color . '"/>'
            . '<w:sz w:val="' . $sizeHalfPt . '"/><w:szCs w:val="' . $sizeHalfPt . '"/>';

        if ($bold) {
            $rPr .= '<w:b/>';
        }
        if ($italic) {
            $rPr .= '<w:i/>';
        }
        if ($underline) {
            $rPr .= '<w:u w:val="single"/>';
        }

        $parts = preg_split('/\r\n|\r|\n/', $text) ?: [''];
        $inner = '';
        foreach ($parts as $idx => $part) {
            if ($idx > 0) {
                $inner .= '<w:br/>';
            }
            $inner .= '<w:t xml:space="preserve">' . $this->escapeXml($part) . '</w:t>';
        }

        return '<w:r><w:rPr>' . $rPr . '</w:rPr>' . $inner . '</w:r>';
    }

    private function buildSimpleParagraph(
        string $text,
        string $align = 'left',
        int $before = 0,
        int $after = 0,
        int $sizeHalfPt = 23
    ): string {
        return '<w:p><w:pPr><w:jc w:val="' . $align . '"/><w:spacing w:before="' . $before . '" w:after="' . $after . '" w:line="270" w:lineRule="auto"/></w:pPr>'
            . $this->buildRun($text, false, false, false, $sizeHalfPt)
            . '</w:p>';
    }

    private function buildTableCell(int $widthTwips, string $innerXml, bool $hasVMerge = false, string $vMergeVal = ''): string
    {
        $tcPr = '<w:tcW w:w="' . $widthTwips . '" w:type="dxa"/>'
            . '<w:vAlign w:val="top"/>';
        if ($hasVMerge) {
            $tcPr .= $vMergeVal === 'restart' ? '<w:vMerge w:val="restart"/>' : '<w:vMerge/>';
        }

        return '<w:tc><w:tcPr>' . $tcPr . '</w:tcPr>' . $innerXml . '</w:tc>';
    }

    /**
     * @param  list<int>  $widths
     */
    private function wrapBorderlessTable(array $widths, string $rowsXml, int $indentTwips = 0, int $spacerAfterTwips = 0): string
    {
        $totalWidth = array_sum($widths);
        $grid = implode('', array_map(static fn (int $w): string => '<w:gridCol w:w="' . $w . '"/>', $widths));
        $tblInd = $indentTwips > 0 ? '<w:tblInd w:w="' . $indentTwips . '" w:type="dxa"/>' : '';

        $tbl = '<w:tbl><w:tblPr>'
            . '<w:tblW w:w="' . $totalWidth . '" w:type="dxa"/>'
            . $tblInd
            . '<w:tblLayout w:type="fixed"/>'
            . '<w:tblBorders>'
            . '<w:top w:val="none" w:sz="0" w:space="0" w:color="auto"/>'
            . '<w:left w:val="none" w:sz="0" w:space="0" w:color="auto"/>'
            . '<w:bottom w:val="none" w:sz="0" w:space="0" w:color="auto"/>'
            . '<w:right w:val="none" w:sz="0" w:space="0" w:color="auto"/>'
            . '<w:insideH w:val="none" w:sz="0" w:space="0" w:color="auto"/>'
            . '<w:insideV w:val="none" w:sz="0" w:space="0" w:color="auto"/>'
            . '</w:tblBorders>'
            . '<w:tblCellMar><w:top w:w="10" w:type="dxa"/><w:left w:w="0" w:type="dxa"/><w:bottom w:w="10" w:type="dxa"/><w:right w:w="40" w:type="dxa"/></w:tblCellMar>'
            . '</w:tblPr><w:tblGrid>' . $grid . '</w:tblGrid>' . $rowsXml . '</w:tbl>';

        if ($spacerAfterTwips > 0) {
            $tbl .= '<w:p><w:pPr><w:spacing w:before="0" w:after="' . $spacerAfterTwips . '"/></w:pPr></w:p>';
        }

        return $tbl;
    }

    private function escapeXml(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_COMPAT, 'UTF-8');
    }

    private function contentTypesXml(bool $hasKop): string
    {
        $pngType = $hasKop ? '<Default Extension="png" ContentType="image/png"/>' : '';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . $pngType
            . '<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>'
            . '<Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>'
            . '</Types>';
    }

    private function rootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>'
            . '</Relationships>';
    }

    private function documentRelsXml(bool $hasKop): string
    {
        $imageRel = $hasKop
            ? '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="media/kop-surat-unsil.png"/>'
            : '';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . $imageRel
            . '</Relationships>';
    }

    private function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            . '<w:docDefaults>'
            . '<w:rPrDefault><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman" w:cs="Times New Roman"/><w:color w:val="111111"/><w:sz w:val="23"/><w:szCs w:val="23"/></w:rPr></w:rPrDefault>'
            . '<w:pPrDefault><w:pPr><w:spacing w:after="0" w:line="276" w:lineRule="auto"/></w:pPr></w:pPrDefault>'
            . '</w:docDefaults>'
            . '<w:style w:type="paragraph" w:default="1" w:styleId="Normal"><w:name w:val="Normal"/></w:style>'
            . '</w:styles>';
    }

    private function documentXml(string $bodyXml): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"'
            . ' xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"'
            . ' xmlns:wp="http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing"'
            . ' xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main"'
            . ' xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture">'
            . '<w:body>'
            . $bodyXml
            . '<w:sectPr>'
            . '<w:pgSz w:w="' . self::PAGE_WIDTH_TWIPS . '" w:h="' . self::PAGE_HEIGHT_TWIPS . '"/>'
            . '<w:pgMar w:top="' . self::MARGIN_TOP_TWIPS . '" w:right="' . self::MARGIN_SIDE_TWIPS . '" w:bottom="' . self::MARGIN_BOTTOM_TWIPS . '" w:left="' . self::MARGIN_SIDE_TWIPS . '" w:header="425" w:footer="425" w:gutter="0"/>'
            . '</w:sectPr>'
            . '</w:body>'
            . '</w:document>';
    }
}
