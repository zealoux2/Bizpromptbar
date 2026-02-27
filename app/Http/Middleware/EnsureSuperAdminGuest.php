<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureSuperAdminGuest
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::guard('super_admin')->check()) {
            // Already logged in → redirect to dashboard
            return redirect()->route('superadmin.dashboard');
        }

        return $next($request);
    }
}