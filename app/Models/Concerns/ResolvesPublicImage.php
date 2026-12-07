<?php

namespace App\Models\Concerns;

use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Facades\Storage;

trait ResolvesPublicImage
{
    /**
     * Resolve relative paths under public/images, public/documents, public/videos, storage/app/public, or external URLs.
     */
    public static function resolvePublicUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $cleanPath = ltrim(str_replace('\\', '/', $path), '/');

        if (str_starts_with($cleanPath, 'images/') || str_starts_with($cleanPath, 'documents/') || str_starts_with($cleanPath, 'videos/')) {
            $localPublic = static::existingPublicPathOrFallback($cleanPath);
            if ($localPublic !== null) {
                return asset($localPublic);
            }

            if (str_starts_with($cleanPath, 'images/')) {
                return asset($cleanPath);
            }
        }

        $hasServableStorage = Storage::disk('public')->exists($cleanPath)
            && (app()->runningUnitTests() || is_file(public_path('storage/' . $cleanPath)));

        if ($hasServableStorage) {
            return asset('storage/' . $cleanPath);
        }

        $committed = static::committedPublicImagePath($cleanPath);
        if ($committed !== null) {
            return asset($committed);
        }

        return asset('storage/' . $cleanPath);
    }

    /**
     * Resolve the absolute local path on public/ or storage/app/public for metadata lookups.
     */
    public static function resolvePublicLocalPath(?string $path): ?string
    {
        if (blank($path) || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return null;
        }

        $cleanPath = ltrim(str_replace('\\', '/', $path), '/');
        if ($cleanPath === '' || str_contains($cleanPath, '..')) {
            return null;
        }

        $publicMatch = static::existingPublicPathOrFallback($cleanPath);
        if ($publicMatch !== null) {
            return public_path($publicMatch);
        }

        if (Storage::disk('public')->exists($cleanPath)) {
            return Storage::disk('public')->path($cleanPath);
        }

        $committed = static::committedPublicImagePath($cleanPath);

        return $committed !== null ? public_path($committed) : null;
    }

    /**
     * Configure a Filament FileUpload that preserves pre-seeded public assets while allowing public disk uploads.
     */
    public static function configureFileUpload(FileUpload $component, string $directory): FileUpload
    {
        return $component
            ->disk('public')
            ->directory($directory)
            ->fetchFileInformation(false)
            ->getUploadedFileUsing(static function (FileUpload $upload, string $file, string | array | null $storedFileNames): ?array {
                $storage = $upload->getDisk();

                if ($storage->exists($file)) {
                    try {
                        return [
                            'name' => ($upload->isMultiple() ? ($storedFileNames[$file] ?? null) : $storedFileNames) ?? basename($file),
                            'size' => (int) ($storage->size($file) ?? 0),
                            'type' => $storage->mimeType($file) ?: static::guessMimeTypeFromExtension($file),
                            'url' => $storage->url($file),
                        ];
                    } catch (\Throwable) {
                        return [
                            'name' => basename($file),
                            'size' => 0,
                            'type' => static::guessMimeTypeFromExtension($file),
                            'url' => $storage->url($file),
                        ];
                    }
                }

                $cleanPath = ltrim(str_replace('\\', '/', $file), '/');
                $localPublic = static::existingPublicPathOrFallback($cleanPath)
                    ?? static::committedPublicImagePath($cleanPath);

                if ($localPublic !== null) {
                    $fullPath = public_path($localPublic);

                    return [
                        'name' => basename($localPublic),
                        'size' => is_file($fullPath) ? (int) (filesize($fullPath) ?: 0) : 0,
                        'type' => static::guessMimeTypeFromExtension($localPublic),
                        'url' => asset($localPublic),
                    ];
                }

                return null;
            });
    }

    private static function guessMimeTypeFromExtension(string $path): ?string
    {
        return match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'pdf' => 'application/pdf',
            'mp4' => 'video/mp4',
            'webm' => 'video/webm',
            'mov' => 'video/quicktime',
            default => null,
        };
    }

    /**
     * Locate committed fallback image in public/images for a storage-relative path.
     */
    public static function committedPublicImagePath(string $path): ?string
    {
        $cleanPath = ltrim(str_replace('\\', '/', $path), '/');
        if ($cleanPath === '' || str_contains($cleanPath, '..')) {
            return null;
        }

        if (str_starts_with($cleanPath, 'images/')) {
            return static::existingPublicPathOrFallback($cleanPath);
        }

        $candidates = [];

        foreach ([
            'dosen/' => 'images/dosen/',
            'buku-covers/' => 'images/buku/',
            'jurnal-covers/' => 'images/jurnal/',
            'penghargaan/' => 'images/penghargaan/',
            'settings/' => 'images/',
            'prestasi/' => 'images/',
            'dokumentasi-kp/' => 'videos/kp/',
            'mitra/' => 'images/mitra/',
        ] as $prefix => $targetPrefix) {
            if (str_starts_with($cleanPath, $prefix)) {
                $candidates[] = $targetPrefix . substr($cleanPath, strlen($prefix));
            }
        }

        if (str_starts_with($cleanPath, 'articles/')) {
            $name = substr($cleanPath, strlen('articles/'));
            $candidates[] = 'images/' . $name;
            $nested = preg_replace('/^(seminar-hasil-uns|workshop-jurnal-q1|seminar-taiwan)-(.+)$/', '$1/$2', $name);
            if ($nested !== null && $nested !== $name) {
                $candidates[] = 'images/' . $nested;
            }
        }

        foreach ($candidates as $candidate) {
            $resolved = static::existingPublicPathOrFallback($candidate);
            if ($resolved !== null) {
                return $resolved;
            }
        }

        return null;
    }

    /**
     * Normalize state value for Filament ImageColumn configured with disk('public').
     */
    public static function resolveFilamentColumnState(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, 'images/') || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return static::resolvePublicUrl($path);
        }

        $cleanPath = ltrim(str_replace('\\', '/', $path), '/');
        if (! Storage::disk('public')->exists($cleanPath)) {
            $committed = static::committedPublicImagePath($cleanPath);
            if ($committed !== null) {
                return asset($committed);
            }
        }

        return $path;
    }

    private static function existingPublicPathOrFallback(string $relativePath): ?string
    {
        if (is_file(public_path($relativePath))) {
            return $relativePath;
        }

        if (preg_match('/\.png$/i', $relativePath)) {
            foreach (['.jpg', '.jpeg', '.webp'] as $ext) {
                $alt = preg_replace('/\.png$/i', $ext, $relativePath);
                if ($alt !== null && is_file(public_path($alt))) {
                    return $alt;
                }
            }
        }

        return null;
    }
}
