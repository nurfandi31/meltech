<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrls;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class LegalDocument extends Model
{
    use HasMediaUrls;

    protected $fillable = ['title', 'number', 'description', 'icon', 'file', 'sort'];

    protected $appends = ['file_url'];

    protected function fileUrl(): Attribute
    {
        return Attribute::get(fn () => $this->mediaUrl($this->file));
    }
}
