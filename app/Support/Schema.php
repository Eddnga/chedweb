<?php

namespace App\Support;

use App\Models\Post;
use App\Models\Product;
use App\Models\Project;

/**
 * Structured data (JSON-LD) that tells Google, Bing and AI assistants who CHEDCODES is, where it is,
 * what it offers and what each page is. Built here in PHP, not in the templates, because Blade would
 * read the "@context" key as one of its commands.
 */
class Schema
{
    protected static function id(string $part): string
    {
        return url('/') . '#' . $part;
    }

    /** The business: name, address, hours, contacts, profiles. Matches the Google Business Profile. */
    public static function organization(): string
    {
        $phone = Content::get('phone') ?: (Content::get('whatsapp') ? '+' . preg_replace('/\D+/', '', Content::get('whatsapp')) : null);
        $sameAs = array_values(array_filter(array_merge(array_values(Content::socials()), [Content::get('google_profile_url') ?: null])));

        $business = [
            '@context' => 'https://schema.org',
            '@type' => 'ProfessionalService',
            '@id' => self::id('business'),
            'name' => Content::get('site_name'),
            'alternateName' => Content::get('tagline') ?: null,
            'url' => url('/'),
            'logo' => Content::image('logo_light'),
            'image' => Media::share(Content::get('share_image')),
            'description' => Content::get('seo_description'),
            'slogan' => trim(Content::get('hero_title') . ' ' . Content::get('hero_highlight')),
            'email' => Content::get('contact_email') ?: null,
            'telephone' => $phone,
            'address' => array_filter([
                '@type' => 'PostalAddress',
                'streetAddress' => Content::get('street_address') ?: null,
                'addressLocality' => Content::get('city') ?: null,
                'postalCode' => Content::get('postal_code') ?: null,
                'addressCountry' => Content::get('country_code') ?: null,
            ]),
            'hasMap' => Content::get('map_link') ?: null,
            'openingHours' => Content::hoursForSchema() ?: null,
            'foundingDate' => Content::get('founded') ?: null,
            'areaServed' => [['@type' => 'Country', 'name' => Content::get('country') ?: 'Kenya'], ['@type' => 'Place', 'name' => 'Africa']],
            'knowsAbout' => Content::lines('seo_keywords') ?: null,
            'knowsLanguage' => Content::lines('languages') ?: null,
            'contactPoint' => $phone || Content::get('contact_email') ? [array_filter([
                '@type' => 'ContactPoint', 'contactType' => 'sales', 'telephone' => $phone, 'email' => Content::get('contact_email') ?: null,
                'availableLanguage' => Content::lines('languages') ?: null, 'areaServed' => 'Africa',
            ])] : null,
            'sameAs' => $sameAs ?: null,
            'makesOffer' => Product::shown()->get()->map(fn ($p) => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $p->name, 'url' => $p->url()]])->all() ?: null,
        ];
        $website = ['@context' => 'https://schema.org', '@type' => 'WebSite', '@id' => self::id('website'), 'name' => Content::get('site_name'),
            'url' => url('/'), 'inLanguage' => 'en', 'publisher' => ['@id' => self::id('business')]];

        return self::json([self::clean($business), $website]);
    }

    public static function article(Post $post): string
    {
        return self::json(self::clean([
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $post->title,
            'description' => $post->seo_description ?: $post->excerpt,
            'image' => $post->image ? Media::share($post->image) : Media::share(Content::get('share_image')),
            'datePublished' => $post->published_at?->toAtomString(),
            'dateModified' => $post->updated_at?->toAtomString(),
            'keywords' => $post->tag,
            'wordCount' => str_word_count(strip_tags((string) $post->body)),
            'inLanguage' => 'en',
            'author' => ['@type' => 'Organization', '@id' => self::id('business'), 'name' => Content::get('site_name'), 'url' => url('/')],
            'publisher' => ['@type' => 'Organization', '@id' => self::id('business'), 'name' => Content::get('site_name'), 'logo' => ['@type' => 'ImageObject', 'url' => Content::image('logo_light')]],
            'mainEntityOfPage' => $post->url(),
        ]));
    }

    /** A product as a service CHEDCODES provides */
    public static function service(Product $p): string
    {
        return self::json(self::clean([
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $p->name,
            'serviceType' => $p->eyebrow ?: $p->name,
            'description' => $p->seo_description ?: $p->summary,
            'image' => $p->image ? Media::share($p->image) : null,
            'url' => $p->url(),
            'provider' => ['@id' => self::id('business')],
            'areaServed' => ['@type' => 'Place', 'name' => 'Africa'],
        ]));
    }

    public static function project(Project $p): string
    {
        return self::json(self::clean([
            '@context' => 'https://schema.org',
            '@type' => 'CreativeWork',
            'name' => $p->client,
            'description' => $p->seo_description ?: $p->what_we_did,
            'image' => $p->image ? Media::share($p->image) : null,
            'url' => $p->url(),
            'creator' => ['@id' => self::id('business')],
            'genre' => $p->category,
        ]));
    }

    /** [[name, url], ...] ending with the current page's name */
    public static function breadcrumbs(array $trail): string
    {
        $items = [];
        foreach (array_values($trail) as $i => [$name, $url]) {
            $items[] = array_filter(['@type' => 'ListItem', 'position' => $i + 1, 'name' => $name, 'item' => $url]);
        }

        return self::json(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items]);
    }

    /** Questions and answers, which Google and AI assistants can quote directly */
    public static function faq(array $pairs): string
    {
        return self::json(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(
            fn ($qa) => ['@type' => 'Question', 'name' => $qa[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $qa[1]]],
            array_values(array_filter($pairs, fn ($qa) => $qa[0] !== '' && $qa[1] !== '')),
        )]);
    }

    /** Drop empty values, all the way down */
    protected static function clean(array $data): array
    {
        foreach ($data as $k => $v) {
            if (is_array($v)) {
                $v = self::clean($v);
                $data[$k] = $v;
            }
            if ($v === null || $v === '' || $v === [] || (is_array($v) && array_keys($v) === ['@type'])) {
                unset($data[$k]);
            }
        }

        return array_is_list($data) ? array_values($data) : $data;
    }

    protected static function json(array $data): string
    {
        return json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
    }
}
