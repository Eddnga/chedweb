<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex, nofollow">
<title>Sign in · {{ $c->site_name }}</title>
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48"><link rel="icon" type="image/png" href="{{ asset('images/icons/icon-32.png') }}">
<script>(function(){var d=document.documentElement,t=null;try{t=localStorage.getItem('theme')}catch(e){}if(t==='light'||t==='dark')d.setAttribute('data-theme',t)})();</script>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/site.css') }}"><link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin">
<div class="login-page">
    <div class="login-art grid-bg">
        <img src="{{ $c->image('logo_dark') }}" alt="{{ $c->site_name }}" style="height:44px;width:auto;align-self:flex-start">
        <div>
            <span class="mono" style="color:#6fb8f7;font-size:13px">// admin</span>
            <h2>Run your website from one screen.</h2>
            <p style="max-width:420px;margin-top:12px">Requests, subscribers, products, work and articles, all in one place.</p>
        </div>
        <span class="mono" style="font-size:12px;color:#93a1b0">© {{ date('Y') }} {{ $c->site_name }}</span>
    </div>
    <div class="login-form">
        <form method="post" action="{{ route('admin.login') }}" class="login-box fields">
            @csrf
            <div><h1 style="font-size:28px">Welcome back</h1><p class="muted" style="margin:6px 0 0">Sign in to manage chedcodes.com.</p></div>
            @if ($errors->any())<div class="toast err" style="position:static;animation:none;box-shadow:none;max-width:none">{{ $errors->first() }}</div>@endif
            <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"></div>
            <div class="field"><label for="password">Password</label><input id="password" type="password" name="password" required autocomplete="current-password"></div>
            <label class="check"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
            <button class="btn btn-primary" style="justify-content:center">Sign in</button>
        </form>
    </div>
</div>
</body>
</html>
