<?php

namespace App\Http\Middleware;

use Closure;
use App\Enums\Status;
use Illuminate\Http\Request;
use App\Models\Backend\BlockList;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class BlockIPMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $ip = getUserIP();

        // Check if the IP is blocked (cache for better performance)
        $blockedIps = Cache::remember('blocked_ips', 3600, function () {
            return BlockList::where('status', Status::ACTIVE)->pluck('ip_address')->toArray();
        });

        if (in_array($ip, $blockedIps)) {
            abort(403, 'Access Denied');
        }

        return $next($request);
    }
}
