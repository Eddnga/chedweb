@extends('admin.layout')
@section('title', 'Requests')
@section('crumb', 'Requests')
@section('content')
<div class="page-head">
    <div><h1>Requests</h1><p>Everyone who sent a form on the website: “Book a free call”, product orders and demos.</p></div>
    <div class="right">
        <form class="searchbar" method="get">{!! \App\Support\Icons::admin('search', 16) !!}@if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif<input class="input" type="search" name="q" value="{{ $q }}" placeholder="Name, phone, email…"></form>
        <a class="btn btn-ghost btn-sm2" href="{{ route('admin.enquiries.export', array_filter(['status' => $status, 'q' => $q])) }}">{!! \App\Support\Icons::admin('download', 16) !!} Download CSV</a>
    </div>
</div>
<nav class="tabs">
    <a href="{{ route('admin.enquiries.index', array_filter(['q' => $q])) }}" class="{{ $status ? '' : 'on' }}">All ({{ $counts->sum() }})</a>
    @foreach (\App\Models\Enquiry::STATUSES as $k => $label)
        <a href="{{ route('admin.enquiries.index', array_filter(['status' => $k, 'q' => $q])) }}" class="{{ $status === $k ? 'on' : '' }}">{{ $label }} ({{ $counts[$k] ?? 0 }})</a>
    @endforeach
</nav>
<div class="table-card">
    @if ($enquiries->isEmpty())
        <div class="empty-state"><div class="ico">{!! \App\Support\Icons::admin('inbox', 24) !!}</div><p>No requests {{ $status ? 'with this status' : 'yet' }}.</p></div>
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
                    <td style="text-align:right;white-space:nowrap">@if ($wa = $e->whatsappUrl())<a class="btn btn-soft btn-xs" href="{{ $wa }}" target="_blank" rel="noopener">{!! \App\Support\Icons::admin('whatsapp', 15) !!} WhatsApp</a>@endif</td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
    @endif
</div>
@include('admin.partials.pager', ['p' => $enquiries])
@endsection
