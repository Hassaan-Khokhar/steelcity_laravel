<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminAuth
{
    /**
     * Handle an incoming request.
     * Check if admin is logged in via session
     */
    public function handle(Request $request, Closure $next)
    {
        if (!session('admin_loggedin') || session('admin_loggedin') !== true) {
            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
