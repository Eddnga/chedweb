<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

/**
 * The website's editable text, photos and contact details.
 *
 * Every field the admin "Page text & photos" screen shows is listed in FIELDS, grouped by section,
 * with the text that is on the site until someone changes it. Values are cached and the cache is
 * cleared on every save.
 */
class Content
{
    /** type: text, textarea, image, url, email, list (one item per line) */
    public const FIELDS = [
        'Site & SEO' => [
            'site_name' => ['Site name', 'text', 'CHEDCODES'],
            'seo_title' => ['Home page title (Google)', 'text', 'Web Design, SEO & Business Software in Kenya | CHEDCODES'],
            'seo_description' => ['Home page description (Google)', 'textarea', 'CHEDCODES builds fast websites, SEO and AEO, Google Business Profiles, brands, motion ads, NFC business cards and CHED Ops software for businesses in Africa.'],
            'seo_keywords' => ['What you want to be found for (one per line, used in the AI summary llms.txt)', 'list', "web design Nairobi\nwebsite design Kenya\nSEO and AEO services\nGoogle Business Profile setup\nbrand identity design\nmotion ads\nNFC business cards Kenya\nbusiness management software Africa"],
            'logo_dark' => ['Logo for the dark theme', 'image', 'images/logo-dark-bg.png'],
            'logo_light' => ['Logo for the light theme', 'image', 'images/logo-light-bg.png'],
            'share_image' => ['Picture shown when a link is shared on WhatsApp, Facebook, LinkedIn or X (1200×630)', 'image', 'images/share-card.jpg'],
            'site_icon' => ['Site icon (square, at least 512×512; shown in browser tabs and on phones)', 'image', 'images/icons/icon-512.png'],
        ],
        'Top of the page' => [
            'hero_eyebrow' => ['Small line above the headline', 'text', '> chedcodes --the-data-universe'],
            'hero_title' => ['Headline', 'text', 'Get found. Look sharp.'],
            'hero_highlight' => ['Headline, blue part', 'text', 'Run smarter.'],
            'hero_text' => ['Text under the headline', 'textarea', 'We build websites, brands, ads and business software that bring in customers, and keep your company running smoothly.'],
            'hero_button' => ['Main button', 'text', 'Book a free call'],
            'hero_button_2' => ['Second button', 'text', 'See what we do'],
            'hero_tags' => ['Little tags (one per line)', 'list', "websites\nseo + aeo\ngoogle business\nmotion ads\nnfc cards\nched ops"],
            'hero_image' => ['Big screenshot', 'image', 'images/ops-sales.jpg'],
            'hero_url_bar' => ['Text in the screenshot\'s address bar', 'text', 'yourcompany.ops.chedcodes.com'],
            'hero_phone_image' => ['Phone screenshot', 'image', 'images/ops-store-desk-phone.jpg'],
            'hero_card_title' => ['Blue card, title', 'text', 'YOUR BRAND'],
            'hero_card_text' => ['Blue card, small text', 'text', 'Tap to save contact'],
        ],
        'Services' => [
            'services_title' => ['Heading', 'text', 'Three things every growing business needs. We do all of them.'],
            'services_text' => ['Text', 'textarea', 'Get found online, look like the brand you are, and run the business from one clear screen.'],
            'services_image' => ['Photo', 'image', 'images/laptop-dashboard.jpg'],
        ],
        'Products' => [
            'products_title' => ['Heading', 'text', 'Ready-made tools, set up for you.'],
        ],
        'Work' => [
            'work_title' => ['Heading', 'text', 'Built with brands across Africa.'],
            'work_text' => ['Text on the Work page', 'textarea', 'Websites, brands, ads and systems we have built for businesses across Africa.'],
            'work_seo_title' => ['Work page title (Google)', 'text', 'Our Work: Websites, Brands & Systems in Africa | CHEDCODES'],
            'work_seo_description' => ['Work page description (Google)', 'textarea', 'See websites, brand identities, motion ads and business systems CHEDCODES has built for companies in Kenya, Zimbabwe and across Africa.'],
        ],
        'How we work' => [
            'about_title' => ['Heading', 'text', 'From first call to launch, in four steps.'],
            'about_image' => ['Team photo', 'image', 'images/team.jpg'],
            'about_caption' => ['Caption on the photo', 'text', 'we sit with you, then we build'],
            'steps' => ['Steps (one per line: Title | text)', 'list', "Talk | A free call about your goals.\nPlan | A clear quote and timeline.\nBuild | Weekly progress you can see.\nGrow | Launch, train, keep improving."],
        ],
        'Testimonials' => [
            'testimonials_title' => ['Heading', 'text', 'What our clients say.'],
        ],
        'Blog' => [
            'blog_title' => ['Heading', 'text', 'Learn how to grow online.'],
            'blog_text' => ['Text on the Blog page', 'textarea', 'Plain-language guides on websites, Google, AI search, branding and running your business.'],
            'blog_seo_title' => ['Blog page title (Google)', 'text', 'Blog: Websites, SEO, AEO & Growing Online | CHEDCODES'],
            'blog_seo_description' => ['Blog page description (Google)', 'textarea', 'Plain-language guides on websites, Google, SEO, AEO and AI search, branding and NFC cards, to help African businesses get found and win customers.'],
        ],
        'Contact' => [
            'contact_title' => ['Heading', 'text', 'Tell us what you need. We reply within a day.'],
            'contact_email' => ['Email shown on the site', 'email', 'hello@chedcodes.com'],
            'whatsapp' => ['WhatsApp number (with country code, e.g. 254712345678)', 'text', ''],
            'whatsapp_country_code' => ['Country code for numbers people type starting with 0', 'text', '254'],
            'contact_needs' => ['Choices under "What do you need?" (one per line)', 'list', "A website\nSEO & AEO\nGoogle Business Profile\nBrand identity or revamp\nMotion ads\nNFC business cards\nCHED Ops\nTech consultation"],
            'contact_thanks' => ['Message after someone sends the form', 'text', 'Thank you. We have your request and will reply within a day.'],
            'notify_email' => ['Send new requests to this email (not shown on the site)', 'email', ''],
        ],
        'Newsletter & footer' => [
            'newsletter_title' => ['Newsletter heading', 'text', 'Tips to grow your business online, once a month.'],
            'newsletter_text' => ['Newsletter text', 'text', 'No spam. Unsubscribe any time.'],
            'marquee_1' => ['Scrolling text, first part', 'text', 'CHED CODES'],
            'marquee_2' => ['Scrolling text, outlined part', 'text', 'MADE FOR AFRICA BY AFRICANS'],
            'footer_location' => ['Footer: place', 'text', 'Nairobi, Kenya'],
            'social_facebook' => ['Facebook link', 'url', ''],
            'social_instagram' => ['Instagram link', 'url', ''],
            'social_linkedin' => ['LinkedIn link', 'url', ''],
            'social_tiktok' => ['TikTok link', 'url', ''],
            'social_x' => ['X (Twitter) link', 'url', ''],
        ],
    ];

    /** Recommended length for Google, shown as a live counter in the admin */
    public static function limit(string $key): ?int
    {
        return match (true) {
            str_ends_with($key, 'seo_title') => 60,
            str_ends_with($key, 'seo_description') => 160,
            default => null,
        };
    }

    public static function definition(string $key): ?array
    {
        foreach (self::FIELDS as $fields) {
            if (isset($fields[$key])) {
                return $fields[$key];
            }
        }

        return null;
    }

    /** @return array<string, string|null> every saved value */
    public static function all(): array
    {
        try {
            return Cache::rememberForever('site.settings', fn () => Setting::pluck('value', 'key')->all());
        } catch (\Throwable) {
            return [];   // before the tables exist (setup page); nothing is cached then
        }
    }

    public static function get(string $key, ?string $default = null): string
    {
        $saved = self::all()[$key] ?? null;
        if ($saved !== null && $saved !== '') {
            return $saved;
        }

        return $default ?? (string) (self::definition($key)[2] ?? '');
    }

    /** One item per line */
    public static function lines(string $key): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', self::get($key)))));
    }

    /** "Title | text" lines ─► [[title, text], ...] */
    public static function pairs(string $key): array
    {
        return array_map(fn ($l) => array_map('trim', explode('|', $l, 2)) + [1 => ''], self::lines($key));
    }

    /** The address of a photo field (an upload or one of the built-in pictures) */
    public static function image(string $key): string
    {
        return Media::url(self::get($key));
    }

    public static function set(array $values): void
    {
        foreach ($values as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        self::forget();
    }

    public static function forget(): void
    {
        Cache::forget('site.settings');
    }

    /** Social links that are filled in: [name => url] */
    public static function socials(): array
    {
        $out = [];
        foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn', 'tiktok' => 'TikTok', 'x' => 'X'] as $k => $label) {
            if ($url = self::get("social_{$k}")) {
                $out[$label] = $url;
            }
        }

        return $out;
    }

    public static function whatsappUrl(?string $text = null): ?string
    {
        $n = preg_replace('/\D+/', '', self::get('whatsapp'));

        return $n ? "https://wa.me/{$n}" . ($text ? '?text=' . rawurlencode($text) : '') : null;
    }
}
