<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    use HasSlug;

    protected $fillable = ['title', 'slug', 'tag', 'excerpt', 'body', 'image', 'icon', 'published_at', 'seo_title', 'seo_description', 'author_id'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /** Published, and not set for a later date */
    public function scopeLive(Builder $q): Builder
    {
        return $q->whereNotNull('published_at')->where('published_at', '<=', now())->latest('published_at');
    }

    public function isLive(): bool
    {
        return $this->published_at !== null && $this->published_at->lte(now());
    }

    public function url(): string
    {
        return route('blog.show', $this);
    }

    /** Minutes to read, at about 220 words a minute */
    public function readingMinutes(): int
    {
        return max(1, (int) round(str_word_count(strip_tags((string) $this->body)) / 220));
    }
}
