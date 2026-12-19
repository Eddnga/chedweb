@extends('admin.layout')
@section('title', 'Services')
@section('content')
<div class="topbar"><h1>Services</h1><div class="sub">The cards in the Services section, and the services listed in each. Untick “shown” to hide one without deleting it.</div></div>
@foreach ($groups as $group)
    <div class="panel">
        <form method="post" action="{{ route('admin.services.groups.update', $group) }}" style="display:flex;flex-wrap:wrap;gap:8px;align-items:center">
            @csrf @method('PUT')
            <span class="icon-box">{!! \App\Support\Icons::svg($group->icon) !!}</span>
            <input class="input" name="title" value="{{ $group->title }}" style="max-width:280px;font-weight:700" aria-label="Card title">
            <select class="input" name="icon" style="width:auto" aria-label="Icon">@foreach ($icons as $i)<option @selected($group->icon === $i)>{{ $i }}</option>@endforeach</select>
            <input class="input" type="number" name="sort" value="{{ $group->sort }}" style="width:80px" aria-label="Order" title="Order">
            <button class="btn btn-ghost btn-xs">Save card</button>
        </form>
        <div style="margin-top:12px">
            @foreach ($group->services as $s)
                <form method="post" action="{{ route('admin.services.update', $s) }}" class="service-row">
                    @csrf @method('PUT')
                    <input class="input" name="title" value="{{ $s->title }}" aria-label="Service">
                    <input class="input" name="summary" value="{{ $s->summary }}" aria-label="One line about it">
                    <input class="input" type="number" name="sort" value="{{ $s->sort }}" aria-label="Order" title="Order">
                    <label class="check" style="font-size:13px"><input type="checkbox" name="is_active" value="1" @checked($s->is_active)> shown</label>
                    <span style="display:flex;gap:6px"><button class="btn btn-ghost btn-xs">Save</button>
                    <button class="btn btn-danger btn-xs" form="del-s-{{ $s->id }}">Delete</button></span>
                </form>
                <form id="del-s-{{ $s->id }}" method="post" action="{{ route('admin.services.destroy', $s) }}" data-confirm="Delete “{{ $s->title }}”?">@csrf @method('DELETE')</form>
            @endforeach
            <form method="post" action="{{ route('admin.services.store', $group) }}" class="service-row" style="grid-template-columns:minmax(140px,1fr) minmax(200px,2fr) auto">
                @csrf
                <input class="input" name="title" placeholder="New service" aria-label="New service" required>
                <input class="input" name="summary" placeholder="One line about it" aria-label="One line about it">
                <button class="btn btn-primary btn-xs">+ Add</button>
            </form>
        </div>
        <form method="post" action="{{ route('admin.services.groups.destroy', $group) }}" data-confirm="Delete the card “{{ $group->title }}” and all its services?" style="margin-top:10px">
            @csrf @method('DELETE')<button class="btn btn-danger btn-xs">Delete this card</button>
        </form>
    </div>
@endforeach
<form method="post" action="{{ route('admin.services.groups.store') }}" class="panel" style="display:flex;flex-wrap:wrap;gap:8px;align-items:center">
    @csrf
    <strong style="color:var(--head)">New card</strong>
    <input class="input" name="title" placeholder="e.g. Sell more" required style="max-width:280px">
    <select class="input" name="icon" style="width:auto">@foreach ($icons as $i)<option>{{ $i }}</option>@endforeach</select>
    <button class="btn btn-primary btn-xs">+ Add card</button>
</form>
@endsection
