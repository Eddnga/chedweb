@extends('admin.layout')
@section('title', 'Analytics & search')
@section('crumb', 'Settings / Analytics & search')
@php($I = \App\Support\Icons::class)
@section('content')
<div class="page-head">
    <div><h1>Analytics & search</h1><p>Connect Google Analytics, Google Search Console and Bing. Visitor insights work on their own without any of these.</p></div>
</div>
<div class="kpis">
    <div class="kpi {{ $ga ? 'green' : 'amber' }}"><span class="ico">{!! $I::admin('chart', 20) !!}</span><div><b style="font-size:20px">{{ $ga ?: 'Not connected' }}</b><br><span>Google Analytics</span></div></div>
    <div class="kpi {{ $google ? 'green' : 'amber' }}"><span class="ico">{!! $I::admin('globe', 20) !!}</span><div><b style="font-size:20px">{{ $google ? 'Code added' : 'Not verified' }}</b><br><span>Google Search Console</span></div></div>
    <div class="kpi {{ $bing ? 'green' : '' }}"><span class="ico">{!! $I::admin('globe', 20) !!}</span><div><b style="font-size:20px">{{ $bing ? 'Code added' : 'Not added' }}</b><br><span>Bing Webmaster</span></div></div>
</div>
<div class="grid-main">
    <form method="post" action="{{ route('admin.analytics.update') }}" class="card-a">
        @csrf
        <div class="card-head"><h2>Codes</h2></div>
        <div class="fields">
            @foreach ($fields as $key => [$label, $help])
                <div class="field">
                    <label for="a-{{ $key }}">{{ $label }}</label>
                    <input id="a-{{ $key }}" type="text" name="{{ $key }}" value="{{ old($key, $saved[$key] ?? '') }}" autocomplete="off" spellcheck="false">
                    <span class="help">{{ $help }}</span>
                </div>
            @endforeach
        </div>
        <div class="form-actions"><button class="btn btn-primary btn-sm2">Save</button></div>
    </form>
    <div class="card-a" style="margin:0">
        <div class="card-head"><h2>Give these to Google & Bing</h2></div>
        <p class="muted" style="margin-top:0;font-size:13.5px">After verifying, submit the sitemap in Search Console → Sitemaps.</p>
        <div class="fields">
            @foreach (['Sitemap' => route('sitemap'), 'Robots file' => url('robots.txt'), 'AI summary (llms.txt)' => route('llms'), 'Blog feed (RSS)' => route('blog.feed'), 'IndexNow key file (Bing)' => route('indexnow.key')] as $label => $u)
                <div class="field">
                    <span class="label">{{ $label }}</span>
                    <div style="display:flex;gap:6px"><input class="input" readonly value="{{ $u }}" onclick="this.select()"><button type="button" class="btn btn-ghost btn-xs" onclick="navigator.clipboard.writeText(@js($u)); this.textContent='Copied'">Copy</button></div>
                </div>
            @endforeach
        </div>
        <div class="section-title" style="margin:18px 0 10px">Open</div>
        <div style="display:flex;flex-direction:column;gap:8px;font-size:14px">
            <a href="https://search.google.com/search-console" target="_blank" rel="noopener">Google Search Console ↗</a>
            <a href="https://analytics.google.com/" target="_blank" rel="noopener">Google Analytics ↗</a>
            <a href="https://www.bing.com/webmasters" target="_blank" rel="noopener">Bing Webmaster Tools ↗</a>
            <a href="https://business.google.com/" target="_blank" rel="noopener">Google Business Profile ↗</a>
            <a href="https://pagespeed.web.dev/analysis?url={{ rawurlencode(url('/')) }}" target="_blank" rel="noopener">PageSpeed test for this site ↗</a>
            <a href="https://search.google.com/test/rich-results?url={{ rawurlencode(url('/')) }}" target="_blank" rel="noopener">Rich results test (schema) ↗</a>
            <a href="https://developers.facebook.com/tools/debug/?q={{ rawurlencode(url('/')) }}" target="_blank" rel="noopener">Link preview check (Facebook / WhatsApp) ↗</a>
        </div>
        <p class="muted" style="font-size:12.5px;margin:16px 0 0">On the live site, every new or changed product, project and article is sent to Bing straight away through IndexNow (Bing also feeds ChatGPT and Copilot search). Nothing to set up.</p>
        <p class="muted" style="font-size:12.5px;margin:10px 0 0">Page titles and descriptions for Google are content, so they are in Site settings, Page text & photos and on each product, project and article.</p>
    </div>
</div>
@endsection
