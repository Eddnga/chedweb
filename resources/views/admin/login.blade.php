<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex, nofollow">
<title>Sign in · {{ $c->site_name }}</title>
<script>(function(){var d=document.documentElement,t=null;try{t=localStorage.getItem('theme')}catch(e){}if(t==='light'||t==='dark')d.setAttribute('data-theme',t)})();</script>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/site.css') }}"><link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin grid-bg">
<div class="login-page">
    <div class="login-box">
        <a href="{{ route('home') }}" style="display:block;margin-bottom:22px"><img class="logo-dark" src="{{ $c->image('logo_dark') }}" alt="{{ $c->site_name }}" style="height:46px"><img class="logo-light" src="{{ $c->image('logo_light') }}" alt="{{ $c->site_name }}" style="height:46px"></a>
        <form method="post" action="{{ route('admin.login') }}" class="panel fields">
            @csrf
            <h1 style="font-size:24px">Sign in to the admin</h1>
            @if ($errors->any())<div class="flash err" style="margin:0">{{ $errors->first() }}</div>@endif
            <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"></div>
            <div class="field"><label for="password">Password</label><input id="password" type="password" name="password" required autocomplete="current-password"></div>
            <label class="check"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
            <button class="btn btn-primary" style="justify-content:center">Sign in</button>
        </form>
    </div>
</div>
</body>
</html>
