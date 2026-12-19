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
    /**
     * Page text: the words and pictures on the pages ("Page text & photos" in the admin).
     * type: text, textarea, image, url, email, list (one item per line)
     */
    public const FIELDS = [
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
        'Questions (FAQ)' => [
            'faq_title' => ['Heading', 'text', 'Questions people ask us.'],
            'faqs' => ['Questions and answers (one per line: Question | Answer). Shown on the home page and given to Google and AI assistants, so answer plainly and truthfully.', 'list',
                "How much does a website cost with CHEDCODES? | It depends on the number of pages and what the site needs to do. After a free call you get a clear, fixed quote before any work starts.\n"
                . "How long does it take to build a website? | It depends on the size of the site. You get a timeline with your quote and can see progress every week while we build.\n"
                . "What is AEO and does my business need it? | AEO (Answer Engine Optimisation) helps your business get recommended when people ask ChatGPT, Gemini or Google's AI for a service. If customers search for what you sell, it helps you get found.\n"
                . "Can you set up and manage my Google Business Profile? | Yes. We create or claim your profile, fill in your hours, photos and services, and help you collect reviews so you show up on Google Maps.\n"
                . "Do you work with businesses outside Kenya? | Yes. We are based in Nairobi and work with businesses across Africa, remotely and in person.\n"
                . "What are NFC business cards and do they need an app? | They are business cards with a small chip. Tap one on a phone and your contact, website or WhatsApp opens. No app is needed on most modern phones.\n"
                . "What is CHED Ops? | CHED Ops is our business management system for tasks, HR and leave, expenses, budgets, sales, store and reports, for companies with one or many branches.\n"
                . "Do you help after the website is live? | Yes. We train your team and keep improving the site, its search ranking and its content after launch.\n"
                . "How do I get started? | Send the request form on this page or message us on WhatsApp. We reply within a day to book a free call."],
        ],
        'Blog' => [
            'blog_title' => ['Heading', 'text', 'Learn how to grow online.'],
            'blog_text' => ['Text on the Blog page', 'textarea', 'Plain-language guides on websites, Google, AI search, branding and running your business.'],
            'blog_seo_title' => ['Blog page title (Google)', 'text', 'Blog: Websites, SEO, AEO & Growing Online | CHEDCODES'],
            'blog_seo_description' => ['Blog page description (Google)', 'textarea', 'Plain-language guides on websites, Google, SEO, AEO and AI search, branding and NFC cards, to help African businesses get found and win customers.'],
        ],
        'Contact form' => [
            'contact_title' => ['Heading', 'text', 'Tell us what you need. We reply within a day.'],
            'contact_needs' => ['Choices under "What do you need?" (one per line)', 'list', "A website\nSEO & AEO\nGoogle Business Profile\nBrand identity or revamp\nMotion ads\nNFC business cards\nCHED Ops\nTech consultation"],
            'contact_thanks' => ['Message after someone sends the form', 'text', 'Thank you. We have your request and will reply within a day.'],
        ],
        'Newsletter & footer' => [
            'newsletter_title' => ['Newsletter heading', 'text', 'Tips to grow your business online, once a month.'],
            'newsletter_text' => ['Newsletter text', 'text', 'No spam. Unsubscribe any time.'],
            'marquee_1' => ['Scrolling text, first part', 'text', 'CHED CODES'],
            'marquee_2' => ['Scrolling text, outlined part', 'text', 'MADE FOR AFRICA BY AFRICANS'],
        ],
    ];

    /**
     * Site settings: who the business is, how to reach it, where it is found online, and how it looks
     * on Google and in link previews ("Site settings" in the admin). Used across the site and in the
     * information given to Google, Bing and AI assistants, so keep it the same as on Google Business Profile.
     */
    public const SETTINGS = [
        'Business details' => [
            'site_name' => ['Business name', 'text', 'CHEDCODES'],
            'tagline' => ['Tagline', 'text', 'the data universe'],
            'street_address' => ['Street address (building, street)', 'text', ''],
            'city' => ['Town or city', 'text', 'Nairobi'],
            'country' => ['Country', 'text', 'Kenya'],
            'country_code' => ['Country code (2 letters)', 'text', 'KE'],
            'postal_code' => ['Postal address or code', 'text', ''],
            'opening_hours' => ['Opening hours (one per line, e.g. Mo-Fr 08:00-17:00 or Sa 09:00-13:00)', 'list', "Mo-Fr 08:00-17:00"],
            'map_link' => ['Google Maps link to your business', 'url', ''],
            'founded' => ['Year the business started (optional)', 'text', ''],
            'languages' => ['Languages you serve customers in (one per line)', 'list', "English\nSwahili"],
        ],
        'Contact & WhatsApp' => [
            'contact_email' => ['Email shown on the site', 'email', 'hello@chedcodes.com'],
            'phone' => ['Phone number shown on the site (with country code, e.g. +254 712 345 678)', 'text', ''],
            'whatsapp' => ['WhatsApp number (country code first, numbers only, e.g. 254712345678)', 'text', ''],
            'whatsapp_country_code' => ['Country code for numbers people type starting with 0', 'text', '254'],
            'notify_email' => ['Send new requests to this email (not shown on the site)', 'email', ''],
        ],
        'Social media' => [
            'social_facebook' => ['Facebook link', 'url', ''],
            'social_instagram' => ['Instagram link', 'url', ''],
            'social_linkedin' => ['LinkedIn link', 'url', ''],
            'social_tiktok' => ['TikTok link', 'url', ''],
            'social_youtube' => ['YouTube link', 'url', ''],
            'social_x' => ['X (Twitter) link', 'url', ''],
        ],
        'Google & reviews' => [
            'google_profile_url' => ['Google Business Profile link (your listing on Google)', 'url', ''],
            'google_review_url' => ['Google "write a review" link (Business Profile → Ask for reviews)', 'url', ''],
        ],
        'Search & sharing' => [
            'seo_title' => ['Home page title (Google)', 'text', 'Web Design, SEO & Business Software in Kenya | CHEDCODES'],
            'seo_description' => ['Home page description (Google)', 'textarea', 'CHEDCODES builds fast websites, SEO and AEO, Google Business Profiles, brands, motion ads, NFC business cards and CHED Ops software for businesses in Africa.'],
            'seo_keywords' => ['What you want to be found for (one per line; used for Google and the AI summary llms.txt)', 'list', "web design Nairobi\nwebsite design Kenya\nSEO and AEO services\nGoogle Business Profile setup\nbrand identity design\nmotion ads\nNFC business cards Kenya\nbusiness management software Africa"],
            'share_image' => ['Picture shown when a link is shared on WhatsApp, Facebook, LinkedIn or X (1200×630)', 'image', 'images/share-card.jpg'],
            'site_icon' => ['Site icon (square, at least 512×512; shown in browser tabs and on phones)', 'image', 'images/icons/icon-512.png'],
            'logo_dark' => ['Logo for the dark theme', 'image', 'images/logo-dark-bg.png'],
            'logo_light' => ['Logo for the light theme', 'image', 'images/logo-light-bg.png'],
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
        foreach (self::FIELDS + self::SETTINGS as $fields) {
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
        foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn', 'tiktok' => 'TikTok', 'youtube' => 'YouTube', 'x' => 'X'] as $k => $label) {
            if ($url = self::get("social_{$k}")) {
                $out[$label] = $url;
            }
        }

        return $out;
    }

    /** "Nairobi, Kenya" (or the street address too, with $full) */
    public static function place(bool $full = false): string
    {
        return implode(', ', array_filter([$full ? self::get('street_address') : null, self::get('city'), self::get('country')]));
    }

    /** "Mo-Fr 08:00-17:00" ─► "Mon–Fri 8:00–17:00", for showing on the page */
    public static function hours(): array
    {
        $days = ['Mo' => 'Mon', 'Tu' => 'Tue', 'We' => 'Wed', 'Th' => 'Thu', 'Fr' => 'Fri', 'Sa' => 'Sat', 'Su' => 'Sun'];

        return array_map(function ($line) use ($days) {
            $line = preg_replace_callback('/\b(Mo|Tu|We|Th|Fr|Sa|Su)\b/', fn ($m) => $days[$m[1]], $line);
            $line = preg_replace('/(?<=[A-Za-z])-(?=[A-Za-z])/', '–', $line);
            $line = preg_replace('/\b0(\d):/', '$1:', $line);

            return preg_replace('/(\d{1,2}:\d{2})-(\d{1,2}:\d{2})/', '$1–$2', $line);
        }, self::lines('opening_hours'));
    }

    /** Opening hours as Google reads them ("Mo-Fr 08:00-17:00"), ignoring lines it would not understand */
    public static function hoursForSchema(): array
    {
        return array_values(array_filter(self::lines('opening_hours'),
            fn ($l) => (bool) preg_match('/^(Mo|Tu|We|Th|Fr|Sa|Su)([-,](Mo|Tu|We|Th|Fr|Sa|Su))*( \d{2}:\d{2}-\d{2}:\d{2})?$/', $l)));
    }

    public static function telUrl(): ?string
    {
        $n = preg_replace('/[^\d+]/', '', self::get('phone'));

        return $n ? 'tel:' . $n : null;
    }

    public static function whatsappUrl(?string $text = null): ?string
    {
        $n = preg_replace('/\D+/', '', self::get('whatsapp'));

        return $n ? "https://wa.me/{$n}" . ($text ? '?text=' . rawurlencode($text) : '') : null;
    }
}
