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
