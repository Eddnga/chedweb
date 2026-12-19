<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasSlug;

    protected $fillable = ['name', 'slug', 'eyebrow', 'headline', 'summary', 'body', 'image', 'tags', 'price_label', 'price_note',
        'button_text', 'button_url', 'second_button_text', 'second_button_url', 'is_featured', 'is_active', 'sort', 'seo_title', 'seo_description'];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean', 'is_active' => 'boolean'];
    }

    public function scopeShown(Builder $q): Builder
    {
        return $q->where('is_active', true)->orderBy('sort')->orderBy('id');
    }

    public function enquiries(): HasMany
    {
        return $this->hasMany(Enquiry::class);
    }

    /** @return list<string> */
    public function tagList(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->tags))));
    }

    public function url(): string
    {
        return route('products.show', $this);
    }

    /** Where the main button goes: its own link, or this product's request form */
    public function buttonUrl(): string
    {
        return $this->button_url ?: $this->url() . '#request';
    }
}
