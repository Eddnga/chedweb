@extends('site.layout')
@section('title', $c->work_seo_title)
@section('description', $c->work_seo_description)

@section('page_type', 'work')

@push('head')
<script type="application/ld+json">{!! \App\Support\Schema::breadcrumbs([['Home', route('home')], ['Work', route('work.index')]]) !!}</script>
@endpush

@section('content')
<div class="wrap">
    <div class="page-head">
        <div class="crumbs"><a href="{{ route('home') }}">Home</a> / Work</div>
        <span class="eyebrow">// work</span>
        <h1>{{ $c->work_title }}</h1>
        <p>{{ $c->work_text }}</p>
    </div>
    @if ($categories->count() > 1)
        <div class="tags" style="margin-bottom:28px">
            <a class="tag" href="{{ route('work.index') }}" style="text-decoration:none;{{ $category ? '' : 'background:var(--accent);color:var(--on-accent)' }}">all</a>
            @foreach ($categories as $cat)
                <a class="tag" href="{{ route('work.index', ['category' => $cat]) }}" style="text-decoration:none;{{ $category === $cat ? 'background:var(--accent);color:var(--on-accent)' : '' }}">{{ \Illuminate\Support\Str::lower($cat) }}</a>
            @endforeach
        </div>
    @endif
    @if ($projects->isEmpty())
        <div class="empty">Projects are coming soon.</div>
    @else
        <div class="cards cards-4" style="padding-bottom:40px">
            @foreach ($projects as $project)
                @include('site.partials.work-card', ['project' => $project])
            @endforeach
        </div>
    @endif
</div>
<section class="section"><div class="wrap">@include('site.partials.contact')</div></section>
@endsection
