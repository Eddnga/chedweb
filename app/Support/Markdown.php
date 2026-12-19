<?php

namespace App\Support;

use Illuminate\Support\Str;

/** Articles and pages are written in Markdown; raw HTML and unsafe links are removed */
class Markdown
{
    public static function html(?string $text): string
    {
        return Str::markdown((string) $text, ['html_input' => 'strip', 'allow_unsafe_links' => false]);
    }
}
