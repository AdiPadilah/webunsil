<?php

use App\Models\Article;
use App\Models\Buku;
use App\Models\Dosen;
use App\Models\Penelitian;
use App\Models\Pengabdian;
use App\Models\Prestasi;
use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $this->fixStalePngBookCovers();
        $this->syncSeededAssetsToPublicStorage();

        if (! app()->runningUnitTests() && ! file_exists(public_path('storage'))) {
            try {
                Artisan::call('storage:link', ['--no-interaction' => true]);
            } catch (\Throwable) {
                // Route fallback /storage/{path} & ResolvesPublicImage tetap melayani gambar jika symlink dibatasi OS.
            }
        }
    }

    public function down(): void
    {
        // Sinkronisasi aset & perbaikan ekstensi tidak perlu di-rollback.
    }

    private function fixStalePngBookCovers(): void
    {
        foreach ([Buku::class, Penelitian::class, Pengabdian::class] as $modelClass) {
            foreach ($modelClass::query()->whereNotNull('cover')->get() as $record) {
                $cover = ltrim(str_replace('\\', '/', (string) $record->cover), '/');
                if (! preg_match('/\.png$/i', $cover)) {
                    continue;
                }

                $committed = Dosen::committedPublicImagePath($cover);
                if ($committed === null || preg_match('/\.png$/i', $committed)) {
                    continue;
                }

                $newExt = pathinfo($committed, PATHINFO_EXTENSION);
                $updated = preg_replace('/\.png$/i', '.' . $newExt, $cover);
                if ($updated !== null && $updated !== $cover) {
                    $record->forceFill(['cover' => $updated])->saveQuietly();
                }
            }
        }
    }

    private function syncSeededAssetsToPublicStorage(): void
    {
        $disk = Storage::disk('public');

        $copyFile = static function (string $publicRelative, string $storageTarget) use ($disk): void {
            $source = public_path($publicRelative);
            if (! is_file($source)) {
                return;
            }

            if (! $disk->exists($storageTarget) || $disk->size($storageTarget) !== filesize($source)) {
                $disk->put($storageTarget, file_get_contents($source));
            }
        };

        foreach (glob(public_path('images/buku/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [] as $file) {
            $copyFile('images/buku/' . basename($file), 'buku-covers/' . basename($file));
        }

        foreach (glob(public_path('images/jurnal/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [] as $file) {
            $copyFile('images/jurnal/' . basename($file), 'jurnal-covers/' . basename($file));
        }

        foreach (glob(public_path('images/penghargaan/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [] as $file) {
            $copyFile('images/penghargaan/' . basename($file), 'penghargaan/' . basename($file));
        }

        foreach (Dosen::query()->get(['slug', 'foto', 'penghargaan']) as $dosen) {
            foreach (array_filter([$dosen->foto, 'dosen/' . $dosen->slug . '.jpg']) as $candidate) {
                $committed = Dosen::committedPublicImagePath((string) $candidate);
                if ($committed !== null && str_contains($committed, 'images/dosen/')) {
                    $copyFile($committed, ltrim(str_replace('\\', '/', (string) $candidate), '/'));
                }
            }

            foreach ((array) ($dosen->penghargaan ?? []) as $award) {
                $gambar = $award['gambar'] ?? null;
                if (is_string($gambar) && $gambar !== '') {
                    $committed = Dosen::committedPublicImagePath($gambar);
                    if ($committed !== null) {
                        $copyFile($committed, ltrim(str_replace('\\', '/', $gambar), '/'));
                    }
                }
            }
        }

        foreach (Article::query()->whereNotNull('thumbnail')->get(['thumbnail']) as $article) {
            $thumb = ltrim(str_replace('\\', '/', (string) $article->thumbnail), '/');
            $committed = Dosen::committedPublicImagePath($thumb);
            if ($committed !== null) {
                $copyFile($committed, $thumb);
            }
        }

        foreach (Prestasi::query()->whereNotNull('foto')->get(['foto']) as $prestasi) {
            $foto = ltrim(str_replace('\\', '/', (string) $prestasi->foto), '/');
            $committed = Dosen::committedPublicImagePath($foto);
            if ($committed !== null) {
                $copyFile($committed, $foto);
            }
        }

        $setting = SiteSetting::query()->first();
        if ($setting && filled($setting->kaprodi_foto)) {
            $kaprodi = ltrim(str_replace('\\', '/', (string) $setting->kaprodi_foto), '/');
            $committed = Dosen::committedPublicImagePath($kaprodi);
            if ($committed !== null) {
                $copyFile($committed, $kaprodi);
            }
        }
    }
};
