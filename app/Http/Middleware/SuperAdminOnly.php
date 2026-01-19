<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SuperAdminOnly
{
    /**
     * Handle an incoming request.
     * Only allow Super Admin role
     */
    public function handle(Request $request, Closure $next)
    {
        if (session('admin_role') !== 'Super Admin') {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Access denied. Super Admin privileges required.');
        }

        return $next($request);
    }
}
