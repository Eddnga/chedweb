@extends('site.layout')
@section('title', $post->seo_title ?: $post->title . ' · ' . $c->site_name)
@section('description', (string) ($post->seo_description ?: $post->excerpt))
@section('og_type', 'article')
@if ($post->image)@section('image', \App\Support\Media::share($post->image))@endif
@push('head')
<script type="application/ld+json">{!! \App\Support\Schema::article($post) !!}</script>
<script type="application/ld+json">{!! \App\Support\Schema::breadcrumbs([['Home', route('home')], ['Blog', route('blog.index')], [$post->title, $post->url()]]) !!}</script>
@endpush

@section('page_type', 'blog_post')
@section('item_name', $post->title)
@section('item_category', (string) ($post->tag ?: 'Blog'))

@section('content')
<article class="wrap">
    <div class="page-head" style="max-width:820px">
        <div class="crumbs"><a href="{{ route('home') }}">Home</a> / <a href="{{ route('blog.index') }}">Blog</a>@if ($post->tag) / <a href="{{ route('blog.index', ['tag' => $post->tag]) }}">#{{ $post->tag }}</a>@endif</div>
        <h1>{{ $post->title }}</h1>
        @if ($post->excerpt)<p>{{ $post->excerpt }}</p>@endif
        <div class="meta-line">
            <span>{{ $post->published_at?->format('j M Y') }}</span>
            <span>{{ $post->readingMinutes() }} min read</span>
            @unless ($post->isLive())<span style="color:#ffb020">draft: only you can see this</span>@endunless
        </div>
    </div>
    @if ($post->image)<img class="cover" src="{{ \App\Support\Media::url($post->image) }}" alt="">@endif
    <div class="prose">{!! \App\Support\Html::render($post->body) !!}</div>
    <div class="meta-line" style="margin:32px 0 0">
        <span>share:</span>
        <a href="https://wa.me/?text={{ rawurlencode($post->title . ' ' . $post->url()) }}" target="_blank" rel="noopener">whatsapp</a>
        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ rawurlencode($post->url()) }}" target="_blank" rel="noopener">linkedin</a>
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode($post->url()) }}" target="_blank" rel="noopener">facebook</a>
        <a href="https://x.com/intent/post?url={{ rawurlencode($post->url()) }}&text={{ rawurlencode($post->title) }}" target="_blank" rel="noopener">x</a>
    </div>
</article>
@if ($more->isNotEmpty())
<section class="section"><div class="wrap">
    <div class="section-head"><div><span class="eyebrow">// keep reading</span></div><a class="more" href="{{ route('blog.index') }}">All articles →</a></div>
    <div class="cards cards-3">@foreach ($more as $m)@include('site.partials.post-card', ['post' => $m])@endforeach</div>
</div></section>
@endif
<section class="section tight-top"><div class="wrap">@include('site.partials.contact')</div></section>
@endsection
