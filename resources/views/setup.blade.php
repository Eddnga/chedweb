<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex, nofollow">
<title>Setup · chedcodes.com</title>
<style>
body{margin:0;font-family:system-ui,sans-serif;background:#06112a;color:#c9d2db;line-height:1.5}
.box{max-width:720px;margin:40px auto;padding:0 20px}
h1{color:#fff;font-size:26px}h2{color:#fff;font-size:18px;margin:0 0 10px}
.card{background:#0a1838;border:1px solid #22397a;border-radius:14px;padding:20px;margin:16px 0}
.ok{color:#3ad19a}.no{color:#ff7a7a}
button{font:inherit;font-weight:700;background:#288eef;color:#06112a;border:0;border-radius:10px;padding:12px 18px;cursor:pointer}
input{font:inherit;width:100%;box-sizing:border-box;padding:10px 12px;border-radius:8px;border:1px solid #22397a;background:#06112a;color:#fff;margin:4px 0 12px}
.msg{background:#0f2f1f;border:1px solid #1f7a4f;color:#fff;padding:12px 14px;border-radius:10px}
pre{white-space:pre-wrap;font-size:12px;color:#93a1b0}
li{margin:4px 0}
</style></head>
<body><div class="box">
<h1>chedcodes.com setup</h1>
@if ($message)<p class="msg">{{ $message }}</p>@endif
<div class="card"><h2>Checks</h2><ul>
@foreach ($checks as [$label, $ok])<li class="{{ $ok ? 'ok' : 'no' }}">{{ $ok ? '✓' : '✗' }} {{ $label }}</li>@endforeach
</ul></div>
<div class="card"><h2>1. Database</h2>
<p>Makes or updates the tables. The first time, it also adds the starting content (services, products, three articles). Safe to press after every update.</p>
<form method="post" action="{{ route('setup.database', $token) }}"><button>Set up / update the database</button></form>
@if ($log)<pre>{{ $log }}</pre>@endif
</div>
<div class="card"><h2>2. First admin</h2>
@if ($hasAdmin)
    <p class="ok">✓ There is an admin. Sign in at <a style="color:#6fb8f7" href="{{ url('/admin') }}">{{ url('/admin') }}</a> and add more people there.</p>
@else
    <form method="post" action="{{ route('setup.admin', $token) }}">
        <label>Your name<input name="name" required></label>
        <label>Email<input type="email" name="email" required></label>
        <label>Password (at least 10 characters)<input type="password" name="password" required autocomplete="new-password"></label>
        <button>Create the admin</button>
    </form>
@endif
</div>
<div class="card"><h2>3. After changing .env</h2>
<form method="post" action="{{ route('setup.clear', $token) }}"><button>Clear saved settings</button></form></div>
<div class="card"><h2>4. When you are done</h2><p>Empty <b>SETUP_TOKEN=</b> in .env so this page disappears, then press button 3 one last time before you do (or delete <code>bootstrap/cache/config.php</code>).</p></div>
</div></body></html>
