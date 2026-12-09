<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrls;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasMediaUrls, HasSlug;

    protected $slugSource = 'name';

    protected $fillable = [
        'name', 'slug', 'brand', 'description', 'specifications', 'price',
        'unit', 'image', 'brochure', 'is_active', 'is_featured', 'sort',
    ];

    protected $appends = ['image_url', 'brochure_url', 'price_formatted'];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->mediaUrl($this->image));
    }

    protected function brochureUrl(): Attribute
    {
        return Attribute::get(fn () => $this->mediaUrl($this->brochure));
    }

    protected function priceFormatted(): Attribute
    {
        return Attribute::get(fn () => $this->price !== null
            ? 'Rp '.number_format((float) $this->price, 0, ',', '.')
            : null);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
