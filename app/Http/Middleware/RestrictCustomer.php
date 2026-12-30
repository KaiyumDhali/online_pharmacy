<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Self-registered users (role "customer") share the database with the business,
 * and most routes only check "auth". So customers are denied everything that is
 * not listed here. To open a page to them, add its route name.
 */
class RestrictCustomer
{
    private const ALLOWED_ROUTES = ['dashboard', 'logout', 'login', 'register'];

    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user && $user->hasRole('customer')) {
            abort_unless($request->routeIs(...self::ALLOWED_ROUTES) || $request->path() === '/', 403);
        }

        return $next($request);
    }
}
