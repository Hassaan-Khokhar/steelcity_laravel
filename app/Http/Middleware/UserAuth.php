<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class UserAuth
{
    /**
     * Handle an incoming request.
     * Check if user is logged in via session
     */
    public function handle(Request $request, Closure $next)
    {
        if (!session('user_loggedin') || session('user_loggedin') !== true) {
            return redirect()->route('user.login');
        }

        return $next($request);
    }
}
