<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Requests from the website: "Book a free call", product orders */
class EnquiryController extends Controller
{
    public function index(Request $request)
    {
        $status = array_key_exists((string) $request->query('status'), Enquiry::STATUSES) ? $request->query('status') : null;
        $q = trim((string) $request->query('q'));

        return view('admin.enquiries.index', [
            'enquiries' => $this->filtered($status, $q)->with('product:id,name')->latest()->paginate(30)->withQueryString(),
            'counts' => Enquiry::selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status'),
            'status' => $status,
            'q' => $q,
        ]);
    }

    public function show(Enquiry $enquiry)
    {
        return view('admin.enquiries.show', ['enquiry' => $enquiry->load('product')]);
    }

    public function update(Request $request, Enquiry $enquiry)
    {
        $enquiry->update($request->validate([
            'status' => ['required', Rule::in(array_keys(Enquiry::STATUSES))],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]));

        return back()->with('ok', 'Saved.');
    }

    public function destroy(Enquiry $enquiry)
    {
        $enquiry->delete();

        return redirect()->route('admin.enquiries.index')->with('ok', 'Request deleted.');
    }

    public function export(Request $request): StreamedResponse
    {
        $status = array_key_exists((string) $request->query('status'), Enquiry::STATUSES) ? $request->query('status') : null;
        $rows = $this->filtered($status, trim((string) $request->query('q')))->with('product:id,name')->latest()->cursor();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Date', 'Name', 'Phone', 'Email', 'Wants', 'Message', 'Status', 'Notes', 'Page'], ',', '"', '');
            foreach ($rows as $e) {
                fputcsv($out, array_map([self::class, 'safeCell'], [$e->created_at->format('Y-m-d H:i'), $e->name, $e->phone, $e->email,
                    $e->product?->name ?? $e->need, $e->message, Enquiry::STATUSES[$e->status] ?? $e->status, $e->notes, $e->page]), ',', '"', '');
            }
            fclose($out);
        }, 'chedcodes-requests-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv']);
    }

    /** Stop a cell from running as a formula when the file is opened in Excel */
    public static function safeCell($value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'" . $value : $value;
    }

    protected function filtered(?string $status, string $q)
    {
        return Enquiry::query()
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%")
                ->orWhere('need', 'like', "%{$q}%")->orWhere('message', 'like', "%{$q}%")));
    }
}
