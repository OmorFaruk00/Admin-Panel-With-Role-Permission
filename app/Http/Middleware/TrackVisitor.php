<?php

namespace App\Http\Middleware;

use App\Models\PageVisitor;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $ip = $request->ip();
        $userAgent = substr($request->userAgent(), 0, 255);
        $url = $request->fullUrl();

        // cookie token check
        $visitorToken = $request->cookie('visitor_token');


        if (!$visitorToken) {
            $visitorToken = Str::uuid()->toString();
            Cookie::queue('visitor_token', $visitorToken, 5); // 30 days
        }

        // Check this visitor already visited this page?
        $alreadyVisited =  PageVisitor::where('visitor_token', $visitorToken)
            ->where('url', $url)
            ->exists();

        if (!$alreadyVisited) {
            PageVisitor::create([
                'ip' => $ip,
                'user_agent' => $userAgent,
                'url' => $url,
                'visitor_token' => $visitorToken,
            ]);
        }

        return $next($request);
    }
}
