@extends('admin.layout')
@section('title', 'Page text & photos')
@section('content')
<div class="topbar"><h1>Page text & photos</h1><div class="sub">The words, pictures and contact details on the website. Empty boxes use the original text.</div></div>
<nav class="tabs">
    @foreach ($sections as $s)
        <a href="{{ route('admin.content', ['section' => $s]) }}" class="{{ $s === $section ? 'on' : '' }}">{{ $s }}</a>
    @endforeach
</nav>
<form method="post" action="{{ route('admin.content.update') }}" enctype="multipart/form-data" class="panel" style="max-width:860px">
    @csrf
    <input type="hidden" name="section" value="{{ $section }}">
    <div class="fields">
        @foreach ($fields as $key => [$label, $type, $default])
            <div class="field">
                <label for="f-{{ $key }}">{{ $label }}</label>
                @if ($type === 'image')
                    <div class="img-field">
                        <img src="{{ \App\Support\Content::image($key) }}" alt="">
                        <div style="display:flex;flex-direction:column;gap:8px">
                            <input id="f-{{ $key }}" type="file" name="{{ $key }}" accept="image/*">
                            @if (! empty($saved[$key]))<label class="check" style="font-size:13px"><input type="checkbox" name="reset_{{ $key }}" value="1"> Go back to the original picture</label>@endif
                        </div>
                    </div>
                @elseif (in_array($type, ['textarea', 'list']))
                    <textarea id="f-{{ $key }}" name="{{ $key }}" rows="{{ $type === 'list' ? 6 : 3 }}" placeholder="{{ $default }}">{{ old($key, $saved[$key] ?? '') }}</textarea>
                @else
                    <input id="f-{{ $key }}" type="{{ in_array($type, ['email', 'url']) ? $type : 'text' }}" name="{{ $key }}" value="{{ old($key, $saved[$key] ?? '') }}" placeholder="{{ $default }}">
                @endif
                @error($key)<span class="error">{{ $message }}</span>@enderror
            </div>
        @endforeach
    </div>
    <div class="form-actions"><button class="btn btn-primary btn-md">Save {{ \Illuminate\Support\Str::lower($section) }}</button><a href="{{ route('home') }}" target="_blank">See the website ↗</a></div>
</form>
@endsection
