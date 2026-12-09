<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrls;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasMediaUrls;

    protected $fillable = [
        'title', 'description', 'youtube_url', 'video_file', 'thumbnail',
        'is_published', 'sort',
    ];

    protected $appends = ['youtube_id', 'embed_url', 'video_file_url', 'thumbnail_url'];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    protected function youtubeId(): Attribute
    {
        return Attribute::get(function (): ?string {
            $url = trim((string) $this->youtube_url);

            if ($url === '') {
                return null;
            }

            if (preg_match('/^[A-Za-z0-9_-]{11}$/', $url)) {
                return $url;
            }

            $patterns = [
                '/youtu\.be\/([A-Za-z0-9_-]{11})/',
                '/youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|live\/)([A-Za-z0-9_-]{11})/',
            ];

            foreach ($patterns as $pattern) {
                if (preg_match($pattern, $url, $matches)) {
                    return $matches[1];
                }
            }

            return null;
        });
    }

    protected function embedUrl(): Attribute
    {
        return Attribute::get(fn () => $this->youtube_id
            ? 'https://www.youtube.com/embed/'.$this->youtube_id.'?autoplay=1&rel=0'
            : null);
    }

    protected function videoFileUrl(): Attribute
    {
        return Attribute::get(fn () => $this->mediaUrl($this->video_file));
    }

    protected function thumbnailUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            $thumbnail = $this->mediaUrl($this->thumbnail);

            if ($thumbnail) {
                return $thumbnail;
            }

            return $this->youtube_id
                ? 'https://img.youtube.com/vi/'.$this->youtube_id.'/hqdefault.jpg'
                : null;
        });
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
