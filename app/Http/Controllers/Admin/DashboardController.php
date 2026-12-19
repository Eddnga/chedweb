<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Subscriber;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'stats' => [
                ['New requests', Enquiry::where('status', 'new')->count(), route('admin.enquiries.index', ['status' => 'new'])],
                ['Requests this month', Enquiry::where('created_at', '>=', now()->startOfMonth())->count(), route('admin.enquiries.index')],
                ['Subscribers', Subscriber::active()->count(), route('admin.subscribers.index')],
                ['Articles live', Post::live()->count(), route('admin.posts.index')],
            ],
            'enquiries' => Enquiry::with('product:id,name')->latest()->limit(8)->get(),
            'subscribers' => Subscriber::active()->latest()->limit(6)->get(),
            'drafts' => Post::whereNull('published_at')->orWhere('published_at', '>', now())->latest('updated_at')->limit(5)->get(),
            'counts' => ['products' => Product::count(), 'projects' => Project::count()],
        ]);
    }
}
