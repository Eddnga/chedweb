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

it('serves a sitemap and robots.txt', function () {
    $this->get('/sitemap.xml')->assertOk()->assertSee('/blog/', false);
    $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin');
});
