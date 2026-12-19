@extends('admin.layout')
@section('title', 'Requests')
@section('content')
<div class="topbar">
    <h1>Requests</h1>
    <div class="sub">Everyone who sent the form on the website: “Book a free call”, product orders and demos.</div>
    <div class="right" style="margin-left:0">
        <form class="searchbar" method="get">@if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif<input class="input" type="search" name="q" value="{{ $q }}" placeholder="Name, phone, email…"></form>
        <a class="btn btn-ghost btn-xs" href="{{ route('admin.enquiries.export', array_filter(['status' => $status, 'q' => $q])) }}">Download CSV</a>
    </div>
</div>
<nav class="tabs">
    <a href="{{ route('admin.enquiries.index', array_filter(['q' => $q])) }}" class="{{ $status ? '' : 'on' }}">All ({{ $counts->sum() }})</a>
    @foreach (\App\Models\Enquiry::STATUSES as $k => $label)
        <a href="{{ route('admin.enquiries.index', array_filter(['status' => $k, 'q' => $q])) }}" class="{{ $status === $k ? 'on' : '' }}">{{ $label }} ({{ $counts[$k] ?? 0 }})</a>
    @endforeach
</nav>
<div class="panel" style="padding:8px 10px">
    @if ($enquiries->isEmpty())
        <p class="muted" style="padding:18px">No requests {{ $status ? 'with this status' : 'yet' }}.</p>
    @else
        <div class="table-wrap"><table class="list">
            <thead><tr><th>Name</th><th>Wants</th><th>Phone / email</th><th>When</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @foreach ($enquiries as $e)
                <tr class="click" data-href="{{ route('admin.enquiries.show', $e) }}">
                    <td><a href="{{ route('admin.enquiries.show', $e) }}">{{ $e->name }}</a>@if ($e->message)<div class="muted" style="font-size:13px;max-width:320px">{{ \Illuminate\Support\Str::limit($e->message, 70) }}</div>@endif</td>
                    <td class="muted">{{ $e->product?->name ?? $e->need ?? '—' }}</td>
                    <td class="muted">{{ $e->phone }}@if ($e->phone && $e->email)<br>@endif{{ $e->email }}</td>
                    <td class="muted" style="white-space:nowrap">{{ $e->created_at->format('j M, H:i') }}</td>
                    <td><span class="pill {{ $e->status }}">{{ \App\Models\Enquiry::STATUSES[$e->status] ?? $e->status }}</span></td>
                    <td style="text-align:right;white-space:nowrap">@if ($wa = $e->whatsappUrl())<a class="btn btn-primary btn-xs" href="{{ $wa }}" target="_blank" rel="noopener">WhatsApp</a>@endif</td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
    @endif
</div>
@include('admin.partials.pager', ['p' => $enquiries])
@endsection
