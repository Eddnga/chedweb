<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasSlug;

    protected $fillable = ['client', 'slug', 'what_we_did', 'category', 'body', 'image', 'url', 'result', 'is_published', 'sort', 'seo_title', 'seo_description'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function scopeShown(Builder $q): Builder
    {
        return $q->where('is_published', true)->orderBy('sort')->latest('id');
    }

    public function url(): string
    {
        return route('work.show', $this);
    }
}
