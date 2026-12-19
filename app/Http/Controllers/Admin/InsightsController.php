<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Support\Insights;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Visitor insights: who visits, from where, on what, and which pages */
class InsightsController extends Controller
{
    public const PERIODS = [1 => 'Today', 7 => '7 days', 30 => '30 days', 90 => '90 days'];

    public function index(Request $request)
    {
        $days = array_key_exists((int) $request->query('d', 30), self::PERIODS) ? (int) $request->query('d', 30) : 30;

        // Look up a handful of new visitor locations on every visit (fast, cached)
        Insights::resolve($this->unlocated($days === 1 ? now()->startOfDay() : now()->subDays($days), 40), 15);

        return view('admin.insights', $this->data($days));
    }

    /** Everything the Insights screen shows, for the last $days days */
    public function data(int $days): array
    {
        $since = $days === 1 ? now()->startOfDay() : now()->subDays($days);
        $prevSince = $days === 1 ? now()->subDay()->startOfDay() : now()->subDays($days * 2);
        $views = fn () => DB::table('page_views')->where('created_at', '>=', $since);

        $kpi = fn ($from, $to) => DB::table('page_views')->where('created_at', '>=', $from)->where('created_at', '<', $to)
            ->where(fn ($q) => $q->whereNull('title')->orWhere('title', '!=', '404 Not found'))
            ->selectRaw('count(*) as views, count(distinct visitor) as visitors, avg(ms) as ms')->first();
        $now = $kpi($since, now()->addMinute());
        $prev = $kpi($prevSince, $since);
        $leads = Enquiry::where('created_at', '>=', $since)->count();
        $prevLeads = Enquiry::whereBetween('created_at', [$prevSince, $since])->count();

        // Per day (or per hour for today)
        $series = [];
        if ($days === 1) {
            $rows = $views()->selectRaw("substr(created_at, 12, 2) as k, count(*) as v, count(distinct visitor) as u")->groupBy('k')->get()->keyBy('k');
            for ($h = 0; $h < 24; $h++) {
                $k = sprintf('%02d', $h);
                $series[] = [$k . ':00', (int) ($rows[$k]->v ?? 0), (int) ($rows[$k]->u ?? 0)];
            }
        } else {
            $rows = $views()->selectRaw("substr(created_at, 1, 10) as k, count(*) as v, count(distinct visitor) as u")->groupBy('k')->get()->keyBy('k');
            for ($i = $days - 1; $i >= 0; $i--) {
                $d = now()->subDays($i);
                $series[] = [$d->format('j M'), (int) ($rows[$d->format('Y-m-d')]->v ?? 0), (int) ($rows[$d->format('Y-m-d')]->u ?? 0)];
            }
        }

        $hours = array_fill(0, 24, 0);
        foreach ($views()->selectRaw("substr(created_at, 12, 2) as h, count(*) as n")->groupBy('h')->get() as $r) {
            $hours[(int) $r->h] = (int) $r->n;
        }

        $recent = $views()->selectRaw('visitor, max(ip) as ip, max(device) as device, max(browser) as browser, max(referrer) as ref, count(*) as n, min(id) as first_id, max(created_at) as last')
            ->groupBy('visitor')->orderByDesc('last')->limit(25)->get();
        $entry = DB::table('page_views')->whereIn('id', $recent->pluck('first_id'))->pluck('path', 'id');

        return [
            'days' => $days,
            'now' => $now, 'prev' => $prev, 'leads' => $leads, 'prevLeads' => $prevLeads,
            'live' => DB::table('page_views')->where('created_at', '>=', now()->subMinutes(5))->distinct()->count('visitor'),
            'series' => $series,
            'hours' => $hours,
            'pages' => $views()->where(fn ($q) => $q->whereNull('title')->orWhere('title', '!=', '404 Not found'))
                ->selectRaw('path, max(title) as title, count(*) as n, count(distinct visitor) as u')->groupBy('path')->orderByDesc('n')->limit(12)->get(),
            'missing' => $views()->where('title', '404 Not found')->selectRaw('path, count(*) as n')->groupBy('path')->orderByDesc('n')->limit(6)->get(),
            'refs' => $views()->selectRaw("coalesce(referrer, '') as k, count(distinct visitor) as n")->groupBy('k')->orderByDesc('n')->limit(8)->get(),
            'devices' => $views()->selectRaw('device as k, count(distinct visitor) as n')->groupBy('device')->orderByDesc('n')->get(),
            'browsers' => $views()->selectRaw('browser as k, count(distinct visitor) as n')->groupBy('browser')->orderByDesc('n')->limit(6)->get(),
            'countries' => DB::table('page_views as v')->leftJoin('ip_geo as g', 'g.ip', '=', 'v.ip')->where('v.created_at', '>=', $since)
                ->selectRaw("coalesce(g.country, '') as k, max(g.country_code) as cc, count(distinct v.visitor) as n")->groupBy('k')->orderByDesc('n')->limit(10)->get(),
            'cities' => DB::table('page_views as v')->join('ip_geo as g', 'g.ip', '=', 'v.ip')->where('v.created_at', '>=', $since)->whereNotNull('g.city')
                ->selectRaw('g.city, g.country, max(g.country_code) as cc, count(distinct v.visitor) as n')->groupBy('g.city', 'g.country')->orderByDesc('n')->limit(10)->get(),
            'wanted' => Enquiry::where('enquiries.created_at', '>=', $since)->leftJoin('products', 'products.id', '=', 'enquiries.product_id')
                ->selectRaw("coalesce(products.name, enquiries.need, 'General request') as k, count(*) as n")->groupBy('k')->orderByDesc('n')->limit(6)->get(),
            'unlocated' => count($this->unlocated($since, 500)),
            'recent' => $recent,
            'entry' => $entry,
            'places' => Insights::places($recent->pluck('ip')->all()),
        ];
    }

    /** "Locate more": look up the locations still missing for this period */
    public function locate(Request $request)
    {
        $days = array_key_exists((int) $request->input('d', 30), self::PERIODS) ? (int) $request->input('d', 30) : 30;
        Insights::resolve($this->unlocated($days === 1 ? now()->startOfDay() : now()->subDays($days), 200), 60);

        return redirect()->route('admin.insights', ['d' => $days])->with('ok', 'Looked up visitor locations.');
    }

    protected function unlocated($since, int $limit): array
    {
        return DB::table('page_views as v')->leftJoin('ip_geo as g', 'g.ip', '=', 'v.ip')
            ->whereNull('g.ip')->where('v.created_at', '>=', $since)->whereNotNull('v.ip')
            ->distinct()->limit($limit)->pluck('v.ip')->filter(fn ($ip) => ! Insights::isPrivateIp($ip))->values()->all();
    }
}
