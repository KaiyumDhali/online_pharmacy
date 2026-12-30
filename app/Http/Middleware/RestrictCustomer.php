<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Self-registered users (role "customer") get the whole software, except:
 * user/role management (it lists the registered users and can grant admin),
 * the registered customers report, database backup and cache clearing.
 */
class RestrictCustomer
{
    private const BLOCKED_ROUTES = [
        'user-management.*', 'customer_registrations.*',
        'our_backup_database', 'admin.clear-cache', 'livewire.*',
    ];

    /** Public sign-ups must never be able to put a script on the server. */
    private const UPLOAD_TYPES = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'];

    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user && $user->hasRole('customer')) {
            abort_if($request->routeIs(...self::BLOCKED_ROUTES) || $request->is('dbbackup*'), 403);

            $files = $request->allFiles();
            array_walk_recursive($files, function ($file) {
                $extension = strtolower($file->getClientOriginalExtension());
                abort_unless(in_array($extension, self::UPLOAD_TYPES, true), 403, 'Only image and PDF files can be uploaded.');
            });
        }

        return $next($request);
    }
}
