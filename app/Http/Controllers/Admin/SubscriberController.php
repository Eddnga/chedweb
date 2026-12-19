<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** People who signed up for the newsletter */
class SubscriberController extends Controller
{
    public function index(Request $request)
    {
        $show = $request->query('show') === 'unsubscribed' ? 'unsubscribed' : 'active';
        $q = trim((string) $request->query('q'));

        return view('admin.subscribers', [
            'subscribers' => $this->filtered($show, $q)->latest()->paginate(50)->withQueryString(),
            'active' => Subscriber::active()->count(),
            'left' => Subscriber::whereNotNull('unsubscribed_at')->count(),
            'month' => Subscriber::active()->where('created_at', '>=', now()->startOfMonth())->count(),
            'show' => $show,
            'q' => $q,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email:filter', 'max:160'], 'name' => ['nullable', 'string', 'max:120']]);
        $s = Subscriber::firstOrNew(['email' => Str::lower(trim($data['email']))]);
        $s->fill(['name' => $data['name'] ?? $s->name, 'unsubscribed_at' => null, 'source' => $s->source ?: 'added in the admin'])->save();

        return back()->with('ok', "{$s->email} is subscribed.");
    }

    public function destroy(Subscriber $subscriber)
    {
        $subscriber->delete();

        return back()->with('ok', 'Removed.');
    }

    public function export(Request $request): StreamedResponse
    {
        $show = $request->query('show') === 'unsubscribed' ? 'unsubscribed' : 'active';
        $rows = $this->filtered($show, trim((string) $request->query('q')))->latest()->cursor();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Email', 'Name', 'Signed up', 'Page', 'Unsubscribed'], ',', '"', '');
            foreach ($rows as $s) {
                fputcsv($out, array_map([EnquiryController::class, 'safeCell'], [$s->email, $s->name, $s->created_at->format('Y-m-d'), $s->source,
                    $s->unsubscribed_at?->format('Y-m-d')]), ',', '"', '');
            }
            fclose($out);
        }, 'chedcodes-subscribers-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv']);
    }

    protected function filtered(string $show, string $q)
    {
        return Subscriber::query()
            ->when($show === 'active', fn ($query) => $query->whereNull('unsubscribed_at'), fn ($query) => $query->whereNotNull('unsubscribed_at'))
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('email', 'like', "%{$q}%")->orWhere('name', 'like', "%{$q}%")));
    }
}
