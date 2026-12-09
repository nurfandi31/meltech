<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrls;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class OrganizationMember extends Model
{
    use HasMediaUrls;

    protected $fillable = [
        'name', 'position', 'tier', 'photo', 'is_active', 'sort',
    ];

    protected $appends = ['photo_url', 'initials'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'tier' => 'integer',
        ];
    }

    protected function photoUrl(): Attribute
    {
        return Attribute::get(fn () => $this->mediaUrl($this->photo));
    }

    protected function initials(): Attribute
    {
        return Attribute::get(function (): string {
            $parts = preg_split('/\s+/', trim((string) $this->name)) ?: [];

            return collect($parts)
                ->filter()
                ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
                ->take(2)
                ->implode('');
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
