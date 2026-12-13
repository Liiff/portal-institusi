<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait GeneratesSlug
{
    /**
     * @param  class-string<Model>  $modelClass
     */
    protected function uniqueSlug(string $title, string $modelClass, ?int $ignoreId = null, ?string $provided = null): string
    {
        $base = Str::slug($provided ?: $title) ?: 'konten';
        $slug = $base;
        $suffix = 2;

        while ($modelClass::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
