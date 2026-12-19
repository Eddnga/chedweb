@extends('admin.layout')
@section('title', 'Dashboard')
@section('content')
<div class="topbar"><h1>Hello {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</h1>
    <div class="right">
        <a href="{{ route('admin.posts.create') }}" class="btn btn-ghost btn-xs">+ Article</a>
        <a href="{{ route('admin.products.create') }}" class="btn btn-ghost btn-xs">+ Product</a>
        <a href="{{ route('admin.projects.create') }}" class="btn btn-ghost btn-xs">+ Work</a>
    </div>
</div>
<div class="stats">
    @foreach ($stats as [$label, $n, $href])
        <a class="stat" href="{{ $href }}"><b>{{ number_format($n) }}</b><span>{{ $label }}</span></a>
    @endforeach
</div>
<div class="grid-2">
    <div class="panel">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px"><h2 style="margin:0">Latest requests</h2><a href="{{ route('admin.enquiries.index') }}" style="margin-left:auto;font-size:14px">All →</a></div>
        @if ($enquiries->isEmpty())
            <p class="muted">No requests yet. They appear here when someone sends the form on the website.</p>
        @else
            <div class="table-wrap"><table class="list">
                @foreach ($enquiries as $e)
                    <tr class="click" data-href="{{ route('admin.enquiries.show', $e) }}">
                        <td><a href="{{ route('admin.enquiries.show', $e) }}">{{ $e->name }}</a><div class="muted" style="font-size:13px">{{ $e->product?->name ?? $e->need ?? '—' }}</div></td>
                        <td class="muted" style="white-space:nowrap">{{ $e->created_at->diffForHumans() }}</td>
                        <td><span class="pill {{ $e->status }}">{{ \App\Models\Enquiry::STATUSES[$e->status] ?? $e->status }}</span></td>
                    </tr>
                @endforeach
            </table></div>
        @endif
    </div>
    <div>
        <div class="panel">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px"><h2 style="margin:0">New subscribers</h2><a href="{{ route('admin.subscribers.index') }}" style="margin-left:auto;font-size:14px">All →</a></div>
            @forelse ($subscribers as $s)
                <div style="display:flex;justify-content:space-between;gap:10px;padding:8px 0;border-top:1px solid var(--line);font-size:14px"><span style="color:var(--head)">{{ $s->email }}</span><span class="muted">{{ $s->created_at->diffForHumans() }}</span></div>
            @empty
                <p class="muted">Nobody yet. The sign-up box is at the bottom of every page.</p>
            @endforelse
        </div>
        <div class="panel">
            <h2>Drafts and scheduled articles</h2>
            @forelse ($drafts as $d)
                <div style="display:flex;justify-content:space-between;gap:10px;padding:8px 0;border-top:1px solid var(--line);font-size:14px"><a href="{{ route('admin.posts.edit', $d) }}">{{ $d->title }}</a><span class="muted">{{ $d->published_at ? 'publishes ' . $d->published_at->format('j M') : 'draft' }}</span></div>
            @empty
                <p class="muted">None. <a href="{{ route('admin.posts.create') }}">Write an article</a></p>
            @endforelse
        </div>
    </div>
</div>
@endsection
