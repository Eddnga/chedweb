@extends('admin.layout')
@section('title', ucfirst($names[1]))
@section('content')
<div class="topbar">
    <h1>{{ ucfirst($names[1]) }}</h1>
    <div class="right">
        <form class="searchbar" method="get"><input class="input" type="search" name="q" value="{{ $q }}" placeholder="Search"></form>
        <a href="{{ route("admin.{$key}.create") }}" class="btn btn-primary btn-md">+ Add {{ $names[0] }}</a>
    </div>
</div>
<div class="panel" style="padding:8px 10px">
    @if ($items->isEmpty())
        <p class="muted" style="padding:18px">{{ $q ? 'Nothing matches that search.' : 'Nothing here yet.' }} <a href="{{ route("admin.{$key}.create") }}">Add the first {{ $names[0] }}</a></p>
    @else
        <div class="table-wrap"><table class="list">
            <thead><tr>@foreach (array_keys($columns) as $label)<th>{{ $label }}</th>@endforeach<th></th></tr></thead>
            <tbody>
            @foreach ($items as $item)
                <tr class="click" data-href="{{ route("admin.{$key}.edit", $item) }}">
                    @foreach (array_values($columns) as $i => $col)
                        <td class="{{ $i ? 'muted' : '' }}">@if ($i === 0)<a href="{{ route("admin.{$key}.edit", $item) }}">{{ $col($item) }}</a>@else{{ $col($item) }}@endif</td>
                    @endforeach
                    <td style="text-align:right"><a href="{{ route("admin.{$key}.edit", $item) }}" class="btn btn-ghost btn-xs">Edit</a></td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
    @endif
</div>
@include('admin.partials.pager', ['p' => $items])
@endsection
