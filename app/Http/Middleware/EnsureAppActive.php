<?php

namespace App\Http\Middleware;

use App\Models\EventSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAppActive
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (EventSetting::current()->app_active) {
            return $next($request);
        }

        if ($request->user()?->is_admin) {
            return $next($request);
        }

        if ($request->is('login', 'logout', 'forgot-password', 'reset-password/*')) {
            return $next($request);
        }

        if ($request->is('admin', 'admin/*')) {
            return $next($request);
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => 'De applicatie is tijdelijk niet beschikbaar.',
            ], 503);
        }

        return response()->view('maintenance', [], 503);
    }
}