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
    <div class="wrap footer-row">
        <img class="logo-dark" src="{{ $c->image('logo_dark') }}" alt="{{ $c->site_name }}">
        <img class="logo-light" src="{{ $c->image('logo_light') }}" alt="{{ $c->site_name }}">
        <nav aria-label="Footer">
            <a href="{{ route('home') }}#services">Services</a>
            @foreach (\App\Models\Product::shown()->get(['name', 'slug']) as $p)
                <a href="{{ $p->url() }}">{{ $p->name }}</a>
            @endforeach
            <a href="{{ route('work.index') }}">Work</a>
            <a href="{{ route('blog.index') }}">Blog</a>
            @foreach ($c->socials() as $name => $url)
                <a href="{{ $url }}" rel="noopener" target="_blank">{{ $name }}</a>
            @endforeach
        </nav>
        <span class="copy">© {{ date('Y') }} {{ $c->site_name }} · {{ $c->place() }}</span>
    </div>
    <div class="wrap footer-nap">
        <span>@if ($c->map_link)<a href="{{ $c->map_link }}" target="_blank" rel="noopener">{{ $c->place(true) }}</a>@else{{ $c->place(true) }}@endif</span>
        @if ($tel = $c->telUrl())<a href="{{ $tel }}">{{ $c->phone }}</a>@endif
        @if ($c->contact_email)<a href="mailto:{{ $c->contact_email }}">{{ $c->contact_email }}</a>@endif
        @if ($hours = $c->hours())<span>{{ implode(' · ', $hours) }}</span>@endif
        @if ($c->google_review_url)<a class="review-btn" href="{{ $c->google_review_url }}" target="_blank" rel="noopener">★ Review us on Google</a>@elseif ($c->google_profile_url)<a class="review-btn" href="{{ $c->google_profile_url }}" target="_blank" rel="noopener">★ See us on Google</a>@endif
    </div>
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
