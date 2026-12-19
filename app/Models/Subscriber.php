<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Subscriber extends Model
{
    protected $fillable = ['email', 'name', 'source', 'token', 'unsubscribed_at', 'ip'];

    protected function casts(): array
    {
        return ['unsubscribed_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::creating(fn (self $s) => $s->token ??= Str::random(40));
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->whereNull('unsubscribed_at');
    }

    public function unsubscribeUrl(): string
    {
        return route('unsubscribe', $this->token);
    }
}
