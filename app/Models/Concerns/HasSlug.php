<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/** A unique address part from a name: "CHED Ops" ─► "ched-ops", "ched-ops-2" */
trait HasSlug
{
    public static function uniqueSlug(string $from, ?int $ignoreId = null): string
    {
        $base = Str::slug($from) ?: 'item';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
