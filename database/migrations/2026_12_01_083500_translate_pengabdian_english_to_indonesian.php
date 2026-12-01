<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $titleTranslations = [
            '10.36590/jagri.v6i2.1771' => 'Optimalisasi Pekarangan Rumah dengan Kebun Gizi untuk Mendukung Konsumsi Sayur dan Buah Keluarga',
            '10.37304/balanga.v13i2.20016' => 'Khitanan Massal bagi Anak Kurang Mampu: Model Pengabdian kepada Masyarakat Berbasis Nilai Kesehatan dan Sosial',
            'jurnal.unsil.ac.id/index.php/dhigana/article/view/10029' => 'Gelombang Hijau Berikutnya: Pemuda Kabupaten Tasikmalaya sebagai Pembawa Perubahan bagi Kawasan Pesisir Pantai',
        ];

        foreach ($titleTranslations as $doiLabel => $indonesianTitle) {
            DB::table('pengabdians')
                ->where('doi_label', $doiLabel)
                ->update(['judul' => $indonesianTitle]);
        }

        foreach (DB::table('pengabdians')->get() as $row) {
            $terbitan = (string) ($row->terbitan ?? '');
            $indexDetail = (string) ($row->index_detail ?? '');
            $eyebrow = (string) ($row->eyebrow ?? '');
            $coverAlt = (string) ($row->cover_alt ?? '');
            $articleId = (string) ($row->article_id ?? '');

            $newTerbitan = str_replace(['(pp. ', ', December '], ['(Hlm. ', ', Desember '], $terbitan);
            $newTerbitan = preg_replace('/^Issue\b/i', 'Nomor', $newTerbitan) ?? $newTerbitan;
            $newIndexDetail = str_replace(['Diamond OA', 'Open Access'], ['Akses Terbuka', 'Akses Terbuka'], $indexDetail);
            $newEyebrow = $eyebrow === 'Community Service Publication' ? 'Publikasi Pengabdian Masyarakat' : $eyebrow;
            $newCoverAlt = preg_replace('/^Cover\b/i', 'Sampul', $coverAlt) ?? $coverAlt;
            $newArticleId = preg_replace('/^pp\.\s*/i', 'Hlm. ', $articleId) ?? $articleId;

            if (
                $newTerbitan !== $terbitan
                || $newIndexDetail !== $indexDetail
                || $newEyebrow !== $eyebrow
                || $newCoverAlt !== $coverAlt
                || $newArticleId !== $articleId
            ) {
                DB::table('pengabdians')
                    ->where('id', $row->id)
                    ->update([
                        'terbitan' => $newTerbitan,
                        'index_detail' => $newIndexDetail,
                        'eyebrow' => $newEyebrow,
                        'cover_alt' => $newCoverAlt,
                        'article_id' => $newArticleId,
                    ]);
            }
        }
    }

    public function down(): void
    {
        // Pertahankan terjemahan bahasa Indonesia pada data pengabdian.
    }
};
