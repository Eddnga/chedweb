<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Subscriber;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $days = 30;
        $from = now()->subDays($days - 1)->startOfDay();
        $thisMonth = Enquiry::where('created_at', '>=', now()->startOfMonth())->count();
        $lastMonth = Enquiry::whereBetween('created_at', [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()])->count();

        // Recent activity: requests, sign-ups and article changes, newest first
        $activity = collect()
            ->merge(Enquiry::latest()->limit(6)->get()->map(fn ($e) => ['inbox', '', "<b>" . e($e->name) . "</b> sent a request" . ($e->need ? ' for ' . e($e->need) : ''), $e->created_at, route('admin.enquiries.show', $e)]))
            ->merge(Subscriber::latest()->limit(6)->get()->map(fn ($s) => ['mail', 'green', '<b>' . e($s->email) . '</b> subscribed', $s->created_at, route('admin.subscribers.index')]))
            ->merge(Post::latest('updated_at')->limit(4)->get()->map(fn ($p) => ['file', 'violet', 'Article <b>' . e($p->title) . '</b> ' . ($p->isLive() ? 'updated' : 'saved as draft'), $p->updated_at, route('admin.posts.edit', $p)]))
            ->sortByDesc(fn ($a) => $a[3])->take(8)->values();

        return view('admin.dashboard', [
            'kpis' => [
                ['New requests', Enquiry::where('status', 'new')->count(), route('admin.enquiries.index', ['status' => 'new']), 'inbox', '', null],
                ['Requests this month', $thisMonth, route('admin.enquiries.index'), 'trend', 'amber', $this->delta($thisMonth, $lastMonth)],
                ['Subscribers', Subscriber::active()->count(), route('admin.subscribers.index'), 'mail', 'green',
                    '+' . Subscriber::active()->where('created_at', '>=', now()->startOfMonth())->count() . ' this month'],
                ['Visitors, last 30 days', $this->visitors(), route('admin.insights'), 'users', '', null],
                ['Articles live', Post::live()->count(), route('admin.posts.index'), 'file', 'violet', null],
            ],
            'chart' => [
                'labels' => collect(range(0, $days - 1))->map(fn ($i) => $from->copy()->addDays($i)),
                'requests' => $this->perDay(Enquiry::query(), $from, $days),
                'subscribers' => $this->perDay(Subscriber::query(), $from, $days),
            ],
            'won' => Enquiry::where('status', 'won')->count(),
            'statusCounts' => Enquiry::selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status'),
            'topProducts' => Product::withCount('enquiries')->orderByDesc('enquiries_count')->limit(4)->get()->filter(fn ($p) => $p->enquiries_count > 0),
            'enquiries' => Enquiry::with('product:id,name')->latest()->limit(6)->get(),
            'activity' => $activity,
            'drafts' => Post::where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '>', now()))->latest('updated_at')->limit(4)->get(),
            'counts' => ['products' => Product::count(), 'projects' => Project::count()],
        ]);
    }

    protected function visitors(): int
    {
        try {
            return \Illuminate\Support\Facades\DB::table('page_views')->where('created_at', '>=', now()->subDays(30))->distinct()->count('visitor');
        } catch (\Throwable) {
            return 0;   // before the insights tables exist
        }
    }

    /** How many were made on each of the last $days days */
    protected function perDay($query, Carbon $from, int $days): Collection
    {
        $rows = $query->where('created_at', '>=', $from)->get(['created_at'])
            ->countBy(fn ($r) => $r->created_at->format('Y-m-d'));

        return collect(range(0, $days - 1))->map(fn ($i) => (int) ($rows[$from->copy()->addDays($i)->format('Y-m-d')] ?? 0));
    }

    protected function delta(int $now, int $before): ?string
    {
        if ($before === 0) {
            return $now > 0 ? 'new' : null;
        }
        $pct = (int) round(($now - $before) / $before * 100);

        return ($pct >= 0 ? '+' : '') . $pct . '% vs last month';
    }
}
