<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasSlug;

    protected $slugSource = 'name';

    protected $fillable = ['name', 'slug', 'description', 'sort'];

    public function portfolios(): HasMany
    {
        return $this->hasMany(Portfolio::class)->orderBy('sort');
    }
}
