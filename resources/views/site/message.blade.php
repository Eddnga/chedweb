@extends('site.layout')
@section('title', $heading . ' · ' . $c->site_name)
@section('page_type', $pageType ?? 'page')
@section('robots', 'noindex, follow')
@section('content')
<div class="wrap" style="padding:80px 32px 120px;max-width:760px">
    <span class="eyebrow">// {{ $eyebrow ?? 'chedcodes' }}</span>
    <h1 style="font-size:clamp(32px,4vw,48px);margin:14px 0">{{ $heading }}</h1>
    <p style="font-size:18px">{{ $text }}</p>
    <p style="margin-top:28px"><a class="btn btn-primary btn-md" href="{{ route('home') }}">Back to the home page</a></p>
</div>
@endsection
