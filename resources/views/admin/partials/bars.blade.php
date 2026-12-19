{{-- A ranked list with share bars: $rows (each with ->n), $label (fn) --}}
@php($tot = max(1, $rows->sum('n')))
@if ($rows->isEmpty())
    <p class="muted" style="margin:0">{{ $empty ?? 'No data yet.' }}</p>
@else
    <ul class="sbars">
        @foreach ($rows as $r)
            @php($p = round($r->n / $tot * 100))
            <li><span class="sb-l">{!! $label($r) !!}</span><span class="sb-n">{{ number_format($r->n) }} <small>{{ $p }}%</small></span><i style="width:{{ $p }}%"></i></li>
        @endforeach
    </ul>
@endif
