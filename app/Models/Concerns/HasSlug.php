<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::saving(function ($model): void {
            if (! empty($model->slug)) {
                return;
            }

            $source = $model->slugSource ?? 'title';
            $base = Str::slug((string) $model->{$source});

            if ($base === '') {
                $base = Str::slug(class_basename($model)).'-'.Str::lower(Str::random(6));
            }

            $slug = $base;
            $counter = 2;

            while (
                static::query()
                    ->where('slug', $slug)
                    ->when($model->exists, fn ($query) => $query->whereKeyNot($model->getKey()))
                    ->exists()
            ) {
                $slug = $base.'-'.$counter++;
            }

            $model->slug = $slug;
        });
    }
}
