@extends('site.layout')
@section('title', $project->seo_title ?: $project->client . ' · ' . $c->site_name)
@section('description', (string) ($project->seo_description ?: $project->what_we_did))
@if ($project->image)@section('image', \App\Support\Media::share($project->image))@endif

@section('page_type', 'project')
@section('item_name', $project->client)
@section('item_category', (string) ($project->category ?: 'Work'))

@push('head')
<script type="application/ld+json">{!! \App\Support\Schema::breadcrumbs([['Home', route('home')], ['Work', route('work.index')], [$project->client, $project->url()]]) !!}</script>
<script type="application/ld+json">{!! \App\Support\Schema::project($project) !!}</script>
@endpush

@section('content')
<div class="wrap">
    <div class="page-head">
        <div class="crumbs"><a href="{{ route('home') }}">Home</a> / <a href="{{ route('work.index') }}">Work</a> / {{ $project->client }}</div>
        @if ($project->category)<span class="eyebrow">// {{ \Illuminate\Support\Str::lower($project->category) }}</span>@endif
        <h1>{{ $project->client }}</h1>
        @if ($project->what_we_did)<p>{{ $project->what_we_did }}</p>@endif
        <div class="meta-line">
            @if ($project->result)<span>result: {{ $project->result }}</span>@endif
            @if ($project->url)<a href="{{ $project->url }}" rel="noopener" target="_blank">visit the site →</a>@endif
        </div>
    </div>
    @if ($project->image)<img class="cover" src="{{ \App\Support\Media::url($project->image) }}" alt="{{ $project->client }}">@endif
    <div class="prose" style="padding-bottom:40px">{!! \App\Support\Html::render($project->body) !!}</div>
    @if ($more->isNotEmpty())
        <div class="section-head" style="margin-top:24px"><div><span class="eyebrow">// more work</span></div><a class="more" href="{{ route('work.index') }}">All projects →</a></div>
        <div class="cards cards-4">@foreach ($more as $m)@include('site.partials.work-card', ['project' => $m])@endforeach</div>
    @endif
</div>
<section class="section"><div class="wrap">@include('site.partials.contact')</div></section>
@endsection
