<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Product;
use App\Models\ServiceGroup;
use Illuminate\Database\Seeder;

/**
 * The content that is on the design today, so the site looks complete from the first visit.
 * Runs once (the setup page skips it when there is already content). Everything can be edited in /admin.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (ServiceGroup::exists() || Product::exists() || Post::exists()) {
            return;
        }

        $groups = [
            ['Get found', 'search', [
                ['SEO & AEO', 'Rank on Google and get recommended by AI assistants.'],
                ['Google Business Profiles', 'Show up on Maps with reviews, hours and photos.'],
                ['Websites', 'Fast, secure sites that turn visitors into calls.'],
            ]],
            ['Look the part', 'star', [
                ['Brand identity & revamps', 'A brand people remember and trust.'],
                ['Graphic & UI design', 'Posts, print and app screens that sell.'],
                ['Creative motion ads', 'Animated ads that stop the scroll.'],
            ]],
            ['Run smoothly', 'chat', [
                ['Business email', 'Your own @company addresses on every device.'],
                ['NFC business cards', 'Share your details with one tap.'],
                ['Tech consultation', 'The right tools and setup, explained simply.'],
            ]],
        ];
        foreach ($groups as $i => [$title, $icon, $services]) {
            $group = ServiceGroup::create(['title' => $title, 'icon' => $icon, 'sort' => $i]);
            foreach ($services as $j => [$name, $summary]) {
                $group->services()->create(['title' => $name, 'summary' => $summary, 'sort' => $j]);
            }
        }

        Product::create([
            'name' => 'CHED Ops', 'slug' => 'ched-ops', 'eyebrow' => 'ops.chedcodes.com', 'headline' => 'CHED Ops',
            'summary' => 'One system for tasks, people and leave, money, sales and your store. Every branch, every country, one login.',
            'body' => "## Run the whole business from one screen\n\nCHED Ops brings your team's daily work into one place:\n\n"
                . "- **Tasks and plans** with reminders, so nothing is forgotten\n- **People**: leave, departments and roles\n"
                . "- **Money**: expenses, petty cash and budgets with approvals\n- **Sales** pipeline and customer service\n"
                . "- **Store and inventory**, with a desk view for the phone\n- **Reports** for management every week\n\n"
                . "Each company gets its own secure address, and every branch and country works from one login.",
            'image' => 'images/ops-store.jpg', 'tags' => 'tasks, hr, finance, sales, inventory, reports',
            'button_text' => 'See packages', 'button_url' => 'https://ops.chedcodes.com',
            'second_button_text' => 'Request a demo', 'second_button_url' => '',
            'is_featured' => true, 'sort' => 0,
        ]);

        Product::create([
            'name' => 'NFC business cards', 'slug' => 'nfc-business-cards', 'eyebrow' => 'nfc business cards', 'headline' => 'Tap. Share. Done.',
            'summary' => 'One tap opens your contact, website, WhatsApp or Google reviews. No app needed. Branded for you and your team.',
            'body' => "## One card, every detail\n\nHold the card near a phone and your details open straight away: save the contact, "
                . "open your website, start a WhatsApp chat or leave a Google review.\n\n- Works with iPhone and Android, no app needed\n"
                . "- Printed with your brand\n- Change the details any time without a new card\n- Team prices for companies",
            'image' => 'images/nfc-card.jpg', 'price_label' => '', 'price_note' => 'per card · team prices',
            'button_text' => 'Order cards', 'button_url' => '', 'sort' => 1,
        ]);

        $posts = [
            ['What is AEO, and why your business needs it now', 'AEO', 'images/seo.jpg', null,
                'People now ask ChatGPT, Gemini and Google\'s AI for recommendations. AEO is how your business becomes the answer.',
                "## Search is turning into answers\n\nMore people now ask an AI assistant a question instead of scrolling through ten links. "
                . "*Answer Engine Optimisation* (AEO) is the work of making sure your business is the one those assistants recommend.\n\n"
                . "## What helps\n\n1. **Clear answers on your site.** Short, direct answers to the questions customers really ask.\n"
                . "2. **Consistent details everywhere.** The same name, address and phone on your site, Google Business Profile and directories.\n"
                . "3. **Reviews.** Assistants trust businesses that real people talk about.\n4. **Structured data.** Hidden labels that tell machines what your page is about.\n\n"
                . "## Where to start\n\nStart with the ten questions you hear most on the phone, and answer each one on your website in plain words."],
            ['Set up your Google Business Profile in 5 steps', 'Google', null, 'pin',
                'Show up on Google Maps with your hours, photos and reviews. Here is how to do it properly.',
                "## Why it matters\n\nWhen someone searches for a business near them, the map results come first. A complete profile gets more calls.\n\n"
                . "## The 5 steps\n\n1. Go to **business.google.com** and add your business name and category.\n2. Add your address, or the area you serve.\n"
                . "3. Verify the business (Google sends a code by phone, email or video).\n4. Fill in everything: hours, phone, website, services and at least ten good photos.\n"
                . "5. Ask your happy customers for a review, and reply to every review.\n\nNeed it done for you? We set up and manage profiles for businesses across Africa."],
            ['How one tap replaces a stack of business cards', 'NFC', null, 'nfc',
                'NFC cards share your contact, website and WhatsApp with one tap. No app, no printing new cards when your details change.',
                "## Paper cards get lost\n\nMost paper business cards end up in a drawer. An NFC card puts your details straight into the other person's phone.\n\n"
                . "## How it works\n\nThe card has a tiny chip. Hold it near a phone and a page opens with your contact, website, WhatsApp and social links. "
                . "One more tap saves you as a contact.\n\n## Why teams like it\n\n- Details can be updated any time\n- Every staff member looks the same, on brand\n- You can see how often cards are tapped"],
        ];
        foreach ($posts as $i => [$title, $tag, $image, $icon, $excerpt, $body]) {
            Post::create(['title' => $title, 'slug' => Post::uniqueSlug($title), 'tag' => $tag, 'image' => $image, 'icon' => $icon,
                'excerpt' => $excerpt, 'body' => $body, 'published_at' => now()->subDays($i + 1)]);
        }

        \App\Support\SeoDefaults::apply();
    }
}
