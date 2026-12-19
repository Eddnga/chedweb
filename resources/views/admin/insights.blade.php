@extends('admin.layout')
@section('title', 'Visitor insights')
@section('crumb', 'Visitor insights')
@php
    use App\Support\Icons;
    use App\Support\Insights;
    $delta = function ($a, $b) {
        $a = (float) $a; $b = (float) $b;
        if ($b <= 0) return $a > 0 ? '<span class="delta">new</span>' : '';
        $p = (int) round(($a - $b) / $b * 100);
        return '<span class="delta ' . ($p < 0 ? 'down' : ($p === 0 ? 'flat' : '')) . '">' . ($p > 0 ? '▲ ' : ($p < 0 ? '▼ ' : '±')) . abs($p) . '%</span>';
    };
    $views = (int) ($now->views ?? 0); $visitors = (int) ($now->visitors ?? 0);
    $conv = $visitors ? min(100, round($leads / $visitors * 100, 1)) : 0;
    $max = max(1, ...array_column($series, 1));
    $hmax = max(1, ...$hours);
@endphp
@section('content')
<div class="page-head">
    <div><h1>Visitor insights</h1><p>Who visits chedcodes.com, from where, and what they look at.</p></div>
    <div class="right">
        <span class="live"><i></i>{{ $live }} on the site now</span>
        <nav class="tabs" style="margin:0">
            @foreach (\App\Http\Controllers\Admin\InsightsController::PERIODS as $d => $label)
                <a href="{{ route('admin.insights', ['d' => $d]) }}" class="{{ $days === $d ? 'on' : '' }}">{{ $label }}</a>
            @endforeach
        </nav>
    </div>
</div>

<div class="kpis six">
    <div class="kpi"><span class="ico">{!! Icons::admin('eye', 20) !!}</span>{!! $delta($views, $prev->views ?? 0) !!}<div><b>{{ number_format($views) }}</b><br><span>Page views</span></div></div>
    <div class="kpi green"><span class="ico">{!! Icons::admin('users', 20) !!}</span>{!! $delta($visitors, $prev->visitors ?? 0) !!}<div><b>{{ number_format($visitors) }}</b><br><span>Visitors</span></div></div>
    <div class="kpi violet"><span class="ico">{!! Icons::admin('file', 20) !!}</span><div><b>{{ $visitors ? number_format($views / $visitors, 1) : '0' }}</b><br><span>Pages per visitor</span></div></div>
    <div class="kpi amber"><span class="ico">{!! Icons::admin('inbox', 20) !!}</span>{!! $delta($leads, $prevLeads) !!}<div><b>{{ number_format($leads) }}</b><br><span>Requests sent</span></div></div>
    <div class="kpi"><span class="ico">{!! Icons::admin('trend', 20) !!}</span><div><b>{{ $conv }}%</b><br><span>Visitors who sent a request</span></div></div>
    <div class="kpi"><span class="ico">{!! Icons::admin('bolt', 20) !!}</span><div><b>{{ ($now->ms ?? null) !== null ? (int) $now->ms . ' ms' : '—' }}</b><br><span>Avg. page build time</span></div></div>
</div>

<div class="card-a">
    <div class="card-head"><h2>{{ $days === 1 ? 'Today, hour by hour' : 'Visits per day' }}</h2><div class="legend"><span><i style="background:var(--accent)"></i>Page views</span><span><i style="background:var(--ok)"></i>Visitors</span></div></div>
    <div class="vchart" style="--cols:{{ count($series) }}">
        @foreach ($series as [$label, $v, $u])
            <div class="vcol" title="{{ $label }}: {{ $v }} views, {{ $u }} visitors"><span class="bv" style="height:{{ round($v / $max * 100) }}%"></span><span class="bu" style="height:{{ round($u / $max * 100) }}%"></span></div>
        @endforeach
    </div>
    <div class="vaxis"><span>{{ $series[0][0] }}</span><span>{{ $series[(int) floor(count($series) / 2)][0] }}</span><span>{{ end($series)[0] }}</span></div>
    @if (! $views)<p class="muted" style="text-align:center;margin:14px 0 0">No visits recorded in this period yet. Visits count from the moment this update went live; your own visits while signed in are not counted.</p>@endif
</div>

<div class="grid-2" style="margin-top:18px">
    <div class="table-card">
        <div class="card-head" style="padding:18px 20px 0"><h2>Most viewed pages</h2></div>
        @if ($pages->isEmpty())
            <p class="muted" style="padding:0 20px 18px">No data yet.</p>
        @else
            <div class="table-wrap"><table class="list">
                <thead><tr><th>Page</th><th style="text-align:right">Views</th><th style="text-align:right">Visitors</th></tr></thead>
                <tbody>
                @foreach ($pages as $p)
                    <tr><td><a href="{{ url($p->path) }}" target="_blank" rel="noopener">{{ \Illuminate\Support\Str::limit($p->title ?: $p->path, 60) }}</a><br><span class="muted" style="font-size:12.5px">{{ $p->path }}</span></td><td style="text-align:right">{{ $p->n }}</td><td style="text-align:right" class="muted">{{ $p->u }}</td></tr>
                @endforeach
                </tbody>
            </table></div>
        @endif
        @if ($missing->isNotEmpty())
            <div style="padding:14px 20px 18px;border-top:1px solid var(--line)"><b style="color:var(--bad);font-size:13px">Links that went nowhere (404)</b>
                @foreach ($missing as $m)<div class="muted" style="font-size:13px;margin-top:4px">{{ $m->path }} · {{ $m->n }}×</div>@endforeach
            </div>
        @endif
    </div>
    <div class="card-a" style="margin:0">
        <div class="card-head"><h2>Where visitors come from</h2></div>
        @include('admin.partials.bars', ['rows' => $refs, 'label' => fn ($r) => $r->k === '' ? '<b>Direct, typed or from an app (WhatsApp, Instagram)</b>' : e($r->k)])
        <div class="card-head" style="margin-top:22px"><h2>What people asked for</h2></div>
        @include('admin.partials.bars', ['rows' => $wanted, 'label' => fn ($r) => e(\Illuminate\Support\Str::limit($r->k, 50)), 'empty' => 'No requests in this period.'])
    </div>
</div>

<div class="grid-2" style="margin-top:18px">
    <div class="card-a" style="margin:0">
        <div class="card-head"><h2>Countries</h2>
            @if ($unlocated)
                <form method="post" action="{{ route('admin.insights.locate') }}" style="margin-left:auto">@csrf<input type="hidden" name="d" value="{{ $days }}"><button class="btn btn-soft btn-xs">Locate {{ $unlocated }} more</button></form>
            @endif
        </div>
        @include('admin.partials.bars', ['rows' => $countries, 'label' => fn ($r) => $r->k === '' ? '<span class="muted">Not looked up yet</span>' : e(trim(Insights::flag($r->cc) . ' ' . $r->k))])
    </div>
    <div class="card-a" style="margin:0">
        <div class="card-head"><h2>Cities</h2></div>
        @include('admin.partials.bars', ['rows' => $cities, 'label' => fn ($r) => e(trim(Insights::flag($r->cc) . ' ' . $r->city . ', ' . $r->country)), 'empty' => 'Cities appear once visitor locations are looked up.'])
    </div>
</div>

<div class="grid-2" style="margin-top:18px">
    <div class="card-a" style="margin:0">
        <div class="card-head"><h2>Devices</h2></div>
        @include('admin.partials.bars', ['rows' => $devices, 'label' => fn ($r) => e($r->k ?: 'Unknown')])
        <div class="card-head" style="margin-top:22px"><h2>Browsers</h2></div>
        @include('admin.partials.bars', ['rows' => $browsers, 'label' => fn ($r) => e($r->k ?: 'Unknown')])
    </div>
    <div class="card-a" style="margin:0">
        <div class="card-head"><h2>Busiest hours</h2><span class="muted" style="font-size:12.5px">({{ config('app.timezone') }} time)</span></div>
        <div class="hours">
            @foreach ($hours as $h => $n)
                <div title="{{ sprintf('%02d:00', $h) }}: {{ $n }} views"><i style="height:{{ max(3, round($n / $hmax * 100)) }}%"></i><small>{{ $h % 3 === 0 ? sprintf('%02d', $h) : '' }}</small></div>
            @endforeach
        </div>
    </div>
</div>

<div class="table-card" style="margin-top:18px">
    <div class="card-head" style="padding:18px 20px 0"><h2>Latest visitors</h2></div>
    @if ($recent->isEmpty())
        <p class="muted" style="padding:0 20px 18px">No visitors yet.</p>
    @else
        <div class="table-wrap"><table class="list">
            <thead><tr><th>Last seen</th><th>Location</th><th>Device</th><th>Came from</th><th>First page</th><th style="text-align:right">Pages</th></tr></thead>
            <tbody>
            @foreach ($recent as $r)
                @php($g = $places[$r->ip] ?? null)
                <tr>
                    <td class="muted" style="white-space:nowrap">{{ \Illuminate\Support\Carbon::parse($r->last)->diffForHumans() }}</td>
                    <td><b>{{ $g ? trim($g['flag'] . ' ' . $g['place']) : $r->ip }}</b><br><span class="muted" style="font-size:12.5px">{{ $r->ip }}{{ ! empty($g['org']) ? ' · ' . $g['org'] : '' }}</span></td>
                    <td class="muted">{{ $r->device }} · {{ $r->browser }}</td>
                    <td class="muted">{{ $r->ref ?: 'Direct' }}</td>
                    <td class="muted">{{ $entry[$r->first_id] ?? '' }}</td>
                    <td style="text-align:right">{{ $r->n }}</td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
    @endif
    <p class="muted" style="font-size:12.5px;padding:14px 20px;margin:0;border-top:1px solid var(--line)">Visits are counted privately on your own server: no cookies and no outside trackers. Your team's visits while signed in are not counted. Locations are approximate (city level) and come from free IP lookup services. Data older than {{ \App\Support\Insights::KEEP_DAYS }} days is removed automatically.</p>
</div>
@endsection
