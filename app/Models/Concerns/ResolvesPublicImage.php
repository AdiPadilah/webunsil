<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;

trait ResolvesPublicImage
{
    /**
     * Resolve relative paths under public/images, storage/app/public, or external URLs.
     */
    public static function resolvePublicUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, 'images/')) {
            return asset(static::existingPublicPathOrFallback($path) ?? $path);
        }

        $cleanPath = ltrim(str_replace('\\', '/', $path), '/');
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
