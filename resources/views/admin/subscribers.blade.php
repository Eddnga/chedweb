@extends('admin.layout')
@section('title', 'Subscribers')
@section('crumb', 'Subscribers')
@php($I = \App\Support\Icons::class)
@section('content')
<div class="page-head">
    <div><h1>Subscribers</h1><p>People who signed up for the newsletter at the bottom of the website.</p></div>
    <div class="right">
        <a class="btn btn-ghost btn-sm2" href="{{ route('admin.subscribers.export', array_filter(['show' => $show === 'active' ? null : $show, 'q' => $q])) }}">{!! $I::admin('download', 16) !!} Download CSV</a>
        <button type="button" class="btn btn-primary btn-sm2" data-open="add-subscriber">{!! $I::admin('plus', 16) !!} Add subscriber</button>
    </div>
</div>
<div class="kpis">
    <div class="kpi green"><span class="ico">{!! $I::admin('mail', 20) !!}</span><div><b>{{ number_format($active) }}</b><br><span>Subscribed</span></div></div>
    <div class="kpi"><span class="ico">{!! $I::admin('trend', 20) !!}</span><div><b>{{ number_format($month) }}</b><br><span>New this month</span></div></div>
    <div class="kpi amber"><span class="ico">{!! $I::admin('logout', 20) !!}</span><div><b>{{ number_format($left) }}</b><br><span>Unsubscribed</span></div></div>
</div>
<div style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-bottom:14px">
    <nav class="tabs" style="margin:0">
        <a href="{{ route('admin.subscribers.index') }}" class="{{ $show === 'active' ? 'on' : '' }}">Subscribed</a>
        <a href="{{ route('admin.subscribers.index', ['show' => 'unsubscribed']) }}" class="{{ $show === 'unsubscribed' ? 'on' : '' }}">Unsubscribed</a>
    </nav>
    <form class="searchbar" method="get" style="margin-left:auto">{!! $I::admin('search', 16) !!}@if ($show !== 'active')<input type="hidden" name="show" value="{{ $show }}">@endif<input class="input" type="search" name="q" value="{{ $q }}" placeholder="Search emails"></form>
</div>
<div class="table-card">
    @if ($subscribers->isEmpty())
        <div class="empty-state"><div class="ico">{!! $I::admin('mail', 24) !!}</div><p>Nobody {{ $q ? 'matches that' : 'here yet' }}.</p></div>
    @else
        <div class="table-wrap"><table class="list">
            <thead><tr><th>Email</th><th>Signed up</th><th>On page</th><th></th></tr></thead>
            <tbody>
            @foreach ($subscribers as $s)
                <tr>
                    <td><span class="avatar" style="width:28px;height:28px;font-size:11px;display:inline-flex;margin-right:10px;vertical-align:middle">{{ strtoupper(mb_substr($s->email, 0, 1)) }}</span>{{ $s->email }}@if ($s->name) <span class="muted">· {{ $s->name }}</span>@endif</td>
                    <td class="muted" style="white-space:nowrap">{{ $s->created_at->format('j M Y') }}</td>
                    <td class="muted">{{ $s->source ?: '—' }}</td>
                    <td><div class="row-actions"><form method="post" action="{{ route('admin.subscribers.destroy', $s) }}" data-confirm="Remove {{ $s->email }} from the list?">@csrf @method('DELETE')<button class="icon-btn" title="Remove" aria-label="Remove" style="color:var(--bad)">{!! $I::admin('trash', 15) !!}</button></form></div></td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
    @endif
</div>
@include('admin.partials.pager', ['p' => $subscribers])

@push('modals')
<x-modal id="add-subscriber" title="Add a subscriber" subtitle="Only add people who agreed to get your emails." icon="mail" :open="session('errors') && old('_modal') === 'subscriber'">
    <form method="post" action="{{ route('admin.subscribers.store') }}">
        @csrf <input type="hidden" name="_modal" value="subscriber">
        <div class="modal-body fields">
            <div class="field"><label for="s-email">Email</label><input id="s-email" type="email" name="email" value="{{ old('email') }}" required>@error('email')<span class="error">{{ $message }}</span>@enderror</div>
            <div class="field"><label for="s-name">Name (optional)</label><input id="s-name" type="text" name="name" value="{{ old('name') }}"></div>
        </div>
        <div class="modal-foot"><button type="button" class="btn btn-ghost btn-sm2" data-close>Cancel</button><button class="btn btn-primary btn-sm2">Add</button></div>
    </form>
</x-modal>
@endpush
@endsection
