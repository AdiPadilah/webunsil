<?php

namespace App\Models;

use App\Models\Concerns\ResolvesPublicImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class DokumentasiKerjaPraktik extends Model
{
    use ResolvesPublicImage;

    protected $fillable = [
        'angkatan',
        'media_type',
        'judul',
        'media_file',
        'video_url',
        'caption',
        'urutan',
        'is_published',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function mediaTypeOptions(): array
    {
        return [
            'foto' => 'Foto',
            'video' => 'Video',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $record): void {
            if (filled($record->media_file)) {
                $ext = strtolower(pathinfo((string) $record->media_file, PATHINFO_EXTENSION));
                if (in_array($ext, ['mp4', 'webm', 'mov', 'm4v', 'avi'], true)) {
                    $record->media_type = 'video';
                } elseif (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
                    $record->media_type = 'foto';
                }
            } elseif (filled($record->video_url)) {
                $record->media_type = 'video';
            }
        });
    }

    public function getMediaUrlAttribute(): ?string
    {
        return static::resolvePublicUrl($this->media_file);
    }

    /**
     * Inspect local MP4 tkhd header to read intrinsic video width and height.
     *
     * @return array{width: int, height: int}|null
     */
    public function videoDimensions(): ?array
    {
        $path = ltrim(str_replace('\\', '/', (string) ($this->media_file ?? '')), '/');
        if ($path === '' || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return null;
        }

        $candidates = [
            public_path($path),
            storage_path('app/public/' . $path),
        ];

        $committed = static::committedPublicImagePath($path);
        if ($committed !== null) {
            $candidates[] = public_path($committed);
        }

        $file = null;
        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                $file = $candidate;
                break;
            }
        }

        if ($file === null || filesize($file) < 100) {
            return null;
        }

        $chunks = [];
        $handle = @fopen($file, 'rb');
        if ($handle === false) {
            return null;
        }

        try {
            $chunks[] = (string) fread($handle, 262144);
            $size = (int) filesize($file);
            if ($size > 262144) {
                fseek($handle, max(0, $size - 262144));
                $chunks[] = (string) fread($handle, 262144);
            }
        } finally {
            fclose($handle);
        }

        foreach ($chunks as $data) {
            $pos = 0;
            while (($idx = strpos($data, 'tkhd', $pos)) !== false) {
                if (isset($data[$idx + 4])) {
                    $ver = ord($data[$idx + 4]);
                    $off = $idx + 4 + ($ver === 1 ? 88 : 76);
                    if (isset($data[$off + 7])) {
                        $w = (unpack('N', substr($data, $off, 4))[1] ?? 0) >> 16;
                        $h = (unpack('N', substr($data, $off + 4, 4))[1] ?? 0) >> 16;
                        if ($w > 0 && $h > 0) {
                            return ['width' => $w, 'height' => $h];
                        }
                    }
                }
                $pos = $idx + 4;
            }
        }

        return null;
    }

    public function isLandscapeVideo(): bool
    {
        $path = strtolower(basename((string) ($this->media_file ?? '')));
        if ($path === 'kp-angkatan-2023-2.mp4') {
            return true;
        }

        $dims = $this->videoDimensions();

        return $dims !== null && $dims['width'] > $dims['height'];
    }

    public function isPaddedLandscapeVideo(): bool
    {
        $dims = $this->videoDimensions();

        return $this->isLandscapeVideo() && $dims !== null && $dims['height'] > $dims['width'];
    }

    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        $url = trim((string) ($this->video_url ?? ''));
        if ($url === '') {
            return null;
        }

        if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{6,})~', $url, $matches) === 1) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        return null;
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
