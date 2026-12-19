@extends('admin.layout')
@section('title', 'Subscribers')
@section('content')
<div class="topbar">
    <h1>Subscribers</h1>
    <div class="sub">People who signed up for the newsletter at the bottom of the website.</div>
</div>
<div class="stats">
    <div class="stat"><b>{{ number_format($active) }}</b><span>Subscribed</span></div>
    <div class="stat"><b>{{ number_format($month) }}</b><span>New this month</span></div>
    <div class="stat"><b>{{ number_format($left) }}</b><span>Unsubscribed</span></div>
</div>
<div class="topbar" style="margin-bottom:14px">
    <nav class="tabs" style="margin:0">
        <a href="{{ route('admin.subscribers.index') }}" class="{{ $show === 'active' ? 'on' : '' }}">Subscribed</a>
        <a href="{{ route('admin.subscribers.index', ['show' => 'unsubscribed']) }}" class="{{ $show === 'unsubscribed' ? 'on' : '' }}">Unsubscribed</a>
    </nav>
    <div class="right">
        <form class="searchbar" method="get">@if ($show !== 'active')<input type="hidden" name="show" value="{{ $show }}">@endif<input class="input" type="search" name="q" value="{{ $q }}" placeholder="Search"></form>
        <a class="btn btn-ghost btn-xs" href="{{ route('admin.subscribers.export', array_filter(['show' => $show === 'active' ? null : $show, 'q' => $q])) }}">Download CSV</a>
    </div>
</div>
<div class="grid-2" style="grid-template-columns:minmax(0,2fr) minmax(260px,1fr)">
    <div class="panel" style="padding:8px 10px">
        @if ($subscribers->isEmpty())
            <p class="muted" style="padding:18px">Nobody {{ $q ? 'matches that' : 'here yet' }}.</p>
        @else
            <div class="table-wrap"><table class="list">
                <thead><tr><th>Email</th><th>Signed up</th><th>On page</th><th></th></tr></thead>
                <tbody>
                @foreach ($subscribers as $s)
                    <tr>
                        <td>{{ $s->email }}@if ($s->name)<div class="muted" style="font-size:13px">{{ $s->name }}</div>@endif</td>
                        <td class="muted" style="white-space:nowrap">{{ $s->created_at->format('j M Y') }}</td>
                        <td class="muted">{{ $s->source ?: '—' }}</td>
                        <td style="text-align:right"><form method="post" action="{{ route('admin.subscribers.destroy', $s) }}" data-confirm="Remove {{ $s->email }} from the list?">@csrf @method('DELETE')<button class="btn btn-danger btn-xs">Remove</button></form></td>
                    </tr>
                @endforeach
                </tbody>
            </table></div>
        @endif
        @include('admin.partials.pager', ['p' => $subscribers])
    </div>
    <form method="post" action="{{ route('admin.subscribers.store') }}" class="panel fields">
        @csrf
        <h2 style="margin:0">Add someone</h2>
        <div class="field"><label for="s-email">Email</label><input id="s-email" type="email" name="email" required></div>
        <div class="field"><label for="s-name">Name (optional)</label><input id="s-name" type="text" name="name"></div>
        <span class="help">Only add people who agreed to get your emails.</span>
        <button class="btn btn-primary btn-md" style="justify-content:center">Add</button>
    </form>
</div>
@endsection
