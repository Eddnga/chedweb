<?php

namespace App\Support;

use App\Models\Post;

/**
 * Structured data (JSON-LD) that tells Google and AI assistants who CHEDCODES is and what each article is.
 * Built here in PHP, not in the templates, because Blade would read the "@context" key as one of its commands.
 */
class Schema
{
    public static function organization(): string
    {
        $phone = Content::get('whatsapp') ? '+' . preg_replace('/\D+/', '', Content::get('whatsapp')) : null;

        return self::json([
            '@context' => 'https://schema.org',
            '@type' => 'ProfessionalService',
            'name' => Content::get('site_name'),
            'url' => url('/'),
            'logo' => Content::image('logo_light'),
            'image' => Media::share(Content::get('share_image')),
            'description' => Content::get('seo_description'),
            'email' => Content::get('contact_email') ?: null,
            'telephone' => $phone,
            'address' => ['@type' => 'PostalAddress', 'addressLocality' => trim(explode(',', Content::get('footer_location'))[0]), 'addressCountry' => 'KE'],
            'areaServed' => 'Africa',
            'knowsAbout' => Content::lines('seo_keywords') ?: null,
            'sameAs' => array_values(Content::socials()) ?: null,
        ]);
    }

    public static function article(Post $post): string
    {
        return self::json([
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $post->title,
            'description' => $post->seo_description ?: $post->excerpt,
            'image' => $post->image ? Media::share($post->image) : Media::share(Content::get('share_image')),
            'datePublished' => $post->published_at?->toAtomString(),
            'dateModified' => $post->updated_at?->toAtomString(),
            'author' => ['@type' => 'Organization', 'name' => Content::get('site_name'), 'url' => url('/')],
            'publisher' => ['@type' => 'Organization', 'name' => Content::get('site_name'), 'logo' => ['@type' => 'ImageObject', 'url' => Content::image('logo_light')]],
            'mainEntityOfPage' => $post->url(),
        ]);
    }

    protected static function json(array $data): string
    {
        $data = array_filter($data, fn ($v) => $v !== null && $v !== '' && $v !== []);

        return json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
    }
}
