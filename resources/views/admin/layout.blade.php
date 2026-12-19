@php
    use App\Support\Icons;
    $newRequests = \App\Models\Enquiry::where('status', 'new')->count();
    $menu = [
        ['Dashboard', 'admin.dashboard', 'admin.dashboard', 'home', null],
        ['Requests', 'admin.enquiries.index', 'admin.enquiries.*', 'inbox', $newRequests ?: null],
        ['Subscribers', 'admin.subscribers.index', 'admin.subscribers.*', 'mail', null],
        ['Visitor insights', 'admin.insights', 'admin.insights*', 'chart', null],
        'Website',
        ['Page text & photos', 'admin.content', 'admin.content*', 'type', null],
        ['Services', 'admin.services', 'admin.services*', 'grid', null],
        ['Products', 'admin.products.index', 'admin.products.*', 'box', null],
        ['Work', 'admin.projects.index', 'admin.projects.*', 'briefcase', null],
        ['Blog', 'admin.posts.index', 'admin.posts.*', 'file', null],
        ['Testimonials', 'admin.testimonials.index', 'admin.testimonials.*', 'quote', null],
        'Settings',
        ['Site settings', 'admin.settings', 'admin.settings*', 'settings', null],
        ['Analytics & search', 'admin.analytics', 'admin.analytics*', 'globe', null],
        ['People & password', 'admin.users.index', 'admin.users.*', 'key', null],
    ];
    $me = auth()->user();
    $initials = \Illuminate\Support\Str::of($me->name)->explode(' ')->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('');
@endphp
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Admin') · {{ $c->site_name }}</title>
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48"><link rel="icon" type="image/png" href="{{ asset('images/icons/icon-32.png') }}">
<script>(function(){var d=document.documentElement,t=null;try{t=localStorage.getItem('theme')}catch(e){}if(t==='light'||t==='dark')d.setAttribute('data-theme',t);d.setAttribute('data-theme-now',t||(matchMedia('(prefers-color-scheme: light)').matches?'light':'dark'))})();</script>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ @filemtime(public_path('css/site.css')) }}">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ @filemtime(public_path('css/admin.css')) }}">
@stack('head')
</head>
<body class="admin">
<div class="admin-shell">
    <aside class="sidebar" aria-label="Admin menu">
        <a href="{{ route('admin.dashboard') }}" class="brand"><img class="logo-dark" src="{{ $c->image('logo_dark') }}" alt="{{ $c->site_name }}"><img class="logo-light" src="{{ $c->image('logo_light') }}" alt="{{ $c->site_name }}"></a>
        @foreach ($menu as $item)
            @if (is_string($item))
                <div class="group">{{ $item }}</div>
            @else
                @php([$label, $route, $match, $icon, $count] = $item)
                <a href="{{ route($route) }}" class="nav {{ request()->routeIs($match) ? 'on' : '' }}" @if (request()->routeIs($match)) aria-current="page" @endif>{!! Icons::admin($icon) !!}<span>{{ $label }}</span>@if ($count)<span class="count">{{ $count }}</span>@endif</a>
            @endif
        @endforeach
        <div class="foot">
            <a href="{{ route('home') }}" target="_blank" class="nav">{!! Icons::admin('external') !!}<span>View the website</span></a>
            <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="nav">{!! Icons::admin('logout') !!}<span>Sign out</span></button></form>
            <div class="me"><span class="avatar">{{ $initials }}</span><span><b>{{ $me->name }}</b><small>{{ $me->email }}</small></span></div>
        </div>
    </aside>
    <div class="main">
        <header class="topbar">
            <button type="button" class="icon-btn menu-toggle" data-menu aria-label="Menu">{!! Icons::admin('menu') !!}</button>
            <span class="crumb">@yield('crumb', $c->site_name . ' admin')</span>
            <div class="actions">
                <a href="{{ route('admin.posts.index', ['new' => 1]) }}" class="btn btn-primary btn-xs">{!! Icons::admin('plus', 16) !!} New article</a>
                <button type="button" class="icon-btn" data-theme-toggle aria-label="Switch light and dark"><span class="sun">{!! Icons::admin('sun') !!}</span><span class="moon">{!! Icons::admin('moon') !!}</span></button>
            </div>
        </header>
        <main class="content">
            @yield('content')
        </main>
    </div>
</div>

@if (session('ok'))
    <div class="toast" role="status">{!! Icons::admin('trend', 18) !!}<span>{{ session('ok') }}</span><button type="button" data-dismiss aria-label="Close">{!! Icons::admin('x', 16) !!}</button></div>
@elseif ($errors->any())
    <div class="toast err" role="alert"><span>Please check: {{ $errors->first() }}</span><button type="button" data-dismiss aria-label="Close">{!! Icons::admin('x', 16) !!}</button></div>
@endif

@stack('modals')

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
  document.querySelectorAll('tr[data-href]').forEach(function (tr) { tr.addEventListener('click', function (e) { if (!e.target.closest('a,button,form,input')) location.href = tr.dataset.href; }); });
  document.querySelectorAll('form[data-confirm]').forEach(function (f) { f.addEventListener('submit', function (e) { if (!confirm(f.dataset.confirm)) e.preventDefault(); }); });

  // Pop-up windows: any button with data-open="id" opens <dialog id="id">
  document.addEventListener('click', function (e) {
    var o = e.target.closest('[data-open]');
    if (o) { var m = document.getElementById(o.dataset.open); if (m) { e.preventDefault(); m.showModal(); var f = m.querySelector('input:not([type=hidden]),select,textarea'); f && f.focus(); } }
    var c = e.target.closest('[data-close]');
    if (c) { e.preventDefault(); c.closest('dialog').close(); }
    var x = e.target.closest('[data-dismiss]');
    if (x) x.parentElement.remove();
  });
  document.querySelectorAll('dialog.modal').forEach(function (m) {
    // Clicking outside closes it, unless something was typed (so nothing is lost by accident)
    m.addEventListener('input', function () { m.dataset.dirty = '1'; });
    m.addEventListener('click', function (e) { if (e.target === m && !m.dataset.dirty) m.close(); });
    if (m.hasAttribute('data-open-now')) m.showModal();
  });
  setTimeout(function () { var t = document.querySelector('.toast:not(.err)'); t && t.remove(); }, 5000);

  // Google lengths: a live counter under each SEO box (empty boxes count the text Google would use instead)
  document.querySelectorAll('[data-limit]').forEach(function (el) {
    var max = +el.dataset.limit, out = document.createElement('span');
    out.className = 'counter';
    el.insertAdjacentElement('afterend', out);
    function update() {
      var n = (el.value || el.placeholder || '').trim().length, using = !el.value.trim() && el.placeholder;
      out.textContent = n + ' / ' + max + (using ? ' (using the original text)' : '') + (n > max ? ' · Google will cut this short' : n < max * .5 ? ' · could say more' : ' · good length');
      out.className = 'counter ' + (n > max ? 'over' : n < max * .5 ? 'short' : 'ok');
    }
    el.addEventListener('input', update); update();
  });

  // A Google result preview on edit forms
  document.querySelectorAll('[data-serp]').forEach(function (box) {
    var form = box.closest('form');
    function val(names) { for (var i = 0; i < names.length; i++) { var el = form.querySelector('[name="' + names[i] + '"]'); if (el && el.value.trim()) return el.value.trim(); } return ''; }
    function update() {
      var name = val(['title', 'name', 'client']), slug = val(['slug']) || name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
      var title = val(['seo_title']) || (name ? name + ' · ' + box.dataset.suffix : 'Your page title');
      var desc = val(['seo_description', 'excerpt', 'summary', 'what_we_did']) || 'Add a Google description so people know why to click.';
      box.querySelector('.serp-url').textContent = box.dataset.site + ' › ' + (slug || '…');
      box.querySelector('.serp-title').textContent = title.length > 60 ? title.slice(0, 59) + '…' : title;
      box.querySelector('.serp-desc').textContent = desc.length > 160 ? desc.slice(0, 157) + '…' : desc;
    }
    form.addEventListener('input', update); update();
  });
})();

// Big photos (straight from a phone or camera) are often bigger than the server accepts.
// Shrink them in the browser before they are sent: at most 2000px wide or tall, as a good-quality JPEG.
(function () {
  var MAX = 2000, LIMIT = 1.5 * 1024 * 1024;
  document.addEventListener('change', function (e) {
    var input = e.target;
    if (!input.matches || !input.matches('input[type=file][accept^="image"]') || !input.files || !input.files[0]) return;
    var file = input.files[0];
    if (!/^image\/(jpeg|png|webp)$/.test(file.type) || (file.size <= LIMIT)) return;
    var img = new Image(), url = URL.createObjectURL(file);
    img.onload = function () {
      var scale = Math.min(1, MAX / Math.max(img.width, img.height));
      var c = document.createElement('canvas');
      c.width = Math.round(img.width * scale); c.height = Math.round(img.height * scale);
      var ctx = c.getContext('2d');
      if (file.type !== 'image/jpeg') { ctx.fillStyle = '#ffffff'; ctx.fillRect(0, 0, c.width, c.height); }
      ctx.drawImage(img, 0, 0, c.width, c.height);
      URL.revokeObjectURL(url);
      var keepPng = file.type === 'image/png' && file.size < 4 * 1024 * 1024 && scale === 1;
      if (keepPng) return;
      c.toBlob(function (blob) {
        if (!blob || blob.size >= file.size) return;
        try {
          var dt = new DataTransfer();
          dt.items.add(new File([blob], file.name.replace(/\.[^.]+$/, '') + '.jpg', { type: 'image/jpeg' }));
          input.files = dt.files;
        } catch (err) {}
      }, 'image/jpeg', 0.86);
    };
    img.onerror = function () { URL.revokeObjectURL(url); };
    img.src = url;
  }, true);
})();
</script>
@stack('scripts')
</body>
</html>
