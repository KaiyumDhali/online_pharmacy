<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Self-registered users (role "customer") share the database with the business,
 * and most routes only check "auth". So on the live shop customers are denied
 * everything except ALLOWED_ROUTES. On a demo installation (pharmacy.demo_mode)
 * they can use the software, but not the administration pages or file uploads.
 */
class RestrictCustomer
{
    private const ALLOWED_ROUTES = ['dashboard', 'logout', 'login', 'register'];

    private const DEMO_BLOCKED_ROUTES = [
        'user-management.*', 'customer_registrations.*', 'emp_company.*',
        'admin.clear-cache', 'our_backup_database', 'livewire.*',
    ];

    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user && $user->hasRole('customer')) {
            if (config('pharmacy.demo_mode')) {
                abort_if($request->routeIs(...self::DEMO_BLOCKED_ROUTES) || $request->is('dbbackup*'), 403);
                abort_if(count($request->allFiles()) > 0, 403, 'File upload is turned off in the demo.');
            } else {
                abort_unless($request->routeIs(...self::ALLOWED_ROUTES) || $request->path() === '/', 403);
            }
        }

        return $next($request);
    }
}
