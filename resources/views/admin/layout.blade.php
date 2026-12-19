@php
    $newRequests = \App\Models\Enquiry::where('status', 'new')->count();
    $menu = [
        ['Dashboard', 'admin.dashboard', 'admin.dashboard', null],
        ['Requests', 'admin.enquiries.index', 'admin.enquiries.*', $newRequests ?: null],
        ['Subscribers', 'admin.subscribers.index', 'admin.subscribers.*', null],
        '// website',
        ['Page text & photos', 'admin.content', 'admin.content*', null],
        ['Services', 'admin.services', 'admin.services*', null],
        ['Products', 'admin.products.index', 'admin.products.*', null],
        ['Work', 'admin.projects.index', 'admin.projects.*', null],
        ['Blog', 'admin.posts.index', 'admin.posts.*', null],
        ['Testimonials', 'admin.testimonials.index', 'admin.testimonials.*', null],
        '// settings',
        ['People & password', 'admin.users.index', 'admin.users.*', null],
    ];
@endphp
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>@yield('title', 'Admin') · {{ $c->site_name }}</title>
<link rel="icon" href="{{ $c->image('logo_light') }}">
<script>(function(){var d=document.documentElement,t=null;try{t=localStorage.getItem('theme')}catch(e){}if(t==='light'||t==='dark')d.setAttribute('data-theme',t);d.setAttribute('data-theme-now',t||(matchMedia('(prefers-color-scheme: light)').matches?'light':'dark'))})();</script>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ @filemtime(public_path('css/site.css')) }}">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ @filemtime(public_path('css/admin.css')) }}">
</head>
<body class="admin">
<div class="mobile-bar">
    <button type="button" class="theme-btn" data-menu aria-label="Menu"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
    <img class="logo-dark" src="{{ $c->image('logo_dark') }}" alt=""><img class="logo-light" src="{{ $c->image('logo_light') }}" alt="">
</div>
<div class="admin-shell">
    <aside class="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="brand"><img class="logo-dark" src="{{ $c->image('logo_dark') }}" alt="{{ $c->site_name }}"><img class="logo-light" src="{{ $c->image('logo_light') }}" alt="{{ $c->site_name }}"></a>
        @foreach ($menu as $item)
            @if (is_string($item))
                <div class="group">{{ $item }}</div>
            @else
                @php([$label, $route, $match, $count] = $item)
                <a href="{{ route($route) }}" class="nav {{ request()->routeIs($match) ? 'on' : '' }}">{{ $label }}@if ($count)<span class="count">{{ $count }}</span>@endif</a>
            @endif
        @endforeach
        <div class="foot">
            <a href="{{ route('home') }}" target="_blank" class="nav">View the website ↗</a>
            <button type="button" class="nav" data-theme-toggle style="all:unset;cursor:pointer;padding:10px 12px;border-radius:10px;font-size:14px;color:var(--text)">Switch light / dark</button>
            <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="nav" style="all:unset;cursor:pointer;padding:10px 12px;font-size:14px;color:var(--muted)">Sign out ({{ auth()->user()->name }})</button></form>
        </div>
    </aside>
    <main class="main">
        @if (session('ok'))<div class="flash" role="status">{{ session('ok') }}</div>@endif
        @if ($errors->any())<div class="flash err" role="alert">Please check: {{ $errors->first() }}</div>@endif
        @yield('content')
    </main>
</div>
<script>
(function () {
  var d = document.documentElement, mq = matchMedia('(prefers-color-scheme: light)');
  function system() { return mq.matches ? 'light' : 'dark'; }
  document.querySelectorAll('[data-theme-toggle]').forEach(function (b) {
    b.addEventListener('click', function () {
      var next = d.getAttribute('data-theme-now') === 'light' ? 'dark' : 'light';
      try { next === system() ? localStorage.removeItem('theme') : localStorage.setItem('theme', next); } catch (e) {}
      next === system() ? d.removeAttribute('data-theme') : d.setAttribute('data-theme', next);
      d.setAttribute('data-theme-now', next);
    });
  });
  document.querySelectorAll('[data-menu]').forEach(function (b) { b.addEventListener('click', function (e) { e.stopPropagation(); document.body.classList.toggle('menu-open'); }); });
  document.addEventListener('click', function (e) { if (document.body.classList.contains('menu-open') && !e.target.closest('.sidebar')) document.body.classList.remove('menu-open'); });
  document.querySelectorAll('tr[data-href]').forEach(function (tr) { tr.addEventListener('click', function (e) { if (!e.target.closest('a,button,form')) location.href = tr.dataset.href; }); });
  document.querySelectorAll('form[data-confirm]').forEach(function (f) { f.addEventListener('submit', function (e) { if (!confirm(f.dataset.confirm)) e.preventDefault(); }); });
})();
</script>
@stack('scripts')
</body>
</html>
