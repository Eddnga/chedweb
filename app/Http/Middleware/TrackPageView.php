<?php

namespace App\Http\Middleware;

use App\Support\Insights;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Counts a visit to a public page, after the page has been sent (so it never slows anyone down) */
class TrackPageView
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->is('admin', 'admin/*', 'setup/*', 'up')) {
            \Illuminate\Support\defer(fn () => Insights::track($request, $response));
        }

        return $response;
    }
}
