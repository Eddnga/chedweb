@extends('site.layout')
@section('title', ($tag ? '#' . $tag . ' articles · ' . $c->site_name : $c->blog_seo_title))
@section('description', $c->blog_seo_description)

@section('page_type', 'blog')

@push('head')
<script type="application/ld+json">{!! \App\Support\Schema::breadcrumbs([['Home', route('home')], ['Blog', route('blog.index')]]) !!}</script>
@endpush

@section('content')
<div class="wrap">
    <div class="page-head">
        <div class="crumbs"><a href="{{ route('home') }}">Home</a> / Blog</div>
        <span class="eyebrow">// blog</span>
        <h1>{{ $c->blog_title }}</h1>
        <p>{{ $c->blog_text }}</p>
    </div>
    @if ($tags->count() > 1)
        <div class="tags" style="margin-bottom:28px">
            <a class="tag" href="{{ route('blog.index') }}" style="text-decoration:none;{{ $tag ? '' : 'background:var(--accent);color:var(--on-accent)' }}">#all</a>
            @foreach ($tags as $t)
                <a class="tag" href="{{ route('blog.index', ['tag' => $t]) }}" style="text-decoration:none;{{ $tag === $t ? 'background:var(--accent);color:var(--on-accent)' : '' }}">#{{ $t }}</a>
            @endforeach
        </div>
    @endif
    @if ($posts->isEmpty())
        <div class="empty">Articles are coming soon.</div>
    @else
        <div class="cards cards-3">
            @foreach ($posts as $post)
                @include('site.partials.post-card', ['post' => $post])
            @endforeach
        </div>
        @if ($posts->hasPages())
            <nav class="pager" aria-label="Pages">
                @if ($posts->onFirstPage())<span>← Newer</span>@else<a href="{{ $posts->previousPageUrl() }}">← Newer</a>@endif
                @if ($posts->hasMorePages())<a href="{{ $posts->nextPageUrl() }}">Older →</a>@else<span>Older →</span>@endif
            </nav>
        @endif
    @endif
</div>
<div style="height:80px"></div>
@endsection
