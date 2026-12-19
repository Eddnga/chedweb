@extends('admin.layout')
@section('title', 'Request from ' . $enquiry->name)
@section('content')
<div class="topbar">
    <h1>{{ $enquiry->name }}</h1>
    <span class="pill {{ $enquiry->status }}">{{ \App\Models\Enquiry::STATUSES[$enquiry->status] }}</span>
    <div class="right"><a href="{{ route('admin.enquiries.index') }}" class="btn btn-ghost btn-xs">← All requests</a></div>
</div>
<div class="grid-2">
    <div class="panel">
        <dl class="kv">
            <dt>Wants</dt><dd>{{ $enquiry->product?->name ?? $enquiry->need ?? '—' }}</dd>
            <dt>Phone</dt><dd>{{ $enquiry->phone ?: '—' }}</dd>
            <dt>Email</dt><dd>@if ($enquiry->email)<a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a>@else — @endif</dd>
            <dt>Message</dt><dd style="white-space:pre-line">{{ $enquiry->message ?: '—' }}</dd>
            <dt>Sent</dt><dd>{{ $enquiry->created_at->format('j M Y, H:i') }} ({{ $enquiry->created_at->diffForHumans() }})</dd>
            <dt>From page</dt><dd>{{ $enquiry->page ?: '/' }}</dd>
        </dl>
        <div class="form-actions">
            @if ($wa = $enquiry->whatsappUrl())<a class="btn btn-primary btn-md" href="{{ $wa }}" target="_blank" rel="noopener">Reply on WhatsApp</a>@endif
            @if ($enquiry->phone)<a class="btn btn-ghost btn-md" href="tel:{{ preg_replace('/[^0-9+]/', '', $enquiry->phone) }}">Call</a>@endif
            @if ($enquiry->email)<a class="btn btn-ghost btn-md" href="mailto:{{ $enquiry->email }}?subject={{ rawurlencode('Your request to CHEDCODES') }}">Email</a>@endif
        </div>
    </div>
    <form method="post" action="{{ route('admin.enquiries.update', $enquiry) }}" class="panel fields">
        @csrf @method('PUT')
        <h2 style="margin:0">Follow-up</h2>
        <div class="field">
            <span class="label">Status</span>
            <div style="display:flex;flex-wrap:wrap;gap:14px">
                @foreach (\App\Models\Enquiry::STATUSES as $k => $label)
                    <label class="check"><input type="radio" name="status" value="{{ $k }}" @checked($enquiry->status === $k)> {{ $label }}</label>
                @endforeach
            </div>
        </div>
        <div class="field"><label for="notes">Notes (only the team sees these)</label><textarea id="notes" name="notes" rows="6" placeholder="Called on Monday, sending a quote…">{{ $enquiry->notes }}</textarea></div>
        <div class="form-actions" style="margin-top:0">
            <button class="btn btn-primary btn-md">Save</button>
            <button type="submit" form="del" class="btn btn-danger btn-xs" style="margin-left:auto">Delete</button>
        </div>
    </form>
</div>
<form id="del" method="post" action="{{ route('admin.enquiries.destroy', $enquiry) }}" data-confirm="Delete this request?">@csrf @method('DELETE')</form>
@endsection
