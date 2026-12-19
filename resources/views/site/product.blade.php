@extends('site.layout')
@section('title', $product->seo_title ?: $product->name . ' · ' . $c->site_name)
@section('description', (string) ($product->seo_description ?: $product->summary))
@if ($product->image)@section('image', \App\Support\Media::share($product->image))@endif

@section('page_type', 'product')
@section('item_name', $product->name)
@section('item_category', 'Products')

@push('head')
<script type="application/ld+json">{!! \App\Support\Schema::breadcrumbs([['Home', route('home')], ['Products', route('home') . '#products'], [$product->name, $product->url()]]) !!}</script>
<script type="application/ld+json">{!! \App\Support\Schema::service($product) !!}</script>
@endpush

@section('content')
<div class="wrap">
    <div class="page-head">
        <div class="crumbs"><a href="{{ route('home') }}">Home</a> / <a href="{{ route('home') }}#products">Products</a> / {{ $product->name }}</div>
        @if ($product->eyebrow)<span class="eyebrow">{{ $product->eyebrow }}</span>@endif
        <h1>{{ $product->headline ?: $product->name }}</h1>
        @if ($product->summary)<p>{{ $product->summary }}</p>@endif
        @if ($product->tagList())<div class="tags">@foreach ($product->tagList() as $tag)<span class="tag">{{ $tag }}</span>@endforeach</div>@endif
    </div>
    <div class="two-col" style="padding-bottom:64px">
        <div>
            @if ($product->image)<img class="cover" src="{{ \App\Support\Media::url($product->image) }}" alt="{{ $product->name }}">@endif
            <div class="prose">{!! \App\Support\Html::render($product->body) !!}</div>
        </div>
        <aside class="sticky">
            <div class="product {{ $product->is_featured ? 'featured' : '' }}">
                <h3 style="font-size:26px">{{ $product->name }}</h3>
                @if ($product->price_label)
                    <div class="price"><small>From</small><b>{{ $product->price_label }}</b>@if ($product->price_note)<small>{{ $product->price_note }}</small>@endif</div>
                @endif
                <a href="{{ $product->button_url ?: '#request' }}" class="btn btn-primary" style="justify-content:center">{{ $product->button_text ?: 'Request this' }}</a>
                @if ($product->second_button_text)
                    <a href="{{ $product->second_button_url ?: '#request' }}" class="btn btn-ghost" style="justify-content:center">{{ $product->second_button_text }}</a>
                @endif
            </div>
        </aside>
    </div>
</div>
<section class="section tight-top"><div class="wrap">@include('site.partials.contact', ['product' => $product])</div></section>
@endsection
