@extends('admin.layout')
@section('title', ($item->exists ? 'Edit ' : 'Add ') . $names[0])
@section('content')
<div class="topbar">
    <h1>{{ $item->exists ? 'Edit ' . $names[0] : 'Add ' . $names[0] }}</h1>
    <div class="right">
        @if ($item->exists && ! empty($viewUrl))<a href="{{ $viewUrl }}" target="_blank" class="btn btn-ghost btn-xs">See it on the site ↗</a>@endif
        <a href="{{ route("admin.{$key}.index") }}" class="btn btn-ghost btn-xs">← All {{ $names[1] }}</a>
    </div>
</div>
<form method="post" enctype="multipart/form-data" action="{{ $item->exists ? route("admin.{$key}.update", $item) : route("admin.{$key}.store") }}" class="panel" style="max-width:980px">
    @csrf
    @if ($item->exists) @method('PUT') @endif
    <div class="fields">
        @foreach ($fields as $name => $f)
            @php
                [$label, $type] = $f;
                $help = $f[3] ?? null;
                $value = old($name, $item->{$name});
            @endphp
            <div class="field">
                @if ($type === 'checkbox')
                    <label class="check"><input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $item->{$name}))> {{ $label }}</label>
                @else
                    <label for="f-{{ $name }}">{{ $label }}</label>
                    @switch($type)
                        @case('textarea')
                            <textarea id="f-{{ $name }}" name="{{ $name }}" rows="3">{{ $value }}</textarea>
                            @break
                        @case('markdown')
                            @include('admin.partials.markdown', ['name' => $name, 'value' => $value])
                            @break
                        @case('image')
                            <div class="img-field">
                                @if ($item->{$name})<img src="{{ \App\Support\Media::url($item->{$name}) }}" alt="">@else<span class="none">no photo</span>@endif
                                <div style="display:flex;flex-direction:column;gap:8px">
                                    <input id="f-{{ $name }}" type="file" name="{{ $name }}" accept="image/*">
                                    @if ($item->{$name})<label class="check" style="font-size:13px"><input type="checkbox" name="remove_{{ $name }}" value="1"> Remove the photo</label>@endif
                                </div>
                            </div>
                            @break
                        @case('select')
                            <select id="f-{{ $name }}" name="{{ $name }}"><option value="">—</option>@foreach ($f['options'] as $v => $l)<option value="{{ $v }}" @selected((string) $value === (string) $v)>{{ $l }}</option>@endforeach</select>
                            @break
                        @case('datetime')
                            <input id="f-{{ $name }}" type="datetime-local" name="{{ $name }}" value="{{ $value ? \Illuminate\Support\Carbon::parse($value)->format('Y-m-d\TH:i') : '' }}">
                            @break
                        @case('number')
                            <input id="f-{{ $name }}" type="number" name="{{ $name }}" value="{{ $value }}" style="max-width:140px">
                            @break
                        @default
                            <input id="f-{{ $name }}" type="{{ $type === 'url' ? 'text' : 'text' }}" name="{{ $name }}" value="{{ $value }}" @if ($type === 'url') inputmode="url" placeholder="https://" @endif>
                    @endswitch
                @endif
                @if ($help)<span class="help">{{ $help }}</span>@endif
                @error($name)<span class="error">{{ $message }}</span>@enderror
            </div>
            @if ($loop->first && $hasSlug)
                <div class="field">
                    <label for="f-slug">Page address</label>
                    <input id="f-slug" type="text" name="slug" value="{{ old('slug', $item->slug) }}" placeholder="made from the name">
                    <span class="help">The end of the link, e.g. chedcodes.com/…/<b>{{ $item->slug ?: 'your-page' }}</b>. Leave empty to make it from the name. Changing it breaks links people already shared.</span>
                    @error('slug')<span class="error">{{ $message }}</span>@enderror
                </div>
            @endif
        @endforeach
    </div>
    <div class="form-actions">
        <button class="btn btn-primary btn-md">{{ $item->exists ? 'Save' : 'Add ' . $names[0] }}</button>
        <a href="{{ route("admin.{$key}.index") }}">Cancel</a>
        @if ($item->exists)
            <button type="submit" form="delete-form" class="btn btn-danger btn-xs" style="margin-left:auto">Delete</button>
        @endif
    </div>
</form>
@if ($item->exists)
    <form id="delete-form" method="post" action="{{ route("admin.{$key}.destroy", $item) }}" data-confirm="Delete this {{ $names[0] }}? This cannot be undone.">@csrf @method('DELETE')</form>
@endif
@endsection
