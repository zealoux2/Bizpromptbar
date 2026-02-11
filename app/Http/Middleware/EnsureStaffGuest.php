<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class EnsureStaffGuest
{
    public function handle($request, Closure $next)
    {
        if (Auth::guard('staff')->check()) {
            return redirect()->route('staff.staff-dashboard');
        }

        return $next($request);
    }
}
