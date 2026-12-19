@php
    // Text set with @section('title', ...) arrives already escaped: decode it so it is escaped exactly once below
    $plain = fn ($v) => html_entity_decode(trim(strip_tags((string) $v)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $title = $plain($__env->yieldContent('title')) ?: $c->seo_title;
    $description = \Illuminate\Support\Str::limit($plain($__env->yieldContent('description')) ?: $c->seo_description, 200);
    // Link previews always get a 1200×630 picture (a cut-to-size copy of the page's photo, or the share card)
    $image = $plain($__env->yieldContent('image')) ?: \App\Support\Media::share($c->get('share_image'));
    $customIcon = ! empty(\App\Support\Content::all()['site_icon']);
    $nav = [['Services', route('home') . '#services', false], ['Products', route('home') . '#products', false],
        ['Work', route('work.index'), request()->routeIs('work.*')], ['Blog', route('blog.index'), request()->routeIs('blog.*')],
        ['About', route('home') . '#about', false]];
@endphp
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $title }}</title>
<meta name="description" content="{{ \Illuminate\Support\Str::limit($description, 160) }}">
<link rel="canonical" href="{{ url()->current() }}">
<meta name="robots" content="@yield('robots', 'index, follow, max-image-preview:large')">

{{-- Link previews: WhatsApp, Facebook, LinkedIn, X, Telegram, Slack --}}
<meta property="og:type" content="@yield('og_type', 'website')">
<meta property="og:site_name" content="{{ $c->site_name }}">
<meta property="og:locale" content="en_KE">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ $image }}">
<meta property="og:image:secure_url" content="{{ $image }}">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{{ $title }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $image }}">
@stack('meta')
@if ($code = \App\Http\Controllers\Admin\AnalyticsController::code('google_verification'))<meta name="google-site-verification" content="{{ $code }}">@endif
@if ($code = \App\Http\Controllers\Admin\AnalyticsController::code('bing_verification'))<meta name="msvalidate.01" content="{{ $code }}">@endif

{{-- Icons: browser tabs, bookmarks, phone home screens --}}
@if ($customIcon)
    <link rel="icon" href="{{ $c->image('site_icon') }}">
    <link rel="apple-touch-icon" href="{{ $c->image('site_icon') }}">
@else
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/icons/icon-32.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/icons/icon-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/icons/apple-touch-icon.png') }}">
@endif
<link rel="manifest" href="{{ asset('site.webmanifest') }}">
<meta name="theme-color" content="#06112a" media="(prefers-color-scheme: dark)">
<meta name="theme-color" content="#f5f8fc" media="(prefers-color-scheme: light)">
<link rel="alternate" type="application/rss+xml" title="{{ $c->site_name }} blog" href="{{ route('blog.feed') }}">
{{-- Pick the theme before anything is drawn: the visitor's choice, else their device's setting --}}
<script>(function(){var d=document.documentElement,t=null;try{t=localStorage.getItem('theme')}catch(e){}if(t==='light'||t==='dark')d.setAttribute('data-theme',t);d.setAttribute('data-theme-now',t||(matchMedia('(prefers-color-scheme: light)').matches?'light':'dark'))})();</script>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ @filemtime(public_path('css/site.css')) }}">
<script type="application/ld+json">{!! \App\Support\Schema::organization() !!}</script>
@stack('head')
{{-- Google Analytics: only when connected in the admin, and never for the team while signed in --}}
@if (($ga = \App\Http\Controllers\Admin\AnalyticsController::gaId()) && ! auth()->check())
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $ga }}"></script>
<script src="{{ asset('js/ga.js') }}?v={{ @filemtime(public_path('js/ga.js')) }}" data-ga="{{ $ga }}" data-page-type="@yield('page_type', 'page')" data-item-name="@yield('item_name')" data-item-category="@yield('item_category')"></script>
@endif
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<div class="grid-bg">
<header class="site-header wrap">
    <a href="{{ route('home') }}" class="brand" aria-label="{{ $c->site_name }} home">
        <img class="logo-dark" src="{{ $c->image('logo_dark') }}" alt="{{ $c->site_name }}">
        <img class="logo-light" src="{{ $c->image('logo_light') }}" alt="{{ $c->site_name }}">
    </a>
    <div class="nav-desktop">
        <nav aria-label="Main">
            @foreach ($nav as [$label, $href, $active])
                <a href="{{ $href }}" @if ($active) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
        <a href="{{ route('home') }}#contact" class="btn btn-primary btn-sm">{{ $c->hero_button }}</a>
    </div>
    <div class="nav-tools">
        <button type="button" class="theme-btn" data-theme-toggle aria-label="Switch between light and dark">
            <svg class="sun" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
            <svg class="moon" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 14.5A8 8 0 1 1 9.5 4a6.5 6.5 0 0 0 10.5 10.5z"/></svg>
        </button>
        <button type="button" class="menu-btn" aria-expanded="false" aria-label="Open menu">
            <svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#06112a" stroke-width="2.2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
    </div>
</header>
@yield('hero')
</div>

<main id="main">
@yield('content')
</main>

<footer class="site-footer">
    <div class="wrap newsletter" id="newsletter">
        <div>
            <h3>{{ $c->newsletter_title }}</h3>
            <p>{{ $c->newsletter_text }}</p>
        </div>
        @if (session('subscribed'))
            <div class="notice" role="status">{{ session('subscribed') }}</div>
        @else
            <form method="post" action="{{ route('subscribe') }}">
                @csrf
                <input type="hidden" name="source" value="{{ request()->path() }}">
                <div class="hp" aria-hidden="true"><label>Leave empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                <label class="skip" for="sub-email">Your email</label>
                <input id="sub-email" type="email" name="email" required placeholder="you@company.com" autocomplete="email" value="{{ old('email') }}">
                <button class="btn btn-primary btn-md" type="submit">Subscribe</button>
            </form>
            @error('email', 'subscribe')<p class="error" style="color:#ff7a7a;flex-basis:100%">{{ $message }}</p>@enderror
        @endif
    </div>
    <div class="marquee" aria-hidden="true">
        <div class="marquee-track">
            @for ($i = 0; $i < 4; $i++)
                <span><span class="solid">{{ $c->marquee_1 }}</span><span class="star">✱</span><span class="outline">{{ $c->marquee_2 }}</span><span class="star">✱</span></span>
            @endfor
        </div>
    </div>
    @php
        $footerServices = \App\Models\Service::where('is_active', true)->whereHas('group')->orderBy('service_group_id')->orderBy('sort')->limit(9)->pluck('title');
        $footerProducts = \App\Models\Product::shown()->get(['name', 'slug']);
        $social = ['Facebook' => 'M14 8h3V4h-3a4 4 0 0 0-4 4v2H8v4h2v6h4v-6h3l1-4h-4V8z',
            'Instagram' => 'M7 3h10a4 4 0 0 1 4 4v10a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V7a4 4 0 0 1 4-4zm5 5a4 4 0 1 0 0 8 4 4 0 0 0 0-8zm5.5-1.5h.01',
            'LinkedIn' => 'M4 9h4v11H4zM6 3.5a2 2 0 1 1 0 4 2 2 0 0 1 0-4zM10 9h4v1.6c.6-1 1.8-1.9 3.6-1.9 3.2 0 4.4 2 4.4 5.3V20h-4v-5.3c0-1.5-.3-2.7-1.8-2.7s-2.2 1.1-2.2 2.7V20h-4z',
            'TikTok' => 'M15 3c.3 2.3 1.9 4 4 4.3v3.2c-1.5 0-2.9-.5-4-1.3V15a6 6 0 1 1-6-6v3.3A2.7 2.7 0 1 0 11.7 15V3z',
            'YouTube' => 'M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8zM10 15V9l5.2 3z',
            'X' => 'M4 4l6.6 8.8L4.3 20H6l5.4-6.1L16 20h4l-7-9.3L18.9 4h-1.7l-5 5.6L8 4z'];
    @endphp
    <div class="wrap footer-grid">
        <div class="footer-brand">
            <a href="{{ route('home') }}" aria-label="{{ $c->site_name }} home">
                <img class="logo-dark" src="{{ $c->image('logo_dark') }}" alt="{{ $c->site_name }}">
                <img class="logo-light" src="{{ $c->image('logo_light') }}" alt="{{ $c->site_name }}">
            </a>
            <p>{{ $c->hero_text }}</p>
            @if ($c->socials())
                <div class="footer-social">
                    @foreach ($c->socials() as $name => $url)
                        <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $c->site_name }} on {{ $name }}" title="{{ $name }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="{{ $social[$name] ?? '' }}"/></svg></a>
                    @endforeach
                </div>
            @endif
            @if ($c->google_review_url)
                <a class="review-btn" href="{{ $c->google_review_url }}" target="_blank" rel="noopener"><span aria-hidden="true">★★★★★</span> Review us on Google</a>
            @elseif ($c->google_profile_url)
                <a class="review-btn" href="{{ $c->google_profile_url }}" target="_blank" rel="noopener"><span aria-hidden="true">★</span> See us on Google</a>
            @endif
        </div>

        <nav class="footer-col" aria-label="Services">
            <h4>Services</h4>
            @foreach ($footerServices as $title)
                <a href="{{ route('home') }}#services">{{ $title }}</a>
            @endforeach
        </nav>

        <nav class="footer-col" aria-label="Products and company">
            @if ($footerProducts->isNotEmpty())
                <h4>Products</h4>
                @foreach ($footerProducts as $p)
                    <a href="{{ $p->url() }}">{{ $p->name }}</a>
                @endforeach
            @endif
            <h4 @if ($footerProducts->isNotEmpty()) style="margin-top:22px" @endif>Company</h4>
            <a href="{{ route('home') }}#about">How we work</a>
            <a href="{{ route('work.index') }}">Our work</a>
            <a href="{{ route('blog.index') }}">Blog</a>
            <a href="{{ route('home') }}#faq">Questions</a>
        </nav>

        <div class="footer-col footer-contact">
            <h4>Get in touch</h4>
            @if ($wa = $c->whatsappUrl('Hello CHEDCODES'))
                <a href="{{ $wa }}" target="_blank" rel="noopener"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20l1.3-4A8 8 0 1 1 8 18.7z"/></svg>Chat on WhatsApp</a>
            @endif
            @if ($tel = $c->telUrl())
                <a href="{{ $tel }}"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg>{{ $c->phone }}</a>
            @endif
            @if ($c->contact_email)
                <a href="mailto:{{ $c->contact_email }}"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>{{ $c->contact_email }}</a>
            @endif
            <span class="footer-line">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-6-5.5-6-10a6 6 0 0 1 12 0c0 4.5-6 10-6 10z"/><circle cx="12" cy="11" r="2.2"/></svg>
                @if ($c->map_link)<a href="{{ $c->map_link }}" target="_blank" rel="noopener">{{ $c->place(true) }}</a>@else<span>{{ $c->place(true) }}</span>@endif
            </span>
            @if ($hours = $c->hours())
                <span class="footer-line"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><span>{!! implode('<br>', array_map('e', $hours)) !!}</span></span>
            @endif
            <a href="{{ route('home') }}#contact" class="btn btn-primary btn-sm footer-cta">{{ $c->hero_button }}</a>
        </div>
    </div>
    <div class="wrap"><div class="footer-bottom">
        <span>© {{ date('Y') }} {{ $c->site_name }} · {{ $c->place() }}</span>
        <span class="footer-bottom-links">
            <a href="{{ route('sitemap') }}">Sitemap</a>
            <a href="{{ route('blog.feed') }}">RSS</a>
            <button type="button" data-theme-toggle class="footer-theme">Light / dark</button>
        </span>
    </div></div>
</footer>

<script>
(function () {
  var d = document.documentElement, mq = matchMedia('(prefers-color-scheme: light)');
  function system() { return mq.matches ? 'light' : 'dark'; }
  function saved() { try { return localStorage.getItem('theme'); } catch (e) { return null; } }
  document.querySelectorAll('[data-theme-toggle]').forEach(function (b) {
    b.addEventListener('click', function () {
      var next = d.getAttribute('data-theme-now') === 'light' ? 'dark' : 'light';
      // Going back to what the device uses: follow the device again from now on
      try { next === system() ? localStorage.removeItem('theme') : localStorage.setItem('theme', next); } catch (e) {}
      next === system() ? d.removeAttribute('data-theme') : d.setAttribute('data-theme', next);
      d.setAttribute('data-theme-now', next);
    });
  });
  mq.addEventListener && mq.addEventListener('change', function () { if (!saved()) d.setAttribute('data-theme-now', system()); });
  document.querySelectorAll('.menu-btn').forEach(function (b) {
    b.addEventListener('click', function () { var h = b.closest('header'); b.setAttribute('aria-expanded', h.classList.toggle('open')); });
  });
  document.querySelectorAll('.nav-desktop a').forEach(function (a) {
    a.addEventListener('click', function () { var h = a.closest('header'); h && h.classList.remove('open'); });
  });
})();
</script>
</body>
</html>
