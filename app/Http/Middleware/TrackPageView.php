<?php

namespace App\Http\Middleware;

use App\Support\VisitorTracker;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Records public page views for /admin → Insights → Visitor activity.
 * The work is split so visitors never wait: details are captured during the
 * request (while the session can still be written) and saved after the
 * response has been sent.
 */
class TrackPageView
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            if (VisitorTracker::shouldTrack($request, $response)) {
                $request->attributes->set('page_view', VisitorTracker::capture($request));
            }
        } catch (Throwable $e) {
            report($e); // tracking must never break a page
        }

        return $response;
    }

    public function terminate(Request $request, Response $response): void
    {
        $data = $request->attributes->get('page_view');
        if (! $data) {
            return;
        }

        try {
            VisitorTracker::record($data);
        } catch (Throwable $e) {
            report($e);
        }
    }
}
