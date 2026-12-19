@extends('admin.layout')
@section('title', 'Page text & photos')
@section('crumb', 'Website / Page text & photos')
@section('content')
<div class="page-head">
    <div><h1>Page text & photos</h1><p>The words, pictures and contact details on the website. Empty boxes use the original text, shown faintly.</p></div>
    <div class="right"><a href="{{ route('home') }}" target="_blank" class="btn btn-ghost btn-sm2">{!! \App\Support\Icons::admin('eye', 16) !!} See the website</a></div>
</div>
<nav class="tabs">
    @foreach ($sections as $s)
        <a href="{{ route('admin.content', ['section' => $s]) }}" class="{{ $s === $section ? 'on' : '' }}">{{ $s }}</a>
    @endforeach
</nav>
<form method="post" action="{{ route('admin.content.update') }}" enctype="multipart/form-data" class="card-a" style="max-width:980px">
    @csrf
    <input type="hidden" name="section" value="{{ $section }}">
    <div class="fields two">
        @foreach ($fields as $key => [$label, $type, $default])
            <div class="field {{ in_array($type, ['textarea', 'list', 'image']) ? 'wide' : '' }}">
                <label for="f-{{ $key }}">{{ $label }}</label>
                @if ($type === 'image')
                    <div class="dropzone">
                        <img src="{{ \App\Support\Content::image($key) }}" alt="">
                        <div style="display:flex;flex-direction:column;gap:8px;min-width:0">
                            <input id="f-{{ $key }}" type="file" name="{{ $key }}" accept="image/*">
                            @if (! empty($saved[$key]))<label class="check" style="font-size:13px"><input type="checkbox" name="reset_{{ $key }}" value="1"> Go back to the original picture</label>@else<span class="help">Showing the original picture.</span>@endif
                        </div>
                    </div>
                @elseif (in_array($type, ['textarea', 'list']))
                    <textarea id="f-{{ $key }}" name="{{ $key }}" rows="{{ $type === 'list' ? 6 : 3 }}" placeholder="{{ $default }}" @if ($l = \App\Support\Content::limit($key)) data-limit="{{ $l }}" @endif>{{ old($key, $saved[$key] ?? '') }}</textarea>
                @else
                    <input id="f-{{ $key }}" type="{{ in_array($type, ['email', 'url']) ? $type : 'text' }}" name="{{ $key }}" value="{{ old($key, $saved[$key] ?? '') }}" placeholder="{{ $default }}" @if ($l = \App\Support\Content::limit($key)) data-limit="{{ $l }}" @endif>
                @endif
                @error($key)<span class="error">{{ $message }}</span>@enderror
            </div>
        @endforeach
    </div>
    <div class="form-actions"><button class="btn btn-primary btn-sm2">Save {{ \Illuminate\Support\Str::lower($section) }}</button></div>
</form>
@endsection
