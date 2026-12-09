<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrls;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    use HasMediaUrls;

    public const IMAGE_POSITIONS = [
        'top-left' => 'left top',
        'top' => 'center top',
        'top-right' => 'right top',
        'left' => 'left center',
        'center' => 'center center',
        'right' => 'right center',
        'bottom-left' => 'left bottom',
        'bottom' => 'center bottom',
        'bottom-right' => 'right bottom',
    ];

    protected $fillable = [
        'name', 'tagline', 'about', 'vision', 'mission', 'founded_year',
        'address', 'phone', 'whatsapp', 'email', 'website', 'logo',
        'logo_position', 'logo_fit', 'hero_image', 'hero_position', 'hero_fit',
        'about_image', 'about_position', 'about_fit', 'org_image', 'org_position', 'org_fit',
        'bank', 'socials', 'maps_embed',
    ];

    protected $appends = [
        'logo_url', 'logo_position_css',
        'hero_image_url', 'hero_position_css',
        'about_image_url', 'about_position_css',
        'org_image_url', 'org_position_css',
    ];

    protected function casts(): array
    {
        return [
            'socials' => 'array',
        ];
    }

    protected function logoUrl(): Attribute
    {
        return Attribute::get(fn () => $this->mediaUrl($this->logo));
    }

    protected function logoPositionCss(): Attribute
    {
        return Attribute::get(fn () => $this->positionCss($this->logo_position));
    }

    protected function heroImageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->mediaUrl($this->hero_image));
    }

    protected function heroPositionCss(): Attribute
    {
        return Attribute::get(fn () => $this->positionCss($this->hero_position));
    }

    protected function aboutImageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->mediaUrl($this->about_image));
    }

    protected function aboutPositionCss(): Attribute
    {
        return Attribute::get(fn () => $this->positionCss($this->about_position));
    }

    protected function orgImageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->mediaUrl($this->org_image));
    }

    protected function orgPositionCss(): Attribute
    {
        return Attribute::get(fn () => $this->positionCss($this->org_position));
    }

    protected function positionCss(?string $key): string
    {
        return self::IMAGE_POSITIONS[$key] ?? self::IMAGE_POSITIONS['center'];
    }

    public static function current(): ?self
    {
        return static::query()->first();
    }
}
