<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Articles and long descriptions are written in the rich editor (Summernote), which saves HTML.
 * Before anything is saved or shown, the HTML is cleaned: only normal formatting tags and safe
 * links/photos/videos are kept, so nothing pasted in can run scripts on the site.
 * Older content written in Markdown is still shown correctly.
 */
class Html
{
    /** Tags kept as they are */
    protected const TAGS = ['p', 'br', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'strong', 'b', 'em', 'i', 'u', 's', 'strike', 'del', 'sub', 'sup',
        'blockquote', 'pre', 'code', 'ul', 'ol', 'li', 'a', 'img', 'figure', 'figcaption', 'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td',
        'hr', 'span', 'div', 'iframe', 'small', 'mark'];

    /** Tags removed together with everything inside them */
    protected const DROP = ['script', 'style', 'object', 'embed', 'form', 'input', 'button', 'select', 'textarea', 'link', 'meta', 'base', 'svg', 'math', 'noscript', 'template'];

    protected const ATTRS = ['href', 'src', 'alt', 'title', 'width', 'height', 'colspan', 'rowspan', 'target', 'style', 'allowfullscreen', 'frameborder'];

    protected const STYLES = ['text-align', 'color', 'background-color', 'font-weight', 'font-style', 'text-decoration', 'width', 'height',
        'max-width', 'float', 'margin', 'margin-left', 'margin-right', 'padding', 'border', 'vertical-align', 'line-height', 'font-size'];

    /** Videos and maps that can be embedded */
    protected const IFRAME_HOSTS = ['www.youtube.com', 'youtube.com', 'www.youtube-nocookie.com', 'player.vimeo.com', 'www.google.com', 'maps.google.com'];

    /** Does this text look like HTML from the editor (rather than Markdown)? */
    public static function isHtml(?string $text): bool
    {
        return (bool) preg_match('/<\/?(p|h[1-6]|ul|ol|li|div|img|br|hr|table|blockquote|strong|em|span|a|iframe|figure|pre)\b[^>]*>/i', (string) $text);
    }

    /** Ready to show on the page */
    public static function render(?string $text): string
    {
        $text = (string) $text;
        if (trim($text) === '') {
            return '';
        }

        return self::clean(self::isHtml($text) ? $text : Markdown::html($text));
    }

    /** For the editor: older Markdown content is turned into HTML so it opens formatted */
    public static function forEditor(?string $text): string
    {
        return self::render($text);
    }

    /** What is saved: editor HTML cleaned, plain text left alone */
    public static function forSaving(?string $text): ?string
    {
        if ($text === null || trim(strip_tags($text, '<img><iframe><hr>')) === '') {
            return null;   // Summernote's empty "<p><br></p>"
        }

        return self::isHtml($text) ? self::clean($text) : $text;
    }

    public static function clean(string $html): string
    {
        $doc = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8"><div id="__root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $doc->getElementById('__root');
        if (! $root) {
            return e(strip_tags($html));
        }
        self::walk($root);

        $out = '';
        foreach (iterator_to_array($root->childNodes) as $child) {
            $out .= $doc->saveHTML($child);
        }

        return trim($out);
    }

    protected static function walk(DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child->nodeType === XML_COMMENT_NODE || $child->nodeType === XML_PI_NODE) {
                $node->removeChild($child);

                continue;
            }
            if (! $child instanceof DOMElement) {
                continue;
            }
            $tag = strtolower($child->tagName);

            if (in_array($tag, self::DROP, true)) {
                $node->removeChild($child);

                continue;
            }
            if ($tag === 'font') {
                // Summernote's colour picker: keep the colour as a style on a span
                $span = $child->ownerDocument->createElement('span');
                if ($color = $child->getAttribute('color')) {
                    $span->setAttribute('style', 'color: ' . $color);
                }
                while ($child->firstChild) {
                    $span->appendChild($child->firstChild);
                }
                $node->replaceChild($span, $child);
                $child = $span;
                $tag = 'span';
            }
            if (! in_array($tag, self::TAGS, true)) {
                // Unknown tag: keep what is inside it
                self::walk($child);
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);

                continue;
            }

            self::cleanAttributes($child, $tag);
            if ($tag === 'iframe' && ! $child->hasAttribute('src')) {
                $node->removeChild($child);

                continue;
            }
            self::walk($child);
        }
    }

    protected static function cleanAttributes(DOMElement $el, string $tag): void
    {
        foreach (iterator_to_array($el->attributes) as $attr) {
            $name = strtolower($attr->name);
            $value = trim($attr->value);
            $keep = in_array($name, self::ATTRS, true);

            if ($keep && $name === 'href') {
                $keep = (bool) preg_match('#^(https?://|mailto:|tel:|/|\#)#i', $value);
            } elseif ($keep && $name === 'src') {
                $keep = $tag === 'iframe'
                    ? in_array(strtolower((string) parse_url($value, PHP_URL_HOST)), self::IFRAME_HOSTS, true) && str_starts_with(strtolower($value), 'https://')
                    : (bool) preg_match('#^(https?://|/)#i', $value) || preg_match('#^data:image/(png|jpe?g|gif|webp);base64,#i', $value);
            } elseif ($keep && $name === 'style') {
                $value = self::cleanStyle($value);
                $keep = $value !== '';
            } elseif ($keep && $name === 'target') {
                $value = '_blank';
            }

            $el->removeAttribute($attr->name);
            if ($keep) {
                $el->setAttribute($name, $value);
            }
        }
        if ($tag === 'a' && $el->getAttribute('target') === '_blank') {
            $el->setAttribute('rel', 'noopener');
        }
        if ($tag === 'img' && ! $el->hasAttribute('alt')) {
            $el->setAttribute('alt', '');
        }
    }

    protected static function cleanStyle(string $style): string
    {
        $kept = [];
        foreach (explode(';', $style) as $rule) {
            [$prop, $val] = array_map('trim', explode(':', $rule, 2)) + [1 => ''];
            $prop = strtolower($prop);
            if ($prop === '' || $val === '' || ! in_array($prop, self::STYLES, true)) {
                continue;
            }
            if (preg_match('/url\s*\(|expression|javascript:|[<>{}\\\\]/i', $val)) {
                continue;
            }
            $kept[] = "{$prop}: {$val}";
        }

        return implode('; ', $kept);
    }
}
