@extends('admin.layout')
@section('title', 'Services')
@section('crumb', 'Website / Services')
@php($I = \App\Support\Icons::class)
@section('content')
<div class="page-head">
    <div><h1>Services</h1><p>The cards in the Services section of the home page, and the services in each. Switch one off to hide it without deleting.</p></div>
    <div class="right"><button type="button" class="btn btn-primary btn-sm2" data-open="add-card">{!! $I::admin('plus', 16) !!} Add card</button></div>
</div>
@foreach ($groups as $group)
    <div class="card-a">
        <form method="post" action="{{ route('admin.services.groups.update', $group) }}" style="display:flex;flex-wrap:wrap;gap:8px;align-items:center">
            @csrf @method('PUT')
            <span class="icon-box">{!! \App\Support\Icons::svg($group->icon) !!}</span>
            <input class="input" name="title" value="{{ $group->title }}" style="max-width:280px;font-weight:700" aria-label="Card title">
            <select class="input" name="icon" style="width:auto" aria-label="Icon">@foreach ($icons as $i)<option @selected($group->icon === $i)>{{ $i }}</option>@endforeach</select>
            <input class="input" type="number" name="sort" value="{{ $group->sort }}" style="width:80px" aria-label="Order" title="Order">
            <button class="btn btn-ghost btn-xs">Save card</button>
            <span style="margin-left:auto;display:flex;gap:8px">
                <button type="button" class="btn btn-soft btn-xs" data-open="add-service-{{ $group->id }}">{!! $I::admin('plus', 15) !!} Add service</button>
                <button class="btn btn-danger btn-xs" form="del-g-{{ $group->id }}">{!! $I::admin('trash', 15) !!}</button>
            </span>
        </form>
        <form id="del-g-{{ $group->id }}" method="post" action="{{ route('admin.services.groups.destroy', $group) }}" data-confirm="Delete the card “{{ $group->title }}” and all its services?">@csrf @method('DELETE')</form>
        <div style="margin-top:12px">
            @forelse ($group->services as $s)
                <form method="post" action="{{ route('admin.services.update', $s) }}" class="service-row">
                    @csrf @method('PUT')
                    <input class="input" name="title" value="{{ $s->title }}" aria-label="Service">
                    <input class="input" name="summary" value="{{ $s->summary }}" aria-label="One line about it">
                    <input class="input" type="number" name="sort" value="{{ $s->sort }}" aria-label="Order" title="Order">
                    <label class="switch" style="font-size:13px"><input type="checkbox" name="is_active" value="1" @checked($s->is_active)> shown</label>
                    <span style="display:flex;gap:6px"><button class="btn btn-ghost btn-xs">Save</button>
                    <button class="icon-btn" form="del-s-{{ $s->id }}" title="Delete" aria-label="Delete" style="color:var(--bad)">{!! $I::admin('trash', 15) !!}</button></span>
                </form>
                <form id="del-s-{{ $s->id }}" method="post" action="{{ route('admin.services.destroy', $s) }}" data-confirm="Delete “{{ $s->title }}”?">@csrf @method('DELETE')</form>
            @empty
                <p class="muted" style="margin:0">No services in this card yet.</p>
            @endforelse
        </div>
    </div>
    @push('modals')
    <x-modal :id="'add-service-' . $group->id" title="Add a service" :subtitle="'In “' . $group->title . '”'" icon="grid">
        <form method="post" action="{{ route('admin.services.store', $group) }}">
            @csrf
            <div class="modal-body fields">
                <div class="field"><label for="s-title-{{ $group->id }}">Service</label><input id="s-title-{{ $group->id }}" type="text" name="title" required placeholder="e.g. Social media management"></div>
                <div class="field"><label for="s-sum-{{ $group->id }}">One line about it</label><input id="s-sum-{{ $group->id }}" type="text" name="summary" placeholder="e.g. Posts and replies, every week."></div>
            </div>
            <div class="modal-foot"><button type="button" class="btn btn-ghost btn-sm2" data-close>Cancel</button><button class="btn btn-primary btn-sm2">Add service</button></div>
        </form>
    </x-modal>
    @endpush
@endforeach

@push('modals')
<x-modal id="add-card" title="Add a card" subtitle="A new group in the Services section" icon="grid">
    <form method="post" action="{{ route('admin.services.groups.store') }}">
        @csrf
        <div class="modal-body fields">
            <div class="field"><label for="g-title">Card title</label><input id="g-title" type="text" name="title" required placeholder="e.g. Sell more"></div>
            <div class="field"><label for="g-icon">Icon</label><select id="g-icon" name="icon">@foreach ($icons as $i)<option>{{ $i }}</option>@endforeach</select></div>
        </div>
        <div class="modal-foot"><button type="button" class="btn btn-ghost btn-sm2" data-close>Cancel</button><button class="btn btn-primary btn-sm2">Add card</button></div>
    </form>
</x-modal>
@endpush
@endsection
