<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $pengabdianUpdates = [
            'jurnal.unsil.ac.id/index.php/dhigana/article/view/18612' => [
                'terbitan' => 'Nomor 1 (Hlm. 156–174), Mei 2026',
            ],
            '10.36590/jagri.v6i2.1771' => [
                'terbitan' => 'Issue 2 (pp. 250–258), December 2025',
                'eyebrow' => 'Community Service Publication',
                'article_id' => 'pp. 250–258',
            ],
            '10.37304/balanga.v13i2.20016' => [
                'terbitan' => 'Issue 2 (pp. 162–168), December 2025',
                'eyebrow' => 'Community Service Publication',
                'article_id' => 'pp. 162–168',
            ],
            '10.63935/gr.v2i2.116' => [
                'terbitan' => 'Nomor 2 (Hlm. 46–55), Mei 2025',
                'index_detail' => 'Jurnal PkM · Akses Terbuka',
            ],
            'jurnal.unsil.ac.id/index.php/dhigana/article/view/14396' => [
                'terbitan' => 'Nomor 1 (Hlm. 1–9), Mei 2025',
            ],
            'jurnal.unsil.ac.id/index.php/dhigana/article/view/13075' => [
                'terbitan' => 'Nomor 2 (Hlm. 126–132), November 2024',
            ],
            'jurnal.unsil.ac.id/index.php/dhigana/article/view/11840' => [
                'terbitan' => 'Nomor 1 (Hlm. 83–88), Juli 2024',
            ],
            'jurnal.unsil.ac.id/index.php/dhigana/article/view/10029' => [
                'terbitan' => 'Nomor 1 (Hlm. 76–82), Mei 2024',
            ],
            'ejournal.umm.ac.id/index.php/skie/article/view/15865' => [
                'terbitan' => 'Nomor 1, April 2021',
            ],
        ];

        foreach ($pengabdianUpdates as $doiLabel => $fields) {
            DB::table('pengabdians')
                ->where('doi_label', $doiLabel)
                ->update($fields);
        }

        $penelitianUpdates = [
            '10.1080/15715124.2025.2551574' => [
                'terbitan' => 'pp. 1–11 (Published Online: 11 September 2025)',
                'eyebrow' => 'International Journal Publication',
                'article_id' => 'pp. 1–11',
            ],
            '10.37304/jikt.v17i2.466' => [
                'terbitan' => 'Issue 2 (pp. 340–354), November 2026',
                'eyebrow' => 'National Journal Publication',
                'article_id' => 'pp. 340–354',
            ],
            '10.37304/balanga.v14i1.26433' => [
                'terbitan' => 'Issue 1 (pp. 29–40), June 2026',
                'eyebrow' => 'National Journal Publication',
                'article_id' => 'Vol. 14, No. 1 (pp. 29–40)',
            ],
            '10.20884/1.oa.2025.21.1.1207' => [
                'terbitan' => 'Issue 1 (p. 34), January 2026',
                'eyebrow' => 'National Journal Publication',
                'article_id' => 'Vol. 21, No. 1, p. 34',
            ],
            '10.32424/anr4hg09' => [
                'terbitan' => 'pp. 1125–1136, August 2026',
                'index_detail' => 'International Proceedings',
                'eyebrow' => 'International Conference Proceedings',
                'article_id' => 'pp. 1125–1136',
            ],
            '10.37304/parentas.v12i1.26762' => [
                'terbitan' => 'Issue 1 (pp. 11–17), June 2026',
                'eyebrow' => 'National Journal Publication',
                'article_id' => 'Vol. 12, No. 1 (pp. 11–17)',
            ],
            '10.1016/j.nhres.2025.10.004' => [
                'terbitan' => 'Issue 2 (pp. 449–463), June 2026 (Published Online: 22 October 2025)',
                'eyebrow' => 'International Journal Publication',
                'article_id' => 'pp. 449–463 (PII: S2666592125000964)',
            ],
            '10.37058/aks.v7i2.17625' => [
                'terbitan' => 'Nomor 2, Januari 2026',
            ],
            '10.37304/parentas.v11i2.23769' => [
                'terbitan' => 'Issue 2 (pp. 84–90), December 2025',
                'eyebrow' => 'National Journal Publication',
                'article_id' => 'Vol. 11, No. 2 (pp. 84–90)',
            ],
            '10.36312/6xcas314' => [
                'terbitan' => 'Nomor 2 (Hlm. 1824–1843), Desember 2025',
            ],
            '10.36408/mhjcm.v12i2.1249' => [
                'terbitan' => 'Issue 2 (pp. 131–139), July 2025',
                'eyebrow' => 'Collaborative Research Publication',
                'article_id' => 'pp. 131–139',
            ],
            '10.22146/jcef.16683' => [
                'terbitan' => 'Issue 2 (pp. 125–136), April 2025',
                'eyebrow' => 'International Journal Publication',
                'article_id' => 'pp. 125–136',
            ],
            '10.35313/jitel.v5.i1.2025.1-10' => [
                'terbitan' => 'Nomor 1 (Hlm. 1–10), Maret 2025',
                'index_detail' => 'SINTA · Akses Terbuka',
            ],
            '10.2166/wcc.2024.343' => [
                'terbitan' => 'Issue 8 (pp. 4157–4176), July 2024',
                'eyebrow' => 'International Journal Publication',
                'article_id' => 'pp. 4157–4176',
            ],
            '10.1016/j.ecss.2023.108279' => [
                'terbitan' => 'May 2023 (Published Online: 3 March 2023)',
                'eyebrow' => 'International Journal Publication',
                'article_id' => 'Article 108279',
            ],
            '10.1061/jwped5.wweng-1940' => [
                'terbitan' => 'Issue 2, March 2023 (Published Online: 6 December 2022)',
                'eyebrow' => 'International Journal Publication',
            ],
            '10.1016/j.csr.2023.104932' => [
                'terbitan' => 'February 2023 (Published Online: 14 January 2023)',
                'eyebrow' => 'International Journal Publication',
                'article_id' => 'Article 104932',
            ],
            '10.1016/j.oceaneng.2022.113446' => [
                'terbitan' => 'February 2023 (Published Online: 31 December 2022)',
                'eyebrow' => 'International Journal Publication',
                'article_id' => 'Article 113446',
            ],
            '10.53256/COSE_220106' => [
                'terbitan' => 'pp. 100–116 · 2022',
                'index_detail' => 'International Open Access Journal',
                'eyebrow' => 'International Journal Publication',
                'article_id' => 'Vol. 1, pp. 100–116',
            ],
            '10.1061/(asce)ww.1943-5460.0000700' => [
                'terbitan' => 'Issue 2, March 2022 (Published Online: 13 January 2022)',
                'eyebrow' => 'International Journal Publication',
            ],
            '10.37058/jem.v4i2.704' => [
                'terbitan' => 'Nomor 2 (Hlm. 143–149), November 2018 (Terbit Daring: Maret 2019)',
            ],
            '10.15294/jg.v14i2.11514' => [
                'terbitan' => 'Nomor 2 (Hlm. 11–17), April 2018',
            ],
            '10.15294/jg.v14i1.9774' => [
                'terbitan' => 'Nomor 1 (Hlm. 18–25), Mei 2017',
            ],
            '10.37058/jssainstek.v2i2.102' => [
                'terbitan' => 'Nomor 2, 2016',
            ],
        ];

        foreach ($penelitianUpdates as $doiLabel => $fields) {
            DB::table('penelitians')
                ->where('doi_label', $doiLabel)
                ->update($fields);
        }
    }

    public function down(): void
    {
        // Normalisasi bahasa metadata terbitan tidak perlu rollback otomatis.
    }
};
