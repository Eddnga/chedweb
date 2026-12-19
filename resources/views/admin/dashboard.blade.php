@extends('admin.layout')
@section('title', 'Dashboard')
@section('crumb', 'Dashboard')
@php
    use App\Support\Icons;
    use App\Models\Enquiry;
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

    // The 30-day chart, drawn as SVG (no chart library needed)
    $W = 720; $H = 220; $padL = 28; $padB = 24; $padT = 10;
    $req = $chart['requests']->all(); $sub = $chart['subscribers']->all(); $n = count($req);
    $max = max(1, max($req), max($sub));
    $step = ($W - $padL) / $n; $bw = max(4, $step * .56);
    $y = fn ($v) => $padT + ($H - $padB - $padT) * (1 - $v / $max);
    $line = collect($sub)->map(fn ($v, $i) => round($padL + $i * $step + $step / 2, 1) . ',' . round($y($v), 1))->implode(' ');
    $ticks = array_unique([0, (int) ceil($max / 2), $max]);
    $totalReq = array_sum($req); $totalSub = array_sum($sub);
    $statusTotal = max(1, $statusCounts->sum());
@endphp
@section('content')
<div class="page-head">
    <div><h1>{{ $greeting }}, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') ?: auth()->user()->name }}</h1><p>Here is what is happening on chedcodes.com.</p></div>
    <div class="right">
        <a href="{{ route('admin.products.index', ['new' => 1]) }}" class="btn btn-ghost btn-sm2">{!! Icons::admin('box', 16) !!} Product</a>
        <a href="{{ route('admin.projects.index', ['new' => 1]) }}" class="btn btn-ghost btn-sm2">{!! Icons::admin('briefcase', 16) !!} Work</a>
        <a href="{{ route('admin.posts.index', ['new' => 1]) }}" class="btn btn-primary btn-sm2">{!! Icons::admin('plus', 16) !!} Article</a>
    </div>
</div>

<div class="kpis">
    @foreach ($kpis as [$label, $value, $href, $icon, $tone, $delta])
        <a class="kpi {{ $tone }}" href="{{ $href }}">
            <span class="ico">{!! Icons::admin($icon, 20) !!}</span>
            @if ($delta)<span class="delta {{ str_starts_with($delta, '-') ? 'flat' : '' }}">{{ $delta }}</span>@endif
            <div><b>{{ number_format($value) }}</b><br><span>{{ $label }}</span></div>
        </a>
    @endforeach
</div>

<div class="grid-main">
    <div>
        <div class="card-a">
            <div class="card-head">
                <div><h2>Last 30 days</h2><span class="muted" style="font-size:13px">{{ $totalReq }} {{ \Illuminate\Support\Str::plural('request', $totalReq) }} · {{ $totalSub }} new {{ \Illuminate\Support\Str::plural('subscriber', $totalSub) }}</span></div>
                <div class="legend"><span><i style="background:var(--accent)"></i>Requests</span><span><i style="background:var(--ok)"></i>Subscribers</span></div>
            </div>
            <svg class="chart" viewBox="0 0 {{ $W }} {{ $H }}" preserveAspectRatio="none" role="img" aria-label="Requests and subscribers per day, last 30 days">
                <defs><linearGradient id="barGrad" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#6fb8f7"/><stop offset="1" stop-color="#288eef"/></linearGradient></defs>
                @foreach ($ticks as $t)
                    <line class="gridline" x1="{{ $padL }}" x2="{{ $W }}" y1="{{ $y($t) }}" y2="{{ $y($t) }}"/>
                    <text class="axis" x="0" y="{{ $y($t) + 3 }}">{{ $t }}</text>
                @endforeach
                @foreach ($req as $i => $v)
                    @php($bh = max($v ? 3 : 0, ($H - $padB - $padT) * $v / $max))
                    <rect class="bar" x="{{ round($padL + $i * $step + ($step - $bw) / 2, 1) }}" y="{{ round($H - $padB - $bh, 1) }}" width="{{ round($bw, 1) }}" height="{{ round($bh, 1) }}" rx="3"><title>{{ $chart['labels'][$i]->format('j M') }}: {{ $v }} {{ \Illuminate\Support\Str::plural('request', $v) }}, {{ $sub[$i] }} {{ \Illuminate\Support\Str::plural('subscriber', $sub[$i]) }}</title></rect>
                    @if ($i % 5 === 0)<text class="axis" x="{{ round($padL + $i * $step + $step / 2, 1) }}" y="{{ $H - 6 }}" text-anchor="middle">{{ $chart['labels'][$i]->format('j M') }}</text>@endif
                @endforeach
                <polyline class="line" points="{{ $line }}"/>
            </svg>
        </div>

        <div class="card-a">
            <div class="card-head"><h2>Latest requests</h2><a class="more" href="{{ route('admin.enquiries.index') }}">View all →</a></div>
            @if ($enquiries->isEmpty())
                <div class="empty-state" style="padding:24px"><div class="ico">{!! Icons::admin('inbox', 22) !!}</div><p>No requests yet. They appear here when someone sends a form on the website.</p></div>
            @else
                <div class="table-wrap"><table class="list">
                    <thead><tr><th>Name</th><th>Wants</th><th>When</th><th>Status</th></tr></thead>
                    <tbody>
                    @foreach ($enquiries as $e)
                        <tr class="click" data-href="{{ route('admin.enquiries.show', $e) }}">
                            <td><a href="{{ route('admin.enquiries.show', $e) }}">{{ $e->name }}</a></td>
                            <td class="muted">{{ $e->product?->name ?? $e->need ?? '—' }}</td>
                            <td class="muted" style="white-space:nowrap">{{ $e->created_at->diffForHumans() }}</td>
                            <td><span class="pill {{ $e->status }}">{{ Enquiry::STATUSES[$e->status] ?? $e->status }}</span></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table></div>
            @endif
        </div>
    </div>

    <div>
        <div class="card-a">
            <div class="card-head"><h2>Request pipeline</h2><span class="muted" style="margin-left:auto;font-size:13px">{{ $won }} won</span></div>
            @foreach (Enquiry::STATUSES as $k => $label)
                @php($cnt = (int) ($statusCounts[$k] ?? 0))
                <a href="{{ route('admin.enquiries.index', ['status' => $k]) }}" style="display:block;text-decoration:none;margin-bottom:12px">
                    <div style="display:flex;justify-content:space-between;font-size:13.5px;margin-bottom:6px"><span style="color:var(--head)">{{ $label }}</span><b style="color:var(--head)">{{ $cnt }}</b></div>
                    <div style="height:7px;border-radius:99px;background:var(--soft)"><div style="height:7px;border-radius:99px;width:{{ round($cnt / $statusTotal * 100) }}%;background:{{ ['new' => 'var(--accent)', 'contacted' => 'var(--warn)', 'won' => 'var(--ok)', 'lost' => 'var(--bad)'][$k] }}"></div></div>
                </a>
            @endforeach
            @if ($topProducts->isNotEmpty())
                <div class="section-title" style="margin:14px 0 10px">Most requested</div>
                @foreach ($topProducts as $p)
                    <div style="display:flex;justify-content:space-between;font-size:13.5px;padding:5px 0"><a href="{{ route('admin.products.edit', $p) }}" style="color:var(--head);text-decoration:none">{{ $p->name }}</a><span class="muted">{{ $p->enquiries_count }}</span></div>
                @endforeach
            @endif
        </div>

        <div class="card-a">
            <div class="card-head"><h2>Recent activity</h2></div>
            @if ($activity->isEmpty())
                <p class="muted">Nothing yet.</p>
            @else
                <div class="feed">
                    @foreach ($activity as [$icon, $tone, $text, $when, $href])
                        <a class="feed-item" href="{{ $href }}" style="text-decoration:none;color:var(--text)">
                            <span class="dot {{ $tone }}">{!! Icons::admin($icon, 16) !!}</span>
                            <span>{!! $text !!}<small>{{ $when?->diffForHumans() }}</small></span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        @if ($drafts->isNotEmpty())
            <div class="card-a">
                <div class="card-head"><h2>Drafts & scheduled</h2></div>
                @foreach ($drafts as $d)
                    <div style="display:flex;justify-content:space-between;gap:10px;padding:8px 0;border-top:1px solid var(--line);font-size:13.5px">
                        <a href="{{ route('admin.posts.edit', $d) }}" style="color:var(--head);text-decoration:none;font-weight:600">{{ $d->title }}</a>
                        <span class="pill {{ $d->published_at ? 'amber' : '' }}">{{ $d->published_at ? $d->published_at->format('j M') : 'Draft' }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
