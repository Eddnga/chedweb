@extends('admin.layout')
@section('title', 'Edit ' . $names[0])
@section('crumb')<a href="{{ route("admin.{$key}.index") }}" style="color:inherit">{{ ucfirst($names[1]) }}</a> / Edit @endsection
@section('content')
<div class="page-head">
    <div><h1>Edit {{ $names[0] }}</h1><p>Last saved {{ $item->updated_at?->diffForHumans() }}</p></div>
    <div class="right">
        @if (! empty($viewUrl))<a href="{{ $viewUrl }}" target="_blank" class="btn btn-ghost btn-sm2">{!! \App\Support\Icons::admin('eye', 16) !!} See it on the site</a>@endif
        <a href="{{ route("admin.{$key}.index") }}" class="btn btn-ghost btn-sm2">All {{ $names[1] }}</a>
    </div>
</div>
<form method="post" enctype="multipart/form-data" action="{{ route("admin.{$key}.update", $item) }}" class="card-a" style="max-width:1080px">
    @csrf @method('PUT')
    @include('admin.crud.fields', ['item' => $item, 'prefix' => 'f'])
    <div class="form-actions">
        <button class="btn btn-primary btn-sm2">Save changes</button>
        <a href="{{ route("admin.{$key}.index") }}" class="btn btn-ghost btn-sm2">Cancel</a>
        <button type="submit" form="delete-form" class="btn btn-danger btn-xs" style="margin-left:auto">{!! \App\Support\Icons::admin('trash', 15) !!} Delete</button>
    </div>
</form>
<form id="delete-form" method="post" action="{{ route("admin.{$key}.destroy", $item) }}" data-confirm="Delete this {{ $names[0] }}? This cannot be undone.">@csrf @method('DELETE')</form>
@endsection
