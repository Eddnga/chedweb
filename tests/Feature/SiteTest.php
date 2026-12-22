<?php

use App\Models\Enquiry;
use App\Models\Post;
use App\Models\Product;
use App\Models\Subscriber;
use App\Models\User;
use App\Notifications\NewEnquiry;
use App\Support\Content;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Notification;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('shows the home page with the starting content', function () {
    $this->get('/')->assertOk()
        ->assertSee('Get found. Look sharp.')
        ->assertSee('SEO &amp; AEO', false)
        ->assertSee('CHED Ops')
        ->assertSee('Tap. Share. Done.')
        ->assertSee('What is AEO, and why your business needs it now')
        ->assertSee('data-theme-toggle', false);
});

it('shows product, blog and work pages, and hides drafts from visitors', function () {
    $this->get('/products/nfc-business-cards')->assertOk()->assertSee('One card, every detail');
    $post = Post::first();
    $this->get($post->url())->assertOk()->assertSee($post->title);
    $this->get('/blog')->assertOk();
    $this->get('/work')->assertOk()->assertSee('coming soon');

    $post->update(['published_at' => null]);
    $this->get($post->url())->assertNotFound();
    $this->actingAs(User::factory()->create())->get($post->url())->assertOk()->assertSee('draft');
});

it('saves a request from the form and emails the team', function () {
    Notification::fake();
    Content::set(['notify_email' => 'team@chedcodes.com']);

    $this->post('/request', ['name' => 'Tendai Moyo', 'phone' => '0772 123 456', 'need' => 'A website', 'message' => 'Hi'])
        ->assertRedirect()->assertSessionHas('enquiry_sent');

    $e = Enquiry::sole();
    expect($e->name)->toBe('Tendai Moyo')->and($e->status)->toBe('new');
    Notification::assertSentOnDemand(NewEnquiry::class);
});

it('links a product order to its product, needs a way to reply, and ignores bots', function () {
    $nfc = Product::where('slug', 'nfc-business-cards')->first();
    $this->post('/request', ['name' => 'Rudo', 'email' => 'rudo@example.com', 'product_id' => $nfc->id])->assertSessionHasNoErrors();
    expect(Enquiry::sole()->product_id)->toBe($nfc->id)->and(Enquiry::sole()->need)->toBe('NFC business cards');

    $this->post('/request', ['name' => 'No contact'])->assertSessionHasErrors(['phone', 'email'], null, 'enquiry');
    $this->post('/request', ['name' => 'Bot', 'email' => 'bot@x.com', 'website' => 'spam'])->assertRedirect();
    expect(Enquiry::count())->toBe(1);
});

it('subscribes once per email, and unsubscribes with the link', function () {
    $this->post('/subscribe', ['email' => 'Reader@Example.com'])->assertSessionHas('subscribed');
    $this->post('/subscribe', ['email' => 'reader@example.com']);
    expect(Subscriber::count())->toBe(1);

    $s = Subscriber::first();
    $this->get($s->unsubscribeUrl())->assertOk()->assertSee('You are unsubscribed.');
    expect($s->fresh()->unsubscribed_at)->not->toBeNull();
});

it('keeps the admin behind a sign-in', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
    $this->get('/admin/enquiries')->assertRedirect('/admin/login');

    $user = User::factory()->create(['password' => 'a-long-password']);
    $this->post('/admin/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
    // Signing in goes back to the page that asked for it (here the requests list)
    $this->post('/admin/login', ['email' => $user->email, 'password' => 'a-long-password'])->assertRedirect('/admin/enquiries');
    $this->get('/admin')->assertOk()->assertSee('New requests');
});

it('lets the admin edit page text, products, articles and requests', function () {
    $this->actingAs(User::factory()->create());

    $this->post('/admin/content', ['section' => 'Top of the page', 'hero_title' => 'Grow faster.'])->assertRedirect();
    $this->get('/')->assertSee('Grow faster.');

    $this->post('/admin/products', ['name' => 'Website care plan', 'summary' => 'Updates and backups every month.', 'price_label' => '$30', 'is_active' => '1', 'sort' => 5])
        ->assertRedirect();
    expect(Product::where('slug', 'website-care-plan')->exists())->toBeTrue();
    $this->get('/')->assertSee('Website care plan');

    $this->post('/admin/posts', ['title' => 'Five ways to get more reviews', 'tag' => 'Google', 'body' => "## One\n\nAsk.", 'published_at' => now()->format('Y-m-d\TH:i')])->assertRedirect();
    $this->get('/blog/five-ways-to-get-more-reviews')->assertOk()->assertSee('<h2>One</h2>', false);

    $e = Enquiry::create(['name' => 'Kim', 'phone' => '0712345678']);
    $this->put("/admin/enquiries/{$e->id}", ['status' => 'won', 'notes' => 'Paid'])->assertRedirect();
    expect($e->fresh()->status)->toBe('won');
    $this->get('/admin/enquiries/export')->assertOk()->assertDownload()->assertSee('Kim');
    $this->get('/admin/subscribers/export')->assertOk()->assertDownload();
});

it('opens the Add form in a pop-up, and reopens it when something is missing', function () {
    $this->actingAs(User::factory()->create());

    $this->get('/admin/posts/create')->assertRedirect('/admin/posts?new=1');
    $this->get('/admin/posts?new=1')->assertOk()->assertSee('id="add-modal"', false)->assertSee('data-open-now', false)->assertSee('summernote', false);

    $this->from('/admin/posts')->post('/admin/posts', ['_modal' => 'create', 'tag' => 'SEO'])->assertRedirect('/admin/posts')->assertSessionHasErrors('title');
    $this->get('/admin/posts')->assertSee('data-open-now', false);
    $this->get('/admin/products?new=1')->assertOk()->assertSee('Add product');
    $this->get('/admin/subscribers')->assertOk()->assertSee('id="add-subscriber"', false);
    $this->get('/admin/users')->assertOk()->assertSee('id="add-person"', false);
    $this->get('/admin/services')->assertOk()->assertSee('id="add-card"', false);
});

it('cleans what the rich editor saves', function () {
    $this->actingAs(User::factory()->create());

    $this->post('/admin/posts', [
        'title' => 'Rich article',
        'published_at' => now()->format('Y-m-d\TH:i'),
        'body' => '<h2>Plan</h2><p onclick="steal()">Hello <script>alert(1)</script><a href="javascript:alert(1)">bad</a> <a href="https://chedcodes.com">good</a></p>'
            . '<p style="text-align: center; background: url(x)">mid</p><iframe src="https://www.youtube.com/embed/abc"></iframe><iframe src="https://evil.example/x"></iframe>',
    ])->assertRedirect();

    $body = Post::where('slug', 'rich-article')->value('body');
    expect($body)->toContain('<h2>Plan</h2>')
        ->toContain('href="https://chedcodes.com"')
        ->toContain('style="text-align: center"')
        ->toContain('youtube.com/embed/abc')
        ->not->toContain('onclick')->not->toContain('<script')->not->toContain('javascript:')->not->toContain('url(x)')->not->toContain('evil.example');

    $this->get('/blog/rich-article')->assertOk()->assertSee('<h2>Plan</h2>', false);

    // An empty editor saves nothing
    $this->post('/admin/posts', ['title' => 'Empty', 'body' => '<p><br></p>']);
    expect(Post::where('slug', 'empty')->value('body'))->toBeNull();
});

it('strips raw HTML from articles', function () {
    $post = Post::first();
    $post->update(['body' => "Hello <script>alert(1)</script> [x](javascript:alert(1))"]);
    $this->get($post->url())->assertDontSee('<script>alert(1)</script>', false)->assertDontSee('javascript:alert', false);
});

it('shows pages that have no description or photo', function () {
    $p = Product::create(['name' => 'Bare product', 'slug' => 'bare-product', 'is_active' => true]);
    $this->get($p->url())->assertOk()->assertSee('Bare product');
    $post = Post::create(['title' => 'Bare post', 'slug' => 'bare-post', 'published_at' => now()]);
    $this->get($post->url())->assertOk()->assertSee('Bare post');
});

it('gives every page search titles, descriptions, icons and a 1200×630 share picture', function () {
    $this->get('/')->assertOk()
        ->assertSee('<title>Web Design, SEO &amp; Business Software in Kenya | CHEDCODES</title>', false)
        ->assertSee('property="og:image:width" content="1200"', false)
        ->assertSee('name="twitter:card" content="summary_large_image"', false)
        ->assertSee('images/icons/apple-touch-icon.png', false)
        ->assertSee('site.webmanifest', false)
        ->assertSee('rel="preload" as="image"', false)
        ->assertSee('"@context":"https://schema.org","@type":"ProfessionalService"', false)
        ->assertDontSee('&amp;amp;', false);
    $this->get('/products/ched-ops')->assertSee('<title>CHED Ops: Business Management Software for Africa</title>', false);
    $this->get('/blog/what-is-aeo-and-why-your-business-needs-it-now')->assertSee('Answer Engine Optimisation is and four simple steps', false)
        ->assertSee('"@type":"BlogPosting"', false)->assertDontSee('__contextArgs', false);
    $this->get('/work')->assertSee('<title>Our Work: Websites, Brands &amp; Systems in Africa | CHEDCODES</title>', false);
    $this->get('/blog')->assertSee('Blog: Websites, SEO, AEO &amp; Growing Online', false);

    foreach (\App\Support\SeoDefaults::PRODUCTS + \App\Support\SeoDefaults::POSTS as $seo) {
        expect(mb_strlen($seo['seo_title']))->toBeLessThanOrEqual(60)->and(mb_strlen($seo['seo_description']))->toBeLessThanOrEqual(160);
    }
});

it('keeps SEO text already written in the admin', function () {
    Product::where('slug', 'ched-ops')->update(['seo_title' => 'My own title']);
    \App\Support\SeoDefaults::apply();
    expect(Product::where('slug', 'ched-ops')->value('seo_title'))->toBe('My own title');
});

it('writes an llms.txt summary for AI assistants', function () {
    $this->get('/llms.txt')->assertOk()->assertSee('# CHEDCODES', false)->assertSee('## Services', false)->assertSee('- SEO & AEO (Get found)', false)
        ->assertSee('## Products', false)->assertSee('[CHED Ops](', false)->assertSee('## Guides', false);
});

it('counts visits privately, without bots or the team', function () {
    $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0) Mobile Safari/604.1'])->get('/')->assertOk();
    $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (Linux; Android 14) Chrome/120 Mobile', 'Referer' => 'https://www.google.com/'])->get('/blog');
    $this->withHeaders(['User-Agent' => 'Googlebot/2.1'])->get('/');
    $this->withHeaders(['User-Agent' => 'Mozilla/5.0 Chrome/120'])->get('/nothing-here')->assertNotFound();

    $rows = \Illuminate\Support\Facades\DB::table('page_views')->orderBy('id')->get();
    expect($rows)->toHaveCount(3)
        ->and($rows[0]->path)->toBe('/')->and($rows[0]->device)->toBe('Mobile')->and($rows[0]->browser)->toBe('Safari')
        ->and($rows[0]->title)->toContain('CHEDCODES')
        ->and($rows[1]->referrer)->toBe('google.com')
        ->and($rows[2]->title)->toBe('404 Not found');

    // Signed in to the admin: not counted
    $this->actingAs(User::factory()->create())->withHeaders(['User-Agent' => 'Mozilla/5.0 Chrome/120'])->get('/');
    expect(\Illuminate\Support\Facades\DB::table('page_views')->count())->toBe(3);

    $this->get('/admin/insights?d=30')->assertOk()->assertSee('Visitor insights')->assertSee('Most viewed pages')->assertSee('google.com');
    $this->get('/admin')->assertOk()->assertSee('Visitors, last 30 days');
});

it('connects Google Analytics, Search Console and Bing from the admin', function () {
    $this->get('/')->assertDontSee('googletagmanager', false);

    $this->actingAs(User::factory()->create());
    $this->post('/admin/analytics', [
        'ga_id' => "<script async src=\"https://www.googletagmanager.com/gtag/js?id=G-AB12CD34EF\"></script>",
        'google_verification' => '<meta name="google-site-verification" content="abc123XYZ_verify" />',
        'bing_verification' => 'B1NGCODE1234',
    ])->assertRedirect();
    $this->get('/admin/analytics')->assertOk()->assertSee('G-AB12CD34EF');

    // The team, signed in, is not tracked by Google either
    $this->get('/')->assertDontSee('googletagmanager', false);
    auth()->logout();

    $this->get('/')->assertOk()
        ->assertSee('id=G-AB12CD34EF', false)->assertSee('data-page-type="home"', false)
        ->assertSee('<meta name="google-site-verification" content="abc123XYZ_verify">', false)
        ->assertSee('<meta name="msvalidate.01" content="B1NGCODE1234">', false);
    $this->get('/products/nfc-business-cards')->assertSee('data-item-name="NFC business cards"', false);
});

it('keeps business details in Site settings and shows them where Google looks', function () {
    $this->actingAs(User::factory()->create());
    $this->get('/admin/settings')->assertOk()->assertSee('Business details')->assertSee('Google &amp; reviews', false);

    $this->post('/admin/settings', ['section' => 'Business details', 'site_name' => 'CHEDCODES', 'street_address' => 'Westlands Business Park, Waiyaki Way',
        'city' => 'Nairobi', 'country' => 'Kenya', 'country_code' => 'ke', 'opening_hours' => "Mo-Fr 08:00-17:00\nSa 09:00-13:00",
        'map_link' => 'https://maps.app.goo.gl/abc'])->assertRedirect();
    $this->post('/admin/settings', ['section' => 'Contact & WhatsApp', 'contact_email' => 'hello@chedcodes.com', 'phone' => '+254 712 345 678', 'whatsapp' => '+254 712-345-678'])->assertRedirect();
    $this->post('/admin/settings', ['section' => 'Google & reviews', 'google_review_url' => 'https://g.page/r/abc/review'])->assertRedirect();
    $this->post('/admin/settings', ['section' => 'Social media', 'social_youtube' => 'http://youtube.com/@x'])->assertSessionHasErrors('social_youtube');
    expect(\App\Support\Content::get('whatsapp'))->toBe('254712345678')->and(\App\Support\Content::get('country_code'))->toBe('KE');
    auth()->logout();

    $this->get('/')->assertOk()
        ->assertSee('Westlands Business Park, Waiyaki Way, Nairobi, Kenya')
        ->assertSee('Mon–Fri 8:00–17:00 · Sat 9:00–13:00')
        ->assertSee('Review us on Google')
        ->assertSee('href="tel:+254712345678"', false)
        ->assertSee('"openingHours":["Mo-Fr 08:00-17:00","Sa 09:00-13:00"]', false)
        ->assertSee('"streetAddress":"Westlands Business Park, Waiyaki Way"', false)
        ->assertSee('"addressCountry":"KE"', false);
});

it('answers common questions for Google and AI assistants', function () {
    $this->get('/')->assertOk()->assertSee('Questions people ask us.')->assertSee('"@type":"FAQPage"', false)->assertSee('What is AEO and does my business need it?');
    $this->get('/llms.txt')->assertSee('## Questions', false)->assertSee('**How do I get started?**', false);
});

it('adds breadcrumbs and page details for Google on inner pages', function () {
    $this->get('/products/nfc-business-cards')->assertSee('"@type":"BreadcrumbList"', false)->assertSee('"@type":"Service"', false);
    $this->get('/blog/what-is-aeo-and-why-your-business-needs-it-now')->assertSee('"@type":"BreadcrumbList"', false);
    $this->get('/work')->assertSee('"@type":"BreadcrumbList"', false);
    $this->get('/sitemap.xml')->assertSee('<image:loc>', false);
});

it('tells Bing about new pages only on the live site', function () {
    \Illuminate\Support\Facades\Http::fake(['api.indexnow.org/*' => \Illuminate\Support\Facades\Http::response('', 200)]);
    $this->withoutDefer();

    // On a PC or in tests nothing is sent
    \App\Support\IndexNow::pingSoon(['https://chedcodes.com/blog/local-test']);
    \Illuminate\Support\Facades\Http::assertNothingSent();

    // On the live site the new page goes to IndexNow with the site's key
    config(['app.url' => 'https://chedcodes.com']);
    \Illuminate\Support\Facades\URL::forceRootUrl('https://chedcodes.com');
    expect(\App\Support\IndexNow::ping(['https://chedcodes.com/blog/live-post', 'https://other.site/x']))->toBeTrue();
    \Illuminate\Support\Facades\Http::assertSent(fn ($r) => $r->url() === 'https://api.indexnow.org/indexnow'
        && $r['host'] === 'chedcodes.com'
        && $r['urlList'] === ['https://chedcodes.com/blog/live-post']
        && $r['key'] === \App\Support\IndexNow::key());

    $this->get('/indexnow-key.txt')->assertOk()->assertSee(\App\Support\IndexNow::key());
});

it('serves a sitemap and robots.txt', function () {
    $this->get('/sitemap.xml')->assertOk()->assertSee('/blog/', false);
    $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin');
});

it('sends safe headers and keeps the admin out of search', function () {
    $this->get('/')->assertOk()
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    $this->get('/admin/login')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
});

it('opens every Add form from the dashboard quick actions', function () {
    $this->actingAs(User::factory()->create());
    foreach (['products', 'projects', 'posts', 'testimonials'] as $list) {
        $this->get("/admin/{$list}?new=1")->assertOk();
    }
});
