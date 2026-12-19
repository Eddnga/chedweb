@extends('admin.layout')
@section('title', ucfirst($names[1]))
@section('crumb', 'Website / ' . ucfirst($names[1]))
@section('content')
<div class="page-head">
    <div><h1>{{ ucfirst($names[1]) }}</h1><p>{{ number_format($total) }} {{ $total === 1 ? $names[0] : \Illuminate\Support\Str::plural($names[0]) }}</p></div>
    <div class="right">
        <form class="searchbar" method="get">{!! \App\Support\Icons::admin('search', 16) !!}<input class="input" type="search" name="q" value="{{ $q }}" placeholder="Search {{ $names[1] }}"></form>
        <button type="button" class="btn btn-primary btn-sm2" data-open="add-modal">{!! \App\Support\Icons::admin('plus', 16) !!} Add {{ $names[0] }}</button>
    </div>
</div>

<div class="table-card">
    @if ($items->isEmpty())
        <div class="empty-state">
            <div class="ico">{!! \App\Support\Icons::admin($icon, 24) !!}</div>
            <p>{{ $q ? 'Nothing matches that search.' : 'Nothing here yet.' }}</p>
            <button type="button" class="btn btn-soft btn-sm2" data-open="add-modal">{!! \App\Support\Icons::admin('plus', 16) !!} Add the first {{ $names[0] }}</button>
        </div>
    @else
        <div class="table-wrap"><table class="list">
            <thead><tr>@foreach (array_keys($columns) as $label)<th>{{ $label }}</th>@endforeach<th></th></tr></thead>
            <tbody>
            @foreach ($items as $item)
                <tr class="click" data-href="{{ route("admin.{$key}.edit", $item) }}">
                    @foreach (array_values($columns) as $i => $col)
                        @if ($i === 0)
                            <td>
                                @if ($thumb)
                                    @if ($item->{$thumb})<img class="thumb" src="{{ \App\Support\Media::url($item->{$thumb}) }}" alt="">@else<span class="thumb" style="display:inline-block"></span>@endif
                                @endif
                                <a href="{{ route("admin.{$key}.edit", $item) }}">{{ $col($item) }}</a>
                            </td>
                        @else
                            <td class="muted">{{ $col($item) }}</td>
                        @endif
                    @endforeach
                    <td><div class="row-actions">
                        <a href="{{ route("admin.{$key}.edit", $item) }}" class="icon-btn" title="Edit" aria-label="Edit">{!! \App\Support\Icons::admin('edit', 16) !!}</a>
                        <form method="post" action="{{ route("admin.{$key}.destroy", $item) }}" data-confirm="Delete this {{ $names[0] }}? This cannot be undone.">@csrf @method('DELETE')<button class="icon-btn" title="Delete" aria-label="Delete" style="color:var(--bad)">{!! \App\Support\Icons::admin('trash', 16) !!}</button></form>
                    </div></td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
    @endif
</div>
@include('admin.partials.pager', ['p' => $items])

@push('modals')
<x-modal id="add-modal" :title="'Add ' . $names[0]" :icon="$icon" :size="$wideForm ? 'lg' : ''" :open="$openAdd">
    <form method="post" action="{{ route("admin.{$key}.store") }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="_modal" value="create">
        <div class="modal-body">
            @include('admin.crud.fields', ['item' => $blank, 'prefix' => 'new'])
        </div>
        <div class="modal-foot">
            <button type="button" class="btn btn-ghost btn-sm2" data-close>Cancel</button>
            <button class="btn btn-primary btn-sm2">{!! \App\Support\Icons::admin('plus', 16) !!} Add {{ $names[0] }}</button>
        </div>
    </form>
</x-modal>
@endpush
@endsection
