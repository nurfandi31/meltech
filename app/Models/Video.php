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
        'title', 'description', 'video_url', 'video_file', 'thumbnail',
        'is_published', 'sort',
    ];

    protected $appends = [
        'provider', 'provider_label', 'youtube_id', 'embed_url', 'watch_url',
        'video_file_url', 'playback_url', 'thumbnail_url', 'has_source',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    protected function provider(): Attribute
    {
        return Attribute::get(function (): ?string {
            $provider = $this->source()['provider'];

            if ($provider === null && filled($this->video_file)) {
                return 'file';
            }

            return $provider;
        });
    }

    /**
     * Deteksi penyedia video dan susun URL embed yang aman.
     *
     * @return array{provider: ?string, id: ?string, embed: ?string, watch: ?string, thumbnail: ?string}
     */
    protected function source(): array
    {
        return $this->parseVideoSource(trim((string) $this->video_url));
    }

    protected function providerLabel(): Attribute
    {
        return Attribute::get(fn (): ?string => match ($this->provider) {
            'youtube' => 'YouTube',
            'vimeo' => 'Vimeo',
            'instagram' => 'Instagram',
            'facebook' => 'Facebook',
            'tiktok' => 'TikTok',
            'dailymotion' => 'Dailymotion',
            'file' => 'File video',
            'link' => 'Tautan video',
            default => null,
        });
    }

    protected function youtubeId(): Attribute
    {
        return Attribute::get(function (): ?string {
            $source = $this->source();

            return $source['provider'] === 'youtube' ? $source['id'] : null;
        });
    }

    protected function embedUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->source()['embed']);
    }

    protected function watchUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->source()['watch']);
    }

    protected function videoFileUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->mediaUrl($this->video_file));
    }

    protected function playbackUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            // Link video langsung diprioritaskan; file lokal menjadi fallback.
            if ($this->provider === 'file' && filled($this->video_url)) {
                return $this->video_url;
            }

            return $this->video_file_url;
        });
    }

    protected function thumbnailUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            $thumbnail = $this->mediaUrl($this->thumbnail);

            if ($thumbnail) {
                return $thumbnail;
            }

            return $this->source()['thumbnail'];
        });
    }

    protected function hasSource(): Attribute
    {
        return Attribute::get(fn (): bool => trim((string) $this->video_url) !== '' || filled($this->video_file));
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * @return array{provider: ?string, id: ?string, embed: ?string, watch: ?string, thumbnail: ?string}
     */
    protected function parseVideoSource(string $url): array
    {
        $source = [
            'provider' => null,
            'id' => null,
            'embed' => null,
            'watch' => $url !== '' ? $url : null,
            'thumbnail' => null,
        ];

        if ($url === '') {
            return $source;
        }

        // YouTube: ID polos, youtu.be, watch, shorts, live, embed.
        if (preg_match('/^[A-Za-z0-9_-]{11}$/', $url)) {
            return $this->youtubeSource($url);
        }

        if (preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/|v/))([A-Za-z0-9_-]{11})~i', $url, $matches)) {
            return $this->youtubeSource($matches[1]);
        }

        // Vimeo: vimeo.com/123456, player.vimeo.com/video/123456, atau kanal.
        if (preg_match('~vimeo\.com/(?:[^/?#]+/)*(\d+)~i', $url, $matches)) {
            $id = $matches[1];

            return [
                'provider' => 'vimeo',
                'id' => $id,
                'embed' => 'https://player.vimeo.com/video/'.$id.'?autoplay=1',
                'watch' => 'https://vimeo.com/'.$id,
                'thumbnail' => 'https://vumbnail.com/'.$id.'.jpg',
            ];
        }

        // Instagram: postingan, reel, dan IGTV.
        if (preg_match('~instagram\.com/(p|reel|reels|tv)/([A-Za-z0-9_-]+)~i', $url, $matches)) {
            $type = strtolower($matches[1]) === 'reels' ? 'reel' : strtolower($matches[1]);
            $code = $matches[2];

            return [
                'provider' => 'instagram',
                'id' => $code,
                'embed' => 'https://www.instagram.com/'.$type.'/'.$code.'/embed',
                'watch' => 'https://www.instagram.com/'.$type.'/'.$code.'/',
                'thumbnail' => null,
            ];
        }

        // Facebook: video, watch, reel, dan tautan pendek fb.watch.
        if (preg_match('~fb\.watch/~i', $url) || preg_match('~facebook\.com/(?:watch|reel|share|.*?/videos?/)~i', $url)) {
            return [
                'provider' => 'facebook',
                'id' => null,
                'embed' => 'https://www.facebook.com/plugins/video.php?href='.rawurlencode($url).'&show_text=false&autoplay=1',
                'watch' => $url,
                'thumbnail' => null,
            ];
        }

        // TikTok: tautan video lengkap dapat di-embed langsung.
        if (preg_match('~tiktok\.com/(?:@[^/]+/video|embed/v2)/(\d+)~i', $url, $matches)) {
            $id = $matches[1];

            return [
                'provider' => 'tiktok',
                'id' => $id,
                'embed' => 'https://www.tiktok.com/embed/v2/'.$id,
                'watch' => $url,
                'thumbnail' => null,
            ];
        }

        // Tautan pendek TikTok tidak memuat ID, jadi tampilkan sebagai tautan sumber.
        if (preg_match('~(?:tiktok\.com|vt\.tiktok\.com|vm\.tiktok\.com)~i', $url)) {
            return ['provider' => 'tiktok'] + $source;
        }

        // Dailymotion: dailymotion.com/video/x123 atau dai.ly/x123.
        if (preg_match('~dailymotion\.com/video/([A-Za-z0-9]+)~i', $url, $matches)
            || preg_match('~dai\.ly/([A-Za-z0-9]+)~i', $url, $matches)) {
            $id = $matches[1];

            return [
                'provider' => 'dailymotion',
                'id' => $id,
                'embed' => 'https://www.dailymotion.com/embed/video/'.$id.'?autoplay=1',
                'watch' => 'https://www.dailymotion.com/video/'.$id,
                'thumbnail' => 'https://www.dailymotion.com/thumbnail/video/'.$id,
            ];
        }

        // Tautan langsung ke berkas video (mis. CDN atau hosting sendiri).
        if (preg_match('/\.(mp4|webm|ogg|ogv|m4v|mov)(?:\?.*)?$/i', $url)) {
            return ['provider' => 'file'] + $source;
        }

        return ['provider' => 'link'] + $source;
    }

    /**
     * @return array{provider: string, id: string, embed: string, watch: string, thumbnail: string}
     */
    protected function youtubeSource(string $id): array
    {
        return [
            'provider' => 'youtube',
            'id' => $id,
            'embed' => 'https://www.youtube.com/embed/'.$id.'?autoplay=1&rel=0',
            'watch' => 'https://www.youtube.com/watch?v='.$id,
            'thumbnail' => 'https://img.youtube.com/vi/'.$id.'/hqdefault.jpg',
        ];
    }
}
